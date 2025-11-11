<?php 
require_once 'config/database.php';

$query_konten = "SELECT nama_konten, isi_konten FROM tbl_konten";
$result_konten = mysqli_query($koneksi, $query_konten);
$konten = [];
while ($row = mysqli_fetch_assoc($result_konten)) {
    $konten[$row['nama_konten']] = $row['isi_konten'];
}

$query_biaya = "SELECT * FROM tbl_biaya ORDER BY urutan ASC";
$result_biaya = mysqli_query($koneksi, $query_biaya);

$total_biaya = 0;
mysqli_data_seek($result_biaya, 0); 
while ($row = mysqli_fetch_assoc($result_biaya)) {
    $total_biaya += $row['jumlah_biaya'];
}

include 'templates/header.php'; 
?>

<main>
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title"><?php echo htmlspecialchars($konten['hero_title']); ?></h1>
                    <p class="hero-subtitle"><?php echo htmlspecialchars($konten['hero_subtitle']); ?></p>
                    <a href="register_orangtua.php" class="btn btn-primary-yellow hero-btn">Daftar Sekarang</a>
                </div>
                <div class="hero-image">
                    <img src="assets/images/gambartkback.png" alt="Anak-anak bermain di TK">
                </div>
            </div>
        </div>
    </section>

    <section class="feature-section">
        <div class="container">
            <h2 class="section-title"><?php echo htmlspecialchars($konten['alur_title']); ?></h2>
            <p class="section-subtitle"><?php echo htmlspecialchars($konten['alur_subtitle']); ?></p>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="card-icon">1</div>
                    <h3 class="card-title"><?php echo htmlspecialchars($konten['alur_1_title']); ?></h3>
                    <p class="card-text"><?php echo htmlspecialchars($konten['alur_1_text']); ?></p>
                </div>
                <div class="feature-card">
                    <div class="card-icon">2</div>
                    <h3 class="card-title"><?php echo htmlspecialchars($konten['alur_2_title']); ?></h3>
                    <p class="card-text"><?php echo htmlspecialchars($konten['alur_2_text']); ?></p>
                </div>
                <div class="feature-card">
                    <div class="card-icon">3</div>
                    <h3 class="card-title"><?php echo htmlspecialchars($konten['alur_3_title']); ?></h3>
                    <p class="card-text"><?php echo htmlspecialchars($konten['alur_3_text']); ?></p>
                </div>
                <div class="feature-card">
                    <div class="card-icon">4</div>
                    <h3 class="card-title"><?php echo htmlspecialchars($konten['alur_4_title']); ?></h3>
                    <p class="card-text"><?php echo htmlspecialchars($konten['alur_4_text']); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="info-section">
        <div class="container">
            <div class="info-grid">
                <div class="info-card">
                    <h2 class="section-title"><?php echo htmlspecialchars($konten['biaya_title']); ?></h2>
                    <p class="section-subtitle"><?php echo htmlspecialchars($konten['biaya_subtitle']); ?></p>
                    <ul class="biaya-list">
                        <?php 
                        mysqli_data_seek($result_biaya, 0); 
                        while($biaya = mysqli_fetch_assoc($result_biaya)): 
                        ?>
                            <li><span><?php echo htmlspecialchars($biaya['deskripsi_biaya']); ?></span> <strong>Rp <?php echo number_format($biaya['jumlah_biaya'], 0, ',', '.'); ?></strong></li>
                        <?php endwhile; ?>
                    </ul>
                    <hr class="biaya-hr">
                    <div class="biaya-total">
                        <span>Total Biaya Masuk</span>
                        <strong>Rp <?php echo number_format($total_biaya, 0, ',', '.'); ?></strong>
                    </div>
                </div>

                <div class="info-card">
                    <h2 class="section-title"><?php echo htmlspecialchars($konten['lokasi_title']); ?></h2>
                    <p class="section-subtitle"><?php echo htmlspecialchars($konten['lokasi_subtitle']); ?></p>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.5753658711383!2d100.16753727472364!3d-0.632303699361522!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4e33753036e91%3A0xadfdbb8d83817edf!2sTK%20AISYIYAH%20KURAITAJI!5e0!3m2!1sid!2sid!4v1750080186298!5m2!1sid!2sid" width="100%" height="250" style="border:0; border-radius: var(--border-radius);" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                    <p class="alamat-text">
                        <?php echo $konten['lokasi_alamat'];  ?>
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'templates/footer.php'; ?>