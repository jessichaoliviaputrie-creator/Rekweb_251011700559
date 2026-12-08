<!DOCTYPE HTML>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Harga Produk</title>
    </head>
<body></body>
    <h1>Harga Produk</h1>
    <p>
        <STRONG>Laptop laravel</STRONG>
    </p>
    <p>
        Harga:
        <strong>Rp. 8.500.000</strong>
    </p>
    <hr>
    <a href="{{ route('produk.index', ['age' => request('age')]) }}"> 
        Kembali ke Daftar Produk
    </a>
    |
    <a href="{{ route('produk.detail', ['age' => request('age')]) }}"> 
        Detail
    </a>
</body>
</html>