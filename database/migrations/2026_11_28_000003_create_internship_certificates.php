<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_certificates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('internship_participant_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('certificate_number')->unique();
            $table->date('issued_date');

            // Placement snapshot: a certificate is a historical record and must not
            // change if the participant record is edited later.
            $table->string('recipient_name');
            $table->string('institution');
            $table->string('division_name');
            $table->date('start_date');
            $table->date('end_date');

            $table->decimal('final_score', 5, 2);
            $table->string('predicate', 30);
            $table->text('achievements')->nullable();
            $table->text('remarks')->nullable();
            $table->string('evaluator_name');
            $table->foreignUuid('issued_by')->nullable()->constrained('users')->nullOnDelete();

            // Repeatable delivery tracking; email_logs holds the detailed history.
            $table->timestamp('last_sent_at')->nullable();
            $table->unsignedInteger('send_count')->default(0);

            $table->timestamps();
        });

        Schema::create('internship_certificate_scores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('internship_certificate_id')->constrained()->cascadeOnDelete();
            $table->string('criteria');
            $table->unsignedTinyInteger('score');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['internship_certificate_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_certificate_scores');
        Schema::dropIfExists('internship_certificates');
    }
};
