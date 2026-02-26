/**
 * Custom Script for absenmtsn4
 * MTsN 4 Jombang - Academic Year 2025/2026
 */

$(document).ready(function () {

    // 1. AUTO-HIDE ALERT (Notifikasi hilang sendiri dalam 3 detik)
    window.setTimeout(function () {
        $(".alert").fadeTo(500, 0).slideUp(500, function () {
            $(this).remove();
        });
    }, 3000);

    // 2. TOOLTIP ACTIVATION (Supaya tulisan kecil muncul saat mouse di atas tombol)
    $('[data-toggle="tooltip"]').tooltip();

    // 3. PREVENT DOUBLE SUBMIT (Supaya tidak klik simpan 2x)
    $('form').on('submit', function () {
        let btn = $(this).find("button[type='submit']");
        // Cek dulu apakah form valid (jika pakai validasi HTML5)
        if (this.checkValidity()) {
            btn.attr('disabled', 'disabled');
            btn.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
        }
    });

    // --- BAGIAN DATATABLES SUDAH DIHAPUS DARI SINI ---
    // (Karena sudah ditangani oleh scripts.php dengan jalur yang benar)
});

/**
 * Fungsi Global untuk Confirm Delete
 */
function confirmDelete(url) {
    if (confirm("Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak bisa dibatalkan.")) {
        window.location.href = url;
    }
}