<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page: @yield('pagetitle')</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }

        #nav {
            display: flex;
            gap: 16px;
            margin: 0;
            padding: 12px 20px;
            list-style: none;
        }

        #nav li {
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 8px 10px;
            text-align: left;
        }

        #footer {
            margin-top: 20px;
            padding: 12px 20px;
            text-align: center;
        }
        .super td{font-weight: bold; background-color: cyan;}
        .admin td{background-color: yellow;}
        .editor td{background-color: pink;}
        .user td{background-color: lime;}
    </style>
</head>
<body>
    <div class="container">
        <ul id="nav">
            <li><a href="/">Home</a></li>
            <li><a href="/books">All Books</a></li>
            <li><a href="/addbook">Add Book</a></li>
            <li><a href="/users">Manage Users</a></li>
            @guest
            <li><a href="#">Login</a></li>
            <li><a href="#">Register</a></li>
            @endguest
            @auth
            <li>
                <a href="#"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>

                <form id="logout-form" action="{{route ('logout')}}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
            @endauth
        </ul>
    </div>
    <main class="container">
        @section('content')
        @show
    </main>
    <div id="footer">
        <p>&copy; 2026 | Test Project</p>
    </div>
</body>
</html>