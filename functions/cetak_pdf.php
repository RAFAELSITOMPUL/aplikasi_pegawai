<?php
/**
 * File untuk generate dan download PDF
 * Menggunakan fungsi dari pdf_generator.php
 */

require_once 'pdf_generator.php';

// Cek aksi yang diminta
$action = isset($_GET['action']) ? $_GET['action'] : 'laporan_pegawai';

// Execute berdasarkan action
switch ($action) {
    case 'laporan_pegawai':
        // Generate laporan semua pegawai
        generateLaporanPegawaiPDF($conn, 'I');
        break;
        
    case 'laporan_jabatan':
        // Generate laporan per jabatan
        if (isset($_GET['id'])) {
            generateLaporanPerJabatanPDF($conn, $_GET['id'], 'I');
        } else {
            die('ID Jabatan tidak ditemukan!');
        }
        break;
        
    case 'kartu_pegawai':
        // Generate kartu pegawai (ID Card)
        if (isset($_GET['id'])) {
            generateKartuPegawaiPDF($conn, $_GET['id'], 'I');
        } else {
            die('ID Pegawai tidak ditemukan!');
        }
        break;
        
    case 'statistik':
        // Generate laporan statistik
        generateStatistikPDF($conn, 'I');
        break;
        
    case 'download':
        // Download PDF (force download)
        generateLaporanPegawaiPDF($conn, 'D');
        break;
        
    default:
        // Default: tampilkan laporan pegawai
        generateLaporanPegawaiPDF($conn, 'I');
        break;
}
?>