<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_stages', function (Blueprint $table) {
            if (!Schema::hasColumn('project_stages', 'assigned_engineer_id')) {
                $table->foreignId('assigned_engineer_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('project_stages', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('project_stages', 'start_date')) {
                $table->date('start_date')->nullable();
            }

            if (!Schema::hasColumn('project_stages', 'end_date')) {
                $table->date('end_date')->nullable();
            }

            $table->string('status')->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('project_stages', function (Blueprint $table) {
            if (Schema::hasColumn('project_stages', 'assigned_engineer_id')) {
                $table->dropForeign(['assigned_engineer_id']);
                $table->dropColumn('assigned_engineer_id');
            }

            foreach (['description', 'start_date', 'end_date'] as $column) {
                if (Schema::hasColumn('project_stages', $column)) {
                    $table->dropColumn($column);
                }
            }

            $table->enum('status', ['not_started', 'in_progress', 'done', 'delayed'])
                ->default('not_started')
                ->change();
        });
    }
};
