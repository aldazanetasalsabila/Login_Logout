<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Login | Coquette</title>
 <link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">
 
 <link
href="https://fonts.googleapis.com/css2?family=Lora:ital@0;1&family=Pacifico&display=swap"
rel="stylesheet">

 <style>
 :root {
 --bg-coquette: #FFF8F0; /* Cream/Ivory */
 --primary-coquette: #FADADD; /* Softest Pink */
 --secondary-coquette: #FFB6C1; /* Light Pink (Buttons) */
 --text-coquette: #6D4C41; /* Dark Brown */
 --accent-coquette: #FF69B4; /* Hot Pink */
 }
 body {
 font-family: 'Lora', serif;
 color: var(--text-coquette);
 background-color: var(--bg-coquette);
 /* Polka dot background */
 background-image: radial-gradient(circle, rgba(255, 182, 193, 0.3) 1px,
transparent 1px);
 background-size: 20px 20px;
 }
 h4, .navbar-brand {
 font-family: 'Pacifico', cursive;
 color: var(--accent-coquette);
 }
 .card {
 border-radius: 20px;
 /* Batas 'renda' */
 border: 2px dashed var(--secondary-coquette);
 background-color: #FFFFFF;
 box-shadow: 0 4px 12px rgba(109, 76, 65, 0.1);
 }
 .btn {
 border-radius: 50px; /* Bentuk pil */
 font-weight: bold;
 padding: 8px 20px;
 border: none;
 box-shadow: 0 2px 4px rgba(0,0,0,0.1);
 transition: all 0.3s ease;
 }
 .btn:hover {
 transform: translateY(-2px);
 box-shadow: 0 4px 8px rgba(0,0,0,0.15);
 }
 .btn-primary {
 background-color: var(--secondary-coquette);
 color: var(--text-coquette);
 }
 .btn-primary:hover {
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
<body class="d-flex align-items-center" style="height:100vh;">
<div class="container">
 <div class="row justify-content-center">
 <div class="col-md-4">
 <div class="card shadow-lg">
 <div class="card-body p-4">
 <h4 class="text-center mb-3">Login 🎀</h4>
 @if(session('error'))
 <div class="alert alert-danger text-center py-2">{{ session('error')
}}</div>
 @endif
 <form action="{{ route('login.post') }}" method="POST">
 @csrf
 <div class="mb-3">
 <label class="form-label">Username</label>
 <input type="text" name="username" class="form-control"
required>
 </div>
 <div class="mb-3">
 <label class="form-label">Password</label>
 <input type="password" name="password" class="form-control"
required>
 </div>
 <button type="submit" class="btn btn-primary w-100">Login</button>
 </form>
 </div>
 </div>
 <p class="text-center mt-3 text-secondary" style="font-family: 'Lora',
serif;">
 © {{ date('Y') }} Sistem CRUD
 </p>
 </div>
 </div>
</div>
</body>
</html>