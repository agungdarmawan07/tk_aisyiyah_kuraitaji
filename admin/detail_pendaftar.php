<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
include_once '../templates/header_admin.php';

if (!isset($_GET['id'])) {
    echo "ID Pendaftar tidak ditemukan.";
    exit();
}
$id_pendaftar = $_GET['id'];

$query = "SELECT p.*, o.nama_lengkap as nama_wali, o.email as email_wali, o.no_hp as no_hp_wali FROM tbl_pendaftar p JOIN tbl_orangtua o ON p.id_orangtua = o.id WHERE p.id = '$id_pendaftar'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) != 1) {
    echo "Data pendaftar tidak ditemukan.";
    exit();
}
$data = mysqli_fetch_assoc($result);

$query_dokumen = "SELECT * FROM tbl_dokumen WHERE id_pendaftar = '$id_pendaftar'";
$result_dokumen = mysqli_query($koneksi, $query_dokumen);
$dokumen = [];
while ($row = mysqli_fetch_assoc($result_dokumen)) {
    $dokumen[$row['jenis_dokumen']] = $row;
}
?>

<h3>Detail Pendaftar: <?php echo htmlspecialchars($data['nama_lengkap_siswa']); ?></h3>
<a href="index.php">&larr; Kembali ke Dashboard</a>
<a href="cetak_biodata.php?id=<?php echo $id_pendaftar; ?>" target="_blank" class="btn btn-primary" style="float: right;">Cetak Biodata (PDF)</a>

<div class="detail-grid">
    <div class="detail-card">
        <h4>Status Pendaftaran</h4>
        <p class="status-detail <?php echo strtolower($data['status_pendaftaran']); ?>"><?php echo htmlspecialchars($data['status_pendaftaran']); ?></p>
    </div>
     <div class="detail-card">
        <h4>Data Wali</h4>
        <table>
            <tr><td>Nama</td><td>: <?php echo htmlspecialchars($data['nama_wali']); ?></td></tr>
            <tr><td>Email</td><td>: <?php echo htmlspecialchars($data['email_wali']); ?></td></tr>
            <tr><td>No. HP</td><td>: <?php echo htmlspecialchars($data['no_hp_wali']); ?></td></tr>
        </table>
    </div>
</div>

<div class="detail-card">
    <h4>Informasi Lengkap Calon Siswa</h4>
    <table>
        <tr><td width="200">No. Pendaftaran</td><td>: <?php echo htmlspecialchars($data['no_pendaftaran']); ?></td></tr>
        <tr><td>Nama Lengkap</td><td>: <?php echo htmlspecialchars($data['nama_lengkap_siswa']); ?></td></tr>
        <tr><td>NIK</td><td>: <?php echo htmlspecialchars($data['nik_siswa']); ?></td></tr>
        <tr><td>Tempat, Tanggal Lahir</td><td>: <?php echo htmlspecialchars($data['tempat_lahir_siswa']) . ', ' . formatTanggalIndonesia($data['tanggal_lahir_siswa']); ?></td></tr>
        <tr><td>Jenis Kelamin</td><td>: <?php echo htmlspecialchars($data['jenis_kelamin']); ?></td></tr>
        <tr><td>Anak Ke-</td><td>: <?php echo htmlspecialchars($data['anak_ke']); ?></td></tr>
        <tr><td>Alamat</td><td>: <?php echo htmlspecialchars($data['alamat_lengkap']); ?></td></tr>
        <tr><td>Riwayat Penyakit</td><td>: <?php echo !empty($data['riwayat_penyakit']) ? htmlspecialchars($data['riwayat_penyakit']) : '-'; ?></td></tr>
    </table>
</div>

<div class="detail-card">
    <h4>Dokumen Terlampir</h4>
    <ul>
        <?php if (!empty($dokumen)): ?>
            <?php foreach($dokumen as $jenis => $file): ?>
                <li><?php echo $jenis; ?>: <a href="../<?php echo htmlspecialchars($file['lokasi_file']); ?>" target="_blank" class="btn-sm btn-info">Lihat Dokumen</a></li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>Tidak ada dokumen yang diunggah.</li>
        <?php endif; ?>
    </ul>
</div>

<?php include_once '../templates/footer_admin.php'; ?>