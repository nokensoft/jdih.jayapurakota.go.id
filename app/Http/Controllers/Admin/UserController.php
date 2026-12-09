<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Kelola akun panel (khusus admin): admin & operator Bagian Hukum.
 * Pengaman: admin tidak bisa menghapus/menurunkan/menonaktifkan dirinya sendiri, dan minimal harus ada satu admin aktif.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $role = Role::tryFrom((string) $request->query('peran'));

        $users = User::query()
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->when($role, fn ($x) => $x->where('role', $role))
            ->orderByRaw("case when role = 'admin' then 0 else 1 end")->orderBy('name')
            ->paginate(20)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'q' => $q, 'role' => $role]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => Role::Operator, 'is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $user = User::create($data);

        return redirect()->route('admin.users.index')->with('toast', "Akun {$user->username} dibuat.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);

        $self = $request->user()->is($user);
        $losesAdmin = $user->isAdmin() && ($data['role'] !== Role::Admin->value || ! $data['is_active']);
        if ($self && $losesAdmin) {
            throw ValidationException::withMessages(['role' => 'Anda tidak dapat menurunkan peran atau menonaktifkan akun sendiri.']);
        }
        if ($losesAdmin && User::otherActiveAdmins($user->id) === 0) {
            throw ValidationException::withMessages(['role' => 'Minimal harus ada satu admin aktif.']);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('toast', "Akun {$user->username} diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('toast', 'Anda tidak dapat menghapus akun sendiri.');
        }
        if ($user->isAdmin() && $user->is_active && User::otherActiveAdmins($user->id) === 0) {
            return back()->with('toast', 'Minimal harus ada satu admin aktif.');
        }
        $username = $user->username;
        $user->delete();

        return redirect()->route('admin.users.index')->with('toast', "Akun {$username} dihapus.");
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $request->merge(['username' => Str::lower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9._-]+$/', Rule::unique('users')->ignore($user?->id)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users')->ignore($user?->id)],
            'role' => ['required', Rule::enum(Role::class)],
            'is_active' => ['boolean'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], ['username.regex' => 'Nama pengguna hanya boleh huruf kecil, angka, titik, garis bawah, atau tanda hubung.'], [
            'name' => 'nama', 'username' => 'nama pengguna', 'role' => 'peran', 'password' => 'kata sandi',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
