<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <title>Detail Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">Detail Mobil: {{ $car->brand }} ({{ $car->plate_number }})</h4>
                    </div>
                    <div class="card-body">

                        <div class="mb-3">
                            <p class="mb-1"><strong>Merek:</strong></p>
                            <h5 class="text-primary">{{ $car->brand }}</h5>
                        </div>

                        <div class="mb-3">
                            <p class="mb-1"><strong>Model:</strong></p>
                            <h5>{{ $car->model }}</h5>
                        </div>

                        <div class="mb-4">
                            <p class="mb-1"><strong>Nomor Plat:</strong></p>
                            <h5>{{ $car->plate_number }}</h5>
                        </div>

                        <hr>

                        <div class="d-grid gap-2 d-md-block mt-4">

                            <a href="{{ route('bookings.create', $car) }}" class="btn **btn-success** me-2">
                                <i class="bi bi-calendar-plus"></i> Book Mobil Ini
                            </a>

                            <a href="{{ route('cars.bookings.index', $car) }}" class="btn **btn-warning** me-2">
                                <i class="bi bi-clock-history"></i> Riwayat Booking Mobil {{ $car->brand }}
                            </a>

                            <a href="{{ route('cars.index') }}" class="btn **btn-secondary**">
                                Kembali ke Daftar Mobil
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</body>

</html>
