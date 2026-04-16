<?php

use App\Models\AdvocacyCommitteeMember;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function seedCoreRoles(): void
{
    foreach ([
        ['code' => 'superadmin', 'name' => 'Super Admin'],
        ['code' => 'student', 'name' => 'Mahasiswa'],
        ['code' => 'pic', 'name' => 'PIC Advokasi'],
        ['code' => 'chair', 'name' => 'Ketua Komisi Advokasi'],
    ] as $role) {
        Role::query()->firstOrCreate(['code' => $role['code']], $role);
    }
}

function makeUser(string $nim, string $name, string $email, array $roles = []): User
{
    $user = User::query()->create([
        'nim' => $nim,
        'name' => $name,
        'email' => $email,
        'password' => bcrypt('password'),
        'email_verified_at' => now(),
        'is_active' => true,
    ]);

    if ($roles !== []) {
        $roleIds = Role::query()->whereIn('code', $roles)->pluck('id')->all();
        $user->roles()->syncWithoutDetaching($roleIds);
    }

    return $user;
}

function appointCommitteeMember(User $actor, User $user, string $memberType): AdvocacyCommitteeMember
{
    return AdvocacyCommitteeMember::query()->create([
        'user_id' => $user->id,
        'member_type' => $memberType,
        'is_active' => true,
        'appointed_at' => now(),
        'created_by' => $actor->id,
        'updated_by' => $actor->id,
    ]);
}

function makeReport(User $creator, ?User $pic = null, string $status = 'baru'): Report
{
    return Report::query()->create([
        'report_number' => 'ADV-TEST-0001',
        'title' => 'Aduan pengujian',
        'content_html' => '<p>Isi laporan pengujian.</p>',
        'content_json' => ['type' => 'doc', 'content' => []],
        'creator_user_id' => $creator->id,
        'is_anonymous' => false,
        'status' => $status,
        'current_pic_user_id' => $pic?->id,
    ]);
}

