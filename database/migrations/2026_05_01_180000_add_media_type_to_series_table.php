<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('series') || Schema::hasColumn('series', 'media_type')) {
            return;
        }

        Schema::table('series', function (Blueprint $table) {
            $table->string('media_type', 20)->default('serie')->after('id');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('series') || ! Schema::hasColumn('series', 'media_type')) {
            return;
        }

        Schema::table('series', function (Blueprint $table) {
            $table->dropColumn('media_type');
        });
    }
};
