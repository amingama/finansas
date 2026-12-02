<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 15. Update users table with role and organizational link
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->foreignId('role_id')->nullable()->after('password')->constrained('roles')->nullOnDelete();
            $table->foreignId('direction_id')->nullable()->after('role_id')->constrained('directions')->nullOnDelete();
            $table->foreignId('division_id')->nullable()->after('direction_id')->constrained('divisions')->nullOnDelete();
            $table->string('phone')->nullable()->after('division_id');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active')->after('phone');
        });

        // 16. Budgets (Core table for INPUT_DATA)
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('excel_no')->nullable()->index(); // Kolom A: NO
            $table->foreignId('fiscal_year_id')->constrained('fiscal_years')->cascadeOnDelete();
            $table->foreignId('direction_id')->constrained('directions')->cascadeOnDelete();
            $table->foreignId('division_id')->constrained('divisions')->cascadeOnDelete();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('sub_program_id')->nullable()->constrained('sub_programs')->nullOnDelete();
            $table->foreignId('activity_id')->nullable()->constrained('activities')->nullOnDelete();
            $table->foreignId('funding_source_id')->nullable()->constrained('funding_sources')->nullOnDelete();
            $table->foreignId('budget_category_id')->nullable()->constrained('budget_categories')->nullOnDelete();
            $table->foreignId('budget_rubric_id')->nullable()->constrained('budget_rubrics')->nullOnDelete();
            $table->foreignId('budget_sub_rubric_id')->nullable()->constrained('budget_sub_rubrics')->nullOnDelete();
            $table->foreignId('implementation_location_id')->nullable()->constrained('implementation_locations')->nullOnDelete();

            // Financial Values (Kolom L to T)
            $table->decimal('original_allocation', 15, 2)->default(0.00); // L
            $table->decimal('virement', 15, 2)->default(0.00);            // M
            $table->decimal('rectification', 15, 2)->default(0.00);       // N
            $table->decimal('final_allocation', 15, 2)->default(0.00);    // O = L + M + N
            $table->decimal('obligation', 15, 2)->default(0.00);          // P
            $table->decimal('commitment', 15, 2)->default(0.00);          // Q
            $table->decimal('paid_expenditure', 15, 2)->default(0.00);    // R: GASTA
            $table->decimal('actual_expenditure', 15, 2)->default(0.00);  // S: GASTU ACTUAL
            $table->decimal('remaining_budget', 15, 2)->default(0.00);    // T: OSAN RESTU

            // Progress & Evaluation (Kolom U to Y)
            $table->string('quarterly_achievement', 100)->nullable();    // U
            $table->decimal('execution_rate', 8, 4)->default(0.0000);     // V: PROSESU EZEKUSAUN (0.0000 - 1.0000+)
            $table->string('performance_status', 50)->default('Vermelho');// W: KLASIFIKASAUN DESENPENHO
            $table->text('execution_notes')->nullable();                  // X: NOTA OBSERVASAUN EZEKUSAUN
            $table->text('action_plan')->nullable();                      // Y: PLANO ASAUN BA OIN

            // Workflow status & dates (Kolom Z to AB)
            $table->string('status', 50)->default('APROVADO')->index();   // Z: APROVADO, PENDING, DRAFT, LOCKED, REVERSED
            $table->date('registration_date')->nullable();                // AA: DATA REGISTU
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            // Composite indexes for fast query performance
            $table->index(['fiscal_year_id', 'direction_id']);
            $table->index(['fiscal_year_id', 'status']);
        });

        // 17. Budget Adjustments (Virement & Rativikativu)
        Schema::create('budget_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained('budgets')->cascadeOnDelete();
            $table->foreignId('target_budget_id')->nullable()->constrained('budgets')->nullOnDelete(); // for transfers
            $table->enum('type', ['VIREMENT', 'RATIVIKATIVU'])->default('VIREMENT');
            $table->decimal('amount', 15, 2);
            $table->string('approval_reference');
            $table->date('adjustment_date');
            $table->text('reason');
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->foreignId('requested_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        // 18. Commitments (Komprimisu / CPV)
        Schema::create('commitments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained('budgets')->cascadeOnDelete();
            $table->string('commitment_number')->unique();
            $table->string('cpv_reference')->nullable();
            $table->decimal('amount', 15, 2);
            $table->date('commitment_date');
            $table->string('vendor_name')->nullable();
            $table->text('description');
            $table->enum('status', ['DRAFT', 'SUBMITTED', 'VERIFIED', 'APPROVED', 'CANCELLED'])->default('APPROVED');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        // 19. Obligations (Obligasaun / Contracts)
        Schema::create('obligations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained('budgets')->cascadeOnDelete();
            $table->foreignId('commitment_id')->nullable()->constrained('commitments')->nullOnDelete();
            $table->string('obligation_number')->unique();
            $table->string('contract_reference')->nullable();
            $table->decimal('amount', 15, 2);
            $table->date('obligation_date');
            $table->text('description');
            $table->enum('status', ['DRAFT', 'SUBMITTED', 'VERIFIED', 'APPROVED', 'CANCELLED'])->default('APPROVED');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        // 20. Expenditures (Gasta / Pagamentu)
        Schema::create('expenditures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained('budgets')->cascadeOnDelete();
            $table->foreignId('obligation_id')->nullable()->constrained('obligations')->nullOnDelete();
            $table->foreignId('commitment_id')->nullable()->constrained('commitments')->nullOnDelete();
            $table->string('voucher_number')->unique();
            $table->enum('payment_type', ['NORMAL', 'DIRECT', 'DEDUCTION'])->default('NORMAL');
            $table->decimal('amount', 15, 2);
            $table->date('payment_date');
            $table->string('recipient_name')->nullable();
            $table->text('description');
            $table->string('payment_method')->default('BANK_TRANSFER');
            $table->enum('status', ['DRAFT', 'VERIFIED', 'PAID', 'REVERSED'])->default('PAID');
            $table->text('reversal_reason')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        // 21. Expenditure Documents (Bukti / Anexu)
        Schema::create('expenditure_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expenditure_id')->constrained('expenditures')->cascadeOnDelete();
            $table->string('document_type'); // INVOICE, RECEIPT, CONTRACT, APPROVAL_LETTER
            $table->string('document_number')->nullable();
            $table->string('file_name');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();
        });

        // 22. Transaction Logs (Finansiál)
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained('budgets')->cascadeOnDelete();
            $table->string('transaction_type'); // ALLOCATION, VIREMENT, RECTIFICATION, COMMITMENT, OBLIGATION, EXPENDITURE, REVERSAL
            $table->string('reference_type')->nullable(); // Class name
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->decimal('amount_before', 15, 2)->default(0.00);
            $table->decimal('amount_change', 15, 2)->default(0.00);
            $table->decimal('amount_after', 15, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 23. Audit Logs (Kada mudansa dadus)
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('table_name');
            $table->unsignedBigInteger('record_id');
            $table->string('action'); // CREATE, UPDATE, DELETE, REVERSE, APPROVE
            $table->string('column_name')->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->text('reason')->nullable();
            $table->string('supporting_document')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            $table->index(['table_name', 'record_id']);
            $table->index('action');
        });

        // 24. Approvals
        Schema::create('approvals', function (Blueprint $table) {
            $table->id();
            $table->string('approvable_type');
            $table->unsignedBigInteger('approvable_id');
            $table->foreignId('user_id')->constrained('users');
            $table->string('role_name');
            $table->integer('level')->default(1);
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('APPROVED');
            $table->text('comments')->nullable();
            $table->timestamps();

            $table->index(['approvable_type', 'approvable_id']);
        });

        // 25. Quarterly Reports
        Schema::create('quarterly_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fiscal_year_id')->constrained('fiscal_years')->cascadeOnDelete();
            $table->enum('quarter', ['Q1', 'Q2', 'Q3', 'Q4']);
            $table->decimal('total_allocation', 15, 2)->default(0.00);
            $table->decimal('total_commitment', 15, 2)->default(0.00);
            $table->decimal('total_obligation', 15, 2)->default(0.00);
            $table->decimal('total_expenditure', 15, 2)->default(0.00);
            $table->decimal('execution_rate', 8, 4)->default(0.0000);
            $table->text('achievements_summary')->nullable();
            $table->text('challenges_summary')->nullable();
            $table->text('recommendations')->nullable();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            $table->unique(['fiscal_year_id', 'quarter']);
        });

        // 26. System Settings
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->string('type')->default('string'); // string, integer, boolean, json
            $table->string('label');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('quarterly_reports');
        Schema::dropIfExists('approvals');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('transaction_logs');
        Schema::dropIfExists('expenditure_documents');
        Schema::dropIfExists('expenditures');
        Schema::dropIfExists('obligations');
        Schema::dropIfExists('commitments');
        Schema::dropIfExists('budget_adjustments');
        Schema::dropIfExists('budgets');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['division_id']);
            $table->dropForeign(['direction_id']);
            $table->dropForeign(['role_id']);
            $table->dropColumn(['username', 'role_id', 'direction_id', 'division_id', 'phone', 'status']);
        });
    }
};
