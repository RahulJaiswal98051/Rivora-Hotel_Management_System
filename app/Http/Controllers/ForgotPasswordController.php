<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;    
use App\Models\User;


class ForgotPasswordController extends Controller
{
    // forgot password form
    public function forgotPasswordform(){
        return view('forgotPassword.forgotPassword');
    }


    // forgot Password submit
    public function forgotPasswordSubmit(Request $request){
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Delete existing token for this email if exists
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
        
        Mail::send('mail.forgotPassword', ['token' => $token, 'email' => $request->email], function($message) use($request){
            $message->to($request->email);
            $message->subject('Password Reset Request');
        });

        return redirect()->route('login')->with('success', 'Password reset link has been sent to your Email');
    }

    // reset Password form
     public function resetPassword($token ){
        return view('forgotPassword.resetPassword', ['token' => $token]);
    }


    // reset password submit
        public function resetPasswordSubmit(Request $request)
{
    $request->validate([
        'token' => 'required',
        'password' => 'required|confirmed|min:6',
    ]);

    $reset = DB::table('password_reset_tokens')
        ->where('token', $request->token)
        ->first();

    if (!$reset) {
        return back()->with('error', 'Invalid or expired token');
    }

    if (Carbon::parse($reset->created_at)->addMinutes(10)->isPast()) {
        return back()->with('error', 'Token expired');
    }

    User::where('email', $reset->email)
        ->update([
            'password' => Hash::make($request->password)
        ]);

    DB::table('password_reset_tokens')
        ->where('email', $reset->email)
        ->delete();

    return redirect()->route('login')
        ->with('success', 'Password reset successfully');
}
}
