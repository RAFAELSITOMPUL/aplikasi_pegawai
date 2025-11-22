<?php
// Include functions
require_once 'functions/pegawai_functions.php';
require_once 'functions/jabatan_functions.php';

// Proses Form Submit
if (isset($_POST['simpan'])) {
    $data = [
        'nip' => trim($_POST['nip']),
        'nama_lengkap' => trim($_POST['nama_lengkap']),
        'id_jabatan' => $_POST['id_jabatan'],
        'alamat' => trim($_POST['alamat']),
        'telepon' => trim($_POST['telepon']),
        'email' => trim($_POST['email']),
        'tanggal_masuk' => $_POST['tanggal_masuk']
    ];
    
    // Validasi
    $errors = validasiPegawai($data);
    
    if (empty($errors)) {
        $result = tambahPegawai($conn, $data);
        
        if ($result['status']) {
            alert($result['message'], 'success');
            redirect('index.php?page=data_pegawai');
        } else {
            alert($result['message'], 'error');
        }
    } else {
        foreach ($errors as $error) {
            alert($error, 'error');
        }
    }
}
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-user-plus"></i> Tambah Pegawai</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php?page=data_pegawai">Data Pegawai</a></li>
                    <li class="breadcrumb-item active">Tambah Pegawai</li>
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
            <div class="col-md-9">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-edit"></i> Form Tambah Pegawai</h3>
                    </div>
                    
                    <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <div class="card-body">
                            <div class="row">
                                <!-- NIP -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nip">NIP <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control nip-input" 
                                               id="nip" 
                                               name="nip" 
                                               placeholder="Masukkan NIP"
                                               required
                                               minlength="5"
                                               maxlength="20"
                                               autofocus>
                                        <div class="invalid-feedback">NIP harus diisi (5-20 karakter)</div>
                                    </div>
                                </div>
                                
                                <!-- Nama Lengkap -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nama_lengkap">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="nama_lengkap" 
                                               name="nama_lengkap" 
                                               placeholder="Masukkan nama lengkap"
                                               required
                                               minlength="3">
                                        <div class="invalid-feedback">Nama lengkap harus diisi (min 3 karakter)</div>
                                    </div>
                                </div>
                                
                                <!-- Jabatan -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="id_jabatan">Jabatan <span class="text-danger">*</span></label>
                                        <select class="form-control" id="id_jabatan" name="id_jabatan" required>
                                            <option value="">-- Pilih Jabatan --</option>
                                            <?php
                                            $jabatan_list = getAllJabatan($conn);
                                            foreach ($jabatan_list as $jab):
                                            ?>
                                            <option value="<?= $jab['id_jabatan'] ?>"><?= $jab['nama_jabatan'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="invalid-feedback">Jabatan harus dipilih</div>
                                    </div>
                                </div>
                                
                                <!-- Telepon -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="telepon">Telepon</label>
                                        <input type="text" 
                                               class="form-control phone-input" 
                                               id="telepon" 
                                               name="telepon" 
                                               placeholder="08123456789"
                                               pattern="[0-9]{10,15}">
                                        <div class="invalid-feedback">Format telepon tidak valid (10-15 digit)</div>
                                    </div>
                                </div>
                                
                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" 
                                               class="form-control" 
                                               id="email" 
                                               name="email" 
                                               placeholder="nama@email.com">
                                        <div class="invalid-feedback">Format email tidak valid</div>
                                    </div>
                                </div>
                                
                                <!-- Tanggal Masuk -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_masuk">Tanggal Masuk</label>
                                        <input type="date" 
                                               class="form-control" 
                                               id="tanggal_masuk" 
                                               name="tanggal_masuk" 
                                               value="<?= date('Y-m-d') ?>">
                                    </div>
                                </div>
                                
                                <!-- Alamat -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="alamat">Alamat</label>
                                        <textarea class="form-control" 
                                                  id="alamat" 
                                                  name="alamat" 
                                                  rows="3"
                                                  placeholder="Masukkan alamat lengkap"></textarea>
                                    </div>
                                </div>
                                
                                <!-- Foto -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="foto">Foto Pegawai</label>
                                        <div class="custom-file">
                                            <input type="file" 
                                                   class="custom-file-input image-input" 
                                                   id="foto" 
                                                   name="foto"
                                                   accept="image/*">
                                            <label class="custom-file-label" for="foto">Pilih file...</label>
                                        </div>
                                        <small class="form-text text-muted">
                                            Format: JPG, PNG, GIF. Maksimal 2MB
                                        </small>
                                        <img class="image-preview mt-2" style="max-width:200px; display:none; border-radius:5px;">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-3">
                                <i class="icon fas fa-info-circle"></i>
                                <strong>Catatan:</strong>
                                <ul class="mb-0 pl-3">
                                    <li>Field bertanda <span class="text-danger">*</span> wajib diisi</li>
                                    <li>NIP tidak boleh sama dengan pegawai lain</li>
                                    <li>Format telepon: 10-15 digit angka</li>
                                    <li>Format email harus valid</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Data
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <a href="index.php?page=data_pegawai" class="btn btn-default">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Info Sidebar -->
            <div class="col-md-3">
                <!-- Panduan -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle"></i> Panduan</h3>
                    </div>
                    <div class="card-body">
                        <h6 class="font-weight-bold">Langkah-langkah:</h6>
                        <ol class="pl-3 small">
                            <li>Isi NIP pegawai</li>
                            <li>Isi nama lengkap</li>
                            <li>Pilih jabatan</li>
                            <li>Isi data kontak</li>
                            <li>Upload foto (opsional)</li>
                            <li>Klik Simpan Data</li>
                        </ol>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-line"></i> Statistik</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <b>Total Pegawai</b>
                                <span class="float-right badge badge-primary"><?= getTotalPegawai($conn) ?></span>
                            </li>
                            <li class="list-group-item">
                                <b>Pegawai Bulan Ini</b>
                                <span class="float-right badge badge-success"><?= getPegawaiBulanIni($conn) ?></span>
                            </li>
                            <li class="list-group-item">
                                <b>Total Jabatan</b>
                                <span class="float-right badge badge-info"><?= getTotalJabatan($conn) ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Update file input label
    $('.custom-file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
    });
    
    // Auto format NIP
    $('#nip').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Auto format telepon
    $('#telepon').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Auto capitalize nama
    $('#nama_lengkap').on('blur', function() {
        const value = $(this).val();
        const capitalized = value.split(' ')
            .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
            .join(' ');
        $(this).val(capitalized);
    });
    
    // Confirm reset
    $('button[type="reset"]').on('click', function(e) {
        e.preventDefault();
        showConfirm(
            'Reset Form',
            'Apakah Anda yakin ingin mereset form?',
            function() {
                $('form')[0].reset();
                $('.image-preview').hide();
                $('.custom-file-label').html('Pilih file...');
                $('form').removeClass('was-validated');
                showToast('Form berhasil direset', 'info');
            }
        );
    });
});
</script>