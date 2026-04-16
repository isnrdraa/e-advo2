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
                'password' => Hash::make('password9'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $superadmin->roles()->syncWithoutDetaching([$roles['superadmin']->id, $roles['student']->id]);

        $studentSeeds = [
            ['nim' => '672022051', 'name' => 'Aditya Pratama'],
            ['nim' => '672022083', 'name' => 'Fajar Nugroho'],
            ['nim' => '672022117', 'name' => 'Nabila Putri'],
            ['nim' => '672022146', 'name' => 'Kevin Mahardika'],
            ['nim' => '672022200', 'name' => 'Raka Saputra'],
            ['nim' => '672022708', 'name' => 'Isa Noorendra Purnomo Sosodoro'],
        ];

        foreach ($studentSeeds as $studentSeed) {
            $student = User::query()->updateOrCreate(
                ['email' => "{$studentSeed['nim']}@student.uksw.edu"],
                [
                    'nim' => $studentSeed['nim'],
                    'name' => $studentSeed['name'],
                    'password' => Hash::make('password9'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ],
            );

            $student->roles()->syncWithoutDetaching([$roles['student']->id]);
        }
    }
}
