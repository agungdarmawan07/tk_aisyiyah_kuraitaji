<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
check_login_admin();

$filename = "laporan_pendaftar_" . date('Y-m-d') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

fputcsv($output, array(
    'No Pendaftaran', 
    'Tanggal Daftar', 
    'Status Pendaftaran', 
    'Nama Lengkap Siswa', 
    'NIK Siswa', 
    'TTL Siswa', 
    'Jenis Kelamin', 
    'Anak Ke', 
    'Nama Ayah', 
    'Pekerjaan Ayah', 
    'Nama Ibu', 
    'Pekerjaan Ibu', 
    'Alamat Lengkap',
    'ID Wali'
));

$query = "SELECT * FROM tbl_pendaftar ORDER BY tanggal_daftar DESC";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $csv_row = [
            $row['no_pendaftaran'],
            $row['tanggal_daftar'],
            $row['status_pendaftaran'],
            $row['nama_lengkap_siswa'],
            "'" . $row['nik_siswa'], 
            $row['tempat_lahir_siswa'] . ', ' . $row['tanggal_lahir_siswa'],
            $row['jenis_kelamin'],
            $row['anak_ke'],
            $row['nama_ayah'],
            $row['pekerjaan_ayah'],
            $row['nama_ibu'],
            $row['pekerjaan_ibu'],
            $row['alamat_lengkap'],
            $row['id_orangtua']
        ];
        fputcsv($output, $csv_row);
    }
}

fclose($output);
exit();
?>