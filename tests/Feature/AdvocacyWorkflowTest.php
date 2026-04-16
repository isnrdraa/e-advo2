<?php

use App\Models\AdvocacyCommitteeMember;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('rejects registration for non student uksw email domains', function () {
    Role::query()->create(['code' => 'student', 'name' => 'Mahasiswa']);

    $response = $this->post('/register', [
        'nim' => '2300099999',
        'name' => 'Outside Domain',
        'email' => 'user@gmail.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('email');
    expect(User::query()->where('email', 'user@gmail.com')->exists())->toBeFalse();
});

it('allows a chair to reassign a report to another active pic', function () {
    $this->seed(DatabaseSeeder::class);

    $chair = User::query()->where('email', 'ketua@eadvo.test')->firstOrFail();
    $picTwo = User::query()->where('email', 'pic2@eadvo.test')->firstOrFail();
    $report = Report::query()->where('report_number', 'ADV-2026-0001')->firstOrFail();

    $response = $this->actingAs($chair)->patch(route('reports.assignment.update', $report), [
        'current_pic_user_id' => $picTwo->id,
    ]);

    $response->assertRedirect(route('reports.show', $report));
    expect($report->fresh()->current_pic_user_id)->toBe($picTwo->id);
});

it('blocks deactivating a pic who still has active reports', function () {
    $this->seed(DatabaseSeeder::class);

    $chair = User::query()->where('email', 'ketua@eadvo.test')->firstOrFail();
    $picOne = User::query()->where('email', 'pic1@eadvo.test')->firstOrFail();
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

    $picOne = User::query()->where('email', 'pic1@eadvo.test')->firstOrFail();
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
