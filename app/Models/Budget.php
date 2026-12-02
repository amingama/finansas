<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Budget extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'excel_no',
        'fiscal_year_id',
        'direction_id',
        'division_id',
        'program_id',
        'sub_program_id',
        'activity_id',
        'funding_source_id',
        'budget_category_id',
        'budget_rubric_id',
        'budget_sub_rubric_id',
        'implementation_location_id',
        'original_allocation',
        'virement',
        'rectification',
        'final_allocation',
        'obligation',
        'commitment',
        'paid_expenditure',
        'actual_expenditure',
        'remaining_budget',
        'quarterly_achievement',
        'execution_rate',
        'performance_status',
        'execution_notes',
        'action_plan',
        'status',
        'registration_date',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'original_allocation' => 'decimal:2',
        'virement' => 'decimal:2',
        'rectification' => 'decimal:2',
        'final_allocation' => 'decimal:2',
        'obligation' => 'decimal:2',
        'commitment' => 'decimal:2',
        'paid_expenditure' => 'decimal:2',
        'actual_expenditure' => 'decimal:2',
        'remaining_budget' => 'decimal:2',
        'execution_rate' => 'decimal:4',
        'registration_date' => 'date',
    ];

    /**
     * Calculate financial totals and performance color automatically
     */
    public function recalculate(): void
    {
        // O = L + M + N
        $this->final_allocation = (float)$this->original_allocation + (float)$this->virement + (float)$this->rectification;

        // S = Q + R + P (or whichever expenditure is tracked)
        $this->actual_expenditure = (float)$this->commitment + (float)$this->paid_expenditure + (float)$this->obligation;

        // T = O - S
        $this->remaining_budget = (float)$this->final_allocation - (float)$this->actual_expenditure;

        // V = S / O
        if ((float)$this->final_allocation > 0) {
            $this->execution_rate = (float)$this->actual_expenditure / (float)$this->final_allocation;
        } else {
            $this->execution_rate = 0.0000;
        }

        // W: Performance Classification Colors
        $rate = (float)$this->execution_rate;
        if ($rate > 1.0000) {
            $this->performance_status = 'Roxo'; // > 100% (Alert)
        } elseif ($rate > 0.7500) {
            $this->performance_status = 'Castanho'; // > 75% - 100%
        } elseif ($rate > 0.5000) {
            $this->performance_status = 'Verde'; // > 50% - 75%
        } elseif ($rate > 0.1500) {
            $this->performance_status = 'Amarelo'; // > 15% - 50%
        } else {
            $this->performance_status = 'Vermelho'; // 0% - 15%
        }
    }

    public function getPerformanceBadgeAttribute(): array
    {
        $rate = (float)$this->execution_rate;
        if ($rate > 1.0000) {
            return ['color' => '#6f42c1', 'bg' => '#f3e8ff', 'name' => 'Excede (>100%)', 'class' => 'bg-purple'];
        } elseif ($rate > 0.7500) {
            return ['color' => '#795548', 'bg' => '#efebe9', 'name' => 'Castanho (75-100%)', 'class' => 'bg-brown'];
        } elseif ($rate > 0.5000) {
            return ['color' => '#198754', 'bg' => '#d1e7dd', 'name' => 'Verde (50-75%)', 'class' => 'bg-success'];
        } elseif ($rate > 0.1500) {
            return ['color' => '#ffc107', 'bg' => '#fff3cd', 'name' => 'Amarelo (15-50%)', 'class' => 'bg-warning text-dark'];
        } else {
            return ['color' => '#dc3545', 'bg' => '#f8d7da', 'name' => 'Vermelho (0-15%)', 'class' => 'bg-danger'];
        }
    }

    public function fiscalYear()
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function subProgram()
    {
        return $this->belongsTo(SubProgram::class);
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function fundingSource()
    {
        return $this->belongsTo(FundingSource::class);
    }

    public function budgetCategory()
    {
        return $this->belongsTo(BudgetCategory::class);
    }

    public function budgetRubric()
    {
        return $this->belongsTo(BudgetRubric::class);
    }

    public function budgetSubRubric()
    {
        return $this->belongsTo(BudgetSubRubric::class);
    }

    public function implementationLocation()
    {
        return $this->belongsTo(ImplementationLocation::class);
    }

    public function commitments()
    {
        return $this->hasMany(Commitment::class);
    }

    public function obligations()
    {
        return $this->hasMany(Obligation::class);
    }

    public function expenditures()
    {
        return $this->hasMany(Expenditure::class);
    }

    public function adjustments()
    {
        return $this->hasMany(BudgetAdjustment::class);
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Synchronize Commitment, Obligation, and Expenditure sub-records
     * whenever budget financial columns are created, updated, or imported via Input Data.
     */
    public function syncFinancialSubRecords(?int $userId = null, ?string $reason = null, ?string $activityDate = null): void
    {
        $uid = $userId ?? $this->updated_by ?? $this->created_by ?? User::value('id') ?? 1;
        $date = $activityDate
            ?? ($this->updated_at ? $this->updated_at->setTimezone('Asia/Dili')->toDateString() : null)
            ?? ($this->registration_date ? $this->registration_date->toDateString() : now('Asia/Dili')->toDateString());
        $year = date('Y', strtotime($date));
        $divisionName = $this->division ? $this->division->name : ($this->direction ? $this->direction->name : 'Ministério do Interior');

        // 1. Sync Komprimisu (Commitments)
        $existingCSum = round((float) $this->commitments()->where('status', '!=', 'CANCELLED')->sum('amount'), 2);
        $targetC = round((float) $this->commitment, 2);
        $diffC = round($targetC - $existingCSum, 2);

        if (abs($diffC) >= 0.01) {
            if ($targetC == 0.00 && $existingCSum > 0) {
                $this->commitments()->where('status', '!=', 'CANCELLED')->update(['status' => 'CANCELLED']);
                TransactionLog::create([
                    'budget_id' => $this->id,
                    'transaction_type' => 'COMMITMENT',
                    'reference_type' => self::class,
                    'reference_id' => $this->id,
                    'amount_before' => $existingCSum,
                    'amount_change' => $diffC,
                    'amount_after' => 0.00,
                    'notes' => 'Kanselamentu Komprimisu' . ($reason ? ': ' . $reason : " (NO {$this->excel_no})"),
                    'user_id' => $uid,
                ]);
            } else {
                $seq = $this->commitments()->count() + 1;
                do {
                    $cNum = 'CPV-' . $year . '-B' . $this->id . '-' . str_pad($seq++, 2, '0', STR_PAD_LEFT);
                } while (Commitment::where('commitment_number', $cNum)->exists());

                $commitment = Commitment::create([
                    'budget_id' => $this->id,
                    'commitment_number' => $cNum,
                    'cpv_reference' => 'CPV/' . $year . '/' . str_pad($this->excel_no ?? $this->id, 4, '0', STR_PAD_LEFT),
                    'amount' => $diffC,
                    'commitment_date' => $date,
                    'vendor_name' => $divisionName,
                    'description' => $reason ?: ($diffC < 0 ? "Ajuste / Redusaun Komprimisu (NO {$this->excel_no})" : "Komprimisu husi Input Data (NO {$this->excel_no})"),
                    'status' => 'APPROVED',
                    'created_by' => $uid,
                    'approved_by' => $uid,
                ]);

                TransactionLog::create([
                    'budget_id' => $this->id,
                    'transaction_type' => 'COMMITMENT',
                    'reference_type' => Commitment::class,
                    'reference_id' => $commitment->id,
                    'amount_before' => $existingCSum,
                    'amount_change' => $diffC,
                    'amount_after' => $targetC,
                    'notes' => ($diffC < 0 ? "Ajuste Komprimisu {$cNum}: " : "Komprimisu {$cNum}: ") . ($reason ?: 'Input Data'),
                    'user_id' => $uid,
                ]);
            }
        }

        // 2. Sync Obligasaun (Obligations)
        $existingOSum = round((float) $this->obligations()->where('status', '!=', 'CANCELLED')->sum('amount'), 2);
        $targetO = round((float) $this->obligation, 2);
        $diffO = round($targetO - $existingOSum, 2);

        if (abs($diffO) >= 0.01) {
            if ($targetO == 0.00 && $existingOSum > 0) {
                $this->obligations()->where('status', '!=', 'CANCELLED')->update(['status' => 'CANCELLED']);
                TransactionLog::create([
                    'budget_id' => $this->id,
                    'transaction_type' => 'OBLIGATION',
                    'reference_type' => self::class,
                    'reference_id' => $this->id,
                    'amount_before' => $existingOSum,
                    'amount_change' => $diffO,
                    'amount_after' => 0.00,
                    'notes' => 'Kanselamentu Obligasaun' . ($reason ? ': ' . $reason : " (NO {$this->excel_no})"),
                    'user_id' => $uid,
                ]);
            } else {
                $latestCommitmentId = $this->commitments()->where('status', '!=', 'CANCELLED')->latest('id')->value('id');
                $seq = $this->obligations()->count() + 1;
                do {
                    $oNum = 'OBL-' . $year . '-B' . $this->id . '-' . str_pad($seq++, 2, '0', STR_PAD_LEFT);
                } while (Obligation::where('obligation_number', $oNum)->exists());

                $obligation = Obligation::create([
                    'budget_id' => $this->id,
                    'commitment_id' => $latestCommitmentId,
                    'obligation_number' => $oNum,
                    'contract_reference' => 'CT/' . $year . '/' . str_pad($this->excel_no ?? $this->id, 4, '0', STR_PAD_LEFT),
                    'amount' => $diffO,
                    'obligation_date' => $date,
                    'description' => $reason ?: ($diffO < 0 ? "Ajuste / Redusaun Obligasaun (NO {$this->excel_no})" : "Obligasaun husi Input Data (NO {$this->excel_no})"),
                    'status' => 'APPROVED',
                    'created_by' => $uid,
                    'approved_by' => $uid,
                ]);

                TransactionLog::create([
                    'budget_id' => $this->id,
                    'transaction_type' => 'OBLIGATION',
                    'reference_type' => Obligation::class,
                    'reference_id' => $obligation->id,
                    'amount_before' => $existingOSum,
                    'amount_change' => $diffO,
                    'amount_after' => $targetO,
                    'notes' => ($diffO < 0 ? "Ajuste Obligasaun {$oNum}: " : "Obligasaun {$oNum}: ") . ($reason ?: 'Input Data'),
                    'user_id' => $uid,
                ]);
            }
        }

        // 3. Sync Gasta / Pagamentu (Expenditures)
        $existingESum = round((float) $this->expenditures()->where('status', 'PAID')->sum('amount'), 2);
        $targetE = round((float) $this->paid_expenditure, 2);
        $diffE = round($targetE - $existingESum, 2);

        if (abs($diffE) >= 0.01) {
            $latestObligationId = $this->obligations()->where('status', '!=', 'CANCELLED')->latest('id')->value('id');
            $latestCommitmentId = $this->commitments()->where('status', '!=', 'CANCELLED')->latest('id')->value('id');

            $seq = $this->expenditures()->count() + 1;
            do {
                $eNum = 'VCH-' . $year . '-B' . $this->id . '-' . str_pad($seq++, 2, '0', STR_PAD_LEFT);
            } while (Expenditure::where('voucher_number', $eNum)->exists());

            $expenditure = Expenditure::create([
                'budget_id' => $this->id,
                'obligation_id' => $latestObligationId,
                'commitment_id' => $latestCommitmentId,
                'voucher_number' => $eNum,
                'payment_type' => $diffE < 0 ? 'DEDUCTION' : 'DIRECT',
                'amount' => $diffE,
                'payment_date' => $date,
                'recipient_name' => $divisionName,
                'description' => $reason ?: ($diffE < 0 ? "Ajuste / Dedusaun Pagamentu (NO {$this->excel_no})" : "Gasta / Pagamentu husi Input Data (NO {$this->excel_no})"),
                'payment_method' => 'BANK_TRANSFER',
                'status' => 'PAID',
                'created_by' => $uid,
                'approved_by' => $uid,
            ]);

            TransactionLog::create([
                'budget_id' => $this->id,
                'transaction_type' => 'EXPENDITURE',
                'reference_type' => Expenditure::class,
                'reference_id' => $expenditure->id,
                'amount_before' => $existingESum,
                'amount_change' => $diffE,
                'amount_after' => $targetE,
                'notes' => ($diffE < 0 ? "Ajuste Gasta {$eNum}: " : "Gasta / Pagamentu {$eNum}: ") . ($reason ?: 'Input Data'),
                'user_id' => $uid,
            ]);
        }
    }
}
