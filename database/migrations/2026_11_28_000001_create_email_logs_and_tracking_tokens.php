<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('internship_applications', function (Blueprint $table) {
            // SHA-256 hash of the tracking token. The raw token is only ever sent
            // to the applicant, never stored, so a database leak cannot reveal it.
            $table->string('tracking_token_hash', 64)->nullable()->unique()->after('application_number');
            $table->timestamp('status_updated_at')->nullable()->after('status');
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('recipient_email');
            $table->string('recipient_name')->nullable();
            $table->string('email_type', 100)->index();
            $table->string('subject');
            $table->string('related_type', 100)->nullable();
            $table->string('related_id', 36)->nullable();
            $table->string('status', 20)->default('queued')->index();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['related_type', 'related_id']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');

        Schema::table('internship_applications', function (Blueprint $table) {
            $table->dropColumn(['tracking_token_hash', 'status_updated_at']);
        });
    }
};
