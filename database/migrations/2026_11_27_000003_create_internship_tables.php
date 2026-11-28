<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_divisions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category');
            $table->string('icon')->default('briefcase');
            $table->string('summary');
            $table->text('description');
            $table->string('duration')->nullable();
            $table->unsignedInteger('quota')->default(0);
            $table->boolean('is_accepting')->default(true);
            $table->text('closed_note')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('internship_division_activities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('internship_division_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('internship_division_requirements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('internship_division_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('internship_document_requirements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('internship_division_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('key');
            $table->string('label');
            $table->text('description')->nullable();
            $table->boolean('is_required')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['internship_division_id', 'key']);
        });

        Schema::create('internship_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('application_number')->unique();
            $table->foreignUuid('internship_division_id')->constrained()->restrictOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone_number', 30);
            $table->string('gender', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address');
            $table->string('institution');
            $table->string('education_level', 40);
            $table->string('major');
            $table->string('semester', 20)->nullable();
            $table->string('student_id_number', 40)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->text('motivation');
            $table->text('skills')->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['internship_division_id', 'status']);
            $table->index('email');
        });

        Schema::create('internship_application_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('internship_application_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');
            $table->string('original_filename');
            $table->string('file_path');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('file_size');
            $table->timestamps();
        });

        Schema::create('internship_participants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('internship_division_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('internship_application_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('display_name');
            $table->string('full_name')->nullable();
            $table->string('institution');
            $table->string('major')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('photo_path')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index(['internship_division_id', 'status']);
            $table->index(['status', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_participants');
        Schema::dropIfExists('internship_application_documents');
        Schema::dropIfExists('internship_applications');
        Schema::dropIfExists('internship_document_requirements');
        Schema::dropIfExists('internship_division_requirements');
        Schema::dropIfExists('internship_division_activities');
        Schema::dropIfExists('internship_divisions');
    }
};
