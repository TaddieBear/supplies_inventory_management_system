<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'School Supplies Inventory')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Sidebar base */
        .sidebar {
            min-height: 100vh;
            background: #bf5091;
            /* pink sidebar */
            color: white;
            transition: all 0.3s ease;
            width: 240px;
            display: flex;
            flex-direction: column;
        }

        /* Logo */
        .sidebar .logo {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .sidebar .logo img {
            max-width: 150px;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed .logo img {
            max-width: 40px;
        }

        /* Nav list */
        .sidebar .nav {
            flex-grow: 1;
        }

         .secondary-nav a {
        position: relative;
    }
    
    .secondary-nav .badge {
        z-index: 1;
    }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #fff;
            font-weight: 500;
            border-radius: 10px;
            margin: 4px 8px;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link i {
            width: 20px;
            min-width: 20px;
            text-align: center;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .sidebar .nav-link span {
            flex-grow: 1;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar .nav-link.active {
            background: #e778c4;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            color: #fff;
            font-weight: 600;
        }

        /* Collapsed sidebar */
        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 12px;
            border-radius: 12px;
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar.collapsed .nav-link i {
            margin: 0;
            font-size: 1.3rem;
        }

        .sidebar.collapsed .nav-link.active {
            background: #e778c4;
            border-radius: 50%;
            padding: 12px;
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 10px auto;
        }

        /* Navbar */
        .content {
            transition: margin-left 0.3s ease;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: #bf5091;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar .navbar-brand {
            color: #fff !important;
        }

        .navbar .btn {
            border-color: #fff;
            color: #fff;
        }

        .navbar .btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .navbar .dropdown-toggle {
            color: #fff !important;
        }

        /* Footer */
        footer {
            background: #e75480;
            color: white;
            text-align: center;
            padding: 10px 0;
            margin-top: auto;
        }
    </style>
</head>

<body>
    <div class="d-flex flex-grow-1">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar p-3">
            <!-- Logo -->
            <div class="logo">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('img/epamnhsLogo.png') }}" alt="Logo" class="img-fluid">
                </a>
            </div>

            <!-- Nav items -->
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa fa-home"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.supplies.index') }}"
                        class="nav-link {{ request()->routeIs('admin.supplies.index') ? 'active' : '' }}">
                        <i class="fa fa-boxes"></i> <span>Supplies</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.staff.index') }}"
                        class="nav-link {{ request()->routeIs('admin.staff.index') ? 'active' : '' }}">
                        <i class="fa fa-users"></i> <span>Staff</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.requests.index') }}"
                        class="nav-link {{ request()->routeIs('admin.requests.index') ? 'active' : '' }}">
                        <i class="fa fa-clipboard-list"></i> <span>Requests</span>
                    </a>
                </li>

        
                {{-- <li class="nav-item">
                    <a href="{{ route('requests.logs') }}"
                        class="nav-link {{ request()->routeIs('requests.logs') ? 'active' : '' }}">
                        <i class="fa fa-history"></i> <span>Request Logs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('reports.index') }}"
                        class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                        <i class="fa fa-file-alt"></i> <span>Reports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('settings.index') }}"
                        class="nav-link {{ request()->routeIs('settings.index') ? 'active' : '' }}">
                        <i class="fa fa-cog"></i> <span>Settings</span>
                    </a>
                </li> --}}
            </ul>


        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg px-3">
                <button class="btn me-2" id="toggleSidebar">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand fw-bold" href="#">School Supplies</a>
                <div class="ms-auto d-flex align-items-center">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                            data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle fa-lg me-2"></i>
                            {{ (Auth::user()->fname ?? '') . ' ' . (Auth::user()->lname ?? '') ?: Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            {{-- <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li> --}}
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>

                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="p-4 flex-grow-1">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer>
                <p class="mb-0">&copy; {{ date('Y') }} School Supplies Inventory Management System</p>
            </footer>
        </div>
    </div>
    <!-- jQuery & DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleSidebar = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        toggleSidebar.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    </script>
    
    
    @stack('scripts')  <!-- ADD THIS LINE -->

</body>

</html>
