<aside style="width: 250px; background-color: #0f172a; color: #94a3b8; padding: 30px 20px;">
    <h2 style="color: #ffffff; font-size: 1.1rem; margin-top: 0; margin-bottom: 35px; letter-spacing: 1px;">BLOG ADMIN</h2>
    
    {{-- Liens de la sidebar exigés par le TP --}}
    <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px;">
        <li>
            <a href="{{ route('dashboard.index') }}" style="color: {{ request()->routeIs('dashboard.index') ? '#ffffff' : '#94a3b8' }}; text-decoration: none; font-weight: 500; display: block; padding: 8px 12px; background: {{ request()->routeIs('dashboard.index') ? '#1e293b' : 'transparent' }}; border-radius: 4px;">📊 Dashboard</a>
        </li>
        <li>
            <a href="{{ route('dashboard.articles') }}" style="color: {{ request()->routeIs('dashboard.articles') ? '#ffffff' : '#94a3b8' }}; text-decoration: none; font-weight: 500; display: block; padding: 8px 12px; background: {{ request()->routeIs('dashboard.articles') ? '#1e293b' : 'transparent' }}; border-radius: 4px;">📝 Articles</a>
        </li>
        <li>
            <a href="{{ route('dashboard.categories') }}" style="color: {{ request()->routeIs('dashboard.categories') ? '#ffffff' : '#94a3b8' }}; text-decoration: none; font-weight: 500; display: block; padding: 8px 12px; background: {{ request()->routeIs('dashboard.categories') ? '#1e293b' : 'transparent' }}; border-radius: 4px;">📁 Catégories</a>
        </li>
        <li>
            <a href="{{ route('dashboard.users') }}" style="color: {{ request()->routeIs('dashboard.users') ? '#ffffff' : '#94a3b8' }}; text-decoration: none; font-weight: 500; display: block; padding: 8px 12px; background: {{ request()->routeIs('dashboard.users') ? '#1e293b' : 'transparent' }}; border-radius: 4px;">👥 Utilisateurs</a>
        </li>
        <li>
            <a href="{{ route('dashboard.comments') }}" style="color: {{ request()->routeIs('dashboard.comments') ? '#ffffff' : '#94a3b8' }}; text-decoration: none; font-weight: 500; display: block; padding: 8px 12px; background: {{ request()->routeIs('dashboard.comments') ? '#1e293b' : 'transparent' }}; border-radius: 4px;">💬 Commentaires</a>
        </li>
        <li>
            <a href="{{ route('dashboard.settings') }}" style="color: {{ request()->routeIs('dashboard.settings') ? '#ffffff' : '#94a3b8' }}; text-decoration: none; font-weight: 500; display: block; padding: 8px 12px; background: {{ request()->routeIs('dashboard.settings') ? '#1e293b' : 'transparent' }}; border-radius: 4px;">⚙️ Réglages</a>
        </li>
    </ul>
</aside>