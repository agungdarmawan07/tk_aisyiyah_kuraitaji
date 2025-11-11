<?php
require_once '../config/database.php';
require_once '../utils/functions.php';

check_login_orangtua();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_pendaftar = $_GET['id'];
$id_orangtua_session = $_SESSION['id_orangtua'];

$query = "SELECT p.*, o.nama_lengkap as nama_orangtua_wali 
          FROM tbl_pendaftar p 
          JOIN tbl_orangtua o ON p.id_orangtua = o.id 
          WHERE p.id = '$id_pendaftar' AND p.id_orangtua = '$id_orangtua_session'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) != 1) {
    die("Akses ditolak: Anda tidak memiliki hak untuk melihat data ini atau data tidak ditemukan.");
}
$data = mysqli_fetch_assoc($result);

$query_dokumen = "SELECT * FROM tbl_dokumen WHERE id_pendaftar = '$id_pendaftar'";
$result_dokumen = mysqli_query($koneksi, $query_dokumen);
$dokumen = [];
while ($row = mysqli_fetch_assoc($result_dokumen)) {
    $dokumen[$row['jenis_dokumen']] = $row;
}

include_once '../templates/header_orangtua.php';
?>

<div class="portal-layout container">
    <div class="portal-content" style="width:100%;">
        
        <h3>Detail Pendaftaran: <?php echo htmlspecialchars($data['nama_lengkap_siswa']); ?></h3>

        <div class="action-header">
            <a href="index.php" class="btn-sm btn-secondary" style="text-decoration:none;">&larr; Kembali ke Dasbor</a>
            <a href="cetak_bukti.php?id=<?php echo $id_pendaftar; ?>" target="_blank" class="btn-sm btn-info" style="text-decoration:none;">
                <i class="fas fa-print"></i> Unduh Bukti PDF
            </a>
        </div>
        <hr style="margin: 20px 0;">

        <div class="detail-card" style="background-color: #f1f6fb; text-align:center;">
            <h4>Status Pendaftaran Saat Ini</h4>
            <?php 
                $status = $data['status_pendaftaran'];
                $class = 'status-menunggu';
                if ($status == 'Diterima') $class = 'status-diterima';
                if ($status == 'Ditolak') $class = 'status-ditolak';
            ?>
            <p><span class="status <?php echo $class; ?>" style="font-size: 1.2rem; padding: 10px 25px;"><?php echo htmlspecialchars($status); ?></span></p>
        </div>

        <div class="detail-card">
            <h4><i class="fas fa-user-graduate"></i> Data Siswa</h4>
            <table>
                <tr><td width="200">No. Pendaftaran</td><td>: <?php echo htmlspecialchars($data['no_pendaftaran']); ?></td></tr>
                <tr><td>Nama Lengkap</td><td>: <?php echo htmlspecialchars($data['nama_lengkap_siswa']); ?></td></tr>
                <tr><td>NIK</td><td>: <?php echo htmlspecialchars($data['nik_siswa']); ?></td></tr>
                <tr><td>Tempat, Tanggal Lahir</td><td>: <?php echo htmlspecialchars($data['tempat_lahir_siswa']) . ', ' . formatTanggalIndonesia($data['tanggal_lahir_siswa']); ?></td></tr>
                <tr><td>Jenis Kelamin</td><td>: <?php echo htmlspecialchars($data['jenis_kelamin']); ?></td></tr>
                <tr><td>Anak Ke-</td><td>: <?php echo htmlspecialchars($data['anak_ke']); ?></td></tr>
                <tr><td>Alamat</td><td>: <?php echo htmlspecialchars($data['alamat_lengkap']); ?></td></tr>
                <tr><td>Riwayat Penyakit</td><td>: <?php echo htmlspecialchars($data['riwayat_penyakit']); ?></td></tr>
            </table>
        </div>

        <div class="detail-card">
            <h4><i class="fas fa-users"></i> Data Orang Tua</h4>
            <table>
                <tr><td width="200">Nama Ayah</td><td>: <?php echo htmlspecialchars($data['nama_ayah']); ?></td></tr>
                <tr><td>Pekerjaan Ayah</td><td>: <?php echo htmlspecialchars($data['pekerjaan_ayah']); ?></td></tr>
                <tr><td>Nama Ibu</td><td>: <?php echo htmlspecialchars($data['nama_ibu']); ?></td></tr>
                <tr><td>Pekerjaan Ibu</td><td>: <?php echo htmlspecialchars($data['pekerjaan_ibu']); ?></td></tr>
            </table>
        </div>

        <div class="detail-card">
            <h4><i class="fas fa-folder-open"></i> Dokumen Terlampir</h4>
            <ul class="document-list">
                <?php if(!empty($dokumen)): ?>
                    <?php foreach($dokumen as $jenis => $file): ?>
                        <li>
                            <span><i class="fas fa-file-alt"></i> <?php echo $jenis; ?></span>
                            <a href="../<?php echo htmlspecialchars($file['lokasi_file']); ?>" target="_blank" class="btn-sm btn-info" style="text-decoration:none;">Lihat Dokumen</a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>Tidak ada dokumen yang diunggah.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?php 
include_once '../templates/footer.php'; 
?>