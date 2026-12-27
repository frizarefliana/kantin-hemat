// Animasi saat digulir. Bila pengguna memilih "kurangi gerakan", tidak ada yang dijalankan.
const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!diam && 'IntersectionObserver' in window) {
    const target = document.querySelectorAll([
        'main .judul',
        'main .judul + p',
        'main .grid > a.group',
        '#cara-pesan li',
        '.galeri li',
        'footer .judul',
        'footer .judul + p',
    ].join(','));

    const amati = new IntersectionObserver((entri) => {
        // Elemen yang muncul bersamaan diberi jeda bergantian.
        entri.filter((e) => e.isIntersecting).forEach((e, i) => {
            e.target.style.setProperty('--tunda', `${Math.min(i, 5) * 90}ms`);
            e.target.classList.add('muncul');
            amati.unobserve(e.target);
        });
    }, { rootMargin: '0px 0px -8% 0px' });

    target.forEach((el) => {
        el.classList.add('anim');
        // Yang sudah terlihat saat halaman dibuka langsung tampil, supaya tidak berkedip.
        if (el.getBoundingClientRect().top < innerHeight) el.classList.add('muncul');
        else amati.observe(el);
    });

    document.documentElement.classList.add('anim-siap');

    // Mangkuk di homepage berputar dan bergeser pelan mengikuti gulir.
    const mangkuk = [...document.querySelectorAll('img[src*="/hero/mangkuk"]')];
    if (mangkuk.length) {
        let antre = false;
        const gerak = () => {
            antre = false;
            mangkuk.forEach((img, i) => {
                const r = img.getBoundingClientRect();
                const posisi = (r.top + r.height / 2) / innerHeight - 0.5;
                if (Math.abs(posisi) > 1.2) return;
                const arah = i % 2 ? -1 : 1;
                img.style.rotate = `${posisi * 50 * arah}deg`;
                img.style.translate = `0 ${posisi * -70}px`;
            });
        };
        addEventListener('scroll', () => {
            if (!antre) {
                antre = true;
                requestAnimationFrame(gerak);
            }
        }, { passive: true });
        gerak();
    }
}

// Kadang browser membatalkan efek pudar, misalnya saat halaman baru tampil sangat cepat.
// Halaman tetap berpindah biasa, jadi pembatalan itu tidak perlu dilaporkan sebagai error.
const abaikan = (e) => {
    const vt = e.viewTransition;
    if (!vt) return;
    [vt.ready, vt.finished, vt.updateCallbackDone].forEach((janji) => janji?.catch(() => {}));
};
addEventListener('pageswap', abaikan);
addEventListener('pagereveal', abaikan);
