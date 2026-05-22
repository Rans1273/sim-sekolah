<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <h1 class="display-4 fw-bold text-danger">403</h1>
                    <h4 class="fw-bold">Akses Ditolak</h4>

                    <p class="text-muted">
                        {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
                    </p>

                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>