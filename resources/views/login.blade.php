<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Jus Segar Bahagia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #FCEB54, #A7C957);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  font-family: 'Poppins', sans-serif;
}
.login-card {
  background-color: white;
  border-radius: 16px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  padding: 2rem;
  width: 380px;
}
.btn-citrus {
  background-color: #F4A300;
  color: white;
  border: none;
  border-radius: 25px;
  padding: 10px 20px;
}
.btn-citrus:hover {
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
<div class="login-card text-center">
  <h2>🍹 Jus Segar Bahagia</h2>
  <p class="text-muted mb-4">Silakan login untuk melanjutkan</p>
  <form method="POST" action="{{ route('login.process') }}">
    @csrf
    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
    <button type="submit" class="btn btn-citrus w-100">Login</button>
  </form>

  <p class="mt-3" style="font-size: 14px; color:#4E5058;">
  Gunakan username: <strong>admin</strong> dan password: <strong>12345</strong>
</p>

  @if(session('error'))
    <div class="alert alert-danger mt-3">{{ session('error') }}</div>
  @endif
</div>
</body>
</html>
