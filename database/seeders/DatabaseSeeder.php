<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CostCenter;
use App\Models\ExpenseCategory;
use App\Models\Traveler;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Administrador', 'admin@despesas.local', 'administrador', 'Administracao'],
            ['Colaborador Demo', 'colaborador@despesas.local', 'colaborador', 'Analista'],
            ['Gestor Demo', 'gestor@despesas.local', 'gestor', 'Gestor'],
            ['Financeiro Demo', 'financeiro@despesas.local', 'financeiro', 'Financeiro'],
        ];

        foreach ($users as [$name, $email, $role, $position]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'role' => $role,
                    'access_status' => 'aprovado',
                    'access_approved_at' => now(),
                    'access_rejected_at' => null,
                    'position' => $position,
                    'department' => $role === 'financeiro' ? 'Financeiro' : 'Operações',
                    'phone' => '(17) 99999-0000',
                    'document' => '000.000.000-00',
                    'pix_key' => $email,
                    'password' => Hash::make('password'),
                ]
            );

            if ($role !== 'administrador') {
                Traveler::updateOrCreate(
                    ['email' => $email],
                    [
                        'created_by' => $user->id,
                        'approved_by' => User::where('role', 'administrador')->value('id'),
                        'name' => $name,
                        'document' => '000.000.000-00',
                        'phone' => '(17) 99999-0000',
                        'position' => $position,
                        'department' => $role === 'financeiro' ? 'Financeiro' : 'Operações',
                        'pix_key' => $email,
                        'status' => 'aprovado',
                        'decided_at' => now(),
                    ]
                );
            }
        }

        $company = Company::firstOrCreate(
            ['name' => 'FACERES'],
            ['legal_name' => 'FACERES', 'document' => '00.000.000/0001-00', 'active' => true]
        );

        foreach ([['ADM', 'Administrativo'], ['COM', 'Comercial'], ['OPS', 'Operacoes']] as [$code, $name]) {
            CostCenter::firstOrCreate(
                ['company_id' => $company->id, 'code' => $code],
                ['name' => $name, 'active' => true]
            );
        }

        foreach (['Alimentação', 'Combustível', 'Pedágio', 'Uber / Táxi', 'Hospedagem', 'Passagem', 'Estacionamento', 'Material', 'Outras'] as $name) {
            ExpenseCategory::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'requires_receipt' => true, 'active' => true]
            );
        }
    }
}
