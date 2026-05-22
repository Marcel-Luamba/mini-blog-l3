<nav style="display: flex; justify-content: space-between; align-items: center; padding: 25px 0; border-bottom: 2px solid var(--ink);">
    <div style="font-weight: 700; font-size: 1.3rem; letter-spacing: -0.5px;">MINI BLOG</div>
    <div style="display: flex; gap: 25px;">
        {{-- Liens de la navbar publique exigés --}}
        <a href="{{ route('home') }}" style="color: var(--ink); text-decoration: none; font-weight: 500;">Accueil</a>
        <a href="{{ route('articles.index') }}" style="color: var(--ink); text-decoration: none; font-weight: 500;">Articles</a>
        <a href="{{ route('categories.index') }}" style="color: var(--ink); text-decoration: none; font-weight: 500;">Catégories</a>
        <a href="{{ route('about') }}" style="color: var(--ink); text-decoration: none; font-weight: 500;">À propos</a>
    </div>
</nav>