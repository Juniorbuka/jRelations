<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('resource_relation_types')) {
            throw new RuntimeException('The resource_relation_types table is required to update relation type names.');
        }

        $hasUkrainianName = Schema::hasColumn('resource_relation_types', 'name_uk');
        if (!Schema::hasColumn('resource_relation_types', 'name')) {
            if (!$hasUkrainianName) {
                throw new RuntimeException('No existing relation type name column was found.');
            }

            Schema::table('resource_relation_types', function ($table): void {
                $table->string('name', 150)->nullable();
            });
        }

        if ($hasUkrainianName) {
            DB::table('resource_relation_types')
                ->where(function ($query): void {
                    $query->whereNull('name')->orWhere('name', '');
                })
                ->update(['name' => DB::raw('name_uk')]);
        }

        $legacyColumns = array_values(array_filter(
            ['name_uk', 'name_en'],
            static fn (string $column): bool => Schema::hasColumn('resource_relation_types', $column)
        ));

        if ($legacyColumns !== []) {
            Schema::table('resource_relation_types', function ($table) use ($legacyColumns): void {
                $table->dropColumn($legacyColumns);
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('resource_relation_types') || !Schema::hasColumn('resource_relation_types', 'name')) {
            return;
        }

        if (!Schema::hasColumn('resource_relation_types', 'name_uk')) {
            Schema::table('resource_relation_types', function ($table): void {
                $table->string('name_uk', 150)->nullable();
            });
        }

        if (!Schema::hasColumn('resource_relation_types', 'name_en')) {
            Schema::table('resource_relation_types', function ($table): void {
                $table->string('name_en', 150)->nullable();
            });
        }

        DB::table('resource_relation_types')
            ->where(function ($query): void {
                $query->whereNull('name_uk')->orWhere('name_uk', '');
            })
            ->update(['name_uk' => DB::raw('name')]);

        Schema::table('resource_relation_types', function ($table): void {
            $table->dropColumn('name');
        });
    }
};
