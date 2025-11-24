<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #121212;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }
        h1 {
            color: #ff2e2e;
            font-weight: 700;
        }
        .card {
            background-color: #1d1d1d;
            border: 1px solid #ff2e2e;
            border-radius: 12px;
        }
        label {
            font-weight: 600;
        }
        input {
            background-color: #2a2a2a !important;
            border: 1px solid #ff2e2e !important;
            color: #fff !important;
        }
        input:focus {
            border-color: #ff0000 !important;
            box-shadow: 0 0 5px #ff2e2e;
        }
        .btn-primary {
            background-color: #ff2e2e;
            border: none;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #c40000;
        }
        .btn-secondary {
            background-color: #444;
            border: none;
            color: #fff;
            font-weight: 600;
        }
        .btn-secondary:hover {
            background-color: #666;
        }
        .error-text {
            color: #ff4d4d;
            font-size: 14px;
            margin-top: 3px;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <h1 class="text-center mb-4">EDIT PRODUK</h1>

    <div class="card p-4 shadow-lg">

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- NAMA -->
            <div class="mb-3">
                <label>Nama Produk:</label>
                <input type="text" class="form-control"
                       name="name"
                       value="{{ old('name', $product->name) }}">
                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- HARGA -->
            <div class="mb-3">
                <label>Harga:</label>
                <input type="number" step="0.01" class="form-control"
                       name="price"
                       value="{{ old('price', $product->price) }}">
                @error('price')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- STOK -->
            <div class="mb-3">
                <label>Stok:</label>
                <input type="number" class="form-control"
                       name="stock"
                       value="{{ old('stock', $product->stock) }}">
                @error('stock')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-secondary px-4">Kembali</a>
                <button type="submit" class="btn btn-primary px-4">Update</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>
