<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>@yield('title', 'Biblioteca EAGR')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            min-height: 100vh;
            background-color: #f3f6fa;
        }

        .navbar {
            background: linear-gradient(
                120deg,
                #172554,
                #1d4ed8
            );
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .badge-autor {
            display: inline-block;
            margin: 2px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container-fluid px-4">
        <a
            class="navbar-brand fw-bold"
            href="{{ route('books.index') }}"
        >
            Biblioteca EAGR
        </a>

        <span class="text-white-50">
            Laravel 13 · Eloquent
        </span>
    </div>
</nav>

<main class="container-fluid px-4 py-4">

    @if (session('success'))
        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa la información:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

</body>
</html>