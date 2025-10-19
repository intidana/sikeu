<?php
require '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

$action = $_REQUEST['action'] ?? '';

// --- Fungsi bantuan untuk menangani unggahan file ---
function handle_upload($file_input_name, $existing_path = null) {
    // Hapus file lama jika ada path dan file baru diunggah
    if (!empty($existing_path) && isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == UPLOAD_ERR_OK) {
        if (file_exists('../' . $existing_path)) {
            unlink('../' . $existing_path);
        }
    }

    if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/bukti/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileName = time() . '_' . basename(preg_replace("/[^a-zA-Z0-9.\-\_]/", "", $_FILES[$file_input_name]['name']));
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $targetPath)) {
            return 'uploads/bukti/' . $fileName; // Kembalikan path untuk disimpan di DB
        } else {
            // Gagal memindahkan file, bisa jadi error permission, dll.
            throw new Exception("Gagal memindahkan file yang diunggah.");
        }
    }
    return $existing_path; // Kembalikan path lama jika tidak ada file baru
}

try {
    $conn->begin_transaction();

    if ($action == 'tambah' || $action == 'ubah') {
        $id_kategori = $_POST['id_kategori'];
        $tanggal = $_POST['tanggal'];
        $keterangan = $_POST['keterangan'];
        $pihak_kedua = !empty($_POST['pihak_kedua']) ? trim($_POST['pihak_kedua']) : null;
        $jenis = $_POST['jenis'];
        $jumlah = $_POST['jumlah'];
        $path_bukti = null;

        $stmt_kas = $conn->prepare("SELECT id_kas FROM kategori WHERE id = ?");
        $stmt_kas->bind_param("i", $id_kategori);
        $stmt_kas->execute();
        $result_kas = $stmt_kas->get_result();
        
        if ($result_kas->num_rows == 0) {
            throw new Exception("Kategori tidak ditemukan.");
        }
        $id_kas = $result_kas->fetch_assoc()['id_kas'];

        if (is_null($id_kas)) {
            throw new Exception("Kategori yang dipilih belum terhubung ke kas manapun.");
        }

        if ($action == 'tambah') {
            $path_bukti = handle_upload('path_bukti');
            $stmt = $conn->prepare("INSERT INTO transaksi (id_kas, id_kategori, tanggal, keterangan, pihak_kedua, jenis, jumlah, path_bukti) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iissssds", $id_kas, $id_kategori, $tanggal, $keterangan, $pihak_kedua, $jenis, $jumlah, $path_bukti);
        } else { // ubah
            $id = $_POST['id_transaksi'];
            $existing_path = $_POST['existing_path_bukti'];
            $path_bukti = handle_upload('path_bukti', $existing_path);
            
            $stmt = $conn->prepare("UPDATE transaksi SET id_kas = ?, id_kategori = ?, tanggal = ?, keterangan = ?, pihak_kedua = ?, jenis = ?, jumlah = ?, path_bukti = ? WHERE id = ?");
            
            // PERBAIKAN DI SINI: String tipe data disesuaikan menjadi 9 karakter ('iissssdsi')
            $stmt->bind_param("iissssdsi", $id_kas, $id_kategori, $tanggal, $keterangan, $pihak_kedua, $jenis, $jumlah, $path_bukti, $id);
        }
        $stmt->execute();

    } else if ($action == 'hapus_bukti') {
        $id = intval($_GET['id']);

        // 1. Ambil path file bukti dari database
        $stmt_path = $conn->prepare("SELECT path_bukti FROM transaksi WHERE id = ?");
        $stmt_path->bind_param("i", $id);
        $stmt_path->execute();
        $result_path = $stmt_path->get_result()->fetch_assoc();
        $file_to_delete = $result_path['path_bukti'] ?? null;

        // 2. Hapus path dari record database
        $stmt_update = $conn->prepare("UPDATE transaksi SET path_bukti = NULL WHERE id = ?");
        $stmt_update->bind_param("i", $id);
        $stmt_update->execute();

        // 3. Jika record berhasil diupdate dan file ada, hapus filenya
        if ($stmt_update->affected_rows > 0 && !empty($file_to_delete)) {
            if (file_exists('../' . $file_to_delete)) {
                unlink('../' . $file_to_delete);
            }
        }        

    } else if ($action == 'hapus') {
        $id = intval($_GET['id']);
        
        $stmt_path = $conn->prepare("SELECT path_bukti FROM transaksi WHERE id = ?");
        $stmt_path->bind_param("i", $id);
        $stmt_path->execute();
        $result_path = $stmt_path->get_result()->fetch_assoc();
        $file_to_delete = $result_path['path_bukti'] ?? null;

        $stmt_iuran_khusus = $conn->prepare("DELETE FROM pembayaran_iuran_khusus WHERE id_transaksi = ?");
        $stmt_iuran_khusus->bind_param("i", $id);
        $stmt_iuran_khusus->execute();
        $stmt_iuran = $conn->prepare("DELETE FROM iuran WHERE id_transaksi = ?");
        $stmt_iuran->bind_param("i", $id);
        $stmt_iuran->execute();
        
        $stmt = $conn->prepare("DELETE FROM transaksi WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0 && !empty($file_to_delete)) {
            if (file_exists('../' . $file_to_delete)) {
                unlink('../' . $file_to_delete);
            }
        }
    }
    
    $conn->commit();
    header('Location: ../index.php?page=transaksi&status=sukses');

} catch (Exception $e) {
    $conn->rollback();
    header('Location: ../index.php?page=transaksi&status=gagal&pesan=' . urlencode($e->getMessage()));
}

exit();