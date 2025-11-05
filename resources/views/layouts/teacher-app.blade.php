<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Teacher Dashboard')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin-bottom: 80px;
            /* space for floating bottom navbar */
            background: url("{{ asset('img/epamnhsBG.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            position: relative;
            min-height: 100vh;
        }

        /* Dark overlay */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            /* dark effect */
            z-index: -1;
        }

        /* Floating Top Navbar */
        .top-nav {
            position: fixed;
            top: 10px;
            left: 5%;
            right: 5%;
            background: #ffffff;
            border-radius: 15px;
            padding: 6px 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 1100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 2px solid #bf5091;
        }

        .top-nav .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: #bf5091;
        }

        .top-nav img {
            height: 30px;
            width: auto;
        }

        .top-nav .btn-outline-secondary {
            border-color: #bf5091;
            color: #bf5091;
        }

        .top-nav .btn-outline-secondary:hover {
            background: #bf5091;
            color: #fff;
        }

        .top-nav .btn-outline-danger {
            border-color: #dc3545;
        }

        /* Floating Bottom Navbar */
        .bottom-nav {
            position: fixed;
            bottom: 10px;
            left: 5%;
            right: 5%;
            background: #ffffff;
            border-radius: 20px;
            padding: 8px 20px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.15);
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 1000;
            border: 2px solid #bf5091;
        }

        .bottom-nav a {
            text-decoration: none;
            color: #6c757d;
            text-align: center;
            flex: 1;
            transition: color 0.2s ease-in-out;
        }

        .bottom-nav a.active,
        .bottom-nav a:hover {
            color: #bf5091;
        }

        .bottom-nav i {
            font-size: 20px;
            display: block;
        }

        .bottom-nav span {
            font-size: 12px;
        }

        .content-wrapper {
            padding-top: 80px;
            /* push content below floating top nav */
            color: #fff;
            /* make text readable on dark bg */
        }
    </style>
</head>

<body>

    <!-- Floating Top Navbar -->
    <div class="top-nav">
        <div class="brand">
            <img src="{{ asset('img/epamnhsLogo.png') }}" alt="Logo">
            <span>Teacher Portal</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="fw-semibold text-dark">Hi, {{ Auth::user()->fname }} {{ Auth::user()->lname }}!</span>
            <button class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-bell"></i>
            </button>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fa fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container content-wrapper">
        @yield('content')
    </div>

    <!-- Floating Bottom Navigation -->
    <div class="bottom-nav">
        <a href="{{ route('teacher.dashboard') }}"
            class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
            <i class="fa fa-home mt-1"></i>
            <span>Home</span>
        </a>

        <a href="{{ route('teacher.supplies') }}" class="{{ request()->routeIs('teacher.supplies') ? 'active' : '' }}">
            <i class="fa fa-box"></i>
            <span>Supplies</span>
        </a>

        <a href="{{ route('teacher.my-requests') }}"
            class="{{ request()->routeIs('teacher.my-requests') ? 'active' : '' }}">
            <i class="fa fa-file-alt"></i>
            <span>My Requests</span>
        </a>

        {{-- <a href="{{ route('teacher.profile') }}" class="{{ request()->routeIs('teacher.profile') ? 'active' : '' }}">
            <i class="fa fa-user"></i>
            <span>Profile</span>
        </a> --}}
    </div>



    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
