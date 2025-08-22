<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | HRM System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --header-bg: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%); /* you can set your own */
            --card-bg: rgba(31, 41, 55, 0.95);
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --text-light: #f9fafb;
            --border-radius: 1rem;
            --shadow: 0 1rem 2rem rgba(0, 0, 0, 0.35);
            --transition: all 0.3s ease;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
           
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 1rem;
        }

        .login-card {
        background: var(--header-bg); 
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 1.25rem 2rem rgba(0, 0, 0, 0.45);
        }

        .logo-container {
            text-align: center;
            padding: 2rem 1.5rem 1rem;
        }

        .login-logo {
            height: 60px;
            margin-bottom: 0.5rem;
        }

        .login-title {
            text-align: center;
            font-weight: 600;
            font-size: 1.4rem;
            margin-bottom: 2rem;
            color: var(--text-light);
        }

        .form-floating>.form-control {
            background-color: rgba(255, 255, 255, 0.05);
            border: none;
            color: var(--text-light);
            border-radius: 0.75rem;
            padding: 1rem;
        }

        .form-floating>.form-control:focus {
            border: 1px solid var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
            background-color: rgba(255, 255, 255, 0.05);
            color: var(--text-light);
        }

        .form-floating>.form-label {
            color: rgba(249, 250, 251, 0.7);
            padding-left: 0.75rem;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            width: 100%;
            border-radius: 0.75rem;
            transition: var(--transition);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .links-section {
            margin-top: 1rem;
            text-align: center;
            font-size: 0.9rem;
            color: rgba(249, 250, 251, 0.7);
        }

        .links-section a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .invalid-feedback {
            display: block;
            font-size: 0.85rem;
            color: #f87171;
        }

        .password-toggle {
            cursor: pointer;
            background: transparent;
            border: none;
            
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            font-size: 1rem;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card p-4">
            <div class="logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="HRM Logo" class="login-logo">
            </div>

            <h2 class="login-title">Login to Your Account</h2>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <!-- Email -->
                <div class="form-floating mb-3">
                    <input id="email" type="email"
                        class="form-control @error('email') is-invalid @enderror" name="email"
                        value="{{ old('email') }}" required autocomplete="email" autofocus
                        placeholder="Email Address">
                    <label for="email">Email Address</label>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-floating mb-3 position-relative">
                    <input id="password" type="password"
                        class="form-control @error('password') is-invalid @enderror" name="password"
                        required autocomplete="current-password" placeholder="Password">
                    <label for="password">Password</label>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember & Forgot -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-light" for="remember">Remember Me</label>
                    </div>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot Password?</a>
                    @endif
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg">Login</button>
                </div>

                @if(Route::has('register'))
                    <div class="links-section">
                        <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Password Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            togglePassword?.addEventListener('click', function () {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.innerHTML = type === 'password'
                    ? '<i class="fa-solid fa-eye"></i>'
                    : '<i class="fa-solid fa-eye-slash"></i>';
            });
        });
    </script>
</body>

</html>
