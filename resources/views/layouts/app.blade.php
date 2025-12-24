<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SCHELETRO')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #0b0b0b;
            color: #e0e0e0;
            font-family: 'Inter', sans-serif;
        }
        .navbar {
            background: #000;
            border-bottom: 1px solid #1f1f1f;
        }
        .brand {
            letter-spacing: 4px;
            font-weight: 700;
        }
        .card-dark {
            background: #111;
            border: 1px solid #222;
        }
        .btn-scheletro {
            background: #fff;
            color: #000;
            font-weight: 600;
            border-radius: 0;
        }
        .btn-scheletro:hover {
            background: #bdbdbd;
        }
        h1, h2 {
            letter-spacing: 3px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <a class="navbar-brand brand text-light" href="/">
            SCHELETRO
        </a>

        <div class="ms-auto">
            <a href="/login" class="text-light opacity-50" title="Acceso">
                <i class="bi bi-person"></i>
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">
    @yield('content')
</main>

</body>
</html>
