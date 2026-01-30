<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class DeletecustomerController extends Controller
{
    public function delete($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete(); 

        return redirect()->route('viewcontact')->with('success', 'Contact deleted successfully.');
    }
}
