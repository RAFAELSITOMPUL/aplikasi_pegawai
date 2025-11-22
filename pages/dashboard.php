<?php
// Hitung statistik
$query_pegawai = "SELECT COUNT(*) as total FROM tb_pegawai";
$result_pegawai = mysqli_query($conn, $query_pegawai);
$total_pegawai = mysqli_fetch_assoc($result_pegawai)['total'];

$query_jabatan = "SELECT COUNT(*) as total FROM tb_jabatan";
$result_jabatan = mysqli_query($conn, $query_jabatan);
$total_jabatan = mysqli_fetch_assoc($result_jabatan)['total'];

// Pegawai baru bulan ini
$query_baru = "SELECT COUNT(*) as total FROM tb_pegawai WHERE MONTH(tanggal_masuk) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_masuk) = YEAR(CURRENT_DATE())";
$result_baru = mysqli_query($conn, $query_baru);
$pegawai_baru = mysqli_fetch_assoc($result_baru)['total'];
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Welcome Card -->
        <div class="row">
            <div class="col-12">
                <div class="card bg-gradient-primary">
                    <div class="card-body">
                        <h3><i class="fas fa-home"></i> Selamat Datang di Aplikasi Manajemen Pegawai</h3>
                        <p class="mb-0">Anda login sebagai <strong>Administrator</strong></p>
                        <small>Login terakhir: <?= date('d-m-Y H:i:s') ?></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info boxes -->
        <div class="row">
            <div class="col-lg-4 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $total_pegawai ?></h3>
                        <p>Total Pegawai</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="index.php?page=data_pegawai" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= $total_jabatan ?></h3>
                        <p>Total Jabatan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <a href="index.php?page=data_jabatan" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= $pegawai_baru ?></h3>
                        <p>Pegawai Baru Bulan Ini</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <a href="index.php?page=data_pegawai" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Employees -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-list"></i> Pegawai Terbaru</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>NIP</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Telepon</th>
                                    <th>Tanggal Masuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT p.*, j.nama_jabatan 
                                         FROM tb_pegawai p 
                                         LEFT JOIN tb_jabatan j ON p.id_jabatan = j.id_jabatan 
                                         ORDER BY p.created_at DESC LIMIT 5";
                                $result = mysqli_query($conn, $query);
                                
                                if (mysqli_num_rows($result) > 0):
                                    while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr>
                                    <td><?= $row['nip'] ?></td>
                                    <td><?= $row['nama_lengkap'] ?></td>
                                    <td><span class="badge badge-info"><?= $row['nama_jabatan'] ?></span></td>
                                    <td><?= $row['telepon'] ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal_masuk'])) ?></td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data pegawai</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>