<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrows', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('borrows', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });

        Schema::table('borrows', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::table('borrows')->whereNull('user_id')->exists()) {
            throw new RuntimeException('Cannot restore required borrow user IDs after accounts have been detached.');
        }

        Schema::table('borrows', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('borrows', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
