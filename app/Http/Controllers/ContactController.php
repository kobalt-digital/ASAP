<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateContractRequest;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::all();

        return view('contacts.index', [
            'contacts' => $contacts
        ]);
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(CreateContractRequest $request)
    {
        Contact::create($request->validated());

        return redirect()->route('contacts');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('contacts');
    }
}
