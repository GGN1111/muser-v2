<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Save a message sent from the public contact form.
     */
    public function store(Request $request)
    {
        ContactMessage::create($request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
        ]));

        return redirect('/contact')->with('status', 'Thanks, your message was sent.');
    }

    /**
     * Admin inbox.
     */
    public function adminIndex()
    {
        return view('admin-messages', ['messages' => ContactMessage::latest()->get()]);
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return redirect('/admin/messages');
    }
}
