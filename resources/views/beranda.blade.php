<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda | Jus Segar Bahagia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #FFF9C4 0%, #E8F5A9 100%);
      font-family: 'Poppins', sans-serif;
      color: #333;
    }

    /* Warna navbar: oranye lemon segar */
    .navbar {
      background: linear-gradient(90deg, #7dff5dff, #197e00ff);
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .navbar-brand {
      font-weight: 600;
      font-size: 1.3rem;
      color: #fff !important;
    }

    .btn-outline-light {
      border-color: #fff;
      color: #fff;
      transition: all 0.3s ease;
    }

    .btn-outline-light:hover {
      background-color: #fff;
      color: #036300ff;
    }

    h1 {
      color: #0a9b11ff; /* Kuning keemasan */
      font-weight: 700;
    }

    p.lead {
      color: #616161;
    }

    img {
      margin-top: 20px;
      border-radius: 50%;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      background: #fff;
      padding: 10px;
    }

    footer {
      margin-top: 60px;
      background: #F1F8E9;
      padding: 15px 0;
      text-align: center;
      color: #616161;
      font-size: 0.9rem;
    }

    /* Tambahan sentuhan segar */
    .navbar a:hover {
      color: #FFF59D !important;
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('beranda') }}">🍋 Jus Segar Bahagia</a>
      <div class="d-flex">
        <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
      </div>
    </div>
  </nav>

  <div class="container text-center mt-5">
    <h1>Selamat Datang di Store Jus Segar Bahagia milik Retno</h1>
    <p class="lead">Nikmati aneka jus buah segar penuh kebahagiaan! Silakan login untuk melihat menu kami.</p>
    <img src="https://cdn-icons-png.flaticon.com/512/415/415733.png" width="200" alt="Jus Segar">
  </div>

  <footer>
    © 2025 Jus Segar Bahagia — Setiap tegukan, penuh semangat!
  </footer>

</body>
</html>
