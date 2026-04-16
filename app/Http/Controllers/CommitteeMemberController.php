<?php

namespace App\Http\Controllers;

use App\Models\AdvocacyCommitteeMember;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommitteeMemberController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AdvocacyCommitteeMember::class);

        $members = AdvocacyCommitteeMember::query()
            ->with('user.roles')
            ->when($request->filled('type'), fn ($query) => $query->where('member_type', $request->string('type')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $activeCounts = Report::query()
            ->whereIn('status', ['baru', 'diproses'])
            ->whereNotNull('current_pic_user_id')
            ->selectRaw('current_pic_user_id, COUNT(*) as total')
            ->groupBy('current_pic_user_id')
            ->pluck('total', 'current_pic_user_id');

        return view('committee-members.index', [
            'members' => $members,
            'users' => User::query()->orderBy('name')->get(),
            'activeCounts' => $activeCounts,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', AdvocacyCommitteeMember::class);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'member_type' => ['required', Rule::in(['chair', 'pic'])],
        ]);

        $member = AdvocacyCommitteeMember::query()->updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'member_type' => $validated['member_type'],
            ],
            [
                'is_active' => true,
                'appointed_at' => now(),
                'ended_at' => null,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ],
        );

        $role = Role::query()->where('code', $validated['member_type'])->first();

        if ($role) {
            $member->user->roles()->syncWithoutDetaching([$role->id]);
        }

        $member->user->roles()->syncWithoutDetaching(
            Role::query()->where('code', 'student')->pluck('id')->all()
        );

        return back()->with('status', 'Pengurus komisi berhasil disimpan.');
    }

    public function update(Request $request, AdvocacyCommitteeMember $committeeMember): RedirectResponse
    {
        $this->authorize('update', $committeeMember);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        if (! $validated['is_active']
            && $committeeMember->member_type === 'pic'
            && Report::query()
                ->where('current_pic_user_id', $committeeMember->user_id)
                ->whereIn('status', ['baru', 'diproses'])
                ->exists()) {
            return back()->withErrors([
                'committee' => 'PIC masih memegang laporan aktif. Reassign seluruh laporan terlebih dahulu.',
            ]);
        }

        $committeeMember->update([
            'is_active' => (bool) $validated['is_active'],
            'ended_at' => $validated['is_active'] ? null : now(),
            'updated_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Status pengurus berhasil diperbarui.');
    }
}
