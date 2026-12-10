<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('public.contact', ['subjects' => Message::SUBJECTS]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot sederhana: bot biasanya mengisi kolom tersembunyi "website"
        if (filled($request->input('website'))) {
            return redirect()->route('contact')->with('sent', ['name' => '', 'email' => '', 'subject' => '']);
        }

        // Pesan sama persis dengan validasi sisi klien (Alpine `contactForm` di resources/js/app.js)
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', Rule::in(Message::SUBJECTS)],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar, contoh: nama@domain.com.',
            'email.max' => 'Email maksimal 150 karakter.',
            'subject.required' => 'Pilih perihal pesan.',
            'subject.in' => 'Pilih perihal dari daftar yang tersedia.',
            'body.required' => 'Pesan wajib diisi.',
            'body.min' => 'Pesan minimal 10 karakter.',
            'body.max' => 'Pesan maksimal 2.000 karakter.',
        ]);

        Message::create($data + ['ip' => $request->ip()]);

        return redirect()->route('contact')->with('sent', $data);
    }
}
