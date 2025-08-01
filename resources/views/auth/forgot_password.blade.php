@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h4>Forgot Password</h4>
    <form method="POST" action="{{ route('password.send.otp') }}">
        @csrf
        <input type="email" name="email" class="form-control" required placeholder="Enter your registered email">
        <button class="btn btn-primary mt-2">Send OTP</button>
    </form>
</div>
@endsection
