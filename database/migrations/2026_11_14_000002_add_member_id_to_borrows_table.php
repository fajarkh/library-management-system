<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('borrows', 'member_id')) {
            Schema::table('borrows', function (Blueprint $table) {
                $table->foreignId('member_id')->nullable()->after('user_id')
                    ->constrained('library_members')
                    ->restrictOnDelete();
            });
        }

        DB::table('borrows')
            ->select(['id', 'user_id'])
            ->whereNotNull('user_id')
            ->whereNull('member_id')
            ->orderBy('id')
            ->chunkById(500, function ($borrows): void {
                $members = DB::table('users')
                    ->whereIn('id', $borrows->pluck('user_id')->unique())
                    ->get(['id', 'name'])
                    ->keyBy('id');

                foreach ($borrows as $borrow) {
                    $user = $members->get($borrow->user_id);

                    if ($user === null) {
                        continue;
                    }

                    DB::table('library_members')->insertOrIgnore([
                        'user_id' => $user->id,
                        'member_code' => 'LEGACY-'.$user->id,
                        'member_type' => 'local',
                        'name' => mb_substr($user->name, 0, 150),
                        'membership_status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $memberId = DB::table('library_members')
                        ->where('user_id', $user->id)
                        ->value('id');

                    if ($memberId !== null) {
                        DB::table('borrows')
                            ->where('id', $borrow->id)
                            ->update(['member_id' => $memberId]);
                    }
                }
            });
    }

    public function down(): void
    {
        if (Schema::hasColumn('borrows', 'member_id')) {
            Schema::table('borrows', function (Blueprint $table) {
                $table->dropConstrainedForeignId('member_id');
            });
        }
    }
};
