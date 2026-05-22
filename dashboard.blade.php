<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @yield('title')

    {{-- Liaison du fichier Dashboard.css via la fonction asset() --}}
    <link rel="stylesheet" href="{{ asset('css/Dashboard.css') }}">
</head>
<body>

    <div class="admin-layout">
        {{-- Inclusion de la Sidebar --}}
        @include('components.dashboard.sidebar')

        <div class="admin-main">
            {{-- Inclusion de la Topbar --}}
            @include('components.dashboard.topbar')

            <div class="content-wrapper">
                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>