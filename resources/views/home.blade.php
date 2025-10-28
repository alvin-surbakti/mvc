<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tiket Wisata</title>
    <style>
        body {
            font-family: Georgia, serif;
            background: linear-gradient(160deg, #fdfcfb 0%, #e8dcc2 100%);
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            text-align: center;
            padding: 50px 20px 30px;
        }
        h2 {
            color: #5b4636;
            font-size: 1.9rem;
            margin-bottom: 10px;
        }
        p {
            font-size: 1rem;
            color: #444;
        }
        main {
            text-align: center;
            flex-grow: 1;
            padding: 40px 0;
        }
        a {
            display: block;
            width: fit-content;
            margin: 15px auto;
            text-decoration: none;
            background-color: #f8f4ea;
            color: #2f3e46;
            padding: 10px 24px;
            border-radius: 8px;
            border: 1px solid #c9b69b;
            transition: 0.3s;
            font-weight: 500;
        }
        a:hover {
            background-color: #d7c9aa;
            color: #000;
        }
        footer {
            text-align: center;
            font-size: 13px;
            color: #666;
            padding: 15px 0;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            background-color: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>
    <header>
        <h2>🎟️ Selamat Datang di Sistem Tiket Wisata</h2>
        <p>Pilih destinasi wisata untuk melihat harga tiket:</p>
    </header>

    <main>
        <a href="/tiket/Papuma/20000">Tiket Papuma (Rp 20.000)</a>
        <a href="/tiket/WatuUlo/15000">Tiket Watu Ulo (Rp 15.000)</a>
        <a href="/tiket/PancerPuger/10000">Tiket Pancer Puger (Rp 10.000)</a>
    </main>

    <footer>
        &copy; 2025 Sistem Tiket Wisata — Laravel Route Demo
    </footer>
</body>
</html>
