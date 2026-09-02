<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class ContactAdminController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->get();

        return view('contacts.contact', ['contacts' => $contacts]);
    }

    public function show(Contact $contact)
    {
        $contact->update(['is_read' => true]);

        return view('contacts.contact', ['contact' => $contact]);
    }

    public function delete(Contact $contact)
    {
        $contact->delete();

        return redirect(route('contacts.index'))->with('success', 'Сообщение удалено');
    }
}
