<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Koleksi Outfit 🎀</title>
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
 /* Tombol lucu lainnya */
 .btn-warning {
 background-color: #FDFD96; /* Soft Yellow */
 color: #5D5D00;
 padding: 5px 15px; /* Buat lebih kecil */
 }
 .btn-danger {
 background-color: #FFB6B6; /* Soft Red */
 color: #7A0000;
 padding: 5px 15px;
 }
 /* Tabel */
 .table-primary {
 --bs-table-bg: var(--primary-coquette);
 --bs-table-color: var(--text-coquette);
 border-color: var(--secondary-coquette);
 }
 .table-striped > tbody > tr:nth-of-type(odd) {
 --bs-table-striped-bg: var(--bg-coquette);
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
}}">Dashboard</a></li>
 <li class="nav-item"><a class="nav-link text-warning fw-bold" href="{{
route('logout') }}">Logout</a></li>
 </ul>
 </div>
 </div>
</nav>
<div class="container py-5">
 <div class="d-flex justify-content-between align-items-center mb-3">
 <h3>Koleksi Outfit 🎀</h3>
 <a href="{{ route('crud.create') }}" class="btn btn-success">+ Tambah Data</a>
 </div>
 <div class="card shadow border-0">
 <div class="card-body">
 <table class="table table-striped table-bordered align-middle text-center">
 <thead class="table-primary">
 <tr>
 <th>ID</th><th>Nama</th><th>Jenis</th><th>Foto</th><th>Aksi</th>
 </tr>
 </thead>
 <tbody>
 @forelse ($data as $item)
 <tr>
 <td>{{ $item['id'] }}</td>
 <td>{{ $item['nama'] }}</td>
 <td>{{ $item['jenis'] }}</td>
 <td>
 @if($item['foto'])
 <img src="{{ asset('uploads/'.$item['foto']) }}" width="60"
class="rounded-3"
 style="border: 2px solid var(--primary-coquette)">
 @endif
 </td>
 <td>
 <a href="{{ route('crud.edit', $item['id']) }}" class="btn btn-warning
btn-sm">Edit</a>
 <a href="{{ route('crud.delete', $item['id']) }}" class="btn
btn-danger btn-sm"
 onclick="return confirm('Yakin ingin menghapus data
ini?')">Hapus</a>
 </td>
 </tr>
 @empty
 <tr><td colspan="5" class="text-muted">Belum ada data...</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>
</div>
</body>
</html>