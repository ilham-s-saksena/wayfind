<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('internship_applications', function (Blueprint $table) {
            // Encrypted copy of the tracking token. The raw token never leaves the
            // server as plain text in the database, but encryption lets later
            // status emails reuse the exact same tracking URL the applicant saved.
            $table->text('tracking_token_encrypted')->nullable()->after('tracking_token_hash');
        });
    }

    public function down(): void
    {
        Schema::table('internship_applications', function (Blueprint $table) {
            $table->dropColumn('tracking_token_encrypted');
        });
    }
};
