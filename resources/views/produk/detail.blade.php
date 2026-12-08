<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk</title>
</head>
<body>
    <h1>Detail Produk</h1>
    <p>
       <STRONG>Laptop laravel</STRONG>
    </p>
    <p>
       Laptop untuk kebutuhan pemrogramandan pengembangan aplikasi web.
    </p>
    <hr>
    <a href="{{ route('produk.index', ['age' => request('age')]) }}"> 
        Kembali ke Daftar Produk
    </a>
    |
    <a href="{{ route('produk.detail', ['age' => request('age')]) }}"> 
        Harga
    </a>
</body>
</html>