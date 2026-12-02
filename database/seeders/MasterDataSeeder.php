<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\FiscalYear;
use App\Models\Direction;
use App\Models\Division;
use App\Models\Program;
use App\Models\SubProgram;
use App\Models\Activity;
use App\Models\FundingSource;
use App\Models\BudgetCategory;
use App\Models\BudgetRubric;
use App\Models\BudgetSubRubric;
use App\Models\ImplementationLocation;
use App\Models\SystemSetting;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = base_path('orcamentos.xlsx');
        if (!file_exists($filePath)) {
            $this->command->error("File orcamentos.xlsx la hetan iha {$filePath}");
            return;
        }

        // 1. Fiscal Years
        $fy2026 = FiscalYear::firstOrCreate(
            ['year' => 2026],
            [
                'title' => 'Ano Fiscal 2026',
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
                'status' => 'active',
                'is_current' => true,
            ]
        );
        FiscalYear::firstOrCreate(
            ['year' => 2027],
            [
                'title' => 'Ano Fiscal 2027',
                'start_date' => '2027-01-01',
                'end_date' => '2027-12-31',
                'status' => 'planned',
                'is_current' => false,
            ]
        );

        // 2. System Settings
        $settings = [
            ['key' => 'institution_name', 'value' => 'MINISTÉRIO DO INTERIOR', 'group' => 'general', 'label' => 'Naran Instituisaun'],
            ['key' => 'department_name', 'value' => 'DIREÇÃO-GERAL DAS FINANÇAS E ORÇAMENTO', 'group' => 'general', 'label' => 'Unidade Servisu'],
            ['key' => 'app_title', 'value' => 'SISTEMA GESTAUN FINANSAS NO ORSAMENTU (SIGEFO)', 'group' => 'general', 'label' => 'Títulu Sistema'],
            ['key' => 'currency_symbol', 'value' => '$', 'group' => 'finance', 'label' => 'Símbolu Moeda'],
            ['key' => 'currency_code', 'value' => 'USD', 'group' => 'finance', 'label' => 'Kódigu Moeda'],
            ['key' => 'active_fiscal_year', 'value' => '2026', 'group' => 'finance', 'label' => 'Tinan Fiskál Ativu'],
        ];
        foreach ($settings as $s) {
            SystemSetting::firstOrCreate(['key' => $s['key']], $s);
        }

        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);

        // Helper to extract code and name from "code: name" or "code; name"
        $splitCodeName = function($str) {
            $str = trim((string)$str);
            if (strpos($str, ':') !== false) {
                $parts = explode(':', $str, 2);
                return [trim($parts[0]), trim($parts[1]), $str];
            }
            if (strpos($str, ';') !== false) {
                $parts = explode(';', $str, 2);
                return [trim($parts[0]), trim($parts[1]), $str];
            }
            return [$str, $str, $str];
        };

        // 3. Import DIRESAUN
        if ($spreadsheet->sheetNameExists('DIRESAUN')) {
            $sheet = $spreadsheet->getSheetByName('DIRESAUN');
            foreach ($sheet->toArray() as $row) {
                $val = trim((string)($row[0] ?? ''));
                if (!$val || $val === 'DIRESAUN' || $val === 'Column1') continue;
                [$code, $name, $fullName] = $splitCodeName($val);
                Direction::firstOrCreate(['code' => $code], ['name' => $name, 'full_name' => $fullName]);
            }
        }

        // 4. Import DIVIZAUN & Cas_Diresaun
        if ($spreadsheet->sheetNameExists('Cas_Diresaun')) {
            $sheet = $spreadsheet->getSheetByName('Cas_Diresaun');
            $data = $sheet->toArray();
            if (!empty($data)) {
                $headers = $data[0];
                for ($col = 0; $col < min(7, count($headers)); $col++) {
                    $dirHeader = trim((string)($headers[$col] ?? ''));
                    if (!$dirHeader || str_starts_with($dirHeader, 'Column')) continue;
                    [$dCode, $dName, $dFull] = $splitCodeName($dirHeader);
                    $direction = Direction::firstOrCreate(['code' => $dCode], ['name' => $dName, 'full_name' => $dFull]);

                    for ($r = 1; $r < count($data); $r++) {
                        $divVal = trim((string)($data[$r][$col] ?? ''));
                        if (!$divVal || str_starts_with($divVal, '#')) continue;
                        [$divCode, $divName, $divFull] = $splitCodeName($divVal);
                        Division::firstOrCreate(
                            ['code' => $divCode],
                            ['direction_id' => $direction->id, 'name' => $divName, 'full_name' => $divFull]
                        );
                    }
                }
            }
        }

        // Also check DIVIZAUN sheet for any additional divisions
        if ($spreadsheet->sheetNameExists('DIVIZAUN')) {
            $sheet = $spreadsheet->getSheetByName('DIVIZAUN');
            foreach ($sheet->toArray() as $row) {
                $val = trim((string)($row[0] ?? ''));
                if (!$val || $val === 'DIVIZASAUN' || $val === 'Column1') continue;
                [$divCode, $divName, $divFull] = $splitCodeName($val);
                if (!Division::where('code', $divCode)->exists()) {
                    // match parent direction by prefix code (e.g. 1170201 -> 11702)
                    $parentDirCode = substr($divCode, 0, 5);
                    $direction = Direction::where('code', $parentDirCode)->first() ?? Direction::first();
                    Division::create([
                        'direction_id' => $direction->id,
                        'code' => $divCode,
                        'name' => $divName,
                        'full_name' => $divFull,
                    ]);
                }
            }
        }

        // 5. Import PROGRAMS, SUB_PROGRAMS, ACTIVITIES from Cas_Programa
        if ($spreadsheet->sheetNameExists('Cas_Programa')) {
            $sheet = $spreadsheet->getSheetByName('Cas_Programa');
            $data = $sheet->toArray();
            for ($r = 1; $r < count($data); $r++) {
                $progVal = trim((string)($data[$r][0] ?? ''));
                $subProgVal = trim((string)($data[$r][1] ?? ''));
                $actVal = trim((string)($data[$r][2] ?? ''));

                if (!$progVal || str_starts_with($progVal, 'PROGRAMA')) continue;

                [$pCode, $pName, $pFull] = $splitCodeName($progVal);
                $program = Program::firstOrCreate(['code' => $pCode], ['name' => $pName, 'full_name' => $pFull]);

                if ($subProgVal) {
                    [$spCode, $spName, $spFull] = $splitCodeName($subProgVal);
                    $subProgram = SubProgram::firstOrCreate(
                        ['code' => $spCode],
                        ['program_id' => $program->id, 'name' => $spName, 'full_name' => $spFull]
                    );

                    if ($actVal) {
                        [$aCode, $aName, $aFull] = $splitCodeName($actVal);
                        Activity::firstOrCreate(
                            ['code' => $aCode],
                            ['sub_program_id' => $subProgram->id, 'name' => $aName, 'full_name' => $aFull]
                        );
                    }
                }
            }
        }

        // 6. Import FONTES (Funding Sources)
        if ($spreadsheet->sheetNameExists('FONTES')) {
            $sheet = $spreadsheet->getSheetByName('FONTES');
            foreach ($sheet->toArray() as $row) {
                $val = trim((string)($row[0] ?? ''));
                if (!$val || str_starts_with($val, 'FONTEN') || $val === 'Column1') continue;
                [$code, $name, $fullName] = $splitCodeName($val);
                FundingSource::firstOrCreate(['code' => $code], ['name' => $name, 'full_name' => $fullName]);
            }
        }

        // 7. Import CATEGORIA
        if ($spreadsheet->sheetNameExists('CATEGORIA')) {
            $sheet = $spreadsheet->getSheetByName('CATEGORIA');
            foreach ($sheet->toArray() as $row) {
                $kCode = trim((string)($row[0] ?? ''));
                $kName = trim((string)($row[1] ?? ''));
                if (!$kCode || $kCode === 'KODE KATEGORIA') continue;
                [$code, $name, $fullName] = $splitCodeName($kName ?: $kCode);
                if (empty($code)) $code = $kCode;
                BudgetCategory::firstOrCreate(['code' => $code], ['name' => $name, 'full_name' => $fullName]);
            }
        }

        // 8. Import RUBRICA & SUB_RUBRICA from Cas_Kategoria
        if ($spreadsheet->sheetNameExists('Cas_Kategoria')) {
            $sheet = $spreadsheet->getSheetByName('Cas_Kategoria');
            $data = $sheet->toArray();
            for ($r = 1; $r < count($data); $r++) {
                $catVal = trim((string)($data[$r][0] ?? ''));
                $rubVal = trim((string)($data[$r][1] ?? ''));
                $subRubVal = trim((string)($data[$r][2] ?? ''));

                if (!$catVal || str_starts_with($catVal, 'KATEGORIA')) continue;

                [$cCode, $cName, $cFull] = $splitCodeName($catVal);
                $category = BudgetCategory::firstOrCreate(['code' => $cCode], ['name' => $cName, 'full_name' => $cFull]);

                if ($rubVal) {
                    [$rCode, $rName, $rFull] = $splitCodeName($rubVal);
                    $rubric = BudgetRubric::firstOrCreate(
                        ['code' => $rCode],
                        ['budget_category_id' => $category->id, 'name' => $rName, 'full_name' => $rFull]
                    );

                    if ($subRubVal) {
                        [$srCode, $srName, $srFull] = $splitCodeName($subRubVal);
                        BudgetSubRubric::firstOrCreate(
                            ['code' => $srCode],
                            ['budget_rubric_id' => $rubric->id, 'name' => $srName, 'full_name' => $srFull]
                        );
                    }
                }
            }
        }

        // 9. Import Lokalizasaun
        if ($spreadsheet->sheetNameExists('Lokalizasaun')) {
            $sheet = $spreadsheet->getSheetByName('Lokalizasaun');
            foreach ($sheet->toArray() as $row) {
                $val = trim((string)($row[0] ?? ''));
                if (!$val || str_starts_with($val, 'LOKAL') || $val === 'Column1') continue;
                [$code, $name, $fullName] = $splitCodeName($val);
                ImplementationLocation::firstOrCreate(['code' => $code], ['name' => $name, 'full_name' => $fullName]);
            }
        }
    }
}
