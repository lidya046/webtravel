<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Web</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/">TravelWeb</a>
        <div>
            <a class="nav-link text-white d-inline-block" href="/">Home</a>
            <a class="nav-link text-white d-inline-block" href="/paket">Paket Wisata</a>
            <a class="nav-link text-white d-inline-block" href="/kontak">Kontak</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    @yield('content')
</div>

<footer class="bg-dark text-white text-center py-3">
    © {{ date('Y') }} Travel Web. All Rights Reserved.
</footer>

</body>
</html>
