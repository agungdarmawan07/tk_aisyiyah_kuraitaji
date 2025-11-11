<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
check_login_orangtua(); 

$id_orangtua = $_SESSION['id_orangtua'];

$query = "SELECT * FROM tbl_pendaftar WHERE id_orangtua = '$id_orangtua' ORDER BY tanggal_daftar DESC";
$result = mysqli_query($koneksi, $query);
$jumlah_anak_terdaftar = mysqli_num_rows($result);

include_once '../templates/header_orangtua.php';
?>

<div class="portal-layout container">
    <div class="portal-content" style="width: 100%;">
        <h3>Dasbor Anda</h3>
        <p>Selamat datang di portal pendaftaran siswa baru TK Aisyiyah Kuraitaji.</p>
        
        <div class="stats-grid" style="margin-bottom: 30px;">
            <div class="stat-card">
                <h4>Anak Terdaftar</h4>
                <p><?php echo $jumlah_anak_terdaftar; ?></p>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <p class="success-message"><?php echo htmlspecialchars($_GET['success']); ?></p>
        <?php endif; ?>

        <a href="pendaftaran_anak.php" class="btn btn-primary-yellow" style="display: inline-block; margin-bottom: 20px;">+ Daftarkan Anak Baru</a>

        <h4>Riwayat Pendaftaran Anda</h4>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Pendaftaran</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($jumlah_anak_terdaftar > 0): ?>
                        <?php mysqli_data_seek($result, 0);  ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_lengkap_siswa']); ?></td>
                                <td><?php echo formatTanggalIndonesia(date('Y-m-d', strtotime($row['tanggal_daftar']))); ?></td>
                                <td>
                                    <?php 
                                        $status = $row['status_pendaftaran'];
                                        $class = 'status-menunggu';
                                        if ($status == 'Diterima') $class = 'status-diterima';
                                        if ($status == 'Ditolak') $class = 'status-ditolak';
                                    ?>
                                    <span class="status <?php echo $class; ?>"><?php echo htmlspecialchars($status); ?></span>
                                </td>
                                <td>
                                    <a href="lihat_status.php?id=<?php echo $row['id']; ?>" class="btn-sm btn-info">Lihat Detail</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">Anda belum mendaftarkan anak.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../templates/footer.php'; ?>