<?php
require_once 'config/koneksi.php';
checkLogin();

// Get page parameter
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Manajemen Pegawai</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        .brand-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .content-header h1 {
            font-weight: 600;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="index.php" class="nav-link">Home</a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="#" role="button">
                    <i class="far fa-user"></i> <?= $_SESSION['nama_lengkap'] ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="index.php" class="brand-link text-center">
            <span class="brand-text font-weight-light"><i class="fas fa-users"></i> Manajemen Pegawai</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-header">MENU UTAMA</li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    
                    <!-- Menu Pegawai -->
                    <li class="nav-item <?= in_array($page, ['data_pegawai', 'tambah_pegawai', 'edit_pegawai']) ? 'menu-open' : '' ?>">
                        <a href="#" class="nav-link <?= in_array($page, ['data_pegawai', 'tambah_pegawai', 'edit_pegawai']) ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Data Pegawai
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="index.php?page=data_pegawai" class="nav-link <?= $page == 'data_pegawai' ? 'active' : '' ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Daftar Pegawai</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="index.php?page=tambah_pegawai" class="nav-link <?= $page == 'tambah_pegawai' ? 'active' : '' ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Tambah Pegawai</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- Menu Jabatan -->
                    <li class="nav-item <?= in_array($page, ['data_jabatan', 'tambah_jabatan', 'edit_jabatan']) ? 'menu-open' : '' ?>">
                        <a href="#" class="nav-link <?= in_array($page, ['data_jabatan', 'tambah_jabatan', 'edit_jabatan']) ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>
                                Data Jabatan
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="index.php?page=data_jabatan" class="nav-link <?= $page == 'data_jabatan' ? 'active' : '' ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Daftar Jabatan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="index.php?page=tambah_jabatan" class="nav-link <?= $page == 'tambah_jabatan' ? 'active' : '' ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Tambah Jabatan</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <li class="nav-header">LAPORAN</li>
                    
                    <li class="nav-item">
                        <a href="functions/cetak_pdf.php?action=laporan_pegawai" target="_blank" class="nav-link">
                            <i class="nav-icon fas fa-file-pdf text-danger"></i>
                            <p>Laporan Pegawai</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="functions/cetak_pdf.php?action=statistik" target="_blank" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar text-info"></i>
                            <p>Statistik</p>
                        </a>
                    </li>
                    
                    <li class="nav-header">PENGATURAN</li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=profile" class="nav-link <?= $page == 'profile' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-user-circle"></i>
                            <p>Profile</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=settings" class="nav-link <?= $page == 'settings' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Pengaturan</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link logout-confirm">
                            <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                            <p>Keluar</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <?php
        // Define allowed pages untuk keamanan
        $allowed_pages = [
            'dashboard',
            'data_pegawai',
            'tambah_pegawai',
            'edit_pegawai',
            'detail_pegawai',
            'data_jabatan',
            'tambah_jabatan',
            'edit_jabatan',
            'profile',
            'settings'
        ];
        
        // Validasi page
        if (!in_array($page, $allowed_pages)) {
            $page = 'dashboard';
        }
        
        // Load page content
        $file = "pages/{$page}.php";
        if (file_exists($file)) {
            include $file;
        } else {
            // 404 Page
            ?>
            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0 text-danger"><i class="fas fa-exclamation-triangle"></i> Error 404</h1>
                </div>
            </div>
            <section class="content">
                <div class="container-fluid">
                    <div class="error-page">
                        <h2 class="headline text-warning">404</h2>
                        <div class="error-content">
                            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! Halaman tidak ditemukan.</h3>
                            <p>
                                Halaman yang Anda cari tidak dapat ditemukan.
                                Silakan kembali ke <a href="index.php">dashboard</a> atau gunakan menu navigasi.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
            <?php
        }
        ?>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <strong>Copyright &copy; <?= date('Y') ?> <a href="#">Aplikasi Manajemen Pegawai (WH)</a>.</strong>
        All rights reserved.
    </footer>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Toastify -->
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<!-- Custom Script -->
<script src="assets/js/script.js"></script>

<script>
// Tampilkan notifikasi jika ada
<?php if (isset($_SESSION['alert'])): ?>
    Swal.fire({
        icon: '<?= $_SESSION['alert']['type'] ?>',
        title: '<?= $_SESSION['alert']['type'] == 'success' ? 'Berhasil!' : 'Gagal!' ?>',
        text: '<?= $_SESSION['alert']['message'] ?>',
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
        timerProgressBar: true
    });
    <?php unset($_SESSION['alert']); ?>
<?php endif; ?>

// Initialize back to top button
if ($('#backToTop').length === 0) {
    $('body').append('<a href="#" id="backToTop" class="btn btn-primary" style="display:none; position:fixed; bottom:20px; right:20px; z-index:9999; border-radius:50%; width:50px; height:50px; text-align:center; line-height:50px;"><i class="fas fa-arrow-up"></i></a>');
}
</script>
</body>
</html>