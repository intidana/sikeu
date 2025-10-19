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
        $stmt = $conn->prepare("INSERT INTO kas (nama_kas, deskripsi, saldo_awal) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $_POST['nama_kas'], $_POST['deskripsi'], $_POST['saldo_awal']);
        $stmt->execute();
    } else if ($action == 'ubah') {
        $stmt = $conn->prepare("UPDATE kas SET nama_kas = ?, deskripsi = ?, saldo_awal = ? WHERE id = ?");
        $stmt->bind_param("ssdi", $_POST['nama_kas'], $_POST['deskripsi'], $_POST['saldo_awal'], $_POST['id_kas']);
        $stmt->execute();
    }
    header('Location: ../index.php?page=kas&status=sukses');
} catch (Exception $e) {
    header('Location: ../index.php?page=kas&status=gagal&pesan=' . urlencode($e->getMessage()));
}

exit();