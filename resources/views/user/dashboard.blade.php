@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>Welcome, {{ auth()->user()->username }}</h3>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>DOB: {{ auth()->user()->dob }}</p>
    <p>Color: <span style="background: {{ auth()->user()->color }}; padding:5px 10px;">&nbsp;</span></p>

    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" class="mt-3 rounded" width="120" alt="Profile">

    <hr>

    <a href="{{ route('user.edit') }}" class="btn btn-primary">Edit Profile</a>
    <a href="{{ route('user.password.form') }}" class="btn btn-warning">Change Password</a>

    <form method="POST" action="{{ route('user.delete') }}" class="d-inline delete-form">
        @csrf
        <button type="submit" class="btn btn-danger">Delete Account</button>
    </form>
</div>
<p>Last Login: {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->format('d M Y h:i A') : 'Never' }}</p>

@endsection

@section('scripts')
<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Delete Account?',
            text: "This cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endsection

