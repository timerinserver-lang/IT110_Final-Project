<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class InboxController extends Controller
{
    /**
     * Display all contact messages submitted from the public portfolio.
     */
    public function index(): Response
    {
        $messages = ContactMessage::query()
            ->latest()
            ->get(['id', 'name', 'email', 'message', 'read_at', 'created_at', 'updated_at']);

        return Inertia::render('admin/Inbox', [
            'messages' => $messages,
        ]);
    }

    /**
     * Mark a contact message as read.
     */
    public function markAsRead(ContactMessage $contactMessage): RedirectResponse
    {
        if ($contactMessage->read_at === null) {
            $contactMessage->update([
                'read_at' => now(),
            ]);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Message marked as read.',
        ]);

        return to_route('admin.inbox.index');
    }

    /**
     * Delete a contact message from the inbox.
     */
    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Message deleted.',
        ]);

        return to_route('admin.inbox.index');
    }
}
