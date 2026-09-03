<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestContact;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact(){
        return view("pages.contact");
    }

    public function store(RequestContact $request){
        $data = $request->validated();
        Contact::create($data);
        return redirect()->route("contact")->with('success', 'Your Message Sent To Our Contact Group');
    }
}
