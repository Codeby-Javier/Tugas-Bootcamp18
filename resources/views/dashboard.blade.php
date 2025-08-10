<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Ringkasan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="title">Dashboard Ringkasan</h1>
        <div class="card-container">
            <div class="card">
                <h2>Jumlah Produk</h2>
                <p class="value">{{ $totalProducts }}</p>
            </div>
            <div class="card">
                <h2>Jumlah Kategori Produk</h2>
                <p class="value">{{ $totalCategories }}</p>
            </div>
            <div class="card">
                <h2>Jumlah Klik Produk</h2>
                <p class="value">{{ $totalClicks }}</p>
            </div>
        </div>
    </div>
</body>
</html>