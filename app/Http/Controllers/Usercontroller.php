<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Contact;
use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    public function create(Request $request){
        $incomingFields = $request->validate([
           'title' => 'required'
        ]);
        Group::create($incomingFields);
        return redirect('/');
    }
    public function edit_form(Group $group){
         return view('edit_group',['group' => $group]);
    }
    public function edit(Group $group,Request $request){
            $incomingFields =  $request->validate([
           'title' => 'required'
            ]);
            $group->update($incomingFields);
            return redirect('/')->with('success', 'group was updat successfully');

    }

    public function delete(Group $group){
            $group->delete();
            return redirect('/')->with('success', 'group was delete successfully');
    }
    public function search(Request $request){
           $searchVA = Group::Where('title', 'like', '%' . $request->search . '%')->get();
           return view('home',['groups' => $searchVA ]);
           }
    public function assign_page(Group $group){
       return view('assign_group',['group' => $group]);
    }
    public function get_assind_contact($groupid){
        $group = Group::findOrFail($groupid);
        $contacts = Contact::where('group_id',$groupid)->with('group')->get();
        return view('assign_group',compact('contacts', 'group'));
    }
}
