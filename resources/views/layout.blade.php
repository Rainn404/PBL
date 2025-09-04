<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') - Sarapan Mie Ayam</title>

  <!-- ✅ Panggil CSS via Vite -->
  @vite(['resources/css/style.css'])
</head>
<body>
  <!-- Navbar -->
  <nav>
    <ul>
      <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
      <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
    </ul>
  </nav>

  <!-- Konten Halaman -->
  <main>
    @yield('content')
  </main>
</body>
</html>
