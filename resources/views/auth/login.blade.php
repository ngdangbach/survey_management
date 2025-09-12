@extends('layouts.auth')

@section('content')
        <form method="POST" action="{{ route('auth.login') }}" class="d-flex justify-content-center align-items-center flex-column" style="height: 100vh;">
        <!-- Include CSRF token for security -->
        @csrf
        <div class="card p-4">
            <h1 class="text-center m-3">Sign in</h1>
            @if (session('login_error'))
                <div class="alert alert-danger mt-3">
                    {{ session('login_error') }}
                </div>
            @endif
            <div class="mb-3">
                <label for="username">Username</label>
                <input class="form-control" type="text" name="username" placeholder="IDを入力" required>
                <label for="password">Password</label>
                <input class="form-control" type="password" name="password" placeholder="パスワードを入力" required>
            </div>
            <button type="submit" class="btn btn-success">Sign in</button><br>
        </div>
    </form>
<!-- <script>
document.getElementById("loginForm").addEventListener("submit", async function (e) {
    e.preventDefault();

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ username, password })
        });

        const data = await response.json();

        if (response.ok) {
            localStorage.setItem('token', data.access_token);
            window.location.href = '/survey';
        } else {
            document.getElementById("error").textContent = data.message || "Đăng nhập thất bại";
            document.getElementById("error").classList.remove("d-none");
        }
    } catch (err) {
        document.getElementById("error").textContent = "Lỗi hệ thống";
        document.getElementById("error").classList.remove("d-none");
    }
});

</script> -->
@endsection
