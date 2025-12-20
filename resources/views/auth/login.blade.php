<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | School Supplies IMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #b74d86, #ff99fa);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            max-width: 420px;
            width: 100%;
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.8s ease-in-out;
        }

        .login-card .brand-logo {
            font-size: 2.5rem;
            color: #e75480;
        }

        .form-control {
            border-radius: 10px;
        }

        .form-control:focus {
            border-color: #e75480;
            box-shadow: 0 0 0 0.2rem rgba(231, 84, 128, 0.25);
        }

        /* Input with icon overlay */
        .input-with-icon {
            position: relative;
        }

        .input-with-icon .form-control {
            padding-right: 48px;
            /* room for the button */
        }

        .brand-logo {
            max-width: 120px;
            /* adjust as needed */
            height: auto;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #888;
            cursor: pointer;
            border-radius: 8px;
        }

        .toggle-password:focus-visible {
            outline: 2px solid rgba(231, 84, 128, 0.5);
            outline-offset: 2px;
        }

        .btn-primary {
            background: #e75480;
            border: none;
            border-radius: 10px;
            font-weight: 500;
            padding: 0.6rem;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #c7446c;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(199, 68, 108, 0.3);
        }

        a {
            color: #e75480;
        }

        a:hover {
            color: #c7446c;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.98);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body>
    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100">
        @if (session('success'))
            <div class="toast align-items-center text-bg-white border-0 show" role="alert" aria-live="assertive"
                aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-dark me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        @endif
    </div>

    <div class="login-card">
        <div class="text-center mb-4">
            <!-- Replaced the <i> icon with the image -->
            <img src="{{ asset('img/epamnhsLogo.png') }}" alt="Logo" class="img-fluid brand-logo">
            <h4 class="mt-2">School Supplies IMS</h4>
            <p class="text-muted">Sign in to continue</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fa-solid fa-envelope me-1"></i>Email
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="fa-solid fa-lock me-1"></i>Password
                </label>
                <div class="input-with-icon">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" required>
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Show password">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>
                <a href="" class="text-decoration-none">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <!-- <div class="text-center mt-3">
            <p class="mb-0">Don’t have an account?
                <a href="{{ route('register') }}" class="text-decoration-none">Register</a>
            </p>
        </div> -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const icon = togglePasswordBtn.querySelector('i');

        togglePasswordBtn.addEventListener('click', () => {
            const isHidden = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);
            togglePasswordBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    </script>
    <script>
        // Auto-show and auto-hide toast
        document.addEventListener("DOMContentLoaded", function () {
            const toastElList = [].slice.call(document.querySelectorAll('.toast'))
            const toastList = toastElList.map(function (toastEl) {
                return new bootstrap.Toast(toastEl, {
                    delay: 4000
                });
            });
            toastList.forEach(toast => toast.show());
        });
    </script>
</body>

</html>