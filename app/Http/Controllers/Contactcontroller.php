<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Contact;
use Illuminate\Http\Request;



class Contactcontroller extends Controller
{
    public function create(Request $request){
        $incomingFields = $request->validate([
             'name' => 'required',
             'email' => 'required',
             'phone' => 'required'
        ]);
        Contact::create($incomingFields);
        return redirect('/contact')->with('success', 'contact was created successfully');
    }
    public function delete(Contact $contact){
        $contact->delete();
        return redirect('/contact')->with('success', 'contact was delete successfully');
    }
    public function edit_form(contact $contact){
        return view('edit',['contact' => $contact]);
    }
    public function edit(Contact $contact,Request $request){
        $incomingFields = $request->validate([
             'name' => 'required',
             'email' => 'required',
             'phone' => 'required'
    ]);
        $contact->update($incomingFields);
        return redirect('/contact')->with('success', 'contact was edit successfully');
    }
    public function search(Request $request){
            $groups = Group::all();
            $searchcontact = Contact::where('name','like','%'.$request->search.'%')->get();
            return view('contact',['contacts' => $searchcontact],['groups' => $groups]);
    }
    
    public function assign(Contact $contact,Request $request){
           $contact->group_id = $request['assign_group'];
           $contact->save();
           return redirect('/contact')->with('success', 'contact was assign successfully');
    }
    

}
