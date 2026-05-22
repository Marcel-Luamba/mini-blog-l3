<footer style="margin-top: 80px; padding: 40px 0; border-top: 2px solid var(--border); text-align: center; color: var(--muted); font-size: 0.9rem;">
    <p>&copy; {{ date('Y') }} — Conçu avec élégance et simplicité.</p>
    {{-- Le lien « Dashboard / Admin » exigé dans le footer public --}}
    <p><a href="{{ route('dashboard.index') }}" style="color: var(--ink); text-decoration: none; font-weight: 700;">Dashboard / Admin ↗</a></p>
</footer>