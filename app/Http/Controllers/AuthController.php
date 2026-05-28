<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Registration;

class AuthController extends Controller
{
   public function storeRegisterData(Request $r)
    {
        $r->validate([
            'fullname'=>'required|min:3|max:30|regex:/^[A-Z ]+$/',
            'email'=>'required|email|unique:login,Email',
            'phone'=>'required|digits:10|unique:login,Phone',
            'password'=>'required|min:6|max:10|regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*?&]+$/',
        ]);

        $reg = new Registration();
        $reg->Full_Name = strtoupper($r->fullname);
        $reg->Email = $r->email;
        $reg->Phone = $r->phone;
        // $reg->Password = Hash::make($r->password);
        $reg->Password = $r->password; 

        $registration = $reg->save();

        if ($registration) 
        {
            return redirect('/');
        } 
        else 
        {
            return "something went wrong";
        }
    }

    // ---------------Login---------------
   public function Login(Request $r)
    {
        $r->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // find user
        $user = Registration::where('Email', $r->email)->first();

        if ($user) 
        {
            // since you are storing plain password
            // if (Hash::check($r->password, $user->Password))
            if ($user->Password == $r->password) 
            {
                //  SAVE USER IN SESSION
                session(['user' => $user->Full_Name]);
                return redirect('/lay');
            }
            else 
            {
                return back()->with('error', 'Wrong password');
            }
        } 
        else 
        {
            return back()->with('error', 'Email not found');
        }
    }
}
