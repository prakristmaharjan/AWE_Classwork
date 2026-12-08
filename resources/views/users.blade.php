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
                <td>
                    <form action="/users/{{$user->id}}/setrole" method="POST">
                        @method('PUT')
                        <select name="role">
                            <option disabled>--Select Role--</option>
                            <option value="1">superadmin</option>
                            <option value="2">admin</option>
                            <option value="3">editor</option>
                        </select>
                        <button type="submit">SET</button>
                    </form>
                </td>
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