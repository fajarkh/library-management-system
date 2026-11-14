<?php

namespace App\Services\SchoolIntegration;

use App\Models\LibraryMember;
use App\Models\SyncLog;
use App\Models\SyncState;
use Carbon\Carbon;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class MemberSyncService
{
    private const SOURCE_NAME = 'school-information';

    public function __construct(private SchoolApiClient $apiClient) {}

    public function sync(bool $fullSync = false): SyncLog
    {
        if (! config('services.school.sync_enabled')) {
            throw new RuntimeException('School member synchronization is disabled.');
        }

        $batchSize = (int) config('services.school.batch_size', 200);

        if ($batchSize < 1 || $batchSize > 500) {
            throw new RuntimeException('School sync batch size must be between 1 and 500.');
        }

        $lock = Cache::lock('school-members-sync', 3600);

        if (! $lock->get()) {
            throw new RuntimeException('A school member synchronization is already running.');
        }

        $syncLog = null;
        $totals = ['received' => 0, 'created' => 0, 'updated' => 0];
        $syncState = null;

        try {
            $syncState = SyncState::firstOrCreate(
                ['source_name' => self::SOURCE_NAME],
                ['status' => 'pending']
            );
            $syncState->update(['status' => 'running']);

            $syncLog = SyncLog::create([
                'source_name' => self::SOURCE_NAME,
                'sync_type' => $fullSync ? 'full' : 'incremental',
                'started_at' => now(),
                'status' => 'running',
            ]);

            $updatedSince = $fullSync || $syncState->last_synced_at === null
                ? null
                : $syncState->last_synced_at->copy()->subMinutes(5);

            $this->fetchAndStoreMembers($updatedSince, $batchSize, $totals);

            DB::transaction(function () use ($syncLog, $syncState, $totals): void {
                $syncLog->update([
                    'total_received' => $totals['received'],
                    'total_created' => $totals['created'],
                    'total_updated' => $totals['updated'],
                    'finished_at' => now(),
                    'status' => 'succeeded',
                ]);

                $syncState->update([
                    'last_synced_at' => now(),
                    'last_cursor' => null,
                    'status' => 'succeeded',
                ]);
            });

            return $syncLog->fresh();
        } catch (Throwable $exception) {
            $syncState?->update(['status' => 'failed']);

            if ($syncLog !== null) {
                $syncLog->update([
                    'total_received' => $totals['received'],
                    'total_created' => $totals['created'],
                    'total_updated' => $totals['updated'],
                    'finished_at' => now(),
                    'total_failed' => 1,
                    'status' => 'failed',
                    'error_message' => $this->safeErrorMessage($exception),
                ]);
            }

            throw $exception;
        } finally {
            $lock->release();
        }
    }

    /**
     * @param  array{received: int, created: int, updated: int}  $totals
     */
    private function fetchAndStoreMembers(?Carbon $updatedSince, int $batchSize, array &$totals): void
    {
        $cursor = null;
        $seenCursors = [];
        $pageCount = 0;

        do {
            if (++$pageCount > 1000) {
                throw new RuntimeException('School API pagination exceeded the 1000-page safety limit.');
            }

            $query = ['per_page' => $batchSize];

            if ($updatedSince !== null) {
                $query['updated_since'] = $updatedSince->toIso8601String();
            }

            if ($cursor !== null) {
                $query['cursor'] = $cursor;
            }

            $response = $this->apiClient->fetchMembers($query);
            $page = Validator::make($response->json(), [
                'data' => ['required', 'array'],
                'data.*.person_id' => ['required', 'uuid'],
                'data.*.member_type' => ['required', 'string', 'in:student,teacher,staff'],
                'data.*.name' => ['required', 'string', 'max:150'],
                'data.*.identity_number' => ['nullable', 'string', 'max:50'],
                'data.*.status' => ['required', 'string', 'in:active,inactive'],
                'data.*.class' => ['nullable', 'array'],
                'data.*.class.id' => ['nullable', 'uuid'],
                'data.*.class.name' => ['nullable', 'string', 'max:100'],
                'data.*.updated_at' => ['required', 'date'],
                'meta' => ['required', 'array'],
                'meta.next_cursor' => ['nullable', 'string', 'max:2000'],
                'meta.has_more' => ['required', 'boolean'],
            ])->validate();

            if (count($page['data']) > $batchSize) {
                throw new RuntimeException('School API returned more members than the requested page size.');
            }

            foreach ($page['data'] as $memberData) {
                $created = $this->storeMember($memberData);
                $totals['received']++;
                $totals[$created ? 'created' : 'updated']++;
            }

            $hasMore = $page['meta']['has_more'];
            $nextCursor = $page['meta']['next_cursor'] ?? null;

            if ($hasMore && ($nextCursor === null || isset($seenCursors[$nextCursor]))) {
                throw new RuntimeException('School API returned a missing or repeated pagination cursor.');
            }

            if ($nextCursor !== null) {
                $seenCursors[$nextCursor] = true;
            }

            $cursor = $nextCursor;
        } while ($hasMore);

    }

    private function storeMember(array $memberData): bool
    {
        return DB::transaction(function () use ($memberData): bool {
            $member = LibraryMember::query()
                ->where('source_system', self::SOURCE_NAME)
                ->where('school_person_id', $memberData['person_id'])
                ->lockForUpdate()
                ->first();

            $isNew = $member === null;

            if ($isNew) {
                $member = new LibraryMember([
                    'source_system' => self::SOURCE_NAME,
                    'school_person_id' => $memberData['person_id'],
                    'member_code' => 'SCH-'.str_replace('-', '', $memberData['person_id']),
                ]);
            }

            $member->fill([
                'member_type' => $memberData['member_type'],
                'name' => $memberData['name'],
                'identity_number' => $memberData['identity_number'] ?? null,
                'school_class_id' => $memberData['class']['id'] ?? null,
                'class_name' => $memberData['class']['name'] ?? null,
                'source_status' => $memberData['status'],
                'source_updated_at' => Carbon::parse($memberData['updated_at']),
                'synced_at' => now(),
            ]);
            $member->save();

            return $isNew;
        });
    }

    private function safeErrorMessage(Throwable $exception): string
    {
        if ($exception instanceof RequestException) {
            return 'School API request failed with HTTP '.$exception->response->status().'.';
        }

        if ($exception instanceof ValidationException) {
            return 'School API returned invalid member data.';
        }

        if (! $exception instanceof RuntimeException) {
            return 'School member synchronization failed due to an internal error ('.get_class($exception).').';
        }

        $message = (string) config('services.school.token') !== ''
            ? str_replace((string) config('services.school.token'), '[redacted]', $exception->getMessage())
            : $exception->getMessage();

        return Str::limit($message, 2000);
    }
}
