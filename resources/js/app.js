/* ===== Animasi Teks Muncul satu per satu ===== */
const pengamat = new IntersectionObserver((daftar) => {
    let urutan = 0;

    daftar.forEach((item) => {
        if (!item.isIntersecting) return;

        item.target.style.transitionDelay = `${urutan++ * 200}ms`;
        item.target.classList.remove('sembunyi');
        pengamat.unobserve(item.target);
    });
});

document.querySelectorAll('[data-muncul]').forEach((el) => {
    el.classList.add('sembunyi');
    pengamat.observe(el);
});