@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>Change Password</h3>
    <form method="POST" action="{{ route('user.password.update') }}">
        @csrf

        <div class="mb-3">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required>
            <small>Password must be at least 8 characters, contain uppercase, lowercase, and special character.</small>
        </div>

        <button class="btn btn-primary">Change Password</button>
    </form>
</div>
@endsection
