@extends('layouts.app') {{-- if using layout --}}
@section('content')
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <h4 class="text-center mb-4">Verify OTP</h4>

            @if(session('message'))
                <div class="alert alert-info">{{ session('message') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.verify-form') }}">
                @csrf
                <div class="mb-3">
                    <label>Enter OTP</label>
                    <input type="text" name="otp" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success w-100 mb-2">Verify</button>
            </form>

            <form method="POST" action="{{ route('register.resend-otp') }}">
                @csrf
                <button type="submit" class="btn btn-secondary w-100">Resend OTP</button>
            </form>
        </div>
    </div>
</div>
@endsection

