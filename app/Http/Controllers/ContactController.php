<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\Message;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(ContactMessageRequest $request)
    {
        Message::create($request->validated());

        return redirect()->route('contact.create')
            ->with('success', 'Thank you! Your message has been sent to the Head of Department.');
    }
}
