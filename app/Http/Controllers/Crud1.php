<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Contact;

class Crud1 extends Controller
{
     public function index(){
        $data=Contact::get();
        return view('contactentry',compact('data'));
        

    }
    public function create(Request $request){
        $name=$request->post('txtName');
        $email=$request->post('txtEmail');
        $mobile=$request->post('txtMobile');
        Contact::insert(['name'=>$name,'email'=>$email,'mobile'=>$mobile]);
        return redirect()->back()->with('success', 'Contact saved successfully!');

    }
    public function delete_contact(Request $request,$id){
       Contact::where('id',$id)->delete();
        return redirect()->back()->with('success', 'Contact Deleted !');
    }
    public function edit_contact(Request $request,$id){
       $data=Contact::where('id',$id)->first();
       return view('update',compact('data'));
    
    }
    public function updatedata(Request $request){
        $name=$request->post('txtName');
        $email=$request->post('txtEmail');
        $mobile=$request->post('txtMobile');
        $id=$request->post('txtId');
        Contact::where('id',$id)->update(['name'=>$name,'email'=>$email,'mobile'=>$mobile]);
        return redirect('/')->with('success','Contact Updated successfully!');
    }

}
