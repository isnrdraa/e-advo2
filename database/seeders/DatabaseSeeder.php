<?php

namespace Database\Seeders;

use App\Models\AdvocacyCommitteeMember;
use App\Models\Report;
use App\Models\ReportEvent;
use App\Models\ReportMessage;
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

        $chair = User::query()->updateOrCreate(
            ['email' => 'ketua.advokasi@student.uksw.edu'],
            [
                'nim' => '100000002',
                'name' => 'Ketua Advokasi',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $picOne = User::query()->updateOrCreate(
            ['email' => 'pic1.advokasi@student.uksw.edu'],
            [
                'nim' => '100000003',
                'name' => 'PIC Satu',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $picTwo = User::query()->updateOrCreate(
            ['email' => 'pic2.advokasi@student.uksw.edu'],
            [
                'nim' => '100000004',
                'name' => 'PIC Dua',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $student = User::query()->updateOrCreate(
            ['email' => '672022708@student.uksw.edu'],
            [
                'nim' => '672022708',
                'name' => 'Mahasiswa Pelapor',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $superadmin->roles()->syncWithoutDetaching([$roles['superadmin']->id, $roles['student']->id]);
        $chair->roles()->syncWithoutDetaching([$roles['student']->id, $roles['chair']->id]);
        $picOne->roles()->syncWithoutDetaching([$roles['student']->id, $roles['pic']->id]);
        $picTwo->roles()->syncWithoutDetaching([$roles['student']->id, $roles['pic']->id]);
        $student->roles()->syncWithoutDetaching([$roles['student']->id]);

        AdvocacyCommitteeMember::query()->updateOrCreate(
            ['user_id' => $chair->id, 'member_type' => 'chair'],
            [
                'is_active' => true,
                'appointed_at' => now(),
                'created_by' => $superadmin->id,
                'updated_by' => $superadmin->id,
            ],
        );

        foreach ([$picOne, $picTwo] as $pic) {
            AdvocacyCommitteeMember::query()->updateOrCreate(
                ['user_id' => $pic->id, 'member_type' => 'pic'],
                [
                    'is_active' => true,
                    'appointed_at' => now(),
                    'created_by' => $superadmin->id,
                    'updated_by' => $superadmin->id,
                ],
            );
        }

        $report = Report::query()->updateOrCreate(
            ['report_number' => 'ADV-2026-0001'],
            [
                'title' => 'Aduan fasilitas kelas yang rusak',
                'content_html' => '<p>AC di ruang kelas sering mati saat kuliah sore dan sudah terjadi beberapa minggu.</p>',
                'content_json' => [
                    'type' => 'doc',
                    'content' => [
                        [
                            'type' => 'paragraph',
                            'content' => [
                                ['type' => 'text', 'text' => 'AC di ruang kelas sering mati saat kuliah sore dan sudah terjadi beberapa minggu.'],
                            ],
                        ],
                    ],
                ],
                'creator_user_id' => $student->id,
                'is_anonymous' => true,
                'status' => 'diproses',
                'current_pic_user_id' => $picOne->id,
            ],
        );

        ReportEvent::query()->updateOrCreate(
            ['report_id' => $report->id, 'event_type' => 'report_created'],
            [
                'actor_user_id' => $student->id,
                'meta_json' => ['status' => 'baru'],
            ],
        );

        ReportEvent::query()->updateOrCreate(
            ['report_id' => $report->id, 'event_type' => 'pic_assigned'],
            [
                'actor_user_id' => $chair->id,
                'meta_json' => ['to_pic_id' => $picOne->id],
            ],
        );

        ReportEvent::query()->updateOrCreate(
            ['report_id' => $report->id, 'event_type' => 'status_changed'],
            [
                'actor_user_id' => $picOne->id,
                'meta_json' => ['from' => 'baru', 'to' => 'diproses'],
            ],
        );

        ReportMessage::query()->updateOrCreate(
            ['report_id' => $report->id, 'sender_user_id' => $picOne->id],
            [
                'message_html' => '<p>Laporan sudah kami terima dan sedang kami tindak lanjuti.</p>',
                'message_json' => [
                    'type' => 'doc',
                    'content' => [
                        [
                            'type' => 'paragraph',
                            'content' => [
                                ['type' => 'text', 'text' => 'Laporan sudah kami terima dan sedang kami tindak lanjuti.'],
                            ],
                        ],
                    ],
                ],
            ],
        );
    }
}
