<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = collect([
            ['code' => 'superadmin', 'name' => 'Super Admin'],
            ['code' => 'student', 'name' => 'Mahasiswa'],
            ['code' => 'pic', 'name' => 'PIC Advokasi'],
            ['code' => 'chair', 'name' => 'Ketua Komisi Advokasi'],
        ])->mapWithKeys(fn (array $role) => [
            $role['code'] => Role::query()->updateOrCreate(['code' => $role['code']], $role),
        ]);

        $superadmin = User::query()->updateOrCreate(
            ['email' => 'superadmin@student.uksw.edu'],
            [
                'nim' => '100000001',
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $superadmin->roles()->syncWithoutDetaching([$roles['superadmin']->id, $roles['student']->id]);
    }
}
