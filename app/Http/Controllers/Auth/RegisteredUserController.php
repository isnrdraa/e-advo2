<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:50', 'regex:/^[0-9]+$/', 'unique:'.User::class],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class,
                'regex:/^[0-9]{6,}@student\\.uksw\\.edu$/',
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.regex' => 'NIM hanya boleh berisi angka.',
            'nim.unique' => 'NIM ini sudah terdaftar.',
            'email.required' => 'Email student wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus berbentuk angka@student.uksw.edu dengan minimal 6 digit sebelum @.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validated['email'] !== "{$validated['nim']}@student.uksw.edu") {
            return back()
                ->withErrors(['email' => 'Email harus sama dengan NIM@student.uksw.edu.'])
                ->withInput();
        }

        $user = User::create([
            'nim' => $validated['nim'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        if ($studentRole = Role::query()->where('code', 'student')->first()) {
            $user->roles()->syncWithoutDetaching([$studentRole->id]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
