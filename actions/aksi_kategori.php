<?php
require '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

$action = $_REQUEST['action'] ?? '';

try {
    if ($action == 'tambah') {
        $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori, jenis_kategori, id_kas) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $_POST['nama_kategori'], $_POST['jenis_kategori'], $_POST['id_kas']);
        $stmt->execute();
    } else if ($action == 'ubah') {
        $stmt = $conn->prepare("UPDATE kategori SET nama_kategori = ?, jenis_kategori = ?, id_kas = ? WHERE id = ?");
        $stmt->bind_param("ssii", $_POST['nama_kategori'], $_POST['jenis_kategori'], $_POST['id_kas'], $_POST['id_kategori']);
        $stmt->execute();
    } else if ($action == 'hapus') {
        $stmt = $conn->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $_GET['id']);
        $stmt->execute();
    }
    header('Location: ../index.php?page=kategori&status=sukses');
} catch (Exception $e) {
    header('Location: ../index.php?page=kategori&status=gagal&pesan=' . urlencode($e->getMessage()));
}

exit();