<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Notices can carry one downloadable file (routine, syllabus, circular). Stored on the private disk, served by a route. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms_notices', function (Blueprint $table) {
            $table->string('attachment_path', 255)->nullable()->after('body');
            $table->string('attachment_name', 255)->nullable()->after('attachment_path');
            $table->string('attachment_mime', 120)->nullable()->after('attachment_name');
            $table->unsignedBigInteger('attachment_size')->nullable()->after('attachment_mime');
        });
    }

    public function down(): void
    {
        Schema::table('cms_notices', function (Blueprint $table) {
            $table->dropColumn(['attachment_path', 'attachment_name', 'attachment_mime', 'attachment_size']);
        });
    }
};
