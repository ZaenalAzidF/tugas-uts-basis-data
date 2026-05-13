// Konfirmasi hapus
function konfirmasiHapus(url) {
    if (confirm("Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan.")) {
        window.location.href = url;
    }
}

// Menghilangkan Toast Notification secara otomatis
document.addEventListener("DOMContentLoaded", function () {
    const toast = document.getElementById('toast');
    if (toast) {
        // Hilangkan setelah 3 detik (3000 ms)
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => {
                toast.remove();
            }, 500); // Waktu transisi opacity
        }, 3000);
    }
});
