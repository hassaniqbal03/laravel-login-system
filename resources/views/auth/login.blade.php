@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <h3 class="text-center mb-4">User Login</h3>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.user') }}">
                @csrf
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
                
      <div class="text-center mt-3">
                <a href="{{ route('password.forgot') }}" class="d-block mb-2">Forgot Password?</a>
                <p class="mb-0">Don't have an account? <a href="{{ route('register.form') }}">Register here</a></p>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
