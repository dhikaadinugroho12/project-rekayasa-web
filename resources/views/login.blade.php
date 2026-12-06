<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <img src="{{ asset('gambarunpam/gambarunpam.jpg') }}" alt="Background"
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
        <div class="card shadow p-4" style="width: 400px; background: rgba(255, 255, 255, 0.79);">
            <h2 class="text-center text-primary mb-4">Login Admin</h2>
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <form action="{{ route('action.Login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
            </form>
            <div class="text-center mt-3">
                <hr>
                <h6 class="text-primary fw-bold">
                    Petunjuk Login
                </h6>
                <p class="mb-1 small">
                    Email: dhikaadinugroho12@gmail.com
                </p>
                <p class="mb-1 small">
                    Password: password
                </p>
            </div>
        </div>
    </div>
</body>

</html>
