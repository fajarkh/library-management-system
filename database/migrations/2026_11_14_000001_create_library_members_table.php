<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_members', function (Blueprint $table) {
            $table->id();
            $table->uuid('school_person_id')->nullable();
            $table->string('source_system', 50)->nullable();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('member_code', 50)->unique();
            $table->string('member_type', 30)->default('local');
            $table->string('name', 150);
            $table->string('identity_number', 50)->nullable();
            $table->uuid('school_class_id')->nullable();
            $table->string('class_name', 100)->nullable();
            $table->string('source_status', 30)->nullable();
            $table->string('membership_status', 30)->default('active');
            $table->timestamp('source_updated_at')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['source_system', 'school_person_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_members');
    }
};
