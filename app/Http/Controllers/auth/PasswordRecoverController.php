<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordRecoverController extends Controller
{
    //render forgotpassword page 
    public function index() {
        return view('AUTHENT.forgotpassword');
    }


    public function sendlink(Request $request) {
        
     //validation 
     $email = $request->validate([
        'email' => 'required|email' , 
     ]); 

    $status = Password::sendResetLink(
        $request->only('email') ,
    );

    return back()->with('status', __($status));
     
    }


    //reset
    public function reset(Request $request , $token) {
     
     $email = $request->email;
     return view('AUTHENT.updatepassword', compact(['token' , 'email']));
    }

    public function updatepassword (Request $request) {

    //validation of update_input
    $update_input = $request->validate([
     
      'token' => 'required' ,
      'email' => 'required|email' , 
      'password' => 'required|min:8|confirmed', 
    ]);

    $status = Password::reset(
        $request->only('token' ,'email' , 'password' , 'password_confirmation') ,

        function ($user, $password) {
        $user->password = bcrypt($password);
        $user->save();
    }
    );
 if ($status == Password::PASSWORD_RESET) {

        return back()->with(
            'success',
            'Password changed successfully!'
        );

    } else {

        return back()->with('status', __($status));
    }
}
}
