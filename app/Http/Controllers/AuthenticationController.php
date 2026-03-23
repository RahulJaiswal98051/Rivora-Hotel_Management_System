<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class AuthenticationController extends Controller
{
      public function googlelogin(){

        return Socialite::driver('google')->redirect();
    }

    public function googleAuthentication() {
        $user = Socialite::driver('google')->user();
        $isUser = User::where('email', $user->email)->first();

        if ($isUser) {
            Auth::login($isUser);

            switch(Auth::user()->role){      
          case 'Admin':
              return redirect()->route('admin')->with('success', 'Login successfully');
        case 'Staff':
              return redirect()->route('staff.dashboard')->with('success', 'Login successfully');
        case 'User':
              return redirect()->route('user')->with('success', 'Login successfully');
        default:
              Auth::logout();
              return redirect()->route('login')->with('error', 'Invalid role assigned');
        }
        } else {
            // get the avatar URL from Google and save it to the profile field
            $avatarUrl = $user->getAvatar();
            // Improve image quality
             $avatarUrl = str_replace('s96-c', 's200-c', $avatarUrl);

            // Download image
            $response = Http::get($avatarUrl);

            if($response->successful()) {   
                $filename = date('YmdHis') . "_".Str::uuid() . '.jpg';
                Storage::disk('public')->put('profile/' . $filename, $response->body());
            } 

            $newUser = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'password' => Hash::make('str::random(10)'),
                'profile' => $filename ?? null,
                'role' => 'User',
            ]);

            // Send email verification notification
            $newUser->sendEmailVerificationNotification();
            
            Auth::login($newUser);
            return redirect()->route('user')->with('success', 'Login successfully');
        }
    }

//     public function store(Request $request){
    
//     $request->validate([
//     'name' => 'required',
//     'email' => 'required|email',
//     'gender' => 'required',
//     'password' => 'required|confirmed',
//     'password_confirmation' => 'required|same:password',
//     'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
// ]);


// if ($request->email) {
//     $user = User::where('email', $request->email)->first();
//     if ($user) {
//         return redirect(route('register'))->with('error', 'Email already exists');
//     }
// }

// $input['profile'] = null;
//        if ($image = $request->file('profile')) {
//     $profileImage = date('YmdHis') ."_". $image->getClientOriginalName();
//     $path = $image->storeAs('profile', $profileImage, 'public');
//     $input['profile'] = $profileImage;
// }
//          $user = new User;
//          $user->name = $request->name;
//          $user->email = $request->email;
//          $user->password = Hash::make($request->password);
//          $user->profile = $input['profile'];
//          $user->gender = $request->gender;
//          $user->save();
//          return redirect()-> route('login')-> with ('success', 'Registration successfully');
            
//     }
   
public function loginSubmit(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $credentials = $request->only('email','password');

    if (Auth::attempt($credentials)) {

    switch (Auth::user()->role) {

        case 'Admin':
            return redirect()->route('admin')
            ->with('success', 'Admin Login successfully');

        case 'Staff':
            return redirect()->route('staff.dashboard')
            ->with('success', 'Manager Login successfully');

        case 'User':
            return redirect()->route('user')
            ->with('success', 'User Login successfully');
            
        default:
            Auth::logout();
            return redirect()->route('login')
            ->with('error', 'Invalid role assigned');
        }
    }

    return back()->with('error', 'Invalid email or password')->withInput();
}

public function logout()
{
    Auth::logout();
    return redirect()->route('login')->with('success', 'Logout successfully');

}


}
