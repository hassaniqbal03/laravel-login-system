@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>Edit Profile</h3>
    <form method="POST" action="{{ route('user.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Profile Picture</label><br>
            <img src="{{ asset('storage/' . $user->profile_picture) }}" width="100" class="mb-2 rounded">
            <input type="file" name="profile_picture" class="form-control">
        </div>
       <div class="mb-3">
    <label>Upload PDF</label>
    @if ($user->document)
        <iframe src="{{ asset('storage/' . $user->document) }}" width="100%" height="300px" class="mb-2"></iframe>
    @endif
    <input type="file" name="document" class="form-control" accept="application/pdf">
</div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
