<?php
/**
 * Fungsi-fungsi untuk mengelola data jabatan
 */

// Fungsi untuk mengambil semua data jabatan
function getAllJabatan($conn) {
    $query = "SELECT * FROM tb_jabatan ORDER BY nama_jabatan ASC";
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk mengambil data jabatan berdasarkan ID
function getJabatanById($conn, $id) {
    $id = escape($id);
    $query = "SELECT * FROM tb_jabatan WHERE id_jabatan = '$id'";
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk mengambil jabatan berdasarkan nama
function getJabatanByNama($conn, $nama) {
    $nama = escape($nama);
    $query = "SELECT * FROM tb_jabatan WHERE nama_jabatan = '$nama'";
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk menambah jabatan baru
function tambahJabatan($conn, $nama) {
    $nama = escape($nama);
    
    // Cek apakah nama jabatan sudah ada
    if (getJabatanByNama($conn, $nama)) {
        return [
            'status' => false,
            'message' => 'Nama jabatan sudah terdaftar!'
        ];
    }
    
    // Validasi
    $errors = validasiJabatan(['nama_jabatan' => $nama]);
    if (!empty($errors)) {
        return [
            'status' => false,
            'message' => implode(', ', $errors)
        ];
    }
    
    $query = "INSERT INTO tb_jabatan (nama_jabatan) VALUES ('$nama')";
    
    if (mysqli_query($conn, $query)) {
        return [
            'status' => true,
            'message' => 'Data jabatan berhasil ditambahkan!',
            'id' => mysqli_insert_id($conn)
        ];
    } else {
        return [
            'status' => false,
            'message' => 'Gagal menambahkan data jabatan!'
        ];
    }
}

// Fungsi untuk update jabatan
function updateJabatan($conn, $id, $nama) {
    $id = escape($id);
    $nama = escape($nama);
    
    // Cek apakah nama jabatan sudah digunakan jabatan lain
    $jabatan = getJabatanByNama($conn, $nama);
    if ($jabatan && $jabatan['id_jabatan'] != $id) {
        return [
            'status' => false,
            'message' => 'Nama jabatan sudah digunakan!'
        ];
    }
    
    // Validasi
    $errors = validasiJabatan(['nama_jabatan' => $nama]);
    if (!empty($errors)) {
        return [
            'status' => false,
            'message' => implode(', ', $errors)
        ];
    }
    
    $query = "UPDATE tb_jabatan SET nama_jabatan = '$nama' WHERE id_jabatan = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return [
            'status' => true,
            'message' => 'Data jabatan berhasil diupdate!'
        ];
    } else {
        return [
            'status' => false,
            'message' => 'Gagal mengupdate data jabatan!'
        ];
    }
}

// Fungsi untuk hapus jabatan
function hapusJabatan($conn, $id) {
    $id = escape($id);
    
    // Cek apakah jabatan masih digunakan
    if (isJabatanUsed($conn, $id)) {
        return [
            'status' => false,
            'message' => 'Jabatan tidak dapat dihapus karena masih digunakan oleh pegawai!'
        ];
    }
    
    $query = "DELETE FROM tb_jabatan WHERE id_jabatan = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return [
            'status' => true,
            'message' => 'Data jabatan berhasil dihapus!'
        ];
    } else {
        return [
            'status' => false,
            'message' => 'Gagal menghapus data jabatan!'
        ];
    }
}

// Fungsi untuk cek apakah jabatan masih digunakan
function isJabatanUsed($conn, $id) {
    $id = escape($id);
    $query = "SELECT COUNT(*) as total FROM tb_pegawai WHERE id_jabatan = '$id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    return $row['total'] > 0;
}

// Fungsi untuk hitung total jabatan
function getTotalJabatan($conn) {
    $query = "SELECT COUNT(*) as total FROM tb_jabatan";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    return $row['total'];
}

// Fungsi untuk hitung jumlah pegawai per jabatan
function getJumlahPegawaiJabatan($conn, $id_jabatan) {
    $id_jabatan = escape($id_jabatan);
    $query = "SELECT COUNT(*) as total FROM tb_pegawai WHERE id_jabatan = '$id_jabatan'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    return $row['total'];
}

