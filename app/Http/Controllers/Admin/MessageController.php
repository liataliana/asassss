<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status');

        $messages = ContactMessage::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('subject', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, ['unread', 'read'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $unreadCount = ContactMessage::where('status', 'unread')->count();

        return view('admin.messages.index', compact('messages', 'search', 'status', 'unreadCount'));
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === 'unread') {
            $message->update(['status' => 'read']);
        }

        $message->load('user');

        return view('admin.messages.show', compact('message'));
    }

    public function toggleStatus(ContactMessage $message): RedirectResponse
    {
        $newStatus = $message->status === 'read' ? 'unread' : 'read';
        $message->update(['status' => $newStatus]);

        $label = $newStatus === 'read' ? 'Sudah Dibaca' : 'Belum Dibaca';

        return back()->with('success', 'Status pesan berhasil diubah menjadi "' . $label . '".');
    }
}
