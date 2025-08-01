@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Hello Admin </h2>
    <p>You’re logged in as: <strong>{{ $admin->email }}</strong></p>

    <a href="{{ route('admin.users') }}" class="btn btn-primary mt-3">Manage All Users</a>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="btn btn-danger mt-3">Logout</button>
    </form>
</div>
@endsection
