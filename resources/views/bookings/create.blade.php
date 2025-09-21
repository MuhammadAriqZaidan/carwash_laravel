<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Booking untuk: {{ $car->brand }} ({{ $car->plate_number }})</h4>
                    </div>
                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('bookings.store', $car) }}">
                            @csrf

                            <div class="mb-4">
                                <label for="booking_time" class="form-label">Waktu Booking</label>
                                <input
                                    type="datetime-local"
                                    name="booking_time"
                                    id="booking_time"
                                    required
                                    class="form-control @error('booking_time') is-invalid @enderror"
                                    value="{{ old('booking_time') }}"
                                >
                                @error('booking_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success">Konfirmasi Booking</button>
                            <a href="{{ route('cars.show', $car) }}" class="btn btn-secondary">Kembali</a>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
