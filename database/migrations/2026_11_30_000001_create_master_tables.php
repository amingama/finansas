<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Permissions
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->string('group')->default('general');
            $table->timestamps();
        });

        // 3. Role Permissions Pivot
        Schema::create('role_permission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->unique(['role_id', 'permission_id']);
        });

        // 4. Fiscal Years
        Schema::create('fiscal_years', function (Blueprint $table) {
            $table->id();
            $table->year('year')->unique();
            $table->string('title');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'closed', 'planned'])->default('active');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });

        // 5. Directions (DIRESAUN)
        Schema::create('directions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 6. Divisions (DIVIZAUN)
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('direction_id')->constrained('directions')->cascadeOnDelete();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 7. Programs (PGORRAMA)
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 8. Sub Programs (SUB PROGRAMA)
        Schema::create('sub_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 9. Activities (ATIVIDADE)
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_program_id')->constrained('sub_programs')->cascadeOnDelete();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->text('full_name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 10. Funding Sources (FONTES)
        Schema::create('funding_sources', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 11. Budget Categories (CATEGORIA)
        Schema::create('budget_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 12. Budget Rubrics (RUBRICA)
        Schema::create('budget_rubrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_category_id')->constrained('budget_categories')->cascadeOnDelete();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 13. Budget Sub Rubrics (SUB_RUBRICA)
        Schema::create('budget_sub_rubrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_rubric_id')->constrained('budget_rubrics')->cascadeOnDelete();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // 14. Implementation Locations (Lokalizasaun)
        Schema::create('implementation_locations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->index();
            $table->string('name');
            $table->string('full_name')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('implementation_locations');
        Schema::dropIfExists('budget_sub_rubrics');
        Schema::dropIfExists('budget_rubrics');
        Schema::dropIfExists('budget_categories');
        Schema::dropIfExists('funding_sources');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('sub_programs');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('directions');
        Schema::dropIfExists('fiscal_years');
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
