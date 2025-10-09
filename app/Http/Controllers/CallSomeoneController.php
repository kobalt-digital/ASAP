<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class CallSomeoneController extends Controller
{
    public function index()
    {
        $contacts = Contact::all();

        return view('sos', [
            'contacts' => $contacts
        ]);
    }
}
