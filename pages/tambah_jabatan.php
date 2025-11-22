<?php
// Proses Form Submit
if (isset($_POST['simpan'])) {
    $nama_jabatan = trim($_POST['nama_jabatan']);
    
    // Validasi
    if (empty($nama_jabatan)) {
        alert('Nama jabatan harus diisi!', 'error');
    } elseif (strlen($nama_jabatan) < 3) {
        alert('Nama jabatan minimal 3 karakter!', 'error');
    } else {
        // Cek duplikat
        $check_query = "SELECT * FROM tb_jabatan WHERE nama_jabatan = '" . escape($nama_jabatan) . "'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            alert('Nama jabatan sudah ada!', 'error');
        } else {
            // Insert data
            $query = "INSERT INTO tb_jabatan (nama_jabatan) VALUES ('" . escape($nama_jabatan) . "')";
            
            if (mysqli_query($conn, $query)) {
                alert('Data jabatan berhasil ditambahkan!', 'success');
                redirect('index.php?page=data_jabatan');
            } else {
                alert('Gagal menambahkan data jabatan!', 'error');
            }
        }
    }
}

// Get statistik
$total_jabatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_jabatan"))['total'];
$jabatan_list = mysqli_query($conn, "SELECT j.*, COUNT(p.id_pegawai) as jumlah_pegawai FROM tb_jabatan j LEFT JOIN tb_pegawai p ON j.id_jabatan = p.id_jabatan GROUP BY j.id_jabatan ORDER BY j.nama_jabatan ASC LIMIT 5");
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-plus-circle"></i> Tambah Jabatan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php?page=data_jabatan">Data Jabatan</a></li>
                    <li class="breadcrumb-item active">Tambah Jabatan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- Form Card -->
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-edit"></i> Form Tambah Jabatan</h3>
                    </div>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="nama_jabatan">
                                    Nama Jabatan <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="nama_jabatan" 
                                       name="nama_jabatan" 
                                       placeholder="Masukkan nama jabatan"
                                       required
                                       minlength="3"
                                       maxlength="100"
                                       autofocus>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Minimal 3 karakter, maksimal 100 karakter. Hanya huruf dan spasi.
                                </small>
                                <div class="invalid-feedback">
                                    Nama jabatan harus diisi (3-100 karakter)
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <h5><i class="icon fas fa-info-circle"></i> Informasi</h5>
                                <ul class="mb-0 pl-3">
                                    <li>Nama jabatan tidak boleh sama dengan yang sudah ada</li>
                                    <li>Nama jabatan hanya boleh mengandung huruf dan spasi</li>
                                    <li>Field bertanda <span class="text-danger">*</span> wajib diisi</li>
                                    <li>Nama akan otomatis dikapitalisasi (huruf besar di awal kata)</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <button type="submit" name="simpan" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <button type="reset" class="btn btn-secondary btn-lg btn-reset-custom">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <a href="index.php?page=data_jabatan" class="btn btn-default btn-lg">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Info Card -->
            <div class="col-md-4">
                <!-- Panduan -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-question-circle"></i> Panduan</h3>
                    </div>
                    <div class="card-body">
                        <h6 class="font-weight-bold">Cara Menambah Jabatan:</h6>
                        <ol class="pl-3">
                            <li>Isi nama jabatan dengan lengkap</li>
                            <li>Pastikan nama belum ada</li>
                            <li>Klik tombol Simpan</li>
                        </ol>
                        
                        <hr>
                        
                        <h6 class="font-weight-bold">Contoh Nama Jabatan:</h6>
                        <div class="list-group">
                            <div class="list-group-item">
                                <i class="fas fa-check-circle text-success"></i> Direktur
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-check-circle text-success"></i> Manajer HRD
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-check-circle text-success"></i> Supervisor Produksi
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-check-circle text-success"></i> Staff Administrasi
                            </div>
                            <div class="list-group-item">
                                <i class="fas fa-check-circle text-success"></i> Koordinator IT
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Statistik -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-bar"></i> Statistik Jabatan</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box bg-gradient-success">
                            <span class="info-box-icon"><i class="fas fa-briefcase"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Jabatan</span>
                                <span class="info-box-number"><?= $total_jabatan ?></span>
                            </div>
                        </div>
                        
                        <h6 class="font-weight-bold mt-3">Jabatan Tersedia:</h6>
                        <div class="list-group">
                            <?php 
                            if (mysqli_num_rows($jabatan_list) > 0):
                                while($jab = mysqli_fetch_assoc($jabatan_list)): 
                            ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><?= htmlspecialchars($jab['nama_jabatan']) ?></span>
                                <span class="badge badge-primary badge-pill"><?= $jab['jumlah_pegawai'] ?></span>
                            </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <div class="list-group-item text-center text-muted">
                                <i>Belum ada jabatan</i>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($total_jabatan > 5): ?>
                        <a href="index.php?page=data_jabatan" class="btn btn-sm btn-success btn-block mt-2">
                            <i class="fas fa-list"></i> Lihat Semua Jabatan
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Real-time validation untuk nama jabatan (hanya huruf dan spasi)
    $('#nama_jabatan').on('input', function() {
        const value = $(this).val();
        const regex = /^[a-zA-Z\s]*$/;
        
        if (!regex.test(value)) {
            $(this).val(value.replace(/[^a-zA-Z\s]/g, ''));
            showToast('Hanya huruf dan spasi yang diperbolehkan', 'warning');
        }
    });
    
    // Confirm before reset
    $('.btn-reset-custom').on('click', function(e) {
        e.preventDefault();
        showConfirm(
            'Reset Form',
            'Apakah Anda yakin ingin mereset form ini?',
            function() {
                $('form')[0].reset();
                $('form').removeClass('was-validated');
                $('#nama_jabatan').removeClass('is-valid is-invalid');
                showToast('Form berhasil direset', 'info');
            }
        );
    });
    
    // Auto capitalize first letter of each word
    $('#nama_jabatan').on('blur', function() {
        const value = $(this).val().trim();
        if (value) {
            const capitalized = value.split(' ')
                .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                .join(' ');
            $(this).val(capitalized);
        }
    });
    
    // Form validation on submit
    $('form').on('submit', function(e) {
        const nama = $('#nama_jabatan').val().trim();
        
        if (nama.length < 3) {
            e.preventDefault();
            showAlert('error', 'Validasi Gagal', 'Nama jabatan minimal 3 karakter!');
            $('#nama_jabatan').focus();
            return false;
        }
        
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            showAlert('error', 'Validasi Gagal', 'Mohon isi semua field yang required!');
        }
        
        $(this).addClass('was-validated');
    });
    
    // Show loading on submit
    $('form').on('submit', function() {
        if (this.checkValidity()) {
            showLoading('Menyimpan data...');
        }
    });
});
</script>

<style>
.card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 5px 10px rgba(0,0,0,.15);
}

.info-box {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border-radius: .25rem;
    padding: 1rem;
    margin-bottom: 1rem;
}

.list-group-item {
    border-left: 3px solid #28a745;
    transition: all 0.2s ease;
}

.list-group-item:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.alert {
    border-radius: 0.5rem;
}

.badge-pill {
    padding: 0.35em 0.65em;
    font-size: 0.85em;
}
</style>