<?php
require_once '../config/database.php';
require_once '../utils/functions.php';
require_once '../utils/fpdf186/fpdf.php';

check_login_admin();

$query = "SELECT no_pendaftaran, nama_lengkap_siswa, jenis_kelamin, nama_ayah, status_pendaftaran FROM tbl_pendaftar ORDER BY tanggal_daftar ASC";
$result = mysqli_query($koneksi, $query);

class PDF_Rekap extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'REKAPITULASI PENDAFTARAN SISWA BARU',0,1,'C');
        $this->SetFont('Arial','B',11);
        $this->Cell(0,5,'TK AISYIYAH BUSTANUL ATHFAL KURAITAJI',0,1,'C');
        $this->Ln(10);
        
        // Header Tabel
        $this->SetFont('Arial','B',10);
        $this->SetFillColor(230,230,230); // Warna abu-abu
        $this->Cell(10, 10, 'No', 1, 0, 'C', true);
        $this->Cell(40, 10, 'No. Pendaftaran', 1, 0, 'C', true);
        $this->Cell(65, 10, 'Nama Siswa', 1, 0, 'C', true);
        $this->Cell(45, 10, 'Nama Ayah', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Status', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Laporan dicetak pada '.date('d/m/Y H:i').' | Halaman '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new PDF_Rekap('L', 'mm', 'A4'); // L untuk landscape
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

if (mysqli_num_rows($result) > 0) {
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->Cell(10, 8, $no++, 1, 0, 'C');
        $pdf->Cell(40, 8, $row['no_pendaftaran'], 1, 0);
        $pdf->Cell(65, 8, $row['nama_lengkap_siswa'], 1, 0);
        $pdf->Cell(45, 8, $row['nama_ayah'], 1, 0);
        $pdf->Cell(30, 8, $row['status_pendaftaran'], 1, 1, 'C');
    }
} else {
    $pdf->Cell(0, 10, 'Tidak ada data pendaftar.', 1, 1, 'C');
}

$pdf->Output('I', 'Laporan_Rekap_Pendaftar.pdf');
?>