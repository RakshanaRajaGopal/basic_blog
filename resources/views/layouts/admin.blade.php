<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Dashboard</title>

    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <span class="nav-link">Welcome, {{ Auth::user()->name }}</span>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger btn-sm">Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link text-center">
            <span class="brand-text font-weight-light">My Blog</span>
        </a>

        <div class="sidebar">
            <nav>
                <ul class="nav nav-pills nav-sidebar flex-column">

                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('blogs.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-plus"></i>
                            <p>My Blogs</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('blogs.create') }}" class="nav-link">
                            <i class="nav-icon fas fa-plus"></i>
                            <p>Create Blog</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link text-warning">
                            <i class="nav-icon fas fa-database"></i>
                            <p>Blog Count: {{ session('blog_count', 0) }}</p>
                        </a>
                    </li>

                    <li class="nav-item">
    <a href="{{ route('blogs.trashed') }}" class="nav-link">
        <i class="nav-icon fas fa-trash"></i>
        <p>Deleted Blogs</p>
    </a>
</li>

                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper p-3">
        @yield('content')
    </div>

</div>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

</body>
</html>