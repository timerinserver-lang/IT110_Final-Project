<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ContactMessageController extends Controller
{
    /**
     * Store a new message submitted from the public portfolio contact form.
     */
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Message sent! Thank you for reaching out.',
        ]);

        return back();
    }
}
