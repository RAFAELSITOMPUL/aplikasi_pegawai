<?php
// Proses Update Profile
if (isset($_POST['update_profile'])) {
    $nama_lengkap = escape($_POST['nama_lengkap']);
    $username = escape($_POST['username']);
    $email = escape($_POST['email']);
    
    $query = "UPDATE tb_admin SET 
              nama_lengkap = '$nama_lengkap',
              username = '$username'
              WHERE id_admin = '" . $_SESSION['admin_id'] . "'";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $_SESSION['username'] = $username;
        alert('Profile berhasil diupdate!', 'success');
    } else {
        alert('Gagal mengupdate profile!', 'error');
    }
}

// Proses Update Password
if (isset($_POST['update_password'])) {
    $password_lama = MD5($_POST['password_lama']);
    $password_baru = MD5($_POST['password_baru']);
    $password_konfirmasi = MD5($_POST['password_konfirmasi']);
    
    // Cek password lama
    $check = mysqli_query($conn, "SELECT * FROM tb_admin WHERE id_admin = '" . $_SESSION['admin_id'] . "' AND password = '$password_lama'");
    
    if (mysqli_num_rows($check) == 0) {
        alert('Password lama salah!', 'error');
    } elseif ($_POST['password_baru'] !== $_POST['password_konfirmasi']) {
        alert('Password baru dan konfirmasi tidak sama!', 'error');
    } elseif (strlen($_POST['password_baru']) < 6) {
        alert('Password baru minimal 6 karakter!', 'error');
    } else {
        $query = "UPDATE tb_admin SET password = '$password_baru' WHERE id_admin = '" . $_SESSION['admin_id'] . "'";
        
        if (mysqli_query($conn, $query)) {
            alert('Password berhasil diubah!', 'success');
        } else {
            alert('Gagal mengubah password!', 'error');
        }
    }
}

