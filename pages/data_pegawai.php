<?php
// Proses Hapus
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id = escape($_GET['id']);
    $query = "DELETE FROM tb_pegawai WHERE id_pegawai = '$id'";
    if (mysqli_query($conn, $query)) {
        alert('Data pegawai berhasil dihapus!', 'success');
    } else {
        alert('Gagal menghapus data pegawai!', 'error');
    }
    redirect('index.php?page=data_pegawai');
}

// Proses Tambah
if (isset($_POST['tambah'])) {
    $nip = escape($_POST['nip']);
    $nama = escape($_POST['nama_lengkap']);
    $jabatan = escape($_POST['id_jabatan']);
    $alamat = escape($_POST['alamat']);
    $telepon = escape($_POST['telepon']);
    $email = escape($_POST['email']);
    $tanggal = escape($_POST['tanggal_masuk']);
    
    $query = "INSERT INTO tb_pegawai (nip, nama_lengkap, id_jabatan, alamat, telepon, email, tanggal_masuk) 
              VALUES ('$nip', '$nama', '$jabatan', '$alamat', '$telepon', '$email', '$tanggal')";
    
    if (mysqli_query($conn, $query)) {
        alert('Data pegawai berhasil ditambahkan!', 'success');
    } else {
        alert('Gagal menambahkan data pegawai! NIP mungkin sudah terdaftar.', 'error');
    }
    redirect('index.php?page=data_pegawai');
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = escape($_POST['id_pegawai']);
    $nip = escape($_POST['nip']);
    $nama = escape($_POST['nama_lengkap']);
    $jabatan = escape($_POST['id_jabatan']);
    $alamat = escape($_POST['alamat']);
    $telepon = escape($_POST['telepon']);
    $email = escape($_POST['email']);
    $tanggal = escape($_POST['tanggal_masuk']);
    
    $query = "UPDATE tb_pegawai SET 
              nip = '$nip',
              nama_lengkap = '$nama',
              id_jabatan = '$jabatan',
              alamat = '$alamat',
              telepon = '$telepon',
              email = '$email',
              tanggal_masuk = '$tanggal'
              WHERE id_pegawai = '$id'";
    
    if (mysqli_query($conn, $query)) {
        alert('Data pegawai berhasil diupdate!', 'success');
    } else {
        alert('Gagal mengupdate data pegawai!', 'error');
    }
    redirect('index.php?page=data_pegawai');
}
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-users"></i> Data Pegawai</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Data Pegawai</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-table"></i> Daftar Pegawai</h3>
                        <div class="card-tools">
                            <a href="functions/cetak_pdf.php" target="_blank" class="btn btn-danger btn-sm">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </a>
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="tablePegawai">
                                <thead class="bg-primary">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Telepon</th>
                                        <th>Email</th>
                                        <th>Tgl Masuk</th>
                                        <th width="150">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $query = "SELECT p.*, j.nama_jabatan 
                                             FROM tb_pegawai p 
                                             LEFT JOIN tb_jabatan j ON p.id_jabatan = j.id_jabatan 
                                             ORDER BY p.id_pegawai DESC";
                                    $result = mysqli_query($conn, $query);
                                    
                                    while ($row = mysqli_fetch_assoc($result)):
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= $row['nip'] ?></td>
                                        <td><?= $row['nama_lengkap'] ?></td>
                                        <td><span class="badge badge-info"><?= $row['nama_jabatan'] ?></span></td>
                                        <td><?= $row['telepon'] ?></td>
                                        <td><?= $row['email'] ?></td>
                                        <td><?= date('d-m-Y', strtotime($row['tanggal_masuk'])) ?></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-success btn-sm" 
                                                    data-toggle="modal" 
                                                    data-target="#modalEdit<?= $row['id_pegawai'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="index.php?page=data_pegawai&aksi=hapus&id=<?= $row['id_pegawai'] ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    
                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit<?= $row['id_pegawai'] ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-success">
                                                    <h4 class="modal-title">Edit Pegawai</h4>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id_pegawai" value="<?= $row['id_pegawai'] ?>">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>NIP</label>
                                                                    <input type="text" name="nip" class="form-control" 
                                                                           value="<?= $row['nip'] ?>" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Nama Lengkap</label>
                                                                    <input type="text" name="nama_lengkap" class="form-control" 
                                                                           value="<?= $row['nama_lengkap'] ?>" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Jabatan</label>
                                                                    <select name="id_jabatan" class="form-control" required>
                                                                        <option value="">Pilih Jabatan</option>
                                                                        <?php
                                                                        $q_jab = mysqli_query($conn, "SELECT * FROM tb_jabatan ORDER BY nama_jabatan");
                                                                        while ($jab = mysqli_fetch_assoc($q_jab)):
                                                                        ?>
                                                                        <option value="<?= $jab['id_jabatan'] ?>" 
                                                                                <?= $row['id_jabatan'] == $jab['id_jabatan'] ? 'selected' : '' ?>>
                                                                            <?= $jab['nama_jabatan'] ?>
                                                                        </option>
                                                                        <?php endwhile; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Telepon</label>
                                                                    <input type="text" name="telepon" class="form-control" 
                                                                           value="<?= $row['telepon'] ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Email</label>
                                                                    <input type="email" name="email" class="form-control" 
                                                                           value="<?= $row['email'] ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Tanggal Masuk</label>
                                                                    <input type="date" name="tanggal_masuk" class="form-control" 
                                                                           value="<?= $row['tanggal_masuk'] ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label>Alamat</label>
                                                                    <textarea name="alamat" class="form-control" rows="3"><?= $row['alamat'] ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" name="edit" class="btn btn-success">
                                                            <i class="fas fa-save"></i> Update
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Tambah Pegawai</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIP <span class="text-danger">*</span></label>
                                <input type="text" name="nip" class="form-control" placeholder="Masukkan NIP" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jabatan <span class="text-danger">*</span></label>
                                <select name="id_jabatan" class="form-control" required>
                                    <option value="">Pilih Jabatan</option>
                                    <?php
                                    $q_jabatan = mysqli_query($conn, "SELECT * FROM tb_jabatan ORDER BY nama_jabatan");
                                    while ($jabatan = mysqli_fetch_assoc($q_jabatan)):
                                    ?>
                                    <option value="<?= $jabatan['id_jabatan'] ?>"><?= $jabatan['nama_jabatan'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Telepon</label>
                                <input type="text" name="telepon" class="form-control" placeholder="Masukkan nomor telepon">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Masukkan email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Masuk</label>
                                <input type="date" name="tanggal_masuk" class="form-control" value="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $('#tablePegawai').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>