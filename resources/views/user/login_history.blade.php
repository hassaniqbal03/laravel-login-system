@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>Login History</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>IP Address</th>
                <th>User Agent</th>
                <th>Login Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->ip_address }}</td>
                <td>{{ $log->user_agent }}</td>
                <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
