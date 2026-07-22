<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f4f6f9;
        }

        .navbar{
            background: linear-gradient(90deg,#0d6efd,#6610f2);
        }

        .navbar-brand{
            color:white !important;
            font-weight:bold;
            font-size:24px;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 10px 20px rgba(0,0,0,.1);
        }

        .card-header{
            border-radius:15px 15px 0 0 !important;
            font-weight:bold;
            font-size:20px;
        }

        .btn{
            border-radius:10px;
        }

        .table{
            vertical-align:middle;
        }

        footer{
            margin-top:40px;
            text-align:center;
            color:#6c757d;
            font-size:14px;
        }
    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('categories.index') }}">
            📂 Category Management
        </a>
    </div>
</nav>

<div class="container">

    @yield('content')

</div>

<footer>
    <hr>
    <p>Laravel CRUD & REST API | Technical Test © 2026</p>
</footer>

</body>
</html>