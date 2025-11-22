<?php
/**
 * PDF Generator untuk Aplikasi Manajemen Pegawai
 * Menggunakan TCPDF Library
 */

require_once '../config/koneksi.php';
require_once '../vendor/tecnickcom/tcpdf/tcpdf.php';
require_once 'pegawai_functions.php';
require_once 'jabatan_functions.php';

class PegawaiPDF extends TCPDF {
    
    // Page header
    public function Header() {
        // Logo (jika ada)
        // $this->Image('../assets/img/logo.png', 15, 10, 25, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        
        // Set font
        $this->SetFont('helvetica', 'B', 18);
        
        // Title
        $this->Cell(0, 10, 'APLIKASI MANAJEMEN PEGAWAI', 0, 1, 'C');
        
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 5, 'Jl. Sipahutar, Kota,PematangSiantar,Sumatra Utara', 0, 1, 'C');
        $this->Cell(0, 5, 'Telp: +62 813-6303-0621 | Email: info@perusahaan.com', 0, 1, 'C');
        
        // Line break
        $this->Ln(3);
        
        // Line
        $this->SetLineWidth(0.5);
        $this->Line(15, $this->GetY(), 282, $this->GetY());
        $this->Ln(5);
    }
    
    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        
        // Page number
        $this->Cell(0, 10, 'Halaman ' . $this->getAliasNumPage() . ' dari ' . $this->getAliasNbPages(), 0, 0, 'C');
    }
}

// Fungsi untuk generate PDF laporan pegawai lengkap
function generateLaporanPegawaiPDF($conn, $output_mode = 'I') {
    // Create PDF object
    $pdf = new PegawaiPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('Aplikasi Manajemen Pegawai');
    $pdf->SetAuthor('Administrator');
    $pdf->SetTitle('Laporan Data Pegawai');
    $pdf->SetSubject('Data Pegawai Lengkap');
    $pdf->SetKeywords('Pegawai, Laporan, PDF');
    
    // Set margins
    $pdf->SetMargins(15, 45, 15);
    $pdf->SetHeaderMargin(10);
    $pdf->SetFooterMargin(10);
    
    // Set auto page breaks
    $pdf->SetAutoPageBreak(TRUE, 20);
    
    // Add a page
    $pdf->AddPage();
    
    // Set font
    $pdf->SetFont('helvetica', 'B', 14);
    
    // Report title
    $pdf->Cell(0, 8, 'LAPORAN DATA PEGAWAI', 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 5, 'Tanggal Cetak: ' . date('d F Y, H:i:s'), 0, 1, 'C');
    $pdf->Ln(5);
    
    // Get data
    $pegawai = getAllPegawai($conn);
    
    // Create table
    $html = '
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 9pt;
        }
        td {
            padding: 6px;
            border: 1px solid #ddd;
            font-size: 8pt;
        }
        .center {
            text-align: center;
        }
        .header-row {
            background-color: #4CAF50;
            color: white;
        }
    </style>
    
    <table cellpadding="4">
        <thead>
            <tr class="header-row">
                <th width="4%"><strong>No</strong></th>
                <th width="12%"><strong>NIP</strong></th>
                <th width="20%"><strong>Nama Lengkap</strong></th>
                <th width="12%"><strong>Jabatan</strong></th>
                <th width="15%"><strong>Telepon</strong></th>
                <th width="20%"><strong>Email</strong></th>
                <th width="17%"><strong>Alamat</strong></th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    foreach ($pegawai as $row) {
        $html .= '<tr>
            <td class="center">' . $no++ . '</td>
            <td>' . htmlspecialchars($row['nip']) . '</td>
            <td>' . htmlspecialchars($row['nama_lengkap']) . '</td>
            <td class="center">' . htmlspecialchars($row['nama_jabatan']) . '</td>
            <td>' . htmlspecialchars($row['telepon']) . '</td>
            <td>' . htmlspecialchars($row['email']) . '</td>
            <td>' . htmlspecialchars(substr($row['alamat'], 0, 50)) . '</td>
        </tr>';
    }
    
    $html .= '</tbody></table>';
    
    // Print table
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Summary
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(0, 5, 'Total Pegawai: ' . count($pegawai) . ' orang', 0, 1, 'L');
    
    // Signature section
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', '', 10);
    
    // Date and place
    $pdf->Cell(190, 5, '', 0, 0); // Empty cell for spacing
    $pdf->Cell(0, 5, 'Kota, ' . date('d F Y'), 0, 1, 'L');
    
    // Position
    $pdf->Cell(190, 5, '', 0, 0);
    $pdf->Cell(0, 5, 'Kepala Bagian HRD', 0, 1, 'L');
    
    // Space for signature
    $pdf->Ln(15);
    
    // Name
    $pdf->Cell(190, 5, '', 0, 0);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(0, 5, '(_____________________)', 0, 1, 'L');
    
    // Output PDF
    $filename = 'Laporan_Pegawai_' . date('d-m-Y_His') . '.pdf';
    $pdf->Output($filename, $output_mode);
}

