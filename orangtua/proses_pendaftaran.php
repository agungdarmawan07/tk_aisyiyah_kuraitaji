<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
check_login_orangtua();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_orangtua = $_SESSION['id_orangtua'];
    $nama_lengkap_siswa = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap_siswa']);
    $nik_siswa = mysqli_real_escape_string($koneksi, $_POST['nik_siswa']);
    $tempat_lahir_siswa = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir_siswa']);
    $tanggal_lahir_siswa = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir_siswa']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $anak_ke = mysqli_real_escape_string($koneksi, $_POST['anak_ke']);
    $nama_ayah = mysqli_real_escape_string($koneksi, $_POST['nama_ayah']);
    $pekerjaan_ayah = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_ayah']);
    $nama_ibu = mysqli_real_escape_string($koneksi, $_POST['nama_ibu']);
    $pekerjaan_ibu = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_ibu']);
    $alamat_lengkap = mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap']);
    $riwayat_penyakit = mysqli_real_escape_string($koneksi, $_POST['riwayat_penyakit']);

    $query_pendaftar = "INSERT INTO tbl_pendaftar (id_orangtua, nama_lengkap_siswa, nik_siswa, tempat_lahir_siswa, tanggal_lahir_siswa, jenis_kelamin, anak_ke, nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, alamat_lengkap, riwayat_penyakit, no_pendaftaran) 
                        VALUES ('$id_orangtua', '$nama_lengkap_siswa', '$nik_siswa', '$tempat_lahir_siswa', '$tanggal_lahir_siswa', '$jenis_kelamin', '$anak_ke', '$nama_ayah', '$pekerjaan_ayah', '$nama_ibu', '$pekerjaan_ibu', '$alamat_lengkap', '$riwayat_penyakit', 'TEMP')";

    if (mysqli_query($koneksi, $query_pendaftar)) {
        $id_pendaftar_baru = mysqli_insert_id($koneksi);

        $no_pendaftaran = generateNomorPendaftaran($id_pendaftar_baru, $koneksi);
        $update_query = "UPDATE tbl_pendaftar SET no_pendaftaran = '$no_pendaftaran' WHERE id = '$id_pendaftar_baru'";
        mysqli_query($koneksi, $update_query);

        $upload_dir = '../uploads/';
        $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
        $max_size = 2 * 1024 * 1024;


        function handle_upload($file_input_name, $jenis_dokumen, $id_pendaftar, $koneksi, $upload_dir, $allowed_types, $max_size) {
            if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
                $file = $_FILES[$file_input_name];
                if ($file['size'] > $max_size) return "Ukuran file $jenis_dokumen terlalu besar.";
                if (!in_array($file['type'], $allowed_types)) return "Tipe file $jenis_dokumen tidak diizinkan.";
                
                $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $unique_name = strtolower($jenis_dokumen) . '_' . $id_pendaftar . '_' . time() . '.' . $file_extension;
                
                $target_dir = $upload_dir . strtolower(str_replace(' ', '_', $jenis_dokumen)) . '/';
                if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

                $target_path = $target_dir . $unique_name;

                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    $lokasi_file_db = 'uploads/' . strtolower(str_replace(' ', '_', $jenis_dokumen)) . '/' . $unique_name;
                    $query_dokumen = "INSERT INTO tbl_dokumen (id_pendaftar, jenis_dokumen, nama_file, lokasi_file) VALUES ('$id_pendaftar', '$jenis_dokumen', '$unique_name', '$lokasi_file_db')";
                    mysqli_query($koneksi, $query_dokumen);
                    return true;
                }
            }
            return "Gagal mengunggah file $jenis_dokumen.";
        }

        $error_upload = [];
        $upload_akta = handle_upload('file_akta', 'Akta Lahir', $id_pendaftar_baru, $koneksi, $upload_dir, $allowed_types, $max_size);
        $upload_kk = handle_upload('file_kk', 'Kartu Keluarga', $id_pendaftar_baru, $koneksi, $upload_dir, $allowed_types, $max_size);
        $upload_foto = handle_upload('file_foto', 'Foto Siswa', $id_pendaftar_baru, $koneksi, $upload_dir, ['image/jpeg', 'image/png'], $max_size);

        if ($upload_akta !== true) $error_upload[] = $upload_akta;
        if ($upload_kk !== true) $error_upload[] = $upload_kk;
        if ($upload_foto !== true) $error_upload[] = $upload_foto;

        if (empty($error_upload)) {
            header("Location: index.php?success=Pendaftaran berhasil dikirim! Nomor pendaftaran anak Anda adalah " . $no_pendaftaran);
            exit();
        } else {
            mysqli_query($koneksi, "DELETE FROM tbl_pendaftar WHERE id = '$id_pendaftar_baru'");
            $error_string = implode(', ', $error_upload);
            header("Location: pendaftaran_anak.php?error=" . urlencode($error_string));
            exit();
        }

    } else {
        header("Location: pendaftaran_anak.php?error=Gagal menyimpan data pendaftaran. Silakan coba lagi.");
        exit();
    }
}
?>