(function () {
    'use strict';
    var tenang = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var kepala = document.getElementById('kepala');
    function padat() { kepala.classList.toggle('padat', window.scrollY > 30); }
    padat();
    window.addEventListener('scroll', padat, { passive: true });

    if (window.AOS) AOS.init({ once: true, duration: 500, offset: 30, disable: tenang });

    if (window.Swiper && document.querySelector('.swiper-berita')) {
        new Swiper('.swiper-berita', {
            spaceBetween: 20,
            slidesPerView: 1,
            pagination: { el: '.swiper-pagination', clickable: true },
            autoplay: tenang ? false : { delay: 6000, pauseOnMouseEnter: true },
            breakpoints: { 768: { slidesPerView: 2 } }
        });
    }

    var lb = document.getElementById('lightbox');
    if (lb) lb.addEventListener('show.bs.modal', function (e) {
        var t = e.relatedTarget, img = document.getElementById('lbGambar');
        img.src = t.dataset.gambar;
        img.alt = t.dataset.judul;
        document.getElementById('lbJudul').textContent = t.dataset.judul;
    });

    /* Diagram alur: buka tahap sesuai #tahap-ID, dan gulir ke detail di ponsel. */
    var diagram = document.querySelector('.diagram');
    if (diagram && window.bootstrap) {
        var tombol = document.querySelector('.simpul-alur[data-bs-target="#' + CSS.escape(location.hash.slice(1)) + '"]');
        if (location.hash && tombol) bootstrap.Tab.getOrCreateInstance(tombol).show();
        diagram.addEventListener('click', function (e) {
            var b = e.target.closest('.simpul-alur');
            if (!b || window.innerWidth >= 992) return;
            setTimeout(function () {
                document.querySelector('.tab-content').scrollIntoView({ behavior: tenang ? 'auto' : 'smooth' });
            }, 160);
        });
        document.querySelector('.tab-content').style.scrollMarginTop = '90px';
    }
})();
