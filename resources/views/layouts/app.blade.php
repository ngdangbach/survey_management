<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Home')</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/all.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Noto Sans JP', sans-serif;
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
        .form-control::placeholder {
            color: #C0C0C0;
        }
        .table thead th {
            color: #64707E;           
        }
        .nav-link.active {
            color: #2993D0;
        }
        .nav-link {
            color: #000000;
        }
        button.btn{
            border-color: #2993D0;
        }
        button.btn-primary {
            background-color: #2993D0; 
            color: white;
        }
        td, th {
            vertical-align: middle;
        }
        .btn:hover {
            background-color: #1E6FA5; 
            color: white;
        }
        tbody tr {
            height: 60px;
        }
        .table > thead > tr {
            background-color: #FAFAFA;
        }
        .content {
            background-color: #FAFAFA;
        }
        a.nav-link:hover {
            color: #2993D0;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar bg-white p-3">
            <div class="fw-bold" style="color: #2993D0">フォーム送信代行管理</div>
            <ul class="nav flex-column mt-4">
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('surveys.*') ? 'active' : '' }}"
                        href={{ route('surveys.index') }}
                    >
                        案件一覧
                    </a>
                </li>
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}"
                        href="{{ route('companies.index') }}"
                    >
                        会社一覧
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">リスト</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">アカウント一覧</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link"
                        href={{ route('logout') }} 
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
        <div class="content flex-grow-1 min-vh-100">
            @yield('content')
        </div>
    </div>
</body>
</html>
