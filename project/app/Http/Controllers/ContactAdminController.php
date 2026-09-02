<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class ContactAdminController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->get();

        return view('contacts.index', ['contacts' => $contacts]);
    }

    public function show(Contact $contact)
    {
        $contact->update(['read_unread' => true]);

        return view('contacts.contact', ['contact' => $contact]);
    }

    public function delete(Contact $contact)
    {
        $contact->delete();

        return redirect(route('contacts.index'))->with('success', 'Сообщение удалено');
    }
}
