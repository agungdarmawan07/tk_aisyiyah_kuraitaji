<?php
// Memulai session di setiap halaman yang menggunakan fungsi ini
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function check_login_orangtua() {
    if (!isset($_SESSION['id_orangtua'])) {
        header("Location: ../login_orangtua.php?error=Anda harus login terlebih dahulu");
        exit();
    }
}

function check_login_admin() {
    if (!isset($_SESSION['id_admin'])) {
        header("Location: ../login_admin.php?error=Anda harus login terlebih dahulu");
        exit();
    }
}

function generateNomorPendaftaran($id, $koneksi) {
    // Format: PPDB<TAHUN>-<ID_PENDAFTAR>
    // Contoh: PPDB25-001
    $tahun = date('y');
    $nomor_urut = str_pad($id, 3, '0', STR_PAD_LEFT);
    return "PPDB" . $tahun . "-" . $nomor_urut;
}

function formatTanggalIndonesia($date) {
    if($date == null || $date == '0000-00-00') return "N/A";
    $bulan = array (
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $date);
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}
?>