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
        if (! Schema::hasTable('series')) {
            return;
        }

        Schema::table('series', function (Blueprint $table) {
            if (! Schema::hasColumn('series', 'genre')) {
                $table->string('genre', 80)->default('Nao informado')->after('name');
            }

            if (! Schema::hasColumn('series', 'status')) {
                $table->string('status', 30)->default('Planejada')->after('genre');
            }

            if (! Schema::hasColumn('series', 'summary')) {
                $table->text('summary')->nullable()->after('status');
            }

            if (! Schema::hasColumn('series', 'finished_note')) {
                $table->text('finished_note')->nullable()->after('summary');
            }

            if (! Schema::hasColumn('series', 'card_color')) {
                $table->string('card_color', 7)->default('#1f2937')->after('finished_note');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('series')) {
            return;
        }

        Schema::table('series', function (Blueprint $table) {
            $columns = ['genre', 'status', 'summary', 'finished_note', 'card_color'];
            $existingColumns = array_values(array_filter(
                $columns,
                fn (string $column): bool => Schema::hasColumn('series', $column)
            ));

            if ($existingColumns !== []) {
                $table->dropColumn($existingColumns);
            }
        });
    }
};
