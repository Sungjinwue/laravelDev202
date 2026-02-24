<footer>
    <p>&copy; 2026 {{ $config['company']['name'] ?? 'MegaShop' }} - Tous droits réservés</p>
    <div class="footer-links">
        <a href="{{ route('cgv') }}">CGV</a>
        <a href="{{ route('contact') }}">Contact</a>
        <a href="#">Mentions Légales</a>
    </div>
    <p><strong>Email :</strong> {{ $config['company']['email'] ?? 'info@megashop.com' }} | <strong>Téléphone :</strong> {{ $config['company']['phone'] ?? '+212 1 23 45 67 89' }}</p>
</footer>