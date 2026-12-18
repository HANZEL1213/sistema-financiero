/* ============================================================
   PRECARGA DE PÁGINAS (para navegadores sin "speculation rules",
   como Firefox y Safari). Al pasar el mouse por un enlace del
   sistema, se pide la página en segundo plano; al hacer clic ya
   está en caché. Chrome/Edge usan las reglas de layouts/head.
   Para apagarlo: quitar el <script> de layouts/scripts.blade.php.
   ============================================================ */
(function () {
    if (HTMLScriptElement.supports && HTMLScriptElement.supports('speculationrules')) return;

    const pedidos = new Set();
    let temporizador;

    function precargar(a) {
        if (!a || a.origin !== location.origin || a.target === '_blank' || a.hasAttribute('download')) return;
        if (a.hasAttribute('data-sin-precarga') || a.pathname === '/logout' || a.hash && a.pathname === location.pathname) return;
        if (pedidos.has(a.href)) return;
        pedidos.add(a.href);
        const l = document.createElement('link');
        l.rel = 'prefetch';
        l.href = a.href;
        document.head.appendChild(l);
    }

    document.addEventListener('mouseover', e => {
        const a = e.target.closest && e.target.closest('a[href]');
        if (!a) return;
        clearTimeout(temporizador);
        temporizador = setTimeout(() => precargar(a), 80);
    }, { passive: true });

    document.addEventListener('touchstart', e => {
        precargar(e.target.closest && e.target.closest('a[href]'));
    }, { passive: true });
})();