// Fungsi untuk ambil jabatan dengan jumlah pegawai
function getJabatanWithCount($conn) {
    $query = "SELECT j.*, COUNT(p.id_pegawai) as jumlah_pegawai
              FROM tb_jabatan j
              LEFT JOIN tb_pegawai p ON j.id_jabatan = p.id_jabatan
              GROUP BY j.id_jabatan
              ORDER BY j.nama_jabatan ASC";
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk cari jabatan
function cariJabatan($conn, $keyword) {
    $keyword = escape($keyword);
    $query = "SELECT j.*, COUNT(p.id_pegawai) as jumlah_pegawai
              FROM tb_jabatan j
              LEFT JOIN tb_pegawai p ON j.id_jabatan = p.id_jabatan
              WHERE j.nama_jabatan LIKE '%$keyword%'
              GROUP BY j.id_jabatan
              ORDER BY j.nama_jabatan ASC";
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk validasi data jabatan
function validasiJabatan($data) {
    $errors = [];
    
    // Validasi Nama Jabatan
    if (empty($data['nama_jabatan'])) {
        $errors[] = 'Nama jabatan harus diisi!';
    } elseif (strlen($data['nama_jabatan']) < 3) {
        $errors[] = 'Nama jabatan minimal 3 karakter!';
    } elseif (strlen($data['nama_jabatan']) > 100) {
        $errors[] = 'Nama jabatan maksimal 100 karakter!';
    }
    
    // Validasi format (hanya huruf dan spasi)
    if (!empty($data['nama_jabatan']) && !preg_match('/^[a-zA-Z\s]+$/', $data['nama_jabatan'])) {
        $errors[] = 'Nama jabatan hanya boleh mengandung huruf dan spasi!';
    }
    
    return $errors;
}

// Fungsi untuk dropdown jabatan (untuk form)
function getJabatanDropdown($conn, $selected = '') {
    $jabatan = getAllJabatan($conn);
    $html = '<option value="">-- Pilih Jabatan --</option>';
    
    foreach ($jabatan as $row) {
        $select = ($row['id_jabatan'] == $selected) ? 'selected' : '';
        $html .= '<option value="' . $row['id_jabatan'] . '" ' . $select . '>' . $row['nama_jabatan'] . '</option>';
    }
    
    return $html;
}

// Fungsi untuk generate statistik jabatan
function getStatistikJabatan($conn) {
    $query = "SELECT 
                j.nama_jabatan,
                COUNT(p.id_pegawai) as jumlah_pegawai,
                MAX(p.tanggal_masuk) as pegawai_terakhir
              FROM tb_jabatan j
              LEFT JOIN tb_pegawai p ON j.id_jabatan = p.id_jabatan
              GROUP BY j.id_jabatan, j.nama_jabatan
              ORDER BY jumlah_pegawai DESC";
    
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk ambil jabatan terpopuler (paling banyak pegawai)
function getJabatanTerpopuler($conn, $limit = 5) {
    $query = "SELECT 
                j.id_jabatan,
                j.nama_jabatan,
                COUNT(p.id_pegawai) as jumlah_pegawai
              FROM tb_jabatan j
              LEFT JOIN tb_pegawai p ON j.id_jabatan = p.id_jabatan
              GROUP BY j.id_jabatan, j.nama_jabatan
              HAVING jumlah_pegawai > 0
              ORDER BY jumlah_pegawai DESC
              LIMIT $limit";
    
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk export jabatan ke array (untuk digunakan di laporan)
function exportJabatanData($conn) {
    $query = "SELECT 
                j.id_jabatan,
                j.nama_jabatan,
                COUNT(p.id_pegawai) as jumlah_pegawai,
                j.created_at,
                j.updated_at
              FROM tb_jabatan j
              LEFT JOIN tb_pegawai p ON j.id_jabatan = p.id_jabatan
              GROUP BY j.id_jabatan
              ORDER BY j.nama_jabatan ASC";
    
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [
            'ID' => $row['id_jabatan'],
            'Nama Jabatan' => $row['nama_jabatan'],
            'Jumlah Pegawai' => $row['jumlah_pegawai'],
            'Dibuat' => date('d-m-Y', strtotime($row['created_at'])),
            'Diupdate' => date('d-m-Y', strtotime($row['updated_at']))
        ];
    }
    
    return $data;
}

// Fungsi untuk bulk insert jabatan (import dari array)
function bulkInsertJabatan($conn, $data_array) {
    $success = 0;
    $failed = 0;
    $errors = [];
    
    foreach ($data_array as $index => $data) {
        $result = tambahJabatan($conn, $data['nama_jabatan']);
        
        if ($result['status']) {
            $success++;
        } else {
            $failed++;
            $errors[] = "Baris " . ($index + 1) . ": " . $result['message'];
        }
    }
    
    return [
        'success' => $success,
        'failed' => $failed,
        'errors' => $errors
    ];
}
?>