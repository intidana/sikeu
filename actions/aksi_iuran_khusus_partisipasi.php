<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id_program'])) {
    header('Location: ../index.php?page=iuran_khusus');
    exit();
}

$id_program = intval($_POST['id_program']);
$peserta_ids = $_POST['peserta'] ?? []; // Ambil ID warga yang dicentang

$conn->begin_transaction();
try {
    // 1. Hapus semua data partisipasi lama untuk program ini
    $stmt_delete = $conn->prepare("DELETE FROM program_iuran_peserta WHERE id_program = ?");
    $stmt_delete->bind_param("i", $id_program);
    $stmt_delete->execute();

    // 2. Jika ada warga yang dipilih, masukkan data partisipasi yang baru
    if (!empty($peserta_ids)) {
        $stmt_insert = $conn->prepare("INSERT INTO program_iuran_peserta (id_program, id_warga) VALUES (?, ?)");
        foreach ($peserta_ids as $id_warga) {
            $id_warga_int = intval($id_warga);
            $stmt_insert->bind_param("ii", $id_program, $id_warga_int);
            $stmt_insert->execute();
        }
    }

    $conn->commit();
    header('Location: ../index.php?page=iuran_khusus_detail&id=' . $id_program . '&status=sukses');

} catch (Exception $e) {
    $conn->rollback();
    header('Location: ../index.php?page=iuran_khusus_detail&id=' . $id_program . '&status=gagal&pesan=' . urlencode($e->getMessage()));
}

exit();