@extends('admin.layout')

@section('title', 'Edit User')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Edit User: {{ $user->name }}</h2>
        <a href="{{ route('users.index') }}" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left mr-1"></i> Back to list
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Name</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Password (leave blank to keep current)</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="password" type="password" name="password">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="role">Role</label>
            <select class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="role" name="role">
<option value="user" {{ (old('role', trim($user->role ?? '')) ?? 'user') == 'user' ? 'selected' : '' }}>User</option>
<option value="admin" {{ (old('role', trim($user->role ?? '')) ?? 'user') == 'admin' ? 'selected' : '' }}>Admin</option>
<option value="staff" {{ (old('role', trim($user->role ?? '')) ?? 'user') == 'staff' ? 'selected' : '' }}>Staff</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="profile">Profile Image</label>
            @if($user->profile)
                <div class="mb-2">
                    <img src="{{ asset('storage/profile/'.$user->profile) }}" alt="Current Profile" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                </div>
            @endif
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="profile" type="file" name="profile" accept="image/*">
        </div>

        <div class="flex items-center justify-end">
            <button class="btn-admin btn-admin-primary px-6" type="submit">
                <i class="fas fa-save mr-2"></i> Update User
            </button>
        </div>
    </form>
</div>
@endsection
