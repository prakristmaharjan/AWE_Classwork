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
            <th>Set Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr @if($user->role == "superadmin") class="super" 
            @elseif($user->role == "admin") class="admin"     
            @elseif($user->role == "editor") class="editor"     
            @elseif($user->role == "user") class="user" @endif    
            >
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <form action="/users/{{$user->id}}/setrole" method="POST">
                        @method('PUT')
                        <select name="role">
                            <option disabled>--Select Role--</option>
                            <option value="superadmin" @if($user->role == "superadmin") selected="selected" @endif>superadmin</option>
                            <option value="admin" @if($user->role == "admin") selected="selected" @endif>admin</option>
                            <option value="editor" @if($user->role == "editor") selected="selected" @endif>editor</option>
                            <option value="user" @if($user->role == "user") selected="selected" @endif>user</option>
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