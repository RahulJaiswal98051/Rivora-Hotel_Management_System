<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function signupSubmit(request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8|same:password',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

if ($request->hasFile('profile')) {
                $profileImage = date('YmdHis') ."_". $request->file('profile')->getClientOriginalName();
                Storage::disk('public')->putFileAs('profile', $request->file('profile'), $profileImage);
                $profileName = $profileImage;
            }

    $user = User::updateOrCreate([
        'email' => $request->email,
         ], 
         [
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'profile' => $profileName ?? null,
        ]);

    // Send email verification notification
    $user->sendEmailVerificationNotification();

        return redirect()->route('login')->with('success', 'Registration successfully! Check your email to verify your account.');
    }

    
    public function index(Request $request)
    {
        $query = User::latest();
        $users = $query->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'nullable|string|max:50',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $profileName = null;
        if ($request->hasFile('profile')) {
            $profileImage = date('YmdHis') ."_". $request->file('profile')->getClientOriginalName();
            Storage::disk('public')->putFileAs('profile', $request->file('profile'), $profileImage);
            $profileName = $profileImage;
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'profile' => $profileName,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'nullable|string|max:50',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $profileName = $user->profile;
        if ($request->hasFile('profile')) {
            if ($user->profile && Storage::disk('public')->exists('profile/'.$user->profile)) {
                Storage::disk('public')->delete('profile/'.$user->profile);
            }
            $profileImage = date('YmdHis') ."_". $request->file('profile')->getClientOriginalName();
            Storage::disk('public')->putFileAs('profile', $request->file('profile'), $profileImage);
            $profileName = $profileImage;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
$user->role = $request->role ?: $user->role ?: 'user';
        $user->profile = $profileName;
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->profile && Storage::disk('public')->exists('profile/'.$user->profile)) {
            Storage::disk('public')->delete('profile/'.$user->profile);
        }
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
