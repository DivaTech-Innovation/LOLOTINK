<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    // FRONTEND
    public function store(Request $request)
    {
        Contact::create($request->all());

        return redirect()->back()
            ->with('success', 'Message sent successfully');
    }

    // ADMIN
    public function admin()
    {
        $messages = Contact::latest()->get();

        return view('admin.messages.index', compact('messages'));
    }

    public function destroy($id)
    {
        Contact::destroy($id);

        return redirect()->back();
    }
}