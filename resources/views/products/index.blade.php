<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #121212;
            font-family: 'Poppins', sans-serif;
            color: #fff;
        }
        h1 {
            color: #ff2e2e;
            font-weight: 800;
        }
        .card {
            background-color: #1c1c1c;
            border: 1px solid #ff2e2e;
            border-radius: 10px;
        }
        .table thead {
            background-color: #ff2e2e;
            color: #fff;
        }
        .table tbody tr {
            color: #ddd;
        }
        .btn-primary {
            background-color: #ff2e2e;
            border: none;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #cc0000;
        }
        .btn-warning {
            background-color: #ffcc00;
            color: #000;
            font-weight: 600;
            border: none;
        }
        .btn-danger {
            background-color: #d40000;
            border: none;
            font-weight: 600;
        }
        .btn-danger:hover {
            background-color: #a80000;
        }
        .table {
            border-color: #ff2e2e;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <h1 class="text-center mb-4">DAFTAR PRODUK</h1>

    <!-- Tombol Tambah -->
    <div class="text-end mb-3">
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Tambah Produk
        </a>
    </div>

    <!-- TABEL -->
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-dark text-center align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->name }}</td>
                        <td>Rp {{ number_format($p->price) }}</td>
                        <td>{{ $p->stock }}</td>
                        <td>
                            <a href="{{ route('products.edit', $p->id) }}"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>

                            <form action="{{ url('/products/'.$p->id) }}"
                                  method="POST"
                                  style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-muted">Belum ada produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
