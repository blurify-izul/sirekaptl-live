document.addEventListener('DOMContentLoaded', function () {

    const skeleton = document.getElementById('loginSkeleton');

    if (!skeleton) {
        return;
    }

    // Beri sedikit waktu agar halaman asli sudah ter-render
    requestAnimationFrame(function () {

        skeleton.classList.add('hide');

        setTimeout(function () {
            skeleton.remove();
        }, 350);

    });

});