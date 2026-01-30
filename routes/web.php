<?php
use App\Models\Group;
use App\Models\Contact;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usercontroller;
use App\Http\Controllers\Contactcontroller;


Route::get('/', function () {
    $groups = Group::all();
    return view('home',['groups' => $groups]);
});
Route::post('/create_group',[Usercontroller::class,'create']);
Route::post('/delete_group/{group}',[Usercontroller::class,'delete']);
Route::get('/edit_group/{group}',[Usercontroller::class,'edit_form']);
Route::post('/edit_group/{group}',[Usercontroller::class,'edit']);
Route::post('/search',[Usercontroller::class,'search']);
Route::get('/assing_group/{group}',[Usercontroller::class,'assign_page']);
Route::get('/assing_group/{group}',[Usercontroller::class,'get_assind_contact']);



Route::post('/create_contacts',[Contactcontroller::class,'create']);

Route::get('/contact',function(){
    $contacts = Contact::all();
    $groups = Group::all();
    return view('contact',['contacts' => $contacts],['groups' => $groups]);
});

Route::post('delete_contact/{contact}',[Contactcontroller::class,'delete']);
Route::get('/edit/{contact}',[Contactcontroller::class,'edit_form']);
Route::post('/edit_contact/{contact}',[Contactcontroller::class,'edit']);
Route::post('/search_contact',[Contactcontroller::class,'search']);
Route::post('/assign/{contact}',[Contactcontroller::class,'assign']);












