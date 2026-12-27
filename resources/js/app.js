import qrcode from 'qrcode-generator';

// Buka dan tutup dialog: data-buka="id" dan data-tutup
document.addEventListener('click', (e) => {
    const buka = e.target.closest('[data-buka]');
    if (buka) {
        // Form di dalam dialog konfirmasi tetap memakai validasi browser.
        const form = buka.closest('form');
        if (form && !form.reportValidity()) return;
        document.getElementById(buka.dataset.buka)?.showModal();
    }
    if (e.target.closest('[data-tutup]')) e.target.closest('dialog')?.close();
    // Klik di luar isi dialog ikut menutup.
    if (e.target.matches('dialog[open]')) e.target.close();
});

// Cegah tombol kirim tertekan dua kali.
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (form.method === 'get' || form.method === 'dialog') return;
    if (form.dataset.terkirim) return e.preventDefault();
    form.dataset.terkirim = '1';
});
window.addEventListener('pageshow', () => document.querySelectorAll('form[data-terkirim]').forEach((f) => delete f.dataset.terkirim));

// Panah galeri
document.querySelectorAll('[data-galeri]').forEach((g) => {
    const jalur = g.querySelector('.galeri');
    g.querySelectorAll('[data-arah]').forEach((b) => b.addEventListener('click', () => {
        jalur.scrollBy({ left: Number(b.dataset.arah) * jalur.clientWidth * 0.7, behavior: 'smooth' });
    }));
});

// Perkiraan total di form pesanan. Total yang sah tetap dihitung server.
document.querySelectorAll('[data-pesan]').forEach((form) => {
    const jumlah = form.querySelector('[name="jumlah"]');
    const harga = Number(form.dataset.harga);
    const hitung = () => {
        const n = Math.max(0, parseInt(jumlah.value, 10) || 0);
        form.querySelectorAll('[data-total]').forEach((el) => { el.textContent = 'Rp' + (n * harga).toLocaleString('id-ID'); });
        form.querySelectorAll('[data-jumlah]').forEach((el) => { el.textContent = n; });
    };
    jumlah.addEventListener('input', hitung);
    form.querySelectorAll('[data-ubah]').forEach((b) => b.addEventListener('click', () => {
        const n = (parseInt(jumlah.value, 10) || 0) + Number(b.dataset.ubah);
        jumlah.value = Math.min(Number(jumlah.max), Math.max(1, n));
        hitung();
    }));
    hitung();
});

// QR contoh digambar di browser, tanpa layanan luar.
document.querySelectorAll('[data-qr]').forEach((el) => {
    const qr = qrcode(0, 'M');
    qr.addData(el.dataset.qr);
    qr.make();
    el.innerHTML = qr.createSvgTag({ scalable: true, margin: 8 });
});

// Form pembayaran: isian uang hanya untuk tunai, kembalian dihitung langsung.
document.querySelectorAll('[data-bayar]').forEach((form) => {
    const uang = form.querySelector('[name="uang_diterima"]');
    const segarkan = () => {
        const metode = form.querySelector('[name="metode_bayar"]:checked')?.value;
        form.querySelectorAll('[data-untuk]').forEach((el) => { el.hidden = el.dataset.untuk !== metode; });
        uang.disabled = metode !== 'tunai';
        const kembali = Math.max(0, (Number(uang.value) || 0) - Number(form.dataset.tagihan));
        form.querySelector('[data-kembalian]').textContent = 'Rp' + kembali.toLocaleString('id-ID');
    };
    form.addEventListener('input', segarkan);
    segarkan();
});
