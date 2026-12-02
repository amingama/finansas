<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create budget_statuses table
        if (!Schema::hasTable('budget_statuses')) {
            Schema::create('budget_statuses', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique()->index();
                $table->string('name');
                $table->string('label')->nullable();
                $table->string('badge_color', 30)->default('secondary');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamps();
            });

            // Pre-seed standard statuses
            DB::table('budget_statuses')->insert([
                ['code' => 'APROVADO', 'name' => 'Aprovado', 'label' => 'Aprovado', 'badge_color' => 'success', 'description' => 'Liña orsamentu aprova ona no prontu ba ezekusaun.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
                ['code' => 'PENDING', 'name' => 'Pendente', 'label' => 'Pendente', 'badge_color' => 'warning', 'description' => 'Hein revizaun ka autorizasaun husi diretór/pejabadu.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
                ['code' => 'DRAFT', 'name' => 'Esboso', 'label' => 'Esboso', 'badge_color' => 'secondary', 'description' => 'Dadus sei iha faze preparasaun / formulasaun.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
                ['code' => 'LOCKED', 'name' => 'Xave (Locked)', 'label' => 'Xave', 'badge_color' => 'dark', 'description' => 'Orsamentu xave tiha ona, la bele halo alterasaun sem autorizasaun.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
                ['code' => 'REVERSED', 'name' => 'Anulado / Revertido', 'label' => 'Anulado', 'badge_color' => 'danger', 'description' => 'Orsamentu reverte ka anula ho justifikasaun legál.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 2. Add division_id to programs table if not exists
        if (Schema::hasTable('programs') && !Schema::hasColumn('programs', 'division_id')) {
            Schema::table('programs', function (Blueprint $table) {
                $table->foreignId('division_id')->nullable()->after('id')->constrained('divisions')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('programs') && Schema::hasColumn('programs', 'division_id')) {
            Schema::table('programs', function (Blueprint $table) {
                $table->dropForeign(['division_id']);
                $table->dropColumn('division_id');
            });
        }

        Schema::dropIfExists('budget_statuses');
    }
};
