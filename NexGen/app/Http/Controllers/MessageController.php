<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|numeric',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = new Message();
        $contact->name = $request->input('name');
        $contact->number = $request->input('number');
        $contact->email = $request->input('email');
        $contact->subject = $request->input('subject');
        $contact->message = $request->input('message');
        $contact->save();

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    public function show()
    {
        $messages = Message::all();
        return view('admin.Users', compact('messages'));
    }
}
