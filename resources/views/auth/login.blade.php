<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <title>Login Carwash App</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
        <style>
            .auth-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: #f8f9fa;
            }
        </style>
    </head>

    <body class="auth-container">
        <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
            <div class="card-body">
                <h2 class="text-center mb-4">Login</h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" required autofocus class="form-control"/>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" required class="form-control" />
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>

            <div class="card-footer text-center mt-3">
                <p class="mb-0">Belum punya akun?
                    <a href="{{ route('register') }}" class="text-decoration-none">Register</a>
                </p>
            </div>
        </div>

    </body>
</html>