it('rejects registration for non student uksw email domains', function () {
    seedCoreRoles();

    $response = $this->post('/register', [
        'nim' => '672022799',
        'name' => 'Invalid Email',
        'email' => 'user@gmail.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('email');
    expect(User::query()->where('email', 'user@gmail.com')->exists())->toBeFalse();
});

it('rejects registration for student emails whose local part is not fully numeric', function () {
    seedCoreRoles();

    $response = $this->post('/register', [
        'nim' => '672022799',
        'name' => 'Invalid Local Part',
        'email' => '67isa01249809@student.uksw.edu',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('email');
    expect(User::query()->where('email', '67isa01249809@student.uksw.edu')->exists())->toBeFalse();
});

it('rejects registration when nim is not fully numeric', function () {
    seedCoreRoles();

    $response = $this->post('/register', [
        'nim' => '67abc2708',
        'name' => 'Invalid Nim',
        'email' => '672022799@student.uksw.edu',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('nim');
    expect(User::query()->where('email', '672022799@student.uksw.edu')->exists())->toBeFalse();
});

it('rejects registration when nim and student email do not match', function () {
    seedCoreRoles();

    $response = $this->post('/register', [
        'nim' => '672022708',
        'name' => 'Mismatch Account',
        'email' => '672022709@student.uksw.edu',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('email');
    expect(User::query()->where('nim', '672022708')->exists())->toBeFalse();
});

it('allows registration with nim as account id and a student uksw email', function () {
    seedCoreRoles();

    $response = $this->post('/register', [
        'nim' => '672022799',
        'name' => 'Mahasiswa Baru',
        'email' => '672022799@student.uksw.edu',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));

    $user = User::query()->where('nim', '672022799')->first();

    expect($user)->not->toBeNull();
    expect($user->email)->toBe('672022799@student.uksw.edu');
    expect($user->roles()->where('code', 'student')->exists())->toBeTrue();
});

it('prevents a regular user from changing nim and email from profile update', function () {
    seedCoreRoles();
    $user = makeUser('672022799', 'Mahasiswa Profil', '672022799@student.uksw.edu', ['student']);

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => 'Nama Baru',
        'nim' => '999999999',
        'email' => '999999999@student.uksw.edu',
    ])->assertRedirect(route('profile.edit'));

    $user->refresh();
    expect($user->name)->toBe('Nama Baru');
    expect($user->nim)->toBe('672022799');
    expect($user->email)->toBe('672022799@student.uksw.edu');
});

it('rejects registration when the student email is already registered even with a new nim', function () {
    seedCoreRoles();

    User::query()->create([
        'nim' => '672022700',
        'name' => 'Mahasiswa Lama',
        'email' => '672022700@student.uksw.edu',
        'password' => bcrypt('Password123!'),
    ]);

    $response = $this->post('/register', [
        'nim' => '672022701',
        'name' => 'Mahasiswa Baru',
        'email' => '672022700@student.uksw.edu',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('email');
    expect(User::query()->where('nim', '672022701')->exists())->toBeFalse();
});

it('rejects registration when the nim is already registered even with a new student email', function () {
    seedCoreRoles();

    User::query()->create([
        'nim' => '672022702',
        'name' => 'Mahasiswa Lama',
        'email' => '672022702@student.uksw.edu',
        'password' => bcrypt('Password123!'),
    ]);

    $response = $this->post('/register', [
        'nim' => '672022702',
        'name' => 'Mahasiswa Baru',
        'email' => '672022703@student.uksw.edu',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('nim');
    expect(User::query()->where('email', '672022703@student.uksw.edu')->exists())->toBeFalse();
});

it('allows login using nim as the account id', function () {
    seedCoreRoles();
    makeUser('672022708', 'Mahasiswa Login', '672022708@student.uksw.edu', ['student']);

    $response = $this->post('/login', [
        'nim' => '672022708',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticated();
});

it('allows a chair to reassign a report to another active pic', function () {
    seedCoreRoles();
    $superadmin = makeUser('100000001', 'Super Admin', 'superadmin@student.uksw.edu', ['superadmin', 'student']);
    $chair = makeUser('100000002', 'Ketua Advokasi', 'ketua.advokasi@student.uksw.edu', ['student', 'chair']);
    $picOne = makeUser('100000003', 'PIC Satu', 'pic1.advokasi@student.uksw.edu', ['student', 'pic']);
    $picTwo = makeUser('100000004', 'PIC Dua', 'pic2.advokasi@student.uksw.edu', ['student', 'pic']);
    $student = makeUser('672022708', 'Mahasiswa Pelapor', '672022708@student.uksw.edu', ['student']);
    appointCommitteeMember($superadmin, $chair, 'chair');
    appointCommitteeMember($superadmin, $picOne, 'pic');
    appointCommitteeMember($superadmin, $picTwo, 'pic');
    $report = makeReport($student, $picOne, 'diproses');

    $response = $this->actingAs($chair)->patch(route('reports.assignment.update', $report), [
        'current_pic_user_id' => $picTwo->id,
    ]);

    $response->assertRedirect(route('reports.show', $report));
    expect($report->fresh()->current_pic_user_id)->toBe($picTwo->id);
});

it('blocks deactivating a pic who still has active reports', function () {
    seedCoreRoles();
    $superadmin = makeUser('100000001', 'Super Admin', 'superadmin@student.uksw.edu', ['superadmin', 'student']);
    $chair = makeUser('100000002', 'Ketua Advokasi', 'ketua.advokasi@student.uksw.edu', ['student', 'chair']);
    $picOne = makeUser('100000003', 'PIC Satu', 'pic1.advokasi@student.uksw.edu', ['student', 'pic']);
    $student = makeUser('672022708', 'Mahasiswa Pelapor', '672022708@student.uksw.edu', ['student']);
    appointCommitteeMember($superadmin, $chair, 'chair');
    $committeeMember = appointCommitteeMember($superadmin, $picOne, 'pic');
    makeReport($student, $picOne, 'diproses');

    $response = $this->actingAs($chair)->patch(route('committee-members.update', $committeeMember), [
        'is_active' => 0,
    ]);

    $response->assertSessionHasErrors('committee');
    expect($committeeMember->fresh()->is_active)->toBeTrue();
});

it('lets the assigned pic move a report from baru to diproses and then selesai', function () {
    seedCoreRoles();
    $superadmin = makeUser('100000001', 'Super Admin', 'superadmin@student.uksw.edu', ['superadmin', 'student']);
    $picOne = makeUser('100000003', 'PIC Satu', 'pic1.advokasi@student.uksw.edu', ['student', 'pic']);
    $student = makeUser('672022708', 'Mahasiswa Pelapor', '672022708@student.uksw.edu', ['student']);
    appointCommitteeMember($superadmin, $picOne, 'pic');
    $report = makeReport($student, $picOne, 'baru');

    $this->actingAs($picOne)->patch(route('reports.status.update', $report), [
        'status' => 'diproses',
    ])->assertRedirect(route('reports.show', $report));

    expect($report->fresh()->status)->toBe('diproses');

    $this->actingAs($picOne)->patch(route('reports.status.update', $report), [
        'status' => 'selesai',
    ])->assertRedirect(route('reports.show', $report));

    $report->refresh();
    expect($report->status)->toBe('selesai');
    expect($report->closed_at)->not->toBeNull();
});

it('lets the uploader delete a saved report attachment while the report is still open', function () {
    Storage::fake('public');
    seedCoreRoles();
    $student = makeUser('672022708', 'Mahasiswa Pelapor', '672022708@student.uksw.edu', ['student']);

    $this->actingAs($student)->post(route('reports.store'), [
        'title' => 'Laporan dengan lampiran',
        'content_html' => '<p>Isi laporan.</p>',
        'content_json' => '{"type":"doc","content":[]}',
        'attachments' => [
            UploadedFile::fake()->create('bukti.pdf', 200, 'application/pdf'),
        ],
    ])->assertRedirect();

    $createdReport = Report::query()->latest('id')->firstOrFail();
    $attachment = $createdReport->attachments()->firstOrFail();

    Storage::disk('public')->assertExists($attachment->file_path);

    $this->actingAs($student)
        ->delete(route('reports.attachments.destroy', [$createdReport, $attachment]))
        ->assertRedirect(route('reports.show', $createdReport));

    expect($createdReport->attachments()->count())->toBe(0);
    Storage::disk('public')->assertMissing($attachment->file_path);
});

it('allows a superadmin to promote and demote the active chair', function () {
    seedCoreRoles();
    $superadmin = makeUser('100000001', 'Super Admin', 'superadmin@student.uksw.edu', ['superadmin', 'student']);
    $chair = makeUser('100000002', 'Ketua Advokasi', 'ketua.advokasi@student.uksw.edu', ['student', 'chair']);
    $candidate = makeUser('100000004', 'PIC Dua', 'pic2.advokasi@student.uksw.edu', ['student', 'pic']);
    appointCommitteeMember($superadmin, $chair, 'chair');

    $this->actingAs($superadmin)
        ->post(route('users.promote-chair', $candidate))
        ->assertRedirect(route('users.index'));

    expect($candidate->fresh()->isChair())->toBeTrue();
    expect(
        AdvocacyCommitteeMember::query()
            ->where('member_type', 'chair')
            ->where('is_active', true)
            ->value('user_id')
    )->toBe($candidate->id);

    $this->actingAs($superadmin)
        ->post(route('users.demote-chair', $candidate))
        ->assertRedirect(route('users.index'));

    expect($candidate->fresh()->isChair())->toBeFalse();
});

it('allows a superadmin to update nim and email together for readmission cases', function () {
    seedCoreRoles();
    $superadmin = makeUser('100000001', 'Super Admin', 'superadmin@student.uksw.edu', ['superadmin', 'student']);
    $student = makeUser('672022708', 'Mahasiswa Pelapor', '672022708@student.uksw.edu', ['student']);

    $this->actingAs($superadmin)->patch(route('users.update', $student), [
        'nim' => '672024001',
        'name' => 'Mahasiswa Readmisi',
        'email' => '672024001@student.uksw.edu',
        'is_active' => 1,
    ])->assertRedirect();

    $student->refresh();
    expect($student->nim)->toBe('672024001');
    expect($student->email)->toBe('672024001@student.uksw.edu');
});

it('rejects a superadmin update when nim and email do not match', function () {
    seedCoreRoles();
    $superadmin = makeUser('100000001', 'Super Admin', 'superadmin@student.uksw.edu', ['superadmin', 'student']);
    $student = makeUser('672022708', 'Mahasiswa Pelapor', '672022708@student.uksw.edu', ['student']);

    $this->actingAs($superadmin)->patch(route('users.update', $student), [
        'nim' => '672024001',
        'name' => 'Mahasiswa Readmisi',
        'email' => '672024999@student.uksw.edu',
        'is_active' => 1,
    ])->assertSessionHasErrors('email');

    $student->refresh();
    expect($student->nim)->toBe('672022708');
    expect($student->email)->toBe('672022708@student.uksw.edu');
});

it('prevents a chair from promoting another chair through user management', function () {
    seedCoreRoles();
    $superadmin = makeUser('100000001', 'Super Admin', 'superadmin@student.uksw.edu', ['superadmin', 'student']);
    $chair = makeUser('100000002', 'Ketua Advokasi', 'ketua.advokasi@student.uksw.edu', ['student', 'chair']);
    $candidate = makeUser('100000004', 'PIC Dua', 'pic2.advokasi@student.uksw.edu', ['student', 'pic']);
    appointCommitteeMember($superadmin, $chair, 'chair');

    $this->actingAs($chair)
        ->post(route('users.promote-chair', $candidate))
        ->assertForbidden();
});

it('prevents assigning a chair from committee member crud', function () {
    seedCoreRoles();
    $superadmin = makeUser('100000001', 'Super Admin', 'superadmin@student.uksw.edu', ['superadmin', 'student']);
    $student = makeUser('672022708', 'Mahasiswa Pelapor', '672022708@student.uksw.edu', ['student']);

    $this->actingAs($superadmin)
        ->post(route('committee-members.store'), [
            'user_id' => $student->id,
            'member_type' => 'chair',
        ])
        ->assertSessionHasErrors('member_type');
});
