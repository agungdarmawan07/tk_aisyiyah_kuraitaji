<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
require_once '../utils/fpdf186/fpdf.php'; 
check_login_admin();

if (!isset($_GET['id'])) {
    die("ID pendaftar tidak valid.");
}
$id_pendaftar = $_GET['id'];

$query = "SELECT * FROM tbl_pendaftar WHERE id = '$id_pendaftar'";
$result = mysqli_query($koneksi, $query);
if (mysqli_num_rows($result) != 1) die("Data tidak ditemukan.");
$data = mysqli_fetch_assoc($result);

$query_foto = "SELECT lokasi_file FROM tbl_dokumen WHERE id_pendaftar = '$id_pendaftar' AND jenis_dokumen = 'Foto Siswa'";
$result_foto = mysqli_query($koneksi, $query_foto);
$lokasi_foto = null;
if (mysqli_num_rows($result_foto) == 1) {
    $data_foto = mysqli_fetch_assoc($result_foto);
    $lokasi_foto = '../' . $data_foto['lokasi_file'];
}

class PDF extends FPDF
{
    function Header()
    {

        $this->SetFont('Arial','B',15);
        $this->Cell(80);
        $this->Cell(30,10,'BIODATA CALON SISWA',0,0,'C');
        $this->Ln(5);
        $this->SetFont('Arial','B',12);
        $this->Cell(80);
        $this->Cell(30,10,'TK AISYIYAH BUSTANUL ATHFAL KURAITAJI',0,0,'C');
        $this->Ln(15);
        $this->Line(10, 35, 200, 35); 
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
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
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0, 10, 'A. INFORMASI PENDAFTARAN', 0, 1);
$pdf->DataRow('Nomor Pendaftaran', $data['no_pendaftaran']);
$pdf->DataRow('Status Pendaftaran', $data['status_pendaftaran']);
$pdf->DataRow('Tanggal Daftar', formatTanggalIndonesia(date('Y-m-d', strtotime($data['tanggal_daftar']))));
$pdf->Ln(5);

if ($lokasi_foto && file_exists($lokasi_foto)) {
    $pdf->Image($lokasi_foto, 150, 45, 40, 0); 
}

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
$pdf->Cell(0, 10, 'Dicetak pada: ' . date('d M Y, H:i').' WIB', 0, 1);

$pdf->Output('D', 'Biodata-'.$data['nama_lengkap_siswa'].'.pdf'); 
?>