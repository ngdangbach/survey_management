<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-weight: 400;
            font-family: 'Noto Sans', sans-serif;
        }
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .auth-layout {
            background-color: #ECECEC;
        }
        div.card {
            width: 30rem;

        }
        button.btn {
            background-color: #2993D0;
            color: white;
        }
        button.btn:hover {
            background-color: #1E6FA5;
            color: white;
        }
        h1 {
            color: #2993D0;
            font-weight: 700;
            font-size: 25px;
        }
        .form-control::placeholder {
            color: #C0C0C0;
        }
        label {
            padding: 2px;
        }
        input {
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="auth-layout">
    <div class="auth-container">
        @yield('content')
    </div>
</body>
</html>
