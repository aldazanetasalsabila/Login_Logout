<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Dashboard 🌸 | Coquette</title>
 <link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">
 
 <link
href="https://fonts.googleapis.com/css2?family=Lora:ital@0;1&family=Pacifico&display=swap"
rel="stylesheet">

 <style>
 :root {
 --bg-coquette: #FFF8F0;
 --primary-coquette: #FADADD;
 --secondary-coquette: #FFB6C1;
 --text-coquette: #6D4C41;
 --accent-coquette: #FF69B4;
 }
 body {
 font-family: 'Lora', serif;
 color: var(--text-coquette);
 background-color: var(--bg-coquette);
 background-image: radial-gradient(circle, rgba(255, 182, 193, 0.3) 1px,
transparent 1px);
 background-size: 20px 20px;
 }
 h2, h3, h4, .navbar-brand {
 font-family: 'Pacifico', cursive;
 color: var(--accent-coquette);
 }
 .card {
 border-radius: 20px;
 border: 2px dashed var(--secondary-coquette);
 background-color: #FFFFFF;
 box-shadow: 0 4px 12px rgba(109, 76, 65, 0.1);
 }
 .navbar.bg-primary {
 background-color: var(--primary-coquette) !important;
 border-bottom: 2px solid var(--secondary-coquette);
 }
 .navbar-brand {
 font-size: 1.8rem;
 color: var(--accent-coquette) !important;
 }
 .nav-link {
 color: var(--text-coquette) !important;
 font-weight: bold;
 }
 .nav-link.text-warning {
 color: var(--accent-coquette) !important;
 font-style: italic;
 }
 .btn {
 border-radius: 50px; font-weight: bold; padding: 8px 20px;
 border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
 transition: all 0.3s ease;
 }
 .btn:hover {
 transform: translateY(-2px);
 box-shadow: 0 4px 8px rgba(0,0,0,0.15);
 }
 .btn-success {
 background-color: var(--secondary-coquette);
 color: var(--text-coquette);
 }
 .btn-success:hover {
 background-color: #F8A7B5;
 color: var(--text-coquette);
 }
 .form-control {
 border-radius: 10px;
 border: 1px solid var(--primary-coquette);
 }
 .form-control:focus {
 border-color: var(--secondary-coquette);
 box-shadow: 0 0 0 0.25rem rgba(255, 182, 193, 0.5);
 }
 </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
 <div class="container-fluid">
 <a class="navbar-brand" href="{{ route('dashboard') }}">Sistem CRUD</a>
 <div class="collapse navbar-collapse">
 <ul class="navbar-nav ms-auto">
 <li class="nav-item"><a class="nav-link" href="{{ route('dashboard')
}}">Beranda</a></li>
 <li class="nav-item"><a class="nav-link" href="{{ route('crud.index')
}}">Data CRUD</a></li>
 <li class="nav-item"><a class="nav-link text-warning fw-bold" href="{{
route('logout') }}">Logout</a></li>
 </ul>
 </div>
 </div>
</nav>
<div class="container py-5 text-center">
 <div class="card shadow-lg border-0 p-4">
 <h2 class="mb-3">Selamat Datang, {{ session('user') }}! 💖</h2>
 <p class="text-muted">Anda berhasil login ke sistem CRUD sederhana
berbasis Laravel tanpa database.</p>
 <a href="{{ route('crud.index') }}" class="btn btn-success mt-3">Masuk ke
Halaman CRUD</a>
 </div>
</div>
</body>
</html>