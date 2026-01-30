<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class ViewcustomerController extends Controller
{
    public function viewcontact()
    {
        // ASCENDING ORDER
        $contacts = Contact::orderBy('id', 'ASC')->get();

        return view('view_customer', compact('contacts'));
    }
}
