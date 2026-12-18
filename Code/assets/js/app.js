document.addEventListener('DOMContentLoaded', function () {
    // Pasang event listener pada seluruh tombol Hapus
    const deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            const table = this.getAttribute('data-table');
            const id = this.getAttribute('data-id');
            const label = this.getAttribute('data-label') || 'data ini';
            const entityName = table === 'pengguna' ? 'Pengguna' : 'Produk';

            // Tampilkan dialog konfirmasi interaktif SweetAlert2
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus ${entityName} "${label}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    // Arahkan ke skrip delete.php dengan parameter yang ter-encode aman
                    const targetUrl = `delete.php?table=${encodeURIComponent(table)}&id=${encodeURIComponent(id)}`;
                    window.location.href = targetUrl;
                }
            });
        });
    });
});