// Get admin data
$admin_query = mysqli_query($conn, "SELECT * FROM tb_admin WHERE id_admin = '" . $_SESSION['admin_id'] . "'");
$admin_data = mysqli_fetch_assoc($admin_query);
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-user-circle"></i> Profile Saya</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- Profile Info -->
            <div class="col-md-4">
                <!-- Profile Card -->
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <div class="text-center">
                            <img class="profile-user-img img-fluid img-circle" 
                                 src="https://ui-avatars.com/api/?name=<?= urlencode($admin_data['nama_lengkap']) ?>&size=128&background=667eea&color=fff&bold=true" 
                                 alt="User profile picture">
                        </div>

                        <h3 class="profile-username text-center"><?= htmlspecialchars($admin_data['nama_lengkap']) ?></h3>
                        <p class="text-muted text-center">Administrator</p>

                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b><i class="fas fa-user mr-2"></i>Username</b>
                                <span class="float-right"><?= htmlspecialchars($admin_data['username']) ?></span>
                            </li>
                            <li class="list-group-item">
                                <b><i class="fas fa-calendar mr-2"></i>Member Since</b>
                                <span class="float-right"><?= date('d M Y', strtotime($admin_data['created_at'])) ?></span>
                            </li>
                            <li class="list-group-item">
                                <b><i class="fas fa-clock mr-2"></i>Last Login</b>
                                <span class="float-right"><?= date('d M Y H:i') ?></span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Activity Card -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-line"></i> Aktivitas</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        $total_pegawai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pegawai"))['total'];
                        $total_jabatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_jabatan"))['total'];
                        $pegawai_bulan_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pegawai WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())"))['total'];
                        ?>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-users text-primary"></i> Total Pegawai</span>
                                <span class="badge badge-primary badge-pill"><?= $total_pegawai ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-briefcase text-success"></i> Total Jabatan</span>
                                <span class="badge badge-success badge-pill"><?= $total_jabatan ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-user-plus text-info"></i> Pegawai Baru</span>
                                <span class="badge badge-info badge-pill"><?= $pegawai_bulan_ini ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Edit Profile & Password -->
            <div class="col-md-8">
                <!-- Edit Profile -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-edit"></i> Edit Profile</h3>
                    </div>
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" 
                                           class="form-control" 
                                           id="nama_lengkap" 
                                           name="nama_lengkap" 
                                           value="<?= htmlspecialchars($admin_data['nama_lengkap']) ?>"
                                           required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="username">Username</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-at"></i></span>
                                    </div>
                                    <input type="text" 
                                           class="form-control" 
                                           id="username" 
                                           name="username" 
                                           value="<?= htmlspecialchars($admin_data['username']) ?>"
                                           required>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <i class="icon fas fa-info-circle"></i>
                                <b>Informasi:</b> Setelah mengubah username, Anda perlu login ulang dengan username baru.
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="update_profile" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-key"></i> Ubah Password</h3>
                    </div>
                    <form method="POST" id="formPassword" class="needs-validation" novalidate>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="password_lama">Password Lama</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    </div>
                                    <input type="password" 
                                           class="form-control" 
                                           id="password_lama" 
                                           name="password_lama" 
                                           required>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password_baru">Password Baru</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    </div>
                                    <input type="password" 
                                           class="form-control" 
                                           id="password_baru" 
                                           name="password_baru" 
                                           minlength="6"
                                           required>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Minimal 6 karakter</small>
                            </div>

                            <div class="form-group">
                                <label for="password_konfirmasi">Konfirmasi Password Baru</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    </div>
                                    <input type="password" 
                                           class="form-control" 
                                           id="password_konfirmasi" 
                                           name="password_konfirmasi" 
                                           minlength="6"
                                           required>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div id="password-match-info" class="mt-2"></div>
                            </div>

                            <div class="alert alert-warning">
                                <i class="icon fas fa-exclamation-triangle"></i>
                                <b>Perhatian:</b> Setelah mengubah password, Anda akan logout otomatis dan harus login ulang dengan password baru.
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="update_password" class="btn btn-warning">
                                <i class="fas fa-key"></i> Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Toggle password visibility
    $('.toggle-password').on('click', function() {
        const input = $(this).closest('.input-group').find('input');
        const icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
    
    // Check password match
    $('#password_konfirmasi').on('keyup', function() {
        const password = $('#password_baru').val();
        const confirm = $(this).val();
        const info = $('#password-match-info');
        
        if (confirm.length > 0) {
            if (password === confirm) {
                info.html('<small class="text-success"><i class="fas fa-check-circle"></i> Password cocok</small>');
            } else {
                info.html('<small class="text-danger"><i class="fas fa-times-circle"></i> Password tidak cocok</small>');
            }
        } else {
            info.html('');
        }
    });
    
    // Form password validation
    $('#formPassword').on('submit', function(e) {
        const password = $('#password_baru').val();
        const confirm = $('#password_konfirmasi').val();
        
        if (password !== confirm) {
            e.preventDefault();
            showAlert('error', 'Error', 'Password baru dan konfirmasi tidak sama!');
            return false;
        }
        
        if (password.length < 6) {
            e.preventDefault();
            showAlert('error', 'Error', 'Password minimal 6 karakter!');
            return false;
        }
        
        // Confirm before submit
        e.preventDefault();
        showConfirm(
            'Ubah Password',
            'Apakah Anda yakin ingin mengubah password? Anda akan logout otomatis setelahnya.',
            function() {
                $('#formPassword')[0].submit();
            }
        );
    });
    
    // Auto capitalize nama
    $('#nama_lengkap').on('blur', function() {
        const value = $(this).val();
        const capitalized = value.split(' ')
            .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
            .join(' ');
        $(this).val(capitalized);
    });
});
</script>

<style>
.profile-user-img {
    border: 3px solid #adb5bd;
    margin: 0 auto;
    padding: 3px;
    width: 128px;
}

.box-profile {
    padding: 20px;
}

.card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
}

.list-group-item {
    border-left: 3px solid transparent;
    transition: all 0.3s ease;
}

.list-group-item:hover {
    border-left-color: #007bff;
    background-color: #f8f9fa;
}

.input-group-text {
    background-color: #e9ecef;
}

.badge-pill {
    padding: 0.35em 0.65em;
    font-size: 0.85em;
}
</style>