<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('series')) {
            return;
        }

        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->string('media_type', 20)->default('serie');
            $table->string('name', 128);
            $table->string('genre', 80);
            $table->string('status', 30);
            $table->text('summary')->nullable();
            $table->text('finished_note')->nullable();
            $table->string('card_color', 7)->default('#1f2937');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('series');
    }
};
