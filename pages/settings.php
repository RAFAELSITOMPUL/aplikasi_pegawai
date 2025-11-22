<?php
// Proses Update Settings
if (isset($_POST['update_settings'])) {
    $app_name = escape($_POST['app_name']);
    $app_description = escape($_POST['app_description']);
    
    // Simpan ke session atau database (contoh ke session)
    $_SESSION['settings'] = [
        'app_name' => $app_name,
        'app_description' => $app_description
    ];
    
    alert('Pengaturan berhasil disimpan!', 'success');
}

// Load settings dari session atau database
$settings = isset($_SESSION['settings']) ? $_SESSION['settings'] : [
    'app_name' => 'Aplikasi Manajemen Pegawai',
    'app_description' => 'Sistem Informasi Manajemen Kepegawaian'
];
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-cog"></i> Pengaturan Aplikasi</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Settings</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <!-- Application Settings -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-sliders-h"></i> Pengaturan Umum</h3>
                    </div>
                    <form method="POST">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="app_name">Nama Aplikasi</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="app_name" 
                                       name="app_name" 
                                       value="<?= htmlspecialchars($settings['app_name']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="app_description">Deskripsi Aplikasi</label>
                                <textarea class="form-control" 
                                          id="app_description" 
                                          name="app_description" 
                                          rows="3"><?= htmlspecialchars($settings['app_description']) ?></textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="update_settings" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Backup & Restore -->
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-database"></i> Backup & Restore</h3>
                    </div>
                    <div class="card-body">
                        <p>Backup database untuk mengamankan data Anda.</p>
                        <button class="btn btn-warning" onclick="backupDatabase()">
                            <i class="fas fa-download"></i> Backup Database
                        </button>
                        <button class="btn btn-info ml-2" data-toggle="modal" data-target="#modalRestore">
                            <i class="fas fa-upload"></i> Restore Database
                        </button>
                    </div>
                </div>

                <!-- Clear Cache -->
                <div class="card card-danger">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-trash"></i> Maintenance</h3>
                    </div>
                    <div class="card-body">
                        <p>Bersihkan cache dan file temporary untuk meningkatkan performa.</p>
                        <button class="btn btn-danger" onclick="clearCache()">
                            <i class="fas fa-broom"></i> Clear Cache
                        </button>
                    </div>
                </div>
            </div>

            <!-- Info Sidebar -->
            <div class="col-md-4">
                <!-- System Info -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle"></i> Informasi Sistem</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-6">Versi PHP:</dt>
                            <dd class="col-sm-6"><?= phpversion() ?></dd>
                            
                            <dt class="col-sm-6">MySQL:</dt>
                            <dd class="col-sm-6"><?= mysqli_get_server_info($conn) ?></dd>
                            
                            <dt class="col-sm-6">Server:</dt>
                            <dd class="col-sm-6"><?= $_SERVER['SERVER_SOFTWARE'] ?></dd>
                            
                            <dt class="col-sm-6">Versi App:</dt>
                            <dd class="col-sm-6">1.0.0</dd>
                            
                            <dt class="col-sm-6">Total Pegawai:</dt>
                            <dd class="col-sm-6">
                                <?php
                                $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pegawai"))['total'];
                                echo $total;
                                ?>
                            </dd>
                            
                            <dt class="col-sm-6">Total Jabatan:</dt>
                            <dd class="col-sm-6">
                                <?php
                                $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_jabatan"))['total'];
                                echo $total;
                                ?>
                            </dd>
                        </dl>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-link"></i> Quick Links</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item">
                                <a href="index.php?page=profile" class="nav-link">
                                    <i class="fas fa-user"></i> Profile
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="index.php?page=data_pegawai" class="nav-link">
                                    <i class="fas fa-users"></i> Data Pegawai
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="index.php?page=data_jabatan" class="nav-link">
                                    <i class="fas fa-briefcase"></i> Data Jabatan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="functions/cetak_pdf.php?action=laporan_pegawai" target="_blank" class="nav-link">
                                    <i class="fas fa-file-pdf"></i> Laporan PDF
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Restore -->
<div class="modal fade" id="modalRestore">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h4 class="modal-title">Restore Database</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Pilih File Backup (.sql)</label>
                    <input type="file" class="form-control" accept=".sql">
                </div>
                <div class="alert alert-warning">
                    <i class="icon fas fa-exclamation-triangle"></i>
                    <b>Perhatian:</b> Restore akan mengganti semua data yang ada. Pastikan Anda sudah backup terlebih dahulu!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-info" onclick="restoreDatabase()">
                    <i class="fas fa-upload"></i> Restore
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function backupDatabase() {
    showConfirm(
        'Backup Database',
        'Apakah Anda yakin ingin backup database?',
        function() {
            showLoading('Membuat backup...');
            
            // Simulasi backup (ganti dengan AJAX ke backend)
            setTimeout(function() {
                hideLoading();
                showAlert('success', 'Berhasil!', 'Database berhasil dibackup!');
                
                // Download file (simulasi)
                const filename = 'backup_' + new Date().getTime() + '.sql';
                showToast('File backup: ' + filename, 'success');
            }, 2000);
        }
    );
}

function restoreDatabase() {
    showConfirm(
        'Restore Database',
        'Apakah Anda yakin? Semua data akan diganti dengan data dari backup!',
        function() {
            showLoading('Melakukan restore...');
            
            // Simulasi restore (ganti dengan AJAX ke backend)
            setTimeout(function() {
                hideLoading();
                $('#modalRestore').modal('hide');
                showAlert('success', 'Berhasil!', 'Database berhasil direstore!');
            }, 3000);
        }
    );
}

function clearCache() {
    showConfirm(
        'Clear Cache',
        'Apakah Anda yakin ingin membersihkan cache?',
        function() {
            showLoading('Membersihkan cache...');
            
            // Simulasi clear cache (ganti dengan AJAX ke backend)
            setTimeout(function() {
                hideLoading();
                showAlert('success', 'Berhasil!', 'Cache berhasil dibersihkan!');
            }, 1500);
        }
    );
}
</script>

<style>
.card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
}

.nav-pills .nav-link {
    color: #495057;
    margin-bottom: 0.25rem;
}

.nav-pills .nav-link:hover {
    background-color: #f8f9fa;
}

dl {
    margin-bottom: 0;
}

dt {
    font-weight: 600;
}

dd {
    margin-bottom: 0.5rem;
}
</style>