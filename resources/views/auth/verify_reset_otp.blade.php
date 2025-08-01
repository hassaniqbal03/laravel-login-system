@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h4>Enter OTP</h4>
    <form method="POST" action="{{ route('password.otp.verify') }}">
        @csrf
        <input type="number" name="otp" class="form-control" required placeholder="Enter OTP">
        <button class="btn btn-success mt-2">Verify OTP</button>
    </form>
</div>
@endsection
