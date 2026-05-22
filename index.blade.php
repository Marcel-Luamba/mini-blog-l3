@extends('app')

@section('title')
    <title>Accueil — Mini Blog</title>
@endsection

@section('content')
    <div style="padding: 40px 0;">
        <h1 style="font-size: 2.5rem; margin-bottom: 20px;">Le minimalisme au service du code.</h1>
        <p style="color: var(--muted); font-size: 1.2rem; margin-bottom: 40px;">Bienvenue sur notre espace de partage d'articles techniques.</p>
        
        <hr style="border: 0; border-top: 2px solid var(--border); margin-bottom: 40px;">
        
        <div style="background: var(--card-bg); padding: 30px; border: 2px solid var(--ink); border-radius: 4px; margin-bottom: 30px;">
            <h2 style="margin-top: 0;">Découvrir les fonctionnalités de Laravel 10</h2>
            <p style="color: var(--muted);">Un aperçu complet des nouveautés du framework...</p>
            
            {{-- Lien exigé sur la carte d'article vers son détail --}}
            <a href="{{ route('articles.show', ['slug' => 'decouvrir-laravel-10']) }}" style="color: var(--accent); font-weight: 700; text-decoration: none;">Lire l'article →</a>
        </div>

        {{-- Lien « Voir tout → » exigé sur la page d'accueil --}}
        <div style="text-align: right;">
            <a href="{{ route('articles.index') }}" style="color: var(--ink); font-weight: 700; text-decoration: none; font-size: 1.1rem;">Voir tout →</a>
        </div>
    </div>
@endsection