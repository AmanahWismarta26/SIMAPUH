<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SIMAPUH | Mamba'ul Hikmah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @vite('resources/css/app.css')
  <style>
    .welcome-card {
      background: linear-gradient(to bottom right, #ffffff, #f0fdf4);
      border: 1px solid #bbf7d0;
      box-shadow: 0 10px 25px -5px rgba(34, 197, 94, 0.1), 0 8px 10px -6px rgba(34, 197, 94, 0.1);
    }
    .logo-container {
      background: linear-gradient(145deg, #f59e0b, #d97706);
      box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.3);
      border: 3px solid #166534;
    }
    .btn-login {
      background: linear-gradient(to right, #16a34a, #15803d);
      box-shadow: 0 4px 6px -1px rgba(21, 128, 61, 0.3);
    }
    .btn-login:hover {
      background: linear-gradient(to right, #15803d, #166534);
      box-shadow: 0 6px 10px -1px rgba(21, 128, 61, 0.4);
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-green-50 to-emerald-100 flex flex-col items-center justify-center p-6">

  <!-- Logo container -->
  <div class="logo-container p-5 rounded-xl mb-8">
    <img src="{{ asset('images/logo-mh.png') }}"
         alt="Logo Mamba'ul Hikmah"
         class="w-48 h-auto mx-auto">
  </div>

  <!-- Card konten -->
  <div class="welcome-card rounded-2xl p-8 max-w-xl w-full text-center">
    <h1 class="text-4xl font-bold text-green-800 mb-3 tracking-wide">SIMAPUH</h1>
    <h2 class="text-xl font-semibold text-gray-800 mb-6">
      Sistem Informasi Penilaian Mapel Unggulan <br> Mamba’ul Hikmah
    </h2>
    <p class="text-gray-700 mb-8 leading-relaxed">
      <strong>SIMAPUH</strong> merupakan singkatan dari 
      <em>Sistem Informasi Penilaian Mapel Unggulan Mamba’ul Hikmah</em>. 
      Sistem ini mengimplementasikan metode <strong>SAW</strong> 
      (<em>Simple Additive Weighting</em>) untuk membantu menentukan santri terbaik, 
      terutama ketika terdapat dua kandidat atau lebih dengan skor yang sama.
    </p>



    <a href="{{ route('login') }}"
       class="btn-login inline-block text-white px-8 py-3 rounded-xl font-semibold transition">
      🚪 Masuk Aplikasi
    </a>
  </div>

</body>
</html>