// Fungsi untuk generate PDF laporan per jabatan
function generateLaporanPerJabatanPDF($conn, $id_jabatan, $output_mode = 'I') {
    // Create PDF object
    $pdf = new PegawaiPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('Aplikasi Manajemen Pegawai');
    $pdf->SetTitle('Laporan Pegawai Per Jabatan');
    
    // Set margins
    $pdf->SetMargins(15, 45, 15);
    $pdf->SetAutoPageBreak(TRUE, 20);
    
    // Add page
    $pdf->AddPage();
    
    // Get jabatan info
    $jabatan = getJabatanById($conn, $id_jabatan);
    $pegawai = getPegawaiByJabatan($conn, $id_jabatan);
    
    // Title
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 8, 'LAPORAN PEGAWAI PER JABATAN', 0, 1, 'C');
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(0, 6, 'Jabatan: ' . $jabatan['nama_jabatan'], 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(0, 5, 'Tanggal Cetak: ' . date('d F Y, H:i:s'), 0, 1, 'C');
    $pdf->Ln(5);
    
    // Table
    $html = '
    <table cellpadding="4" border="1">
        <thead>
            <tr style="background-color: #4CAF50; color: white;">
                <th width="8%">No</th>
                <th width="20%">NIP</th>
                <th width="35%">Nama</th>
                <th width="20%">Telepon</th>
                <th width="17%">Tgl Masuk</th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    foreach ($pegawai as $row) {
        $html .= '<tr>
            <td align="center">' . $no++ . '</td>
            <td>' . $row['nip'] . '</td>
            <td>' . $row['nama_lengkap'] . '</td>
            <td>' . $row['telepon'] . '</td>
            <td align="center">' . date('d-m-Y', strtotime($row['tanggal_masuk'])) . '</td>
        </tr>';
    }
    
    $html .= '</tbody></table>';
    
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Summary
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(0, 5, 'Total Pegawai: ' . count($pegawai) . ' orang', 0, 1, 'L');
    
    // Output
    $filename = 'Laporan_' . str_replace(' ', '_', $jabatan['nama_jabatan']) . '_' . date('d-m-Y') . '.pdf';
    $pdf->Output($filename, $output_mode);
}

// Fungsi untuk generate kartu pegawai (ID Card)
function generateKartuPegawaiPDF($conn, $id_pegawai, $output_mode = 'I') {
    // Create PDF
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetMargins(10, 10, 10);
    $pdf->AddPage();
    
    // Get data
    $pegawai = getPegawaiById($conn, $id_pegawai);
    
    // Card design
    $html = '
    <style>
        .card {
            border: 2px solid #333;
            border-radius: 10px;
            padding: 15px;
            width: 85mm;
            height: 54mm;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .header {
            text-align: center;
            color: white;
            font-weight: bold;
            font-size: 14pt;
            margin-bottom: 10px;
        }
        .content {
            background: white;
            padding: 10px;
            border-radius: 5px;
            font-size: 9pt;
        }
        .label {
            font-weight: bold;
            color: #333;
        }
    </style>
    
    <div class="card">
        <div class="header">KARTU PEGAWAI</div>
        <div class="content">
            <table cellpadding="3">
                <tr>
                    <td class="label" width="30%">NIP</td>
                    <td>: ' . $pegawai['nip'] . '</td>
                </tr>
                <tr>
                    <td class="label">Nama</td>
                    <td>: ' . $pegawai['nama_lengkap'] . '</td>
                </tr>
                <tr>
                    <td class="label">Jabatan</td>
                    <td>: ' . $pegawai['nama_jabatan'] . '</td>
                </tr>
                <tr>
                    <td class="label">Telepon</td>
                    <td>: ' . $pegawai['telepon'] . '</td>
                </tr>
            </table>
        </div>
    </div>';
    
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Output
    $filename = 'Kartu_' . $pegawai['nip'] . '.pdf';
    $pdf->Output($filename, $output_mode);
}

// Fungsi untuk generate statistik dalam PDF
function generateStatistikPDF($conn, $output_mode = 'I') {
    $pdf = new PegawaiPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    
    $pdf->SetMargins(15, 45, 15);
    $pdf->SetAutoPageBreak(TRUE, 20);
    $pdf->AddPage();
    
    // Title
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 8, 'LAPORAN STATISTIK PEGAWAI', 0, 1, 'C');
    $pdf->Ln(5);
    
    // Get statistics
    $stats = getStatistikPegawai($conn);
    
    // Summary boxes
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetFillColor(52, 152, 219);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(90, 10, 'Total Pegawai: ' . $stats['total'], 1, 0, 'C', true);
    $pdf->Cell(90, 10, 'Pegawai Bulan Ini: ' . $stats['bulan_ini'], 1, 1, 'C', true);
    
    $pdf->Ln(5);
    
    // Table per jabatan
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 8, 'Distribusi Pegawai Per Jabatan', 0, 1, 'L');
    $pdf->Ln(2);
    
    $html = '
    <table border="1" cellpadding="5">
        <thead>
            <tr style="background-color: #4CAF50; color: white;">
                <th width="10%">No</th>
                <th width="60%">Nama Jabatan</th>
                <th width="30%">Jumlah Pegawai</th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    foreach ($stats['per_jabatan'] as $row) {
        $html .= '<tr>
            <td align="center">' . $no++ . '</td>
            <td>' . $row['nama_jabatan'] . '</td>
            <td align="center">' . $row['jumlah'] . ' orang</td>
        </tr>';
    }
    
    $html .= '</tbody></table>';
    
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Output
    $filename = 'Statistik_Pegawai_' . date('d-m-Y') . '.pdf';
    $pdf->Output($filename, $output_mode);
}

// Main execution - cek parameter
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    switch ($action) {
        case 'laporan_pegawai':
            generateLaporanPegawaiPDF($conn);
            break;
            
        case 'laporan_jabatan':
            if (isset($_GET['id'])) {
                generateLaporanPerJabatanPDF($conn, $_GET['id']);
            }
            break;
            
        case 'kartu_pegawai':
            if (isset($_GET['id'])) {
                generateKartuPegawaiPDF($conn, $_GET['id']);
            }
            break;
            
        case 'statistik':
            generateStatistikPDF($conn);
            break;
            
        default:
            generateLaporanPegawaiPDF($conn);
            break;
    }
} else {
    // Default action
    generateLaporanPegawaiPDF($conn);
}
?>