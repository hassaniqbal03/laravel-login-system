@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>All Registered Users</h3>

    <form method="GET" action="{{ route('admin.users') }}" class="row mb-4">
        <div class="col-md-10">
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search by username or email...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-dark w-100">Search</button>
        </div>
    </form>

    <a href="{{ route('admin.export.users') }}" class="btn btn-success mb-3 float-end">
        Export to Excel (CSV)
    </a>

    @if($users->count())
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>DOB</th>
                <th>Registered At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->dob }}</td>
                <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form method="POST" action="{{ route('admin.user.delete', $user->id) }}" class="delete-form d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger delete-btn">Delete</button>
                    </form>

                    <a href="{{ route('admin.serve.file', ['type' => 'profile', 'user' => $user->id]) }}" class="btn btn-sm btn-info">Profile Pic</a>

                    <a href="{{ route('admin.serve.file', ['type' => 'document', 'user' => $user->id]) }}" class="btn btn-sm btn-warning">PDF</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Pagination --}}
    {{ $users->withQueryString()->links() }}
    @else
        <div class="alert alert-info">No users found.</div>
    @endif
</div>
@endsection

{{-- SweetAlert Script --}}
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to undo this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
