<footer class="site-footer">
    <div class="footer-top">
        <nav class="footer-links" aria-label="Enlaces del sitio">
            <a href="{{ route('public.facturacion') }}">Facturación</a>
            <a href="{{ route('public.aviso') }}">Aviso de Privacidad</a>
            <a href="{{ route('public.terminos') }}">Términos de Uso</a>
            <a href="{{ route('public.contacto') }}">Contáctanos</a>
            <a href="{{ route('public.mapa') }}">Mapa del Sitio</a>
        </nav>

        <div class="footer-social">
            <h6>DISFRUTA EL DIÁLOGO</h6>
            <div class="social-icons">
                <a href="https://www.tiktok.com/@gaterillas" aria-label="TikTok">
                    <img src="https://img.icons8.com/ios-filled/30/ffffff/tiktok--v1.png" alt="TikTok" />
                </a>
                <a href="https://www.instagram.com/gaterillas" aria-label="Instagram">
                    <img src="https://img.icons8.com/ios-filled/30/ffffff/instagram-new.png" alt="Instagram" />
                </a>
                <a href="https://www.facebook.com/" aria-label="Facebook">
                    <img src="https://img.icons8.com/ios-filled/30/ffffff/facebook--v1.png" alt="Facebook" />
                </a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <small>© {{ date('Y') }} Gaterillas. Todos los derechos reservados.</small>
    </div>
</footer>