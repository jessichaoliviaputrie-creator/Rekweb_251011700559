
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk via API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h3>Tambah Produk Baru (POST ke API)</h3>

    {{-- Pesan error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('client.products.store') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label>Category ID</label>
            <input type="number" name="category_id"
                class="form-control"
                value="{{ old('category_id') }}" required>
        </div>

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="title"
                class="form-control"
                value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description"
                class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price"
                class="form-control"
                value="{{ old('price') }}" min="0" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock"
                class="form-control"
                value="{{ old('stock') }}" min="0" required>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan ke API
        </button>

        <a href="{{ route('client.products.index') }}"
            class="btn btn-secondary">
            Kembali
        </a>

    </form>

</body>
</html>
