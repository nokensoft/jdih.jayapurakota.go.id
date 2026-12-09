<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Pengaturan situs (khusus admin): kontak yang tampil di topbar, footer, dan halaman Kontak. */
class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['site' => Setting::site()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
        ], [], ['phone' => 'telepon', 'email' => 'email', 'address' => 'alamat']);

        Setting::store($data);

        return redirect()->route('admin.settings')->with('toast', 'Pengaturan disimpan.');
    }
}
