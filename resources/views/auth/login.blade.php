
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div class="app-layout">
        <x-navigation />

        <div class="main-content">
            <header class="topbar">
                Task Management System
            </header>

            <main class="content">
                <div class="page-header">
                    <div>
                        <h1>Welcome Back</h1>
                        <p>Login to access your tasks.</p>
                    </div>
                </div>

                <div class="card" style="max-width: 500px;">

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                            >

                            @error('email')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >

                            @error('password')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="remember">
                                Remember Me
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Login
                        </button>
                    </form>

                </div>
            </main>
        </div>
    </div>

</body>
</html>
