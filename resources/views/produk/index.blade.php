<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
</head>     
<body>
    <h1>Daftar Produk</h1>
    <p>
      Selmat datang di halaman produk. Silahkan pilih produk yang ingin dibeli.
    </p>
    <hr>
    <h3>Menu</h3>
    <a href="{{ route('produk.index', ['age' => request('age')]) }}">
        Produk
    </a>
    |
    <a href="{{ route('produk.detail', ['age' => request('age')]) }}">
        Detail
    </a>
    |
    <a href="{{ route('produk.harga', ['age' => request('age')]) }}">
        Harga
    </a>
    <hr>
    <h2>Laptop laravel</h2>
    <p>
        Perangkat untuk pemrograman menggunakan PHP dan Laravel.
    </p>
    <p>
        usia yan digunakan:
        <strong>{{ request('age') }} tahun</strong>
    </p>                            
</body>
</html>