<?php

use App\Models\AdvocacyCommitteeMember;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('rejects registration for non student uksw email domains', function () {
    Role::query()->create(['code' => 'student', 'name' => 'Mahasiswa']);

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

it('allows registration with nim as account id and a student uksw email', function () {
    Role::query()->create(['code' => 'student', 'name' => 'Mahasiswa']);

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

it('rejects registration when the student email is already registered even with a new nim', function () {
    Role::query()->create(['code' => 'student', 'name' => 'Mahasiswa']);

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
    Role::query()->create(['code' => 'student', 'name' => 'Mahasiswa']);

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
    $this->seed(DatabaseSeeder::class);

    $response = $this->post('/login', [
        'nim' => '672022708',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticated();
});

it('allows a chair to reassign a report to another active pic', function () {
    $this->seed(DatabaseSeeder::class);

    $chair = User::query()->where('nim', '100000002')->firstOrFail();
    $picTwo = User::query()->where('nim', '100000004')->firstOrFail();
    $report = Report::query()->where('report_number', 'ADV-2026-0001')->firstOrFail();

    $response = $this->actingAs($chair)->patch(route('reports.assignment.update', $report), [
        'current_pic_user_id' => $picTwo->id,
    ]);

    $response->assertRedirect(route('reports.show', $report));
    expect($report->fresh()->current_pic_user_id)->toBe($picTwo->id);
});

it('blocks deactivating a pic who still has active reports', function () {
    $this->seed(DatabaseSeeder::class);

    $chair = User::query()->where('nim', '100000002')->firstOrFail();
    $picOne = User::query()->where('nim', '100000003')->firstOrFail();
    $committeeMember = AdvocacyCommitteeMember::query()
        ->where('user_id', $picOne->id)
        ->where('member_type', 'pic')
        ->firstOrFail();

    $response = $this->actingAs($chair)->patch(route('committee-members.update', $committeeMember), [
        'is_active' => 0,
    ]);

    $response->assertSessionHasErrors('committee');
    expect($committeeMember->fresh()->is_active)->toBeTrue();
});

it('lets the assigned pic move a report from baru to diproses and then selesai', function () {
    $this->seed(DatabaseSeeder::class);

    $picOne = User::query()->where('nim', '100000003')->firstOrFail();
    $report = Report::query()->where('report_number', 'ADV-2026-0001')->firstOrFail();

    $report->update([
        'status' => 'baru',
        'current_pic_user_id' => $picOne->id,
        'closed_at' => null,
        'rejection_reason' => null,
    ]);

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
    $this->seed(DatabaseSeeder::class);

    $student = User::query()->where('nim', '672022708')->firstOrFail();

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
    $this->seed(DatabaseSeeder::class);

    $superadmin = User::query()->where('nim', '100000001')->firstOrFail();
    $candidate = User::query()->where('nim', '100000004')->firstOrFail();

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

it('prevents a chair from promoting another chair through user management', function () {
    $this->seed(DatabaseSeeder::class);

    $chair = User::query()->where('nim', '100000002')->firstOrFail();
    $candidate = User::query()->where('nim', '100000004')->firstOrFail();

    $this->actingAs($chair)
        ->post(route('users.promote-chair', $candidate))
        ->assertForbidden();
});

it('prevents assigning a chair from committee member crud', function () {
    $this->seed(DatabaseSeeder::class);

    $superadmin = User::query()->where('nim', '100000001')->firstOrFail();
    $student = User::query()->where('nim', '672022708')->firstOrFail();

    $this->actingAs($superadmin)
        ->post(route('committee-members.store'), [
            'user_id' => $student->id,
            'member_type' => 'chair',
        ])
        ->assertSessionHasErrors('member_type');
});
