@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h4>Set New Password</h4>
    <form method="POST" action="{{ route('password.reset.update') }}">
        @csrf
        <input type="password" name="new_password" class="form-control" required placeholder="New Password">
        <small>Password must be at least 8 characters with upper/lower/special char.</small>
        <button class="btn btn-warning mt-2">Reset Password</button>
    </form>
</div>
@endsection
