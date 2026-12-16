(function () {
    // Konfirmasi sebelum aksi berbahaya
    document.addEventListener('submit', function (e) {
        var pesan = e.target.getAttribute('data-konfirm');
        if (pesan && !window.confirm(pesan)) {
            e.preventDefault();
        }
    });

    // Menu samping pada layar kecil
    var tombol = document.getElementById('tombol-menu');
    if (tombol) {
        tombol.addEventListener('click', function () {
            document.body.classList.toggle('menu-buka');
        });
    }

    // Format rupiah
    window.rupiah = function (angka) {
        return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };
})();
