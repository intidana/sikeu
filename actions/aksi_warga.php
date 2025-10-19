<?php
require '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

$action = $_REQUEST['action'] ?? '';
$status = $_POST['status'] ?? 'aktif';

// Menentukan halaman redirect berdasarkan status warga
$redirect_page = ($status == 'pindah') ? 'warga_arsip' : 'warga';

try {
    if ($action == 'tambah') {
        $stmt = $conn->prepare("INSERT INTO warga (nama_warga, alamat, nominal_iuran, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $_POST['nama_warga'], $_POST['alamat'], $_POST['nominal_iuran'], $_POST['status']);
        $stmt->execute();
    } else if ($action == 'ubah') {
        $stmt = $conn->prepare("UPDATE warga SET nama_warga = ?, alamat = ?, nominal_iuran = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssdsi", $_POST['nama_warga'], $_POST['alamat'], $_POST['nominal_iuran'], $_POST['status'], $_POST['id_warga']);
        $stmt->execute();
    } else if ($action == 'hapus') {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("DELETE FROM warga WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $redirect_page = 'warga'; // Selalu kembali ke warga aktif setelah hapus
    }
    header("Location: ../index.php?page={$redirect_page}&status=sukses");
} catch (Exception $e) {
    header("Location: ../index.php?page=warga&status=gagal&pesan=" . urlencode($e->getMessage()));
}

exit();