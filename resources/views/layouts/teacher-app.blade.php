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
<<<<<<< HEAD
            margin-bottom: 40px;
=======
            margin-bottom: 80px;
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            background: url("{{ asset('img/epamnhsBG.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            position: relative;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: -1;
        }

        /* Floating Top Navbar */
        .top-nav {
            position: fixed;
            top: 10px;
            left: 5%;
            right: 5%;
            background: #f4f1f1ff;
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
            position: relative;
        }

        .top-nav .btn-outline-secondary:hover {
            background: #bf5091;
            color: #fff;
        }

        .top-nav .btn-outline-danger {
            border-color: #dc3545;
        }

        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Notification Dropdown */
        .notification-dropdown {
            position: absolute;
            top: 60px;
            right: 80px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            width: 350px;
            max-height: 450px;
            overflow-y: auto;
            display: none;
            z-index: 1200;
            border: 2px solid #bf5091;
        }

        .notification-dropdown.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notification-header {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-header h6 {
            margin: 0;
            color: #bf5091;
            font-weight: bold;
        }

        .mark-all-read {
            font-size: 12px;
            color: #6c757d;
            cursor: pointer;
            text-decoration: none;
        }

        .mark-all-read:hover {
            color: #bf5091;
        }

        .notification-item {
            padding: 12px 15px;
            border-bottom: 1px solid #f1f1f1;
            cursor: pointer;
            transition: background 0.2s;
            position: relative;
        }

        .notification-item:hover {
            background: #f8f9fa;
        }

        .notification-item.unread {
            background: #fff5f9;
        }

        .notification-item.unread::before {
            content: "";
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            background: #bf5091;
            border-radius: 50%;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 16px;
        }

        .notification-icon.success {
            background: #d4edda;
            color: #28a745;
        }

        .notification-icon.warning {
            background: #fff3cd;
            color: #ffc107;
        }

        .notification-icon.info {
            background: #d1ecf1;
            color: #17a2b8;
        }

        .notification-icon.danger {
            background: #f8d7da;
            color: #dc3545;
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        .notification-text {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 3px;
        }

        .notification-time {
            font-size: 11px;
            color: #adb5bd;
        }

        .notification-empty {
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }

        .notification-empty i {
            font-size: 40px;
            margin-bottom: 10px;
            opacity: 0.5;
        }

<<<<<<< HEAD
        /* Secondary Navigation - Now at top below main nav */
        .secondary-nav {
=======
        /* Floating Bottom Navbar */
        .bottom-nav {
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            position: fixed;
            top: 65px;
            left: 5%;
            right: 5%;
            background: #f3d8d8ff;
            border-radius: 15px;
            padding: 8px 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 1000;
            border: 2px solid #bf5091;
        }

        .secondary-nav a {
            text-decoration: none;
            color: #6c757d;
            text-align: center;
            flex: 1;
            transition: color 0.2s ease-in-out;
            padding: 5px;
        }

        .secondary-nav a.active,
        .secondary-nav a:hover {
            color: #bf5091;
        }

        .secondary-nav i {
            font-size: 20px;
            display: block;
        }

        .secondary-nav span {
            font-size: 12px;
            display: block;
            margin-top: 3px;
        }

        .content-wrapper {
<<<<<<< HEAD
            padding-top: 140px;
=======
            padding-top: 80px;
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
            color: #fff;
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
            <button class="btn btn-outline-secondary btn-sm position-relative" id="notificationBtn">
                <i class="fa fa-bell"></i>
                <span class="notification-badge" id="notificationBadge" style="display: none;">0</span>
            </button>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fa fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Secondary Navigation (moved from bottom) -->
    <div class="secondary-nav">
=======
    <!-- Notification Dropdown -->
    <div class="notification-dropdown" id="notificationDropdown">
        <div class="notification-header">
            <h6><i class="fa fa-bell me-2"></i>Notifications</h6>
            <a href="#" class="mark-all-read" id="markAllRead">Mark all as read</a>
        </div>
        <div id="notificationList">
            <!-- Notifications will be loaded here -->
            <div class="notification-empty">
                <i class="fa fa-bell-slash"></i>
                <p>No notifications yet</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container content-wrapper">
        @yield('content')
    </div>

    <!-- Floating Bottom Navigation -->
    <div class="bottom-nav">
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        <a href="{{ route('teacher.dashboard') }}"
            class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
            <i class="fa fa-home"></i>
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

<<<<<<< HEAD
        <a href="{{ route('teacher.cart') }}"
   class="{{ request()->routeIs('teacher.cart') ? 'active' : '' }}">
    <i class="fa-solid fa-cart-shopping"></i>
    <span>My Cart</span>
</a>


=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
        <a href="{{ route('teacher.profile') }}" class="{{ request()->routeIs('teacher.profile') ? 'active' : '' }}">
            <i class="fa fa-user"></i>
            <span>Profile</span>
        </a>
    </div>

<<<<<<< HEAD
    <!-- Notification Dropdown -->
    <div class="notification-dropdown" id="notificationDropdown">
        <div class="notification-header">
            <h6><i class="fa fa-bell me-2"></i>Notifications</h6>
            <a href="#" class="mark-all-read" id="markAllRead">Mark all as read</a>
        </div>
        <div id="notificationList">
            <!-- Notifications will be loaded here -->
            <div class="notification-empty">
                <i class="fa fa-bell-slash"></i>
                <p>No notifications yet</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container content-wrapper">
        @yield('content')
    </div>

=======
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Notification System
        document.addEventListener('DOMContentLoaded', function() {
            const notificationBtn = document.getElementById('notificationBtn');
            const notificationDropdown = document.getElementById('notificationDropdown');
            const notificationBadge = document.getElementById('notificationBadge');
            const notificationList = document.getElementById('notificationList');
            const markAllReadBtn = document.getElementById('markAllRead');

            // Toggle notification dropdown
            notificationBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                notificationDropdown.classList.toggle('show');
                loadNotifications();
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!notificationDropdown.contains(e.target) && e.target !== notificationBtn) {
                    notificationDropdown.classList.remove('show');
                }
            });

            // Mark all as read
            markAllReadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                markAllNotificationsAsRead();
            });

            // Load notifications via AJAX
<<<<<<< HEAD
            // function loadNotifications() {
            //     fetch('')
            //         .then(response => response.json())
            //         .then(data => {
            //             displayNotifications(data.notifications);
            //             updateBadge(data.unread_count);
            //         })
            //         .catch(error => {
            //             console.error('Error loading notifications:', error);
            //         });
            // }
=======
            function loadNotifications() {
                fetch('{{ route("teacher.notifications.fetch") }}')
                    .then(response => response.json())
                    .then(data => {
                        displayNotifications(data.notifications);
                        updateBadge(data.unread_count);
                    })
                    .catch(error => {
                        console.error('Error loading notifications:', error);
                    });
            }
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075

            // Display notifications
            function displayNotifications(notifications) {
                if (notifications.length === 0) {
                    notificationList.innerHTML = `
                        <div class="notification-empty">
                            <i class="fa fa-bell-slash"></i>
                            <p>No notifications yet</p>
                        </div>
                    `;
                    return;
                }

                let html = '';
                notifications.forEach(notification => {
                    const iconClass = getIconClass(notification.type);
                    const iconType = getIconType(notification.type);
                    const unreadClass = notification.is_read ? '' : 'unread';
                    const timeAgo = getTimeAgo(notification.created_at);

                    html += `
                        <div class="notification-item ${unreadClass} d-flex" data-id="${notification.id}">
                            <div class="notification-icon ${iconClass}">
                                <i class="fa ${iconType}"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">${notification.title}</div>
                                <div class="notification-text">${notification.message}</div>
                                <div class="notification-time">${timeAgo}</div>
                            </div>
                        </div>
                    `;
                });

                notificationList.innerHTML = html;

                // Add click event to mark as read
                document.querySelectorAll('.notification-item').forEach(item => {
                    item.addEventListener('click', function() {
                        const notificationId = this.getAttribute('data-id');
                        markAsRead(notificationId, this);
                    });
                });
            }

            // Update badge
            function updateBadge(count) {
                if (count > 0) {
                    notificationBadge.textContent = count > 99 ? '99+' : count;
                    notificationBadge.style.display = 'flex';
                } else {
                    notificationBadge.style.display = 'none';
                }
            }

            // Mark single notification as read
            function markAsRead(notificationId, element) {
                fetch(`{{ url('teacher/notifications') }}/${notificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    element.classList.remove('unread');
                    loadNotifications(); // Reload to update badge
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                });
            }

            // Mark all notifications as read
            function markAllNotificationsAsRead() {
<<<<<<< HEAD
                fetch('', {
=======
                fetch('{{ route("teacher.notifications.mark-all-read") }}', {
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    loadNotifications();
                })
                .catch(error => {
                    console.error('Error marking all as read:', error);
                });
            }

            // Helper functions
            function getIconClass(type) {
                const types = {
                    'success': 'success',
                    'approved': 'success',
                    'warning': 'warning',
                    'pending': 'warning',
                    'info': 'info',
                    'danger': 'danger',
                    'rejected': 'danger'
                };
                return types[type] || 'info';
            }

            function getIconType(type) {
                const icons = {
                    'success': 'fa-check-circle',
                    'approved': 'fa-check-circle',
                    'warning': 'fa-exclamation-triangle',
                    'pending': 'fa-clock',
                    'info': 'fa-info-circle',
                    'danger': 'fa-times-circle',
                    'rejected': 'fa-times-circle'
                };
                return icons[type] || 'fa-bell';
            }

            function getTimeAgo(dateString) {
                const date = new Date(dateString);
                const now = new Date();
                const seconds = Math.floor((now - date) / 1000);

                if (seconds < 60) return 'Just now';
                if (seconds < 3600) return Math.floor(seconds / 60) + ' minutes ago';
                if (seconds < 86400) return Math.floor(seconds / 3600) + ' hours ago';
                if (seconds < 604800) return Math.floor(seconds / 86400) + ' days ago';
                return date.toLocaleDateString();
            }

<<<<<<< HEAD
            // // Auto-refresh notifications every 30 seconds
            // setInterval(function() {
            //     fetch('')
            //         .then(response => response.json())
            //         .then(data => {
            //             updateBadge(data.unread_count);
            //         });
            // }, 30000);
=======
            // Auto-refresh notifications every 30 seconds
            setInterval(function() {
                fetch('{{ route("teacher.notifications.fetch") }}')
                    .then(response => response.json())
                    .then(data => {
                        updateBadge(data.unread_count);
                    });
            }, 30000);
>>>>>>> 9ba116e5101eb58df21262c1e027181368853075

            // Initial load
            loadNotifications();
        });
    </script>
</body>

</html>