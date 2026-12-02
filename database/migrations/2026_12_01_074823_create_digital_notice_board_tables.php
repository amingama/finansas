<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Notice Categories
        Schema::create('notice_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->default('bi-info-circle');
            $table->string('color')->default('primary');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Notices
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->nullable();
            $table->foreignId('category_id')->constrained('notice_categories')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('direction_id')->nullable()->constrained('directions')->nullOnDelete();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->string('author_name');
            $table->string('author_department')->nullable();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->enum('importance', ['normal', 'important', 'urgent', 'critical'])->default('normal');
            $table->enum('status', ['draft', 'published', 'archived'])->default('published');
            $table->timestamp('published_at')->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'importance']);
        });

        // 3. Notice Attachments
        Schema::create('notice_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notice_id')->constrained('notices')->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_extension', 20)->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->timestamps();
        });

        // 4. Notice Reads
        Schema::create('notice_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notice_id')->constrained('notices')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('read_at');

            $table->unique(['notice_id', 'user_id']);
        });

        // Seed 8 Standard Notice Categories
        DB::table('notice_categories')->insert([
            [
                'name' => 'ANÚNSIU OFISIÁL',
                'slug' => 'anunsiu-ofisial',
                'icon' => 'bi-megaphone-fill',
                'color' => 'primary',
                'description' => 'Anúnsiu ofisiál husi instituisaun Ministério do Interior',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'KOMUNIKADU',
                'slug' => 'komunikadu',
                'icon' => 'bi-newspaper',
                'color' => 'dark',
                'description' => 'Komunikadu importante ba públiku no funsionáriu',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'AVIZU',
                'slug' => 'avizu',
                'icon' => 'bi-exclamation-diamond-fill',
                'color' => 'warning',
                'description' => 'Avizu no notifikasaun ba funsionáriu sira',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'REUNIAUN',
                'slug' => 'reuniaun',
                'icon' => 'bi-people-fill',
                'color' => 'info',
                'description' => 'Informasaun no konvokasaun ba reuniaun instituisionál',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ATIVIDADE',
                'slug' => 'atividade',
                'icon' => 'bi-calendar2-event-fill',
                'color' => 'success',
                'description' => 'Programa no atividade instituisaun nian',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FORMASAUN',
                'slug' => 'formasaun',
                'icon' => 'bi-mortarboard-fill',
                'color' => 'secondary',
                'description' => 'Informasaun kona-ba kapasitasaun no formasaun profisionál',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'FERIADU',
                'slug' => 'feriadu',
                'icon' => 'bi-calendar-check-fill',
                'color' => 'danger',
                'description' => 'Informasaun kona-ba feriadu nasionál no loron deskansu ofisiál',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'INFORMASAUN JERAL',
                'slug' => 'informasaun-jeral',
                'icon' => 'bi-info-circle-fill',
                'color' => 'primary',
                'description' => 'Informasaun seluk ne\'ebé relevante',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notice_reads');
        Schema::dropIfExists('notice_attachments');
        Schema::dropIfExists('notices');
        Schema::dropIfExists('notice_categories');
    }
};
