@extends('app')

@section('title')
    <title>Tous les articles — Mini Blog</title>
@endsection

@section('content')
    <h1>Tous nos articles</h1>
    <p style="color: var(--muted);">Explorez l'ensemble de nos publications.</p>
    
    <div style="margin-top: 40px; display: flex; flex-direction: column; gap: 20px;">
        <div style="background: var(--card-bg); padding: 20px; border: 2px solid var(--ink);">
            <h3>Astuces pour optimiser Blade</h3>
            <a href="{{ route('articles.show', ['slug' => 'astuces-optimiser-blade']) }}" style="color: var(--accent); text-decoration: none; font-weight: 500;">Lire l'article ↗</a>
        </div>
    </div>
@endsection