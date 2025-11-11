<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
require_once '../utils/fpdf186/fpdf.php';

check_login_orangtua();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Akses tidak valid: ID pendaftar tidak ditemukan.");
}
$id_pendaftar = $_GET['id'];
$id_orangtua_session = $_SESSION['id_orangtua'];

$query = "SELECT p.* FROM tbl_pendaftar p WHERE p.id = '$id_pendaftar' AND p.id_orangtua = '$id_orangtua_session'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) != 1) {
    die("Akses ditolak: Anda tidak memiliki hak untuk mengakses data ini.");
}
$data = mysqli_fetch_assoc($result);

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',15);
        $this->Cell(0,10,'BUKTI PENDAFTARAN SISWA BARU',0,1,'C');
        $this->SetFont('Arial','B',12);
        $this->Cell(0,7,'TK AISYIYAH BUSTANUL ATHFAL KURAITAJI',0,1,'C');
        $this->Ln(7);
        $this->Line(10, 35, 200, 35);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Ini adalah bukti pendaftaran yang sah. Dicetak pada '.date('d M Y H:i').' WIB.',0,0,'C');
    }

    function DataRow($label, $value)
    {
        $this->SetFont('Arial','B',11);
        $this->Cell(60, 7, $label, 0, 0);
        $this->Cell(5, 7, ':', 0, 0, 'C');
        $this->SetFont('Arial','',11);
        $this->MultiCell(0, 7, $value, 0, 'L');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->AddPage();

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0, 10, 'A. INFORMASI PENDAFTARAN', 0, 1);
$pdf->DataRow('Nomor Pendaftaran', $data['no_pendaftaran']);
$pdf->DataRow('Status Pendaftaran', $data['status_pendaftaran']);
$pdf->DataRow('Tanggal Daftar', formatTanggalIndonesia(date('Y-m-d', strtotime($data['tanggal_daftar']))));
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0, 10, 'B. DATA DIRI SISWA', 0, 1);
$pdf->DataRow('Nama Lengkap', $data['nama_lengkap_siswa']);
$pdf->DataRow('NIK', $data['nik_siswa']);
$pdf->DataRow('Tempat, Tanggal Lahir', $data['tempat_lahir_siswa'] . ', ' . formatTanggalIndonesia($data['tanggal_lahir_siswa']));
$pdf->DataRow('Jenis Kelamin', $data['jenis_kelamin']);
$pdf->DataRow('Anak Ke-', $data['anak_ke']);
$pdf->DataRow('Alamat Lengkap', $data['alamat_lengkap']);
$pdf->DataRow('Riwayat Penyakit', !empty($data['riwayat_penyakit']) ? $data['riwayat_penyakit'] : '-');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0, 10, 'C. DATA ORANG TUA', 0, 1);
$pdf->DataRow('Nama Ayah', $data['nama_ayah']);
$pdf->DataRow('Pekerjaan Ayah', $data['pekerjaan_ayah']);
$pdf->DataRow('Nama Ibu', $data['nama_ibu']);
$pdf->DataRow('Pekerjaan Ibu', $data['pekerjaan_ibu']);
$pdf->Ln(10);

$pdf->SetFont('Arial','',10);
$pdf->MultiCell(0, 5, 'Harap simpan bukti pendaftaran ini dengan baik. Status pendaftaran dapat berubah setelah proses verifikasi oleh pihak sekolah. Anda dapat memantau status terbaru melalui portal orang tua.', 0, 'L');

$pdf->Output('D', 'Bukti-Pendaftaran-'.$data['nama_lengkap_siswa'].'.pdf');
?>