@extends('layout.app')

@section('pagetitle','Users')

@section('content')
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <a href="/users/{{ $user->id }}/edit">Edit</a>
                    |
                    <a href="/users/{{ $user->id }}/delete">Delete</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection