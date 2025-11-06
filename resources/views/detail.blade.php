<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Jus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(120deg, #E9E9E9 0%, #E9E9E9 100%);
  font-family: 'Poppins', sans-serif;
}
.btn-juice {
  background-color: #197e00ff;
  border: none;
  color: white;
}
.btn-juice:hover {
  background-color: #eeff00ff;
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg" style="background-color:#197e00ff;">
  <div class="container">
    <a class="navbar-brand text-white fw-bold" href="{{ route('produk') }}">🍹 Jus Segar Bahagia</a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row">
    <div class="col-md-5">
      <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-7">
      <h2 class="fw-bold text-success">{{ $detail['nama'] }}</h2>
      <h4 class="text-danger">{{ $detail['harga'] }}</h4>
      <p class="mt-3 text-muted">{{ $detail['deskripsi'] }}</p>
      <div class="mt-4">
        <button class="btn btn-juice me-2">Konfirmasi Pembelian</button>
        <a href="{{ route('produk') }}" class="btn btn-outline-secondary">Kembali</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
