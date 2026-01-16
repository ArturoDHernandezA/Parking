<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::create(['name' => 'Demo Parking Co']);

        User::create([
            'name' => 'Admin Demo',
            'email' => 'admin@demo.com',
            'password' => Hash::make('password123'),
            'company_id' => $company->id,
            'role' => 'admin',
        ]);

        Branch::create(['company_id' => $company->id, 'name' => 'Sucursal Centro', 'address' => 'Av. Centro 123']);
        Branch::create(['company_id' => $company->id, 'name' => 'Sucursal Norte', 'address' => 'Calle Norte 456']);
    }
}
