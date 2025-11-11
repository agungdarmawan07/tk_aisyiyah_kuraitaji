document.addEventListener('DOMContentLoaded', function() {
    
    // FUNGSI UNTUK TOGGLE HAMBURGER MENU
    const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
    const mainNavigation = document.querySelector('#main-navigation');

    if (mobileNavToggle && mainNavigation) {
        mobileNavToggle.addEventListener('click', function() {
            mainNavigation.classList.toggle('is-open');
        });
    }

    // FUNGSI UNTUK KONFIRMASI & LOADING PADA TOMBOL AKSI ADMIN
    const statusButtons = document.querySelectorAll('.btn-update-status');

    statusButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const pendaftarId = this.dataset.id;
            const newStatus = this.dataset.status;

            // Gunakan SweetAlert2 untuk konfirmasi
            Swal.fire({
                title: 'Anda Yakin?',
                text: `Anda akan mengubah status pendaftar menjadi "${newStatus}". Aksi ini tidak dapat dibatalkan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4A90E2', // Biru
                cancelButtonColor: '#6C757D',  // Abu-abu
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Terapkan class loading pada tombol
                    button.classList.add('is-loading');
                    button.disabled = true;
                    // Hapus teks dan tambahkan spinner
                    const originalText = button.innerHTML;
                    button.innerHTML = '<div class="spinner"></div>';
                    
                    // Nonaktifkan semua tombol aksi lain
                    statusButtons.forEach(btn => btn.disabled = true);

                    // Lanjutkan dengan fetch
                    const formData = new FormData();
                    formData.append('id', pendaftarId);
                    formData.append('status', newStatus);

                    fetch('update_status.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Status pendaftaran telah diperbarui.',
                                icon: 'success'
                            }).then(() => {
                                location.reload(); // Muat ulang halaman
                            });
                        } else {
                            throw new Error(data.message || 'Gagal memperbarui status.');
                        }
                    })
                    .catch(error => {
                        // Kembalikan tombol ke keadaan semula jika gagal
                        button.classList.remove('is-loading');
                        button.disabled = false;
                        button.innerHTML = originalText;
                        statusButtons.forEach(btn => btn.disabled = false);
                        Swal.fire('Error!', error.toString(), 'error');
                    });
                }
            });
        });
    });

});