<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Pesan dari formulir Kontak (admin & operator). */
class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $filter = in_array($request->query('filter'), ['baru', 'dibaca'], true) ? $request->query('filter') : null;
        $q = trim((string) $request->query('q'));

        $messages = Message::query()
            ->when($filter === 'baru', fn ($x) => $x->whereNull('read_at'))
            ->when($filter === 'dibaca', fn ($x) => $x->whereNotNull('read_at'))
            ->when($q !== '', function ($x) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $x->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)
                    ->orWhere('subject', 'like', $like)->orWhere('body', 'like', $like));
            })
            ->latest()
            ->paginate(15)->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'filter' => $filter,
            'q' => $q,
            'unread' => Message::whereNull('read_at')->count(),
        ]);
    }

    public function toggleRead(Message $message): RedirectResponse
    {
        $message->update(['read_at' => $message->read_at ? null : now()]);

        return back()->with('toast', $message->read_at ? 'Pesan ditandai sudah dibaca.' : 'Pesan ditandai belum dibaca.');
    }

    public function readAll(): RedirectResponse
    {
        $n = Message::whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('toast', "{$n} pesan ditandai sudah dibaca.");
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return back()->with('toast', 'Pesan dihapus.');
    }
}
