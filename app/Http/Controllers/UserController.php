<?php

namespace App\Http\Controllers;

use App\Models\AdvocacyCommitteeMember;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with(['roles', 'committeeMemberships'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q')->trim();
                $query->where(function ($innerQuery) use ($keyword) {
                    $innerQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('nim', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'filters' => $request->only('q'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:50', 'regex:/^[0-9]+$/', 'unique:users,nim'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'regex:/^[0-9]{6,}@student\\.uksw\\.edu$/', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'is_active' => ['nullable', 'boolean'],
        ], $this->userValidationMessages());

        if ($validated['email'] !== "{$validated['nim']}@student.uksw.edu") {
            return back()
                ->withErrors(['email' => 'Email harus sama dengan NIM@student.uksw.edu.'])
                ->withInput();
        }

        $studentRoleId = Role::query()->where('code', 'student')->value('id');

        $user = User::query()->create([
            'nim' => $validated['nim'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        if ($studentRoleId) {
            $user->roles()->syncWithoutDetaching([$studentRoleId]);
        }

        return back()->with('status', 'User berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:50', 'regex:/^[0-9]+$/', Rule::unique('users', 'nim')->ignore($user->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'regex:/^[0-9]{6,}@student\\.uksw\\.edu$/', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'is_active' => ['nullable', 'boolean'],
        ], $this->userValidationMessages());

        if ($validated['email'] !== "{$validated['nim']}@student.uksw.edu") {
            return back()
                ->withErrors(['email' => 'Email harus sama dengan NIM@student.uksw.edu.'])
                ->withInput();
        }

        $payload = [
            'nim' => $validated['nim'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return back()->with('status', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        if ($user->isSuperadmin()) {
            return back()->withErrors(['user' => 'Superadmin tidak dapat dihapus.']);
        }

        $user->delete();

        return back()->with('status', 'User berhasil dihapus.');
    }

    public function promoteChair(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manageChair', $user);

        $chairRoleId = Role::query()->where('code', 'chair')->value('id');
        $studentRoleId = Role::query()->where('code', 'student')->value('id');

        DB::transaction(function () use ($request, $user, $chairRoleId, $studentRoleId) {
            AdvocacyCommitteeMember::query()
                ->where('member_type', 'chair')
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'ended_at' => now(),
                    'updated_by' => $request->user()->id,
                ]);

            AdvocacyCommitteeMember::query()->updateOrCreate(
                ['user_id' => $user->id, 'member_type' => 'chair'],
                [
                    'is_active' => true,
                    'appointed_at' => now(),
                    'ended_at' => null,
                    'created_by' => $request->user()->id,
                    'updated_by' => $request->user()->id,
                ],
            );

            $roleIds = array_filter([$studentRoleId, $chairRoleId]);
            if ($roleIds !== []) {
                $user->roles()->syncWithoutDetaching($roleIds);
            }
        });

        return back()->with('status', 'Ketua berhasil ditunjuk.');
    }

    public function demoteChair(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manageChair', $user);

        $membership = AdvocacyCommitteeMember::query()
            ->where('user_id', $user->id)
            ->where('member_type', 'chair')
            ->where('is_active', true)
            ->first();

        if (! $membership) {
            return back()->withErrors(['user' => 'User ini bukan ketua aktif.']);
        }

        DB::transaction(function () use ($request, $membership, $user) {
            $membership->update([
                'is_active' => false,
                'ended_at' => now(),
                'updated_by' => $request->user()->id,
            ]);

            $chairRoleId = Role::query()->where('code', 'chair')->value('id');
            if ($chairRoleId) {
                $user->roles()->detach($chairRoleId);
            }
        });

        return back()->with('status', 'Ketua berhasil diturunkan.');
    }

    private function userValidationMessages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.regex' => 'NIM hanya boleh berisi angka.',
            'nim.unique' => 'NIM ini sudah terdaftar.',
            'name.required' => 'Nama mahasiswa wajib diisi.',
            'email.required' => 'Email student wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus berbentuk angka@student.uksw.edu dengan minimal 6 digit sebelum @.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}
