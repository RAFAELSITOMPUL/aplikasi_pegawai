<?php
// Proses Hapus
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id = escape($_GET['id']);
    
    // Cek apakah jabatan masih digunakan
    $check = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pegawai WHERE id_jabatan = '$id'");
    $data_check = mysqli_fetch_assoc($check);
    
    if ($data_check['total'] > 0) {
        alert('Jabatan tidak dapat dihapus karena masih digunakan oleh pegawai!', 'error');
    } else {
        $query = "DELETE FROM tb_jabatan WHERE id_jabatan = '$id'";
        if (mysqli_query($conn, $query)) {
            alert('Data jabatan berhasil dihapus!', 'success');
        } else {
            alert('Gagal menghapus data jabatan!', 'error');
        }
    }
    redirect('index.php?page=data_jabatan');
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = escape($_POST['id_jabatan']);
    $nama = escape($_POST['nama_jabatan']);
    
    $query = "UPDATE tb_jabatan SET nama_jabatan = '$nama' WHERE id_jabatan = '$id'";
    if (mysqli_query($conn, $query)) {
        alert('Data jabatan berhasil diupdate!', 'success');
    } else {
        alert('Gagal mengupdate data jabatan!', 'error');
    }
    redirect('index.php?page=data_jabatan');
}

// Proses Tambah
if (isset($_POST['tambah'])) {
    $nama = escape($_POST['nama_jabatan']);
    
    $query = "INSERT INTO tb_jabatan (nama_jabatan) VALUES ('$nama')";
    if (mysqli_query($conn, $query)) {
        alert('Data jabatan berhasil ditambahkan!', 'success');
    } else {
        alert('Gagal menambahkan data jabatan!', 'error');
    }
    redirect('index.php?page=data_jabatan');
}
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-briefcase"></i> Data Jabatan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Data Jabatan</li>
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
                        <h3 class="card-title"><i class="fas fa-table"></i> Daftar Jabatan</h3>
                        <div class="card-tools">
                            <a href="index.php?page=tambah_jabatan" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah Jabatan
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped" id="tableJabatan">
                            <thead class="bg-primary">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama Jabatan</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = "SELECT * FROM tb_jabatan ORDER BY id_jabatan ASC";
                                $result = mysqli_query($conn, $query);
                                
                                while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= $row['nama_jabatan'] ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-success btn-sm" 
                                                data-toggle="modal" 
                                                data-target="#modalEdit<?= $row['id_jabatan'] ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="index.php?page=data_jabatan&aksi=hapus&id=<?= $row['id_jabatan'] ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                
                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $row['id_jabatan'] ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success">
                                                <h4 class="modal-title">Edit Jabatan</h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id_jabatan" value="<?= $row['id_jabatan'] ?>">
                                                    <div class="form-group">
                                                        <label>Nama Jabatan</label>
                                                        <input type="text" name="nama_jabatan" class="form-control" 
                                                               value="<?= $row['nama_jabatan'] ?>" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <button type="submit" name="edit" class="btn btn-success">
                                                        <i class="fas fa-save"></i> Simpan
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
</section>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Tambah Jabatan</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Jabatan</label>
                        <input type="text" name="nama_jabatan" class="form-control" 
                               placeholder="Masukkan nama jabatan" required>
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

<script>
$(document).ready(function() {
    $('#tableJabatan').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>