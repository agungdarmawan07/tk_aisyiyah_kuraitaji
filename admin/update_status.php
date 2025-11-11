<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
check_login_admin();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id']) && isset($_POST['status'])) {
        $id_pendaftar = mysqli_real_escape_string($koneksi, $_POST['id']);
        $status_baru = mysqli_real_escape_string($koneksi, $_POST['status']);
        
        $query = "UPDATE tbl_pendaftar SET status_pendaftaran = '$status_baru', notif_status_baru = 1 WHERE id = '$id_pendaftar'";
        
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui database.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
}
?>