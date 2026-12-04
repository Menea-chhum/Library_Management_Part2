<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'RUPP Library') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f4;
            color: #343a40;
            font-family: Arial, sans-serif;
        }

        /* Main content */
        .container {
            max-width: 1200px;
        }

        /* Page headings */
        .page-title {
            font-weight: 600;
            color: #343a40;
        }

        /* Count badge */
        .count-badge {
            background-color: #6c757d;
            color: white;
            font-size: 0.85rem;
            vertical-align: middle;
        }

        /* Main action buttons */
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
            color: #212529;
        }

        /* Tables */
        .table {
            vertical-align: middle;
            background-color: white;
        }

        .table thead th {
            background-color: #e9ecef;
            color: #343a40;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .table tbody tr:hover {
            background-color: #fff8e1;
        }

        /* Cards */
        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .card-header {
            background-color: #ffffff;
            font-weight: 600;
            padding: 15px 20px;
        }

        /* Form fields */
        .form-control:focus,
        .form-select:focus {
            border-color: #d39e00;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.2);
        }

        /* Footer */
        footer {
            color: #6c757d;
            font-size: 0.85rem;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    @include('partials.menu')

    <main class="container py-4 flex-grow-1">

        @if(session('status'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('status') }}

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
                </button>
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        Library Management System | Faculty of Engineering
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
