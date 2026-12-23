/* ============================================================
   BARRA DE PROGRESO AL CAMBIAR DE PÁGINA
   ------------------------------------------------------------
   Delgada, arriba de todo (como YouTube). Aparece solo si la página
   tarda más de 120 ms, así en conexiones buenas no parpadea.
   Se activa al hacer clic en un enlace del sistema o al enviar un
   formulario que cambia de página.
   Para quitarla: borrar este archivo y su <script> en
   layouts/scripts.blade.php.
   ============================================================ */
(function () {
    const RETRASO_MS = 120;
    let contenedor, barra, avance = 0, intervalo, retraso, limite;

    function crear() {
        contenedor = document.createElement('div');
        contenedor.className = 'si-progreso';
        contenedor.setAttribute('aria-hidden', 'true');
        contenedor.innerHTML = '<div class="si-progreso__barra"></div>';
        barra = contenedor.firstChild;
        document.body.appendChild(contenedor);
    }

    function poner(valor) {
        avance = valor;
        barra.style.width = valor + '%';
    }

    function mostrar() {
        if (!contenedor) crear();
        contenedor.classList.add('si-progreso--activo');
        poner(12);
        clearInterval(intervalo);
        // Avanza rápido al principio y se frena cerca del 90 % (nunca llega solo)
        intervalo = setInterval(() => poner(avance + (90 - avance) * 0.08), 250);
        clearTimeout(limite);
        limite = setTimeout(ocultar, 20000);      // por si la navegación se cancela
    }

    function empezar() {
        clearTimeout(retraso);
        retraso = setTimeout(mostrar, RETRASO_MS);
    }

    function ocultar() {
        clearTimeout(retraso);
        clearTimeout(limite);
        clearInterval(intervalo);
        if (contenedor) contenedor.classList.remove('si-progreso--activo');
    }

    function esNavegacion(a, e) {
        return a && a.href
            && !e.defaultPrevented
            && e.button === 0
            && !(e.metaKey || e.ctrlKey || e.shiftKey || e.altKey)
            && a.origin === location.origin
            && a.target !== '_blank'
            && !a.hasAttribute('download')
            && !(a.pathname === location.pathname && a.search === location.search);   // #ancla o misma página
    }

    document.addEventListener('click', (e) => {
        const a = e.target.closest && e.target.closest('a[href]');
        if (!esNavegacion(a, e)) return;
        // Alpine y otros scripts pueden cancelar el clic después; se comprueba al final del ciclo
        setTimeout(() => { if (!e.defaultPrevented) empezar(); }, 0);
    });

    document.addEventListener('submit', (e) => {
        // Solo formularios que realmente cambian de página (los de demo usan @submit.prevent)
        setTimeout(() => { if (!e.defaultPrevented && !e.target.hasAttribute('data-local')) empezar(); }, 0);
    });

    // Si el navegador pregunta "¿salir de la página?" y el usuario cancela, la barra se quita
    window.addEventListener('beforeunload', () => {
        const modal = window.Alpine && window.Alpine.store('modal');
        if (modal && modal.abierto && modal.sucio) setTimeout(ocultar, 0);
    });

    // Al volver con "atrás" (la página viene de memoria) no debe quedar la barra
    window.addEventListener('pageshow', ocultar);
})();
