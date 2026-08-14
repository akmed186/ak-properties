@extends('layouts.dashboard')

@section('title', 'Users')
@section('page_title', 'Users')

@section('content')
<div class="page-header">
    <h1>Users</h1>
    <p>Manage registered users and assign access roles.</p>
</div>

@if (session('success'))
    <div style="background:#eafaf1; border:1px solid #b6e7c8; color:#166534; padding:12px 15px; border-radius:8px; margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('users.store') }}" style="margin-bottom: 25px;">
    @csrf
    <div class="content-card">
        <h2>Add User</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 20px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color:#333;">Full Name</label>
                <input type="text" name="name" placeholder="Enter name" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:6px;" required>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color:#333;">Email</label>
                <input type="email" name="email" placeholder="user@gmail.com" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:6px;" required>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color:#333;">Password</label>
                <input type="password" name="password" placeholder="Password" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:6px;" required>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color:#333;">Role</label>
                <select name="role" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:6px;" required>
                    <option value="">Select Role</option>
                    @foreach (App\Models\Role::all() as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex; align-items:end;">
                <button type="submit" style="padding:12px 18px; background:#667eea; color:white; border:none; border-radius:6px; cursor:pointer; width:100%;">Save User</button>
            </div>
        </div>
    </div>
</form>

<div class="content-card">
    <h2>User List</h2>
    <table style="width:100%; border-collapse:collapse; margin-top:15px;">
        <thead>
            <tr style="background:#f4f5fa;">
                <th style="padding:12px; text-align:left; border-bottom:1px solid #ddd;">Name</th>
                <th style="padding:12px; text-align:left; border-bottom:1px solid #ddd;">Email</th>
                <th style="padding:12px; text-align:left; border-bottom:1px solid #ddd;">Role</th>
                <th style="padding:12px; text-align:left; border-bottom:1px solid #ddd;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td style="padding:12px; border-bottom:1px solid #ddd;">{{ $user->name }}</td>
                    <td style="padding:12px; border-bottom:1px solid #ddd;">{{ $user->email }}</td>
                    <td style="padding:12px; border-bottom:1px solid #ddd;">{{ $user->role?->name ?? 'No role' }}</td>
                    <td style="padding:12px; border-bottom:1px solid #ddd;">
                        <form method="POST" action="{{ route('users.delete', $user->id) }}" style="display:inline-block;">
                            @csrf
                            <button type="submit" style="padding:6px 12px; background:#ffeaea; color:#c62828; border:none; border-radius:5px; cursor:pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding:12px; text-align:center; color:#666;">No users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
