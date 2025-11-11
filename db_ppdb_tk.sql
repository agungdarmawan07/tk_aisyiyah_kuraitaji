-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Jun 2025 pada 10.48
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ppdb_tk`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'admin123', 'Administrator Sekolah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_biaya`
--

CREATE TABLE `tbl_biaya` (
  `id` int(11) NOT NULL,
  `deskripsi_biaya` varchar(255) NOT NULL,
  `jumlah_biaya` int(11) NOT NULL,
  `urutan` int(3) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_biaya`
--

INSERT INTO `tbl_biaya` (`id`, `deskripsi_biaya`, `jumlah_biaya`, `urutan`) VALUES
(1, 'Formulir Pendaftaran', 150000, 10),
(2, 'Uang Pembangunan', 1000000, 20),
(3, 'SPP Bulan Pertama', 150000, 30),
(4, 'Seragam (3 Stel)', 450000, 40);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_dokumen`
--

CREATE TABLE `tbl_dokumen` (
  `id` int(11) NOT NULL,
  `id_pendaftar` int(11) NOT NULL,
  `jenis_dokumen` enum('Akta Lahir','Kartu Keluarga','Foto Siswa') NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `lokasi_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_dokumen`
--

INSERT INTO `tbl_dokumen` (`id`, `id_pendaftar`, `jenis_dokumen`, `nama_file`, `lokasi_file`) VALUES
(1, 1, 'Akta Lahir', 'contoh_akta.pdf', 'uploads/akta/contoh_akta.pdf'),
(2, 1, 'Kartu Keluarga', 'contoh_kk.pdf', 'uploads/kk/contoh_kk.pdf'),
(3, 1, 'Foto Siswa', 'contoh_foto.jpg', 'uploads/foto/contoh_foto.jpg'),
(4, 2, 'Akta Lahir', 'contoh_akta.pdf', 'uploads/akta/contoh_akta.pdf'),
(5, 2, 'Kartu Keluarga', 'contoh_kk.pdf', 'uploads/kk/contoh_kk.pdf'),
(6, 2, 'Foto Siswa', 'contoh_foto.jpg', 'uploads/foto/contoh_foto.jpg'),
(7, 3, 'Akta Lahir', 'contoh_akta.pdf', 'uploads/akta/contoh_akta.pdf'),
(8, 3, 'Kartu Keluarga', 'contoh_kk.pdf', 'uploads/kk/contoh_kk.pdf'),
(9, 3, 'Foto Siswa', 'contoh_foto.jpg', 'uploads/foto/contoh_foto.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_konten`
--

CREATE TABLE `tbl_konten` (
  `id` int(11) NOT NULL,
  `nama_konten` varchar(100) NOT NULL,
  `isi_konten` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_konten`
--

INSERT INTO `tbl_konten` (`id`, `nama_konten`, `isi_konten`) VALUES
(1, 'hero_title', 'PPDB Online TK Aisyiyah Kuraitaji Tahun Ajaran 2025/2026'),
(2, 'hero_subtitle', 'Membentuk generasi cerdas, ceria, dan berakhlak mulia melalui pendidikan usia dini yang berkualitas dan menyenangkan.'),
(3, 'alur_title', 'Alur Pendaftaran Mudah & Cepat'),
(4, 'alur_subtitle', 'Ikuti 4 langkah mudah untuk mendaftarkan putra-putri Anda.'),
(5, 'alur_1_title', 'Buat Akun Wali'),
(6, 'alur_1_text', 'Lakukan registrasi sebagai orang tua/wali untuk mendapatkan akses ke portal pendaftaran.'),
(7, 'alur_2_title', 'Isi Formulir'),
(8, 'alur_2_text', 'Login dan lengkapi formulir pendaftaran dengan data calon siswa secara akurat.'),
(9, 'alur_3_title', 'Unggah Dokumen'),
(10, 'alur_3_text', 'Siapkan dan unggah dokumen pendukung seperti Akta Lahir, KK, dan pas foto.'),
(11, 'alur_4_title', 'Pantau Status'),
(12, 'alur_4_text', 'Pihak sekolah akan melakukan verifikasi. Anda dapat memantau status kelulusan di portal.'),
(13, 'biaya_title', 'Informasi Biaya'),
(14, 'biaya_subtitle', 'Rincian biaya untuk pendaftaran siswa baru.'),
(15, 'lokasi_title', 'Lokasi Kami'),
(16, 'lokasi_subtitle', 'Kunjungi kami di alamat berikut.'),
(17, 'lokasi_alamat', '<strong>TK Aisyiyah Bustanul Athfal Kuraitaji</strong><br>Jl. Prof. Dr. Hamka, Air Tawar Bar., Kec. Padang Utara, Kota Padang, Sumatera Barat 25171 (Alamat contoh dekat UNP)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_orangtua`
--

CREATE TABLE `tbl_orangtua` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `tanggal_registrasi` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_orangtua`
--

INSERT INTO `tbl_orangtua` (`id`, `nama_lengkap`, `email`, `password`, `no_hp`, `tanggal_registrasi`) VALUES
(1, 'Budi Santoso', 'budi.s@example.com', 'password123', '081234567801', '2025-06-16 07:56:09'),
(2, 'Siti Aminah', 'siti.a@example.com', 'password123', '081234567802', '2025-06-16 07:56:09'),
(3, 'Agus Setiawan', 'agus.s@example.com', 'password123', '081234567803', '2025-06-16 07:56:09'),
(4, 'Dewi Lestari', 'dewi.l@example.com', 'password123', '081234567804', '2025-06-16 07:56:09'),
(5, 'Eko Prasetyo', 'eko.p@example.com', 'password123', '081234567805', '2025-06-16 07:56:09'),
(6, 'Fitri Handayani', 'fitri.h@example.com', 'password123', '081234567806', '2025-06-16 07:56:09'),
(7, 'Gunawan Wibisono', 'gunawan.w@example.com', 'password123', '081234567807', '2025-06-16 07:56:09'),
(8, 'Hesti Puspita', 'hesti.p@example.com', 'password123', '081234567808', '2025-06-16 07:56:09'),
(9, 'Indra Cahyono', 'indra.c@example.com', 'password123', '081234567809', '2025-06-16 07:56:09'),
(10, 'Joko Susilo', 'joko.s@example.com', 'password123', '081234567810', '2025-06-16 07:56:09'),
(11, 'Kartika Sari', 'kartika.s@example.com', 'password123', '081234567811', '2025-06-16 07:56:09'),
(12, 'Lutfi Hakim', 'lutfi.h@example.com', 'password123', '081234567812', '2025-06-16 07:56:09'),
(13, 'Maya Anggraini', 'maya.a@example.com', 'password123', '081234567813', '2025-06-16 07:56:09'),
(14, 'Nanda Putra', 'nanda.p@example.com', 'password123', '081234567814', '2025-06-16 07:56:09'),
(15, 'Putri Wulandari', 'putri.w@example.com', 'password123', '081234567815', '2025-06-16 07:56:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pendaftar`
--

CREATE TABLE `tbl_pendaftar` (
  `id` int(11) NOT NULL,
  `id_orangtua` int(11) NOT NULL,
  `no_pendaftaran` varchar(20) NOT NULL,
  `status_pendaftaran` enum('Menunggu','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `tanggal_daftar` datetime NOT NULL DEFAULT current_timestamp(),
  `notif_status_baru` int(1) NOT NULL DEFAULT 0,
  `nama_lengkap_siswa` varchar(100) NOT NULL,
  `nik_siswa` varchar(16) NOT NULL,
  `tempat_lahir_siswa` varchar(50) NOT NULL,
  `tanggal_lahir_siswa` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `anak_ke` int(2) NOT NULL,
  `nama_ayah` varchar(100) NOT NULL,
  `pekerjaan_ayah` varchar(50) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `pekerjaan_ibu` varchar(50) NOT NULL,
  `alamat_lengkap` text NOT NULL,
  `riwayat_penyakit` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_pendaftar`
--

INSERT INTO `tbl_pendaftar` (`id`, `id_orangtua`, `no_pendaftaran`, `status_pendaftaran`, `tanggal_daftar`, `notif_status_baru`, `nama_lengkap_siswa`, `nik_siswa`, `tempat_lahir_siswa`, `tanggal_lahir_siswa`, `jenis_kelamin`, `anak_ke`, `nama_ayah`, `pekerjaan_ayah`, `nama_ibu`, `pekerjaan_ibu`, `alamat_lengkap`, `riwayat_penyakit`) VALUES
(1, 1, 'PPDB25-001', 'Diterima', '2025-06-16 07:56:09', 0, 'Rizky Pratama', '1371011010190001', 'Padang', '2019-10-10', 'Laki-laki', 1, 'Budi Santoso', 'Wiraswasta', 'Ani Suryani', 'Ibu Rumah Tangga', 'Jl. Merdeka No. 1, Padang', NULL),
(2, 2, 'PPDB25-002', 'Diterima', '2025-06-16 07:56:09', 0, 'Alya Putri', '1371011505190002', 'Bukittinggi', '2019-05-15', 'Perempuan', 2, 'Ahmad Fauzi', 'PNS', 'Siti Aminah', 'Guru', 'Jl. Sudirman No. 2, Padang', NULL),
(3, 3, 'PPDB25-003', 'Menunggu', '2025-06-16 07:56:09', 0, 'Fajar Ramadhan', '1371012003190003', 'Payakumbuh', '2019-03-20', 'Laki-laki', 1, 'Agus Setiawan', 'Karyawan Swasta', 'Rina Marlina', 'Perawat', 'Jl. Pahlawan No. 3, Padang', NULL),
(4, 4, 'PPDB25-004', 'Ditolak', '2025-06-16 07:56:09', 0, 'Bunga Citra', '1371010507190004', 'Padang', '2019-07-05', 'Perempuan', 1, 'Hendra Wijaya', 'Pedagang', 'Dewi Lestari', 'Ibu Rumah Tangga', 'Jl. Diponegoro No. 4, Padang', NULL),
(5, 5, 'PPDB25-005', 'Diterima', '2025-06-16 07:56:09', 0, 'Daffa Al-Ghazali', '1371011212190005', 'Solok', '2019-12-12', 'Laki-laki', 3, 'Eko Prasetyo', 'TNI', 'Wati Ningsih', 'Ibu Rumah Tangga', 'Jl. Gatot Subroto No. 5, Padang', NULL),
(6, 6, 'PPDB25-006', 'Menunggu', '2025-06-16 07:56:09', 0, 'Zahra Annisa', '1371012501200006', 'Padang Panjang', '2020-01-25', 'Perempuan', 1, 'Toni Saputra', 'Montir', 'Fitri Handayani', 'Penjahit', 'Jl. Imam Bonjol No. 6, Padang', NULL),
(7, 7, 'PPDB25-007', 'Diterima', '2025-06-16 07:56:09', 0, 'Galih Ginanjar', '1371010102200007', 'Padang', '2020-02-01', 'Laki-laki', 2, 'Gunawan Wibisono', 'Arsitek', 'Lia Amelia', 'Dosen', 'Jl. Kartini No. 7, Padang', NULL),
(8, 8, 'PPDB25-008', 'Menunggu', '2025-06-16 07:56:09', 0, 'Kirana Putri', '1371011804200008', 'Pariaman', '2020-04-18', 'Perempuan', 1, 'Dedi Kurniawan', 'Polisi', 'Hesti Puspita', 'Bidan', 'Jl. Teuku Umar No. 8, Padang', NULL),
(9, 9, 'PPDB25-009', 'Diterima', '2025-06-16 07:56:09', 0, 'Bayu Adjie', '1371010909190009', 'Padang', '2019-09-09', 'Laki-laki', 1, 'Indra Cahyono', 'Pengacara', 'Sari Dewi', 'Notaris', 'Jl. Rasuna Said No. 9, Padang', NULL),
(10, 10, 'PPDB25-010', 'Ditolak', '2025-06-16 07:56:09', 0, 'Kevin Sanjaya', '1371013011190010', 'Painan', '2019-11-30', 'Laki-laki', 2, 'Joko Susilo', 'Nelayan', 'Susanti', 'Pedagang Ikan', 'Jl. Samudera No. 10, Padang', NULL),
(11, 11, 'PPDB25-011', 'Menunggu', '2025-06-16 07:56:09', 0, 'Nayla Az-Zahra', '1371011402200011', 'Padang', '2020-02-14', 'Perempuan', 1, 'Rahmat Hidayat', 'Dosen', 'Kartika Sari', 'Ibu Rumah Tangga', 'Jl. Gajah Mada No. 11, Padang', NULL),
(12, 12, 'PPDB25-012', 'Diterima', '2025-06-16 07:56:09', 0, 'Rangga Perkasa', '1371010706190012', 'Sawahlunto', '2019-06-07', 'Laki-laki', 1, 'Lutfi Hakim', 'Pengusaha', 'Lia Dahlia', 'Pengusaha', 'Jl. Hayam Wuruk No. 12, Padang', NULL),
(13, 13, 'PPDB25-013', 'Menunggu', '2025-06-16 07:56:09', 0, 'Cinta Laura', '1371012208190013', 'Batusangkar', '2019-08-22', 'Perempuan', 2, 'Yudi Prawira', 'Dokter', 'Maya Anggraini', 'Dokter', 'Jl. Proklamasi No. 13, Padang', NULL),
(14, 14, 'PPDB25-014', 'Diterima', '2025-06-16 07:56:09', 0, 'Aditya Nugraha', '1371011110190014', 'Padang', '2019-10-11', 'Laki-laki', 1, 'Nanda Putra', 'Programmer', 'Dina Mariana', 'Analyst', 'Jl. Veteran No. 14, Padang', NULL),
(15, 15, 'PPDB25-015', 'Menunggu', '2025-06-16 07:56:09', 0, 'Tiara Andini', '1371010303200015', 'Mentawai', '2020-03-03', 'Perempuan', 1, 'Surya Dharma', 'PNS', 'Putri Wulandari', 'Guru', 'Jl. Pemuda No. 15, Padang', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `tbl_biaya`
--
ALTER TABLE `tbl_biaya`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tbl_dokumen`
--
ALTER TABLE `tbl_dokumen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pendaftar` (`id_pendaftar`);

--
-- Indeks untuk tabel `tbl_konten`
--
ALTER TABLE `tbl_konten`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_konten` (`nama_konten`);

--
-- Indeks untuk tabel `tbl_orangtua`
--
ALTER TABLE `tbl_orangtua`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `tbl_pendaftar`
--
ALTER TABLE `tbl_pendaftar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`),
  ADD KEY `id_orangtua` (`id_orangtua`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tbl_biaya`
--
ALTER TABLE `tbl_biaya`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_dokumen`
--
ALTER TABLE `tbl_dokumen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tbl_konten`
--
ALTER TABLE `tbl_konten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `tbl_orangtua`
--
ALTER TABLE `tbl_orangtua`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `tbl_pendaftar`
--
ALTER TABLE `tbl_pendaftar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_dokumen`
--
ALTER TABLE `tbl_dokumen`
  ADD CONSTRAINT `tbl_dokumen_ibfk_1` FOREIGN KEY (`id_pendaftar`) REFERENCES `tbl_pendaftar` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_pendaftar`
--
ALTER TABLE `tbl_pendaftar`
  ADD CONSTRAINT `tbl_pendaftar_ibfk_1` FOREIGN KEY (`id_orangtua`) REFERENCES `tbl_orangtua` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
