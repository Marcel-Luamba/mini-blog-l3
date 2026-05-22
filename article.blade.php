@extends('app')

@section('title')
    <title>Article — {{ ucfirst(str_replace('-', ' ', $slug)) }}</title>
@endsection

@section('content')
    {{-- Le Breadcrumb (Fil d'Ariane) exigé par l'énoncé --}}
    <nav style="font-size: 0.9rem; margin-bottom: 30px; color: var(--muted);">
        <a href="{{ route('home') }}" style="color: var(--muted); text-decoration: none;">Accueil</a> 
        <span style="margin: 0 8px;">/</span>
        <a href="{{ route('articles.index') }}" style="color: var(--muted); text-decoration: none;">Articles</a> 
        <span style="margin: 0 8px;">/</span>
        <span style="color: var(--ink); font-weight: 500;">{{ $slug }}</span>
    </nav>

    <article>
        <h1 style="font-size: 2.2rem; margin-bottom: 20px;">{{ ucfirst(str_replace('-', ' ', $slug)) }}</h1>
        <p style="line-height: 1.8;">Ceci est le contenu dynamique de l'article extrait grâce au paramètre dynamique de l'URL.</p>
    </article>
@endsection