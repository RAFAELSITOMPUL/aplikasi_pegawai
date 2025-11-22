<?php
/**
 * Fungsi-fungsi untuk mengelola data pegawai
 */

// Fungsi untuk mengambil semua data pegawai
function getAllPegawai($conn) {
    $query = "SELECT p.*, j.nama_jabatan 
              FROM tb_pegawai p 
              LEFT JOIN tb_jabatan j ON p.id_jabatan = j.id_jabatan 
              ORDER BY p.id_pegawai DESC";
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk mengambil data pegawai berdasarkan ID
function getPegawaiById($conn, $id) {
    $id = escape($id);
    $query = "SELECT p.*, j.nama_jabatan 
              FROM tb_pegawai p 
              LEFT JOIN tb_jabatan j ON p.id_jabatan = j.id_jabatan 
              WHERE p.id_pegawai = '$id'";
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk mengambil pegawai berdasarkan NIP
function getPegawaiByNIP($conn, $nip) {
    $nip = escape($nip);
    $query = "SELECT * FROM tb_pegawai WHERE nip = '$nip'";
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk menambah pegawai baru
function tambahPegawai($conn, $data) {
    $nip = escape($data['nip']);
    $nama = escape($data['nama_lengkap']);
    $jabatan = escape($data['id_jabatan']);
    $alamat = escape($data['alamat']);
    $telepon = escape($data['telepon']);
    $email = escape($data['email']);
    $tanggal = escape($data['tanggal_masuk']);
    
    // Cek apakah NIP sudah ada
    if (getPegawaiByNIP($conn, $nip)) {
        return [
            'status' => false,
            'message' => 'NIP sudah terdaftar!'
        ];
    }
    
    // Handle upload foto jika ada
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto = uploadFoto($_FILES['foto']);
        if (!$foto) {
            return [
                'status' => false,
                'message' => 'Gagal mengupload foto!'
            ];
        }
    }
    
    $query = "INSERT INTO tb_pegawai (nip, nama_lengkap, id_jabatan, alamat, telepon, email, tanggal_masuk, foto) 
              VALUES ('$nip', '$nama', '$jabatan', '$alamat', '$telepon', '$email', '$tanggal', '$foto')";
    
    if (mysqli_query($conn, $query)) {
        return [
            'status' => true,
            'message' => 'Data pegawai berhasil ditambahkan!'
        ];
    } else {
        return [
            'status' => false,
            'message' => 'Gagal menambahkan data pegawai!'
        ];
    }
}

// Fungsi untuk update pegawai
function updatePegawai($conn, $id, $data) {
    $id = escape($id);
    $nip = escape($data['nip']);
    $nama = escape($data['nama_lengkap']);
    $jabatan = escape($data['id_jabatan']);
    $alamat = escape($data['alamat']);
    $telepon = escape($data['telepon']);
    $email = escape($data['email']);
    $tanggal = escape($data['tanggal_masuk']);
    
    // Cek apakah NIP sudah digunakan pegawai lain
    $pegawai = getPegawaiByNIP($conn, $nip);
    if ($pegawai && $pegawai['id_pegawai'] != $id) {
        return [
            'status' => false,
            'message' => 'NIP sudah digunakan pegawai lain!'
        ];
    }
    
    // Handle upload foto baru jika ada
    $foto_query = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto = uploadFoto($_FILES['foto']);
        if ($foto) {
            // Hapus foto lama
            $pegawai_lama = getPegawaiById($conn, $id);
            if ($pegawai_lama['foto'] && file_exists('../uploads/' . $pegawai_lama['foto'])) {
                unlink('../uploads/' . $pegawai_lama['foto']);
            }
            $foto_query = ", foto = '$foto'";
        }
    }
    
    $query = "UPDATE tb_pegawai SET 
              nip = '$nip',
              nama_lengkap = '$nama',
              id_jabatan = '$jabatan',
              alamat = '$alamat',
              telepon = '$telepon',
              email = '$email',
              tanggal_masuk = '$tanggal'
              $foto_query
              WHERE id_pegawai = '$id'";
    
    if (mysqli_query($conn, $query)) {
        return [
            'status' => true,
            'message' => 'Data pegawai berhasil diupdate!'
        ];
    } else {
        return [
            'status' => false,
            'message' => 'Gagal mengupdate data pegawai!'
        ];
    }
}

// Fungsi untuk hapus pegawai
function hapusPegawai($conn, $id) {
    $id = escape($id);
    
    // Ambil data pegawai untuk hapus foto
    $pegawai = getPegawaiById($conn, $id);
    
    $query = "DELETE FROM tb_pegawai WHERE id_pegawai = '$id'";
    
    if (mysqli_query($conn, $query)) {
        // Hapus foto jika ada
        if ($pegawai['foto'] && file_exists('../uploads/' . $pegawai['foto'])) {
            unlink('../uploads/' . $pegawai['foto']);
        }
        
        return [
            'status' => true,
            'message' => 'Data pegawai berhasil dihapus!'
        ];
    } else {
        return [
            'status' => false,
            'message' => 'Gagal menghapus data pegawai!'
        ];
    }
}

// Fungsi untuk upload foto
function uploadFoto($file) {
    $target_dir = "../uploads/";
    
    // Buat folder uploads jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Validasi tipe file
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($file_extension, $allowed_types)) {
        return false;
    }
    
    // Validasi ukuran file (max 2MB)
    if ($file["size"] > 2097152) {
        return false;
    }
    
    // Upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $new_filename;
    }
    
    return false;
}

// Fungsi untuk hitung total pegawai
function getTotalPegawai($conn) {
    $query = "SELECT COUNT(*) as total FROM tb_pegawai";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    return $row['total'];
}

// Fungsi untuk hitung pegawai baru bulan ini
function getPegawaiBulanIni($conn) {
    $query = "SELECT COUNT(*) as total FROM tb_pegawai 
              WHERE MONTH(tanggal_masuk) = MONTH(CURRENT_DATE()) 
              AND YEAR(tanggal_masuk) = YEAR(CURRENT_DATE())";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    return $row['total'];
}

// Fungsi untuk ambil pegawai terbaru
function getPegawaiTerbaru($conn, $limit = 5) {
    $query = "SELECT p.*, j.nama_jabatan 
              FROM tb_pegawai p 
              LEFT JOIN tb_jabatan j ON p.id_jabatan = j.id_jabatan 
              ORDER BY p.created_at DESC 
              LIMIT $limit";
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk cari pegawai
function cariPegawai($conn, $keyword) {
    $keyword = escape($keyword);
    $query = "SELECT p.*, j.nama_jabatan 
              FROM tb_pegawai p 
              LEFT JOIN tb_jabatan j ON p.id_jabatan = j.id_jabatan 
              WHERE p.nip LIKE '%$keyword%' 
              OR p.nama_lengkap LIKE '%$keyword%'
              OR p.telepon LIKE '%$keyword%'
              OR p.email LIKE '%$keyword%'
              OR j.nama_jabatan LIKE '%$keyword%'
              ORDER BY p.id_pegawai DESC";
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk ambil pegawai berdasarkan jabatan
function getPegawaiByJabatan($conn, $id_jabatan) {
    $id_jabatan = escape($id_jabatan);
    $query = "SELECT p.*, j.nama_jabatan 
              FROM tb_pegawai p 
              LEFT JOIN tb_jabatan j ON p.id_jabatan = j.id_jabatan 
              WHERE p.id_jabatan = '$id_jabatan'
              ORDER BY p.nama_lengkap ASC";
    $result = mysqli_query($conn, $query);
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    return $data;
}

// Fungsi untuk validasi data pegawai
function validasiPegawai($data) {
    $errors = [];
    
    // Validasi NIP
    if (empty($data['nip'])) {
        $errors[] = 'NIP harus diisi!';
    } elseif (strlen($data['nip']) < 5) {
        $errors[] = 'NIP minimal 5 karakter!';
    }
    
    // Validasi Nama
    if (empty($data['nama_lengkap'])) {
        $errors[] = 'Nama lengkap harus diisi!';
    } elseif (strlen($data['nama_lengkap']) < 3) {
        $errors[] = 'Nama minimal 3 karakter!';
    }
    
    // Validasi Jabatan
    if (empty($data['id_jabatan'])) {
        $errors[] = 'Jabatan harus dipilih!';
    }
    
    // Validasi Email
    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid!';
    }
    
    // Validasi Telepon
    if (!empty($data['telepon']) && !preg_match('/^[0-9]{10,15}$/', $data['telepon'])) {
        $errors[] = 'Format telepon tidak valid! (10-15 digit angka)';
    }
    
    return $errors;
}

// Fungsi untuk generate laporan statistik
function getStatistikPegawai($conn) {
    $stats = [];
    
    // Total pegawai
    $stats['total'] = getTotalPegawai($conn);
    
    // Pegawai bulan ini
    $stats['bulan_ini'] = getPegawaiBulanIni($conn);
    
    // Pegawai per jabatan
    $query = "SELECT j.nama_jabatan, COUNT(p.id_pegawai) as jumlah
              FROM tb_jabatan j
              LEFT JOIN tb_pegawai p ON j.id_jabatan = p.id_jabatan
              GROUP BY j.id_jabatan, j.nama_jabatan
              ORDER BY jumlah DESC";
    $result = mysqli_query($conn, $query);
    
    $stats['per_jabatan'] = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stats['per_jabatan'][] = $row;
    }
    
    return $stats;
}
?>