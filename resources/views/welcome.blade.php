<!DOCTYPE html>
<html>
    <head>
        <title>Warehouse Management System</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <nav class="navbar navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">Warehouse</a>
                <a href="{{ route('logout') }}"
                onclick="event.preventDefault();document.getElementById('logout-form').submit()"
                class="btn btn-danger btn-sm">Logout</a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
            </div>
        </nav>

        <div class="container">
            @yield('content')   
    </body>
</html>