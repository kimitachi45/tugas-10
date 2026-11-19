<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Laravel 12</title>
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    {{-- Navbar (file: resources/views/layouts/navbar.blade.php) --}}
    @include('layouts.navbar')

    {{-- Isi halaman --}}
    <div class="container mt-4 mb-5">
        @yield('content')
    </div>

    {{-- Bootstrap 5 JS (wajib untuk Modal Hapus dan tombol navbar di layar kecil) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
