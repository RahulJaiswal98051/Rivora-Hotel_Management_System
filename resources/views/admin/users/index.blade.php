@extends('admin.layout')

@section('title', 'Manage Users')

@section('content')
<div class="data-table">
    <div class="table-header">
        <h3>All Users</h3>
        <div>
            <a href="{{ route('users.create') }}" class="btn-admin btn-admin-primary">
                <i class="fas fa-plus"></i> Add New User
            </a>
        </div>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success m-3 alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        @if($user->profile)
                            <img src="{{ asset('storage/profile/'.$user->profile) }}" alt="Profile" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        @else
                            <div class="user-avatar" style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-user"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role == 'admin' ? 'badge-served' : 'badge-pending' }}">
                            {{ ucfirst($user->role ?? 'User') }}
                        </span>
                    </td>
                    <td class="text-right min-w-[120px]">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn-admin btn-admin-primary text-xs px-3 py-1.5 inline-flex items-center gap-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-1 btn-admin btn-admin-danger text-xs px-3 py-1.5 inline-flex items-center gap-1" onclick="return confirm('Are you sure you want to delete this user?');">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No users found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
