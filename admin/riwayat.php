<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
include_once '../templates/header_admin.php'; 

$query = "SELECT tanggal_daftar, no_pendaftaran, nama_lengkap_siswa FROM tbl_pendaftar ORDER BY tanggal_daftar DESC";
$result = mysqli_query($koneksi, $query);

$total_pendaftar = mysqli_num_rows($result);
$today = date('Y-m-d');
$query_today = "SELECT COUNT(id) as total_hari_ini FROM tbl_pendaftar WHERE DATE(tanggal_daftar) = '$today'";
$result_today = mysqli_query($koneksi, $query_today);
$stats_today = mysqli_fetch_assoc($result_today);
$pendaftar_hari_ini = $stats_today['total_hari_ini'];
?>

<h3>Riwayat Pendaftaran</h3>
<p>Catatan semua pendaftaran yang masuk ke sistem berdasarkan waktu.</p>

<div class="stats-grid">
    <div class="stat-card">
        <h4>Total Pendaftar</h4>
        <p><?php echo $total_pendaftar; ?></p>
    </div>
    <div class="stat-card">
        <h4>Pendaftar Hari Ini</h4>
        <p><?php echo $pendaftar_hari_ini; ?></p>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu Pendaftaran</th>
                <th>No. Pendaftaran</th>
                <th>Nama Siswa</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($total_pendaftar > 0): $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_daftar'])); ?> WIB</td>
                    <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_lengkap_siswa']); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4" style="text-align: center;">Belum ada riwayat pendaftaran.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once '../templates/footer_admin.php'; ?>