<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Menu Jus Segar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background-color: #E9E9E9;
  font-family: 'Poppins', sans-serif;
}
.navbar {
  background-color: #197e00ff; /* Hijau lime */
}
.card {
  border: none;
  border-radius: 18px;
  background-color: white;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  transition: transform .2s, box-shadow .2s;
}
.card:hover {
  transform: scale(1.03);
  box-shadow: 0 6px 14px rgba(0,0,0,0.15);
}
.card img {
  height: 180px;
  object-fit: cover;
  border-top-left-radius: 18px;
  border-top-right-radius: 18px;
}
.btn-juice {
  background-color: #F4A300;
  border: none;
  color: white;
  border-radius: 25px;
}
.btn-juice:hover {
  background-color: #FCEB54;
  color: #333;
}
h2 {
  color: #4E5058;
  font-weight: 700;
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand text-white fw-bold" href="#">🍹 Jus Segar Bahagia</a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5 mb-5">
  <h2 class="text-center mb-4">Menu Jus Segar Kami</h2>
  <div class="row justify-content-center">
    @foreach($produk as $item)
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card h-100">
          <img src="{{ asset($item['foto']) }}" alt="{{ $item['nama'] }}" class="card-img-top">
          <div class="card-body text-center">
            <h5 class="card-title text-dark">{{ $item['nama'] }}</h5>
            <p class="card-text text-success fw-semibold">{{ $item['harga'] }}</p>
            <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-juice px-4 py-2">Beli</a>

          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
</body>
</html>
