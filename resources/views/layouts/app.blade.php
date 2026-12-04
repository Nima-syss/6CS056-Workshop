
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">


<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">
            Training Institute
        </a>

        <div class="navbar-nav ms-auto">

            @guest
                <a class="nav-link" href="{{ route('register') }}">
                    Register
                </a>

                <a class="nav-link" href="{{ route('login') }}">
                    Login
                </a>
            @endguest

            @auth
                <a class="nav-link" href="{{ route('courses.index') }}">
                    Courses
                </a>

                <a class="nav-link" href="{{ route('students.index') }}">
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf

                    <button type="submit" class="nav-link btn btn-link">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>


<main class="container py-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
