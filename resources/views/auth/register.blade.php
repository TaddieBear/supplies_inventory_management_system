<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | School Supplies IMS</title>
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

        .register-card {
            max-width: 460px;
            width: 100%;
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.8s ease-in-out;
        }

        .register-card .brand-logo {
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

        .input-with-icon {
            position: relative;
        }

        .input-with-icon .form-control {
            padding-right: 48px;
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

    <div class="register-card">
        <div class="text-center mb-4">
            <i class="fa-solid fa-boxes-stacked brand-logo"></i>
            <h4 class="mt-2">School Supplies IMS</h4>
            <p class="text-muted">Create a new account</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="fname" class="form-label">
                    <i class="fa-solid fa-user me-1"></i>First Name
                </label>
                <input type="text" class="form-control @error('fname') is-invalid @enderror" id="fname"
                    name="fname" value="{{ old('fname') }}" required>
                @error('fname')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="lname" class="form-label">
                    <i class="fa-solid fa-user me-1"></i>Last Name
                </label>
                <input type="text" class="form-control @error('lname') is-invalid @enderror" id="lname"
                    name="lname" value="{{ old('lname') }}" required>
                @error('lname')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">
                    <i class="fa-solid fa-id-card me-1"></i>Username
                </label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                    name="username" value="{{ old('username') }}" required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fa-solid fa-envelope me-1"></i>Email
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" value="{{ old('email') }}" required>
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

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">
                    <i class="fa-solid fa-lock me-1"></i>Confirm Password
                </label>
                <div class="input-with-icon">
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                        required>
                    <button type="button" class="toggle-password" id="toggleConfirmPassword"
                        aria-label="Show password">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>

        <div class="text-center mt-3">
            <p class="mb-0">Already have an account?
                <a href="{{ route('login') }}" class="text-decoration-none">Login</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setupToggle(inputId, toggleId) {
            const toggleBtn = document.getElementById(toggleId);
            const input = document.getElementById(inputId);
            const icon = toggleBtn.querySelector('i');

            toggleBtn.addEventListener('click', () => {
                const isHidden = input.getAttribute('type') === 'password';
                input.setAttribute('type', isHidden ? 'text' : 'password');
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
                toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            });
        }

        setupToggle('password', 'togglePassword');
        setupToggle('password_confirmation', 'toggleConfirmPassword');
    </script>
</body>

</html>
