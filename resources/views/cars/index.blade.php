<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <title>Daftar Mobil Saya</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="bg-light">
        <div class="container mt-5">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Mobil Saya</h2>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>

            <a href="{{ route('bookings.index') }}" class="btn btn-info mb-3 me-2">Lihat Semua Booking</a>

            <a href="{{ route('cars.create') }}" class="btn btn-success mb-3">+ Tambah Mobil</a>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session("success") }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">

                    <table class="table **table-striped table-hover table-responsive**">
                        <thead class="**table-dark**">
                            <tr>
                                <th>No</th>
                                <th>Brand</th>
                                <th>Model</th>
                                <th>Nomor Plat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cars as $index => $car)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $car->brand }}</td>
                                <td>{{ $car->model }}</td>
                                <td>{{ $car->plate_number }}</td>
                                <td>
                                    <a href="{{ route('cars.show', $car->id) }}" class="btn **btn-info** btn-sm me-1">View</a>

                                    <a href="{{ route('cars.edit', $car->id) }}" class="btn **btn-warning** btn-sm me-1">Edit</a>

                                    <form action="{{ route('cars.destroy', $car->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn **btn-danger** btn-sm" onclick="return confirm('Yakin hapus mobil ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data mobil yang terdaftar.</td>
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
