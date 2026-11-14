<?php

namespace App\Console\Commands;

use App\Services\SchoolIntegration\MemberSyncService;
use Illuminate\Console\Command;
use RuntimeException;
use Throwable;

class SyncSchoolMembers extends Command
{
    protected $signature = 'school:sync-members {--full : Fetch all available member records}';

    protected $description = 'Synchronize library members from the school information system';

    public function handle(MemberSyncService $syncService): int
    {
        try {
            $log = $syncService->sync((bool) $this->option('full'));
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        } catch (Throwable $exception) {
            $this->error('School member synchronization failed. Check the sync log for details.');

            return self::FAILURE;
        }

        $this->info(sprintf(
            'School member sync %s: %d received, %d created, %d updated.',
            $log->status,
            $log->total_received,
            $log->total_created,
            $log->total_updated
        ));

        return self::SUCCESS;
    }
}
