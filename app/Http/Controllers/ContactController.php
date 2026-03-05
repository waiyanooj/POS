<?php

namespace App\Http\Controllers;

use App\Models\Contact;


class ContactController extends Controller
{
    public function contactUser(){

        $contact_user = Contact::orderBy('created_at','desc')->get();
        return view('admin_view/contactUser/contact', compact('contact_user'));
    }

    public function message($id){
         $contact_detail = Contact::select('contacts.*', 'users.id', 'users.name', 'users.profile', 'users.provider','users.email')
                        ->leftJoin('users', 'contacts.user_id' , '=' , 'users.id')
                        ->where('contacts.id',$id)
                        ->first();


        return view('admin_view/contactUser/message' , compact('contact_detail'));
    }

    public function delete($id){
        Contact::destroy($id);

        return back();
    }

}
