<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;

use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',

        ]);
        ContactMessage::create($validate);
        return redirect()->back()->with('success', 'Your message has been sent');
    }
    public function index()
    {
        $messages = ContactMessage::latest()->get();
        return view('admin.messages.index',compact('messages'));
    }
    public function show(ContactMessage $message)
    {
        $message->update(['is_read'=>true]);
        return view('admin.messages.show', compact('message'));
    }
    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('messages.index')->with('success', 'Message deleted successfully');
    }
}
