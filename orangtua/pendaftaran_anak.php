<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
check_login_orangtua();
include_once '../templates/header_orangtua.php';
?>

<div class="portal-layout container">
    <div class="portal-content" style="width:100%">
        <h3>Formulir Pendaftaran Siswa Baru</h3>
        <p>Silakan isi data calon siswa dengan lengkap dan benar.</p>

        <?php if (isset($_GET['error'])): ?>
            <p class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>

        <form action="proses_pendaftaran.php" method="POST" enctype="multipart/form-data">
            <div class="form-section">
                <h4>A. Data Calon Siswa</h4>
                <div class="form-grid-2">
                    <div class="input-group">
                        <label for="nama_lengkap_siswa">Nama Lengkap Siswa</label>
                        <input type="text" id="nama_lengkap_siswa" name="nama_lengkap_siswa" required>
                    </div>
                    <div class="input-group">
                        <label for="nik_siswa">NIK Siswa (terdapat di KK)</label>
                        <input type="text" id="nik_siswa" name="nik_siswa" required pattern="\d{16}" title="NIK harus 16 digit angka">
                    </div>
                    <div class="input-group">
                        <label for="tempat_lahir_siswa">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir_siswa" name="tempat_lahir_siswa" required>
                    </div>
                    <div class="input-group">
                        <label for="tanggal_lahir_siswa">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir_siswa" name="tanggal_lahir_siswa" required>
                    </div>
                    <div class="input-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih...</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="anak_ke">Anak Ke-</label>
                        <input type="number" id="anak_ke" name="anak_ke" required min="1">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4>B. Data Orang Tua (Sebagai Penanggung Jawab)</h4>
                <div class="form-grid-2">
                    <div class="input-group">
                        <label for="nama_ayah">Nama Ayah</label>
                        <input type="text" id="nama_ayah" name="nama_ayah" required>
                    </div>
                    <div class="input-group">
                        <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                        <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" required>
                    </div>
                     <div class="input-group">
                        <label for="nama_ibu">Nama Ibu</label>
                        <input type="text" id="nama_ibu" name="nama_ibu" required>
                    </div>
                    <div class="input-group">
                        <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                        <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4>C. Alamat & Riwayat Kesehatan</h4>
                <div class="input-group">
                    <label for="alamat_lengkap">Alamat Lengkap Sesuai KK</label>
                    <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3" required></textarea>
                </div>
                <div class="input-group">
                    <label for="riwayat_penyakit">Riwayat Penyakit (jika ada, isi dengan "-" jika tidak ada)</label>
                    <textarea id="riwayat_penyakit" name="riwayat_penyakit" rows="2" required></textarea>
                </div>
            </div>
            
            <div class="form-section">
                <h4>D. Upload Dokumen</h4>
                <p class="info" style="margin:0; padding-bottom:15px;">Format: JPG, PNG, atau PDF. Ukuran maks: 2MB.</p>
                <div class="form-grid-3">
                    <div class="input-group">
                        <label for="file_akta">Akta Kelahiran</label>
                        <input type="file" id="file_akta" name="file_akta" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <div class="input-group">
                        <label for="file_kk">Kartu Keluarga (KK)</label>
                        <input type="file" id="file_kk" name="file_kk" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <div class="input-group">
                        <label for="file_foto">Pas Foto Siswa (3x4)</label>
                        <input type="file" id="file_foto" name="file_foto" accept=".jpg,.jpeg,.png" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary-yellow" style="margin-top: 20px; font-size: 1.1rem; padding: 12px;">Kirim Pendaftaran</button>
        </form>
    </div>
</div>

<?php include_once '../templates/footer.php'; ?>