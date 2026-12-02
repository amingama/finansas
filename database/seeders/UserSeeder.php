<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Roles
        $superadminRole = Role::firstOrCreate(
            ['name' => 'superadmin'],
            ['label' => 'Superadmin', 'description' => 'Aksesu total ba sistema, jestaun utilizador, konfigurasaun no audit trail tomak']
        );

        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['label' => 'Administrador', 'description' => 'Jestor orsamentu, verifikasaun transasaun, relatoriu no master data']
        );

        $userRole = Role::firstOrCreate(
            ['name' => 'user'],
            ['label' => 'Utilizador Tékniku', 'description' => 'Ofisiál finansas iha Diresaun/Divizaun hodi input no konsulta dadus']
        );

        // 2. Create Permissions
        $permissions = [
            // Budgets
            ['name' => 'budget.view', 'label' => 'Haree Orsamentu', 'group' => 'budget'],
            ['name' => 'budget.create', 'label' => 'Kria Orsamentu Foun', 'group' => 'budget'],
            ['name' => 'budget.edit', 'label' => 'Edita Orsamentu', 'group' => 'budget'],
            ['name' => 'budget.delete', 'label' => 'Reverte/Hapús Orsamentu', 'group' => 'budget'],
            ['name' => 'budget.adjust', 'label' => 'Virement & Rativikativu', 'group' => 'budget'],
            // Financial Workflows
            ['name' => 'commitment.manage', 'label' => 'Jere Komprimisu (CPV)', 'group' => 'finance'],
            ['name' => 'obligation.manage', 'label' => 'Jere Obligasaun', 'group' => 'finance'],
            ['name' => 'expenditure.manage', 'label' => 'Jere Gasta / Pagamentu', 'group' => 'finance'],
            // Masters
            ['name' => 'master.manage', 'label' => 'Jere Master Data', 'group' => 'master'],
            // Reports & Exports
            ['name' => 'report.view', 'label' => 'Haree Relatóriu', 'group' => 'report'],
            ['name' => 'export.excel', 'label' => 'Esporta Excel', 'group' => 'export'],
            ['name' => 'export.pdf', 'label' => 'Esporta PDF', 'group' => 'export'],
            // Admin & Audit
            ['name' => 'audit.view', 'label' => 'Haree Audit Trail', 'group' => 'audit'],
            ['name' => 'user.manage', 'label' => 'Jere Utilizador', 'group' => 'user'],
            ['name' => 'fiscal.manage', 'label' => 'Jere Tinan Fiskál', 'group' => 'setting'],
            ['name' => 'setting.manage', 'label' => 'Konfigurasaun Sistema', 'group' => 'setting'],
        ];

        $permissionIds = [];
        foreach ($permissions as $p) {
            $perm = Permission::firstOrCreate(['name' => $p['name']], $p);
            $permissionIds[$p['name']] = $perm->id;
        }

        // Assign all to Superadmin
        $superadminRole->permissions()->sync(array_values($permissionIds));

        // Assign Admin permissions
        $adminPermissions = [
            'budget.view', 'budget.create', 'budget.edit', 'budget.adjust',
            'commitment.manage', 'obligation.manage', 'expenditure.manage',
            'master.manage', 'report.view', 'export.excel', 'export.pdf', 'audit.view'
        ];
        $adminRole->permissions()->sync(array_intersect_key($permissionIds, array_flip($adminPermissions)));

        // Assign User permissions
        $userPermissions = [
            'budget.view', 'budget.create', 'budget.edit',
            'commitment.manage', 'obligation.manage', 'expenditure.manage',
            'report.view', 'export.excel', 'export.pdf'
        ];
        $userRole->permissions()->sync(array_intersect_key($permissionIds, array_flip($userPermissions)));

        // 3. Create Default Users
        User::firstOrCreate(
            ['email' => 'superadmin@finansas.gov.tl'],
            [
                'name' => 'Super Administrador DGFO',
                'username' => 'superadmin',
                'password' => Hash::make('password123'),
                'role_id' => $superadminRole->id,
                'status' => 'active',
                'phone' => '+670 77000001',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@finansas.gov.tl'],
            [
                'name' => 'Ofisiál Administrador Finansas',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'status' => 'active',
                'phone' => '+670 77000002',
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@finansas.gov.tl'],
            [
                'name' => 'Staf Tékniku Orsamentu',
                'username' => 'user',
                'password' => Hash::make('password123'),
                'role_id' => $userRole->id,
                'status' => 'active',
                'phone' => '+670 77000003',
            ]
        );
    }
}
