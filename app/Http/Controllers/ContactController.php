<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Mail\ContactQueryMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
public function index(){
    $contacts = Contact::all();
    // return $contacts;
    return view('admin.contact.index', compact('contacts'));
}

public function rejected(){
    $contacts = Contact::all();
    // return $contacts;
    return view('admin.contact.rejected', compact('contacts'));
}
public function Approved(){
    $contacts = Contact::all();
    // return $contacts;
    return view('admin.contact.approved', compact('contacts'));
}

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            "message" => 'required',
        ]);

        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' =>  $request->message
        ]);
 if($contact){
        // Mail Send
        $mailData = [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ];

        Mail::to('contact@printandink.online')->send(new ContactQueryMail($mailData));

        return redirect()->back()->with('success', 'Request submitted successfully, we will get back to you soon.');
    }else{
        return redirect()->back()->with('error', 'Request not submitted, please try again!');
    }
    }

    public function view($id){
        $contacts = Contact::find($id);
        // return $contact;
        return view('admin.contact.view', compact('contacts'));
    }

    public function update(Request $request, $id){
        $contacts = Contact::find($id);
         if (!$contacts) {
        return redirect()->back()->with('error', 'Contact not found');
    }

        $contacts->status = $request->status;
        $contacts->admin_action = $request->admin_action;

        if($contacts->save()){
            return redirect()->back()->with('success', 'Updated successfully');
        }else{
            return redirect()->back()->with('error', 'Sorry! Not updated');
        }

    }
}
