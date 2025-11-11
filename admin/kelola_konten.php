<?php
require_once '../config/database.php';
require_once '../utils/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan_konten'])) {
    foreach ($_POST as $key => $value) {
        if ($key != 'simpan_konten') {
            $nama_konten = mysqli_real_escape_string($koneksi, $key);
            $isi_konten = mysqli_real_escape_string($koneksi, $value);
            
            $query = "UPDATE tbl_konten SET isi_konten = '$isi_konten' WHERE nama_konten = '$nama_konten'";
            mysqli_query($koneksi, $query);
        }
    }
    $pesan_sukses = "Perubahan konten berhasil disimpan!";
}

$query_konten = "SELECT nama_konten, isi_konten FROM tbl_konten";
$result_konten = mysqli_query($koneksi, $query_konten);
$konten = [];
while ($row = mysqli_fetch_assoc($result_konten)) {
    $konten[$row['nama_konten']] = $row['isi_konten'];
}

include_once '../templates/header_admin.php';
?>

<h3>Kelola Konten Halaman Depan</h3>
<p>Ubah teks dan informasi yang tampil di halaman utama website.</p>

<?php if (isset($pesan_sukses)): ?>
    <p class="success-message"><?php echo $pesan_sukses; ?></p>
<?php endif; ?>

<form action="kelola_konten.php" method="POST" class="content-management-form">
    <input type="hidden" name="simpan_konten" value="1">
    
    <div class="form-section">
        <h4>Bagian Hero (Sambutan Awal)</h4>
        <div class="input-group">
            <label for="hero_title">Judul Utama</label>
            <input type="text" id="hero_title" name="hero_title" value="<?php echo htmlspecialchars($konten['hero_title']); ?>">
        </div>
        <div class="input-group">
            <label for="hero_subtitle">Sub-judul / Deskripsi</label>
            <textarea id="hero_subtitle" name="hero_subtitle" rows="3"><?php echo htmlspecialchars($konten['hero_subtitle']); ?></textarea>
        </div>
    </div>

    <div class="form-section">
        <h4>Bagian Alur Pendaftaran</h4>
        <div class="input-group">
            <label for="alur_title">Judul Bagian Alur</label>
            <input type="text" id="alur_title" name="alur_title" value="<?php echo htmlspecialchars($konten['alur_title']); ?>">
        </div>
        <div class="input-group">
            <label for="alur_subtitle">Sub-judul Bagian Alur</label>
            <textarea id="alur_subtitle" name="alur_subtitle" rows="2"><?php echo htmlspecialchars($konten['alur_subtitle']); ?></textarea>
        </div>
        <div class="form-grid-2">
            <div class="input-group">
                <label for="alur_1_title">Judul Alur 1</label>
                <input type="text" id="alur_1_title" name="alur_1_title" value="<?php echo htmlspecialchars($konten['alur_1_title']); ?>">
            </div>
            <div class="input-group">
                <label for="alur_1_text">Teks Alur 1</label>
                <input type="text" id="alur_1_text" name="alur_1_text" value="<?php echo htmlspecialchars($konten['alur_1_text']); ?>">
            </div>
            <div class="input-group">
                <label for="alur_2_title">Judul Alur 2</label>
                <input type="text" id="alur_2_title" name="alur_2_title" value="<?php echo htmlspecialchars($konten['alur_2_title']); ?>">
            </div>
            <div class="input-group">
                <label for="alur_2_text">Teks Alur 2</label>
                <input type="text" id="alur_2_text" name="alur_2_text" value="<?php echo htmlspecialchars($konten['alur_2_text']); ?>">
            </div>
             <div class="input-group">
                <label for="alur_3_title">Judul Alur 3</label>
                <input type="text" id="alur_3_title" name="alur_3_title" value="<?php echo htmlspecialchars($konten['alur_3_title']); ?>">
            </div>
            <div class="input-group">
                <label for="alur_3_text">Teks Alur 3</label>
                <input type="text" id="alur_3_text" name="alur_3_text" value="<?php echo htmlspecialchars($konten['alur_3_text']); ?>">
            </div>
             <div class="input-group">
                <label for="alur_4_title">Judul Alur 4</label>
                <input type="text" id="alur_4_title" name="alur_4_title" value="<?php echo htmlspecialchars($konten['alur_4_title']); ?>">
            </div>
            <div class="input-group">
                <label for="alur_4_text">Teks Alur 4</label>
                <input type="text" id="alur_4_text" name="alur_4_text" value="<?php echo htmlspecialchars($konten['alur_4_text']); ?>">
            </div>
        </div>
    </div>
    
    <div class="form-section">
        <h4>Bagian Informasi Lainnya</h4>
         <div class="form-grid-2">
            <div class="input-group">
                <label for="biaya_title">Judul Bagian Biaya</label>
                <input type="text" id="biaya_title" name="biaya_title" value="<?php echo htmlspecialchars($konten['biaya_title']); ?>">
            </div>
            <div class="input-group">
                <label for="biaya_subtitle">Sub-judul Bagian Biaya</label>
                <input type="text" id="biaya_subtitle" name="biaya_subtitle" value="<?php echo htmlspecialchars($konten['biaya_subtitle']); ?>">
            </div>
            <div class="input-group">
                <label for="lokasi_title">Judul Bagian Lokasi</label>
                <input type="text" id="lokasi_title" name="lokasi_title" value="<?php echo htmlspecialchars($konten['lokasi_title']); ?>">
            </div>
            <div class="input-group">
                <label for="lokasi_subtitle">Sub-judul Bagian Lokasi</label>
                <input type="text" id="lokasi_subtitle" name="lokasi_subtitle" value="<?php echo htmlspecialchars($konten['lokasi_subtitle']); ?>">
            </div>
         </div>
         <div class="input-group">
            <label for="lokasi_alamat">Alamat Lengkap (termasuk tag HTML jika perlu)</label>
            <textarea id="lokasi_alamat" name="lokasi_alamat" rows="3"><?php echo htmlspecialchars($konten['lokasi_alamat']); ?></textarea>
        </div>
    </div>

    <button type="submit" class="btn btn-primary-yellow">Simpan Perubahan</button>
</form>

<?php include_once '../templates/footer_admin.php'; ?>