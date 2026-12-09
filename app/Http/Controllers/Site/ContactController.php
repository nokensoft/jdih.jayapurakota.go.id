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

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', Rule::in(Message::SUBJECTS)],
            'body' => ['required', 'string', 'max:2000'],
        ], [], [
            'name' => 'nama lengkap', 'email' => 'email', 'subject' => 'perihal', 'body' => 'pesan',
        ]);

        Message::create($data + ['ip' => $request->ip()]);

        return redirect()->route('contact')->with('sent', $data);
    }
}
