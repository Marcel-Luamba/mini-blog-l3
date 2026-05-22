<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @yield('title')

    {{-- Liaison du fichier index.css via la fonction asset() --}}
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

    {{-- Inclusion du composant anonyme Header --}}
    @include('components.header')

    <main style="max-width: 900px; margin: 40px auto; padding: 0 20px;">
        @yield('content')
    </main>

    {{-- Inclusion du composant anonyme Footer --}}
    @include('components.footer')

</body>
</html>