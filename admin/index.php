<?php
require_once '../config/database.php';
require_once '../utils/functions.php';

include_once '../templates/header_admin.php'; 

$query_total = "SELECT COUNT(id) as total FROM tbl_pendaftar";
$result_total = mysqli_query($koneksi, $query_total);
$stats_total = mysqli_fetch_assoc($result_total)['total'];
$query_menunggu = "SELECT COUNT(id) as total FROM tbl_pendaftar WHERE status_pendaftaran = 'Menunggu'";
$result_menunggu = mysqli_query($koneksi, $query_menunggu);
$stats_menunggu = mysqli_fetch_assoc($result_menunggu)['total'];
$query_diterima = "SELECT COUNT(id) as total FROM tbl_pendaftar WHERE status_pendaftaran = 'Diterima'";
$result_diterima = mysqli_query($koneksi, $query_diterima);
$stats_diterima = mysqli_fetch_assoc($result_diterima)['total'];
$query_ditolak = "SELECT COUNT(id) as total FROM tbl_pendaftar WHERE status_pendaftaran = 'Ditolak'";
$result_ditolak = mysqli_query($koneksi, $query_ditolak);
$stats_ditolak = mysqli_fetch_assoc($result_ditolak)['total'];

$search_query = "";
$status_query = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = mysqli_real_escape_string($koneksi, $_GET['search']);
    $search_query = " AND (p.nama_lengkap_siswa LIKE '%$search_term%' OR p.no_pendaftaran LIKE '%$search_term%')";
}
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $status_term = mysqli_real_escape_string($koneksi, $_GET['status']);
    $status_query = " AND p.status_pendaftaran = '$status_term'";
}
$query_pendaftar = "SELECT p.id, p.no_pendaftaran, p.nama_lengkap_siswa, p.tanggal_daftar, p.status_pendaftaran, o.nama_lengkap as nama_wali FROM tbl_pendaftar p JOIN tbl_orangtua o ON p.id_orangtua = o.id WHERE 1=1 $search_query $status_query ORDER BY p.tanggal_daftar DESC";
$result_pendaftar = mysqli_query($koneksi, $query_pendaftar);
?>

<div class="portal-layout container">
    <div class="portal-content" style="width: 100%;">
        
        <h3>Dashboard Pendaftar</h3>
        <p>Ringkasan dan manajemen data calon siswa yang terdaftar.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Pendaftar</h4>
                <p><?php echo $stats_total; ?></p>
            </div>
            <div class="stat-card" style="border-left-color: var(--color-warning);">
                <h4>Menunggu Verifikasi</h4>
                <p><?php echo $stats_menunggu; ?></p>
            </div>
            <div class="stat-card" style="border-left-color: var(--color-success);">
                <h4>Diterima</h4>
                <p><?php echo $stats_diterima; ?></p>
            </div>
            <div class="stat-card" style="border-left-color: var(--color-danger);">
                <h4>Ditolak</h4>
                <p><?php echo $stats_ditolak; ?></p>
            </div>
        </div>

        <div class="filter-card">
             <form action="index.php" method="GET" class="filter-form">
                <input type="text" name="search" placeholder="Cari Nama / No. Pendaftaran..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="Diterima" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                    <option value="Ditolak" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                </select>
                <button type="submit" class="btn btn-sm btn-info">Filter</button>
                <a href="index.php" class="btn btn-sm btn-secondary">Reset</a>
            </form>
        </div>

        <div class="data-card">
            <h4>Daftar Calon Siswa</h4>
            <div class="table-responsive">
                <table class="data-table">
                   <thead>
                         <tr>
                            <th>No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Siswa</th>
                            <th>Nama Wali</th>
                            <th>Tgl. Daftar</th>
                            <th>Status</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                         <?php if (mysqli_num_rows($result_pendaftar) > 0): $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($result_pendaftar)): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['no_pendaftaran']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['nama_lengkap_siswa']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_wali']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                                    <td>
                                        <?php 
                                            $status = $row['status_pendaftaran'];
                                            $class = 'status-menunggu';
                                            if ($status == 'Diterima') $class = 'status-diterima';
                                            if ($status == 'Ditolak') $class = 'status-ditolak';
                                        ?>
                                        <span class="status <?php echo $class; ?>"><?php echo htmlspecialchars($status); ?></span>
                                    </td>
                                    <td class="action-buttons">
                                        <a href="detail_pendaftar.php?id=<?php echo $row['id']; ?>" class="btn-sm btn-info">Detail</a>
                                        <?php if ($status == 'Menunggu'): ?>
                                            <button class="btn-sm btn-success btn-update-status" data-id="<?php echo $row['id']; ?>" data-status="Diterima">Setujui</button>
                                            <button class="btn-sm btn-danger btn-update-status" data-id="<?php echo $row['id']; ?>" data-status="Ditolak">Tolak</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align:center; padding: 20px;">Tidak ada data yang cocok dengan kriteria filter Anda.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php 
include_once '../templates/footer.php'; 
?>