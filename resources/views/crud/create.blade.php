<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Tambah Data ✨</title>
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
 .btn-secondary {
 background-color: #E0E0E0;
 color: #555;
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
<div class="container py-5">
 <div class="row justify-content-center">
 <div class="col-md-8">
 <div class="card shadow border-0">
 <div class="card-body p-4">
 <h4 class="mb-4">Tambah Outfit Baru ✨</h4>
 <form action="{{ route('crud.store') }}" method="POST"
enctype="multipart/form-data">
 @csrf
 <div class="mb-3">
 <label class="form-label">Nama</label>
 <input type="text" name="nama" class="form-control" required>
 </div>
 <div class="mb-3">
 <label class="form-label">Jenis</label>
 <input type="text" name="jenis" class="form-control" required
 placeholder="Contoh: Dress, Rok, Blouse...">
 </div>
 <div class="mb-3">
 <label class="form-label">Foto</label>
 <input type="file" name="foto" class="form-control">
 </div>
 <button type="submit" class="btn btn-success">Simpan</button>
 <a href="{{ route('crud.index') }}" class="btn
btn-secondary">Kembali</a>
 </form>
 </div>
 </div>
 </div>
 </div>
</div>
</body>
</html>