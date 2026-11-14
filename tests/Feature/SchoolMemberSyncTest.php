<?php

namespace Tests\Feature;

use App\Models\LibraryMember;
use App\Models\SyncLog;
use App\Models\SyncState;
use App\Services\SchoolIntegration\MemberSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SchoolMemberSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.school.base_url' => 'https://school.example.test',
            'services.school.token' => 'test-token',
            'services.school.sync_enabled' => true,
            'services.school.batch_size' => 100,
            'services.school.timeout' => 10,
        ]);
    }

    public function test_full_sync_creates_members_and_records_successful_sync_state(): void
    {
        Http::fake([
            'school.example.test/api/v1/integrations/library/members*' => Http::response(
                $this->memberPage(),
                200
            ),
        ]);

        $log = app(MemberSyncService::class)->sync(true);

        $this->assertSame('succeeded', $log->status);
        $this->assertSame(1, $log->total_received);
        $this->assertSame(1, $log->total_created);
        $this->assertSame(0, $log->total_updated);
        $this->assertDatabaseHas('library_members', [
            'school_person_id' => '550e8400-e29b-41d4-a716-446655440000',
            'source_system' => 'school-information',
            'member_type' => 'student',
            'name' => 'Budi Santoso',
            'source_status' => 'active',
            'membership_status' => 'active',
        ]);
        $this->assertNotNull(SyncState::first()->last_synced_at);

        Http::assertSent(fn (Request $request): bool => $request->hasHeader(
            'Authorization',
            'Bearer test-token'
        ));
    }

    public function test_sync_is_idempotent_and_does_not_overwrite_library_managed_fields(): void
    {
        $member = LibraryMember::create([
            'school_person_id' => '550e8400-e29b-41d4-a716-446655440000',
            'source_system' => 'school-information',
            'member_code' => 'CUSTOM-CARD-42',
            'member_type' => 'student',
            'name' => 'Old Name',
            'membership_status' => 'suspended',
        ]);

        Http::fake([
            'school.example.test/api/v1/integrations/library/members*' => Http::response(
                $this->memberPage(['name' => 'Budi Santoso']),
                200
            ),
        ]);

        $log = app(MemberSyncService::class)->sync(true);

        $member->refresh();

        $this->assertSame(1, LibraryMember::count());
        $this->assertSame('Budi Santoso', $member->name);
        $this->assertSame('CUSTOM-CARD-42', $member->member_code);
        $this->assertSame('suspended', $member->membership_status);
        $this->assertSame(1, $log->total_updated);
        $this->assertSame(0, $log->total_created);
    }

    public function test_failed_api_request_keeps_local_members_and_does_not_advance_sync_time(): void
    {
        $member = LibraryMember::create([
            'school_person_id' => '550e8400-e29b-41d4-a716-446655440000',
            'source_system' => 'school-information',
            'member_code' => 'SCHOOL-0001',
            'member_type' => 'student',
            'name' => 'Budi Santoso',
        ]);
        $state = SyncState::create([
            'source_name' => 'school-information',
            'last_synced_at' => now()->subHour(),
            'status' => 'succeeded',
        ]);

        Http::fake([
            'school.example.test/api/v1/integrations/library/members*' => Http::response([], 503),
        ]);

        try {
            app(MemberSyncService::class)->sync();
            $this->fail('A failed school API response must fail the synchronization.');
        } catch (\Illuminate\Http\Client\RequestException $exception) {
            $this->assertDatabaseHas('library_members', ['id' => $member->id]);
            $this->assertEquals($state->last_synced_at, $state->fresh()->last_synced_at);
            $this->assertSame('failed', $state->fresh()->status);
            $this->assertSame('failed', SyncLog::first()->status);
            $this->assertStringNotContainsString('test-token', SyncLog::first()->error_message);
        }
    }

    public function test_invalid_remote_member_data_fails_without_creating_a_member(): void
    {
        $page = $this->memberPage();
        $page['data'][0]['person_id'] = 'not-a-uuid';

        Http::fake([
            'school.example.test/api/v1/integrations/library/members*' => Http::response($page, 200),
        ]);

        try {
            app(MemberSyncService::class)->sync(true);
            $this->fail('Invalid school member data must be rejected.');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $this->assertSame(0, LibraryMember::count());
            $this->assertSame('failed', SyncLog::first()->status);
        }
    }

    public function test_full_sync_processes_all_cursor_pages(): void
    {
        $secondPage = $this->memberPage([
            'person_id' => '550e8400-e29b-41d4-a716-446655440001',
            'name' => 'Siti Aminah',
        ]);
        $firstPage = $this->memberPage();
        $firstPage['meta'] = [
            'next_cursor' => 'page-two',
            'has_more' => true,
        ];
        $sequence = Http::sequence()
            ->push($firstPage)
            ->push($secondPage);

        Http::fake([
            'school.example.test/api/v1/integrations/library/members*' => $sequence,
        ]);

        $log = app(MemberSyncService::class)->sync(true);

        $this->assertSame(2, LibraryMember::count());
        $this->assertSame(2, $log->total_received);
        $this->assertSame(2, $log->total_created);
        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'cursor=page-two'));
    }

    public function test_incremental_sync_uses_an_overlap_from_the_last_successful_sync(): void
    {
        $lastSyncedAt = now()->subHour();
        SyncState::create([
            'source_name' => 'school-information',
            'last_synced_at' => $lastSyncedAt,
            'status' => 'succeeded',
        ]);
        $page = $this->memberPage(['status' => 'inactive']);

        Http::fake([
            'school.example.test/api/v1/integrations/library/members*' => Http::response($page, 200),
        ]);

        $log = app(MemberSyncService::class)->sync();

        $this->assertSame('incremental', $log->sync_type);
        $this->assertDatabaseHas('library_members', [
            'school_person_id' => '550e8400-e29b-41d4-a716-446655440000',
            'source_status' => 'inactive',
        ]);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'updated_since='));
    }

    /**
     * @return array<string, mixed>
     */
    private function memberPage(array $memberOverrides = []): array
    {
        return [
            'data' => [
                array_merge([
                    'person_id' => '550e8400-e29b-41d4-a716-446655440000',
                    'member_type' => 'student',
                    'name' => 'Budi Santoso',
                    'identity_number' => '1234567890',
                    'status' => 'active',
                    'class' => [
                        'id' => 'd35c37aa-c121-4eaf-a4f1-123456789abc',
                        'name' => 'VI A',
                    ],
                    'updated_at' => '2026-11-14T10:30:00Z',
                ], $memberOverrides),
            ],
            'meta' => [
                'next_cursor' => null,
                'has_more' => false,
            ],
        ];
    }
}
