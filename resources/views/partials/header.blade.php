<header>
    <div class="header-content">
        <div class="logo">{{ $config['company']['name'] ?? 'MegaShop' }}</div>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li><a href="{{ route('category', 'informatique') }}">Informatique</a></li>
                <li><a href="{{ route('category', 'petit-electromenager') }}">Petit Électroménager</a></li>
                <li><a href="{{ route('category', 'grand-electromenager') }}">Grand Électroménager</a></li>
                <li><a href="{{ route('cgv') }}">CGV</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>