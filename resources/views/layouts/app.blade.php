<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Home')</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: 'Noto Sans', sans-serif;
            margin: 0;
        }
        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 1px 1px 5px 0 rgba(0, 0, 0, 0.2);
        }
        .content {
            margin-left: 220px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar bg-white p-3">
            <div class="fw-bold" style="color: #2993D0">Survey Management</div>
            <ul class="nav flex-column mt-4">
                <li class="nav-item">
                    <a class="nav-link" style="color: #2993D0" href="#">Surveys</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="#">会社一覧</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="#">リスト</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="#">アカウント一覧</a>
                </li>
                <li class="nav-item">
                    <a href={{ route('logout') }} 
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                        class="nav-link text-black ">
                        ログアウト
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>

        <!-- Main content -->
        <div class="content bg-light flex-grow-1 min-vh-100">
            @yield('content')
        </div>
    </div>
</body>
</html>
