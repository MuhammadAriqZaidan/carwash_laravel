<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Daftar Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Booking Kamu</h2>
            <a href="{{ route('cars.index') }}" class="btn btn-secondary">
                Kembali ke Daftar Mobil
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-striped table-hover table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Mobil</th>
                            <th scope="col">Waktu Booking</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $index => $booking)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    {{ $booking->car->brand }}
                                    {{ $booking->car->model }}
                                    <span class="badge bg-primary">{{ $booking->car->plate_number }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($booking->booking_time)->format('d M Y, H:i') }}</td>
                                <td>
                                    @php
                                        $statusClass =
                                            $booking->status == 'pending' ? 'bg-warning text-dark' : 'bg-success';
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($booking->status) }}</span>
                                </td>
                                <td>
                                    @if ($booking->status == 'pending' && $booking->car->user_id == Auth::id())
                                        <form action="{{ route('bookings.confirm', $booking) }}" method="POST"
                                            class="d-inline me-1">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Konfirmasi</button>
                                        </form>
                                    @endif

                                    @if ($booking->status == 'pending')
                                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Anda yakin ingin membatalkan booking ini?')">
                                                Batal
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled>Selesai</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    <p class="mt-3 mb-3">Anda belum memiliki riwayat booking.</p>
                                    <a href="{{ route('cars.index') }}" class="btn btn-primary mb-2">Pesan Mobil
                                        Sekarang</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
