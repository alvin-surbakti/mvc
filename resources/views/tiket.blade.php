<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Tiket Wisata</title>
    <style>
        body {
            font-family: Georgia, serif;
            background: linear-gradient(180deg, #faf8f3 0%, #e9e4d3 100%);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fffdf8;
            border: 1px solid #d6cbb1;
            padding: 40px 60px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
        }
        h2 {
            margin-bottom: 20px;
            color: #3c3c3c;
        }
        .harga {
            font-size: 18px;
            color: #0b5d1e;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 25px;
            text-decoration: none;
            background-color: #ece2ca;
            color: #2e2e2e;
            padding: 8px 18px;
            border-radius: 6px;
            border: 1px solid #c3b497;
            transition: 0.3s;
        }
        a:hover {
            background-color: #d6c7a8;
            color: #000;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Informasi Tiket Wisata</h2>
        <p>Tempat Wisata: <b>{{ ucfirst($tempat) }}</b></p>
        <p class="harga">Harga Tiket: Rp {{ number_format($harga, 0, ',', '.') }}</p>
 
        <a href="/">← Kembali ke Halaman Utama</a>
    </div>
</body>
</html>
