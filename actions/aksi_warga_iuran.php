<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'toggle' && isset($_GET['id'])) {
    $id_warga = intval($_GET['id']);

    $conn->begin_transaction();
    try {
        // Ambil status saat ini
        $stmt_get = $conn->prepare("SELECT wajib_iuran FROM warga WHERE id = ?");
        $stmt_get->bind_param("i", $id_warga);
        $stmt_get->execute();
        $current_status = $stmt_get->get_result()->fetch_assoc()['wajib_iuran'];

        // Tentukan status baru (kebalikannya)
        $new_status = ($current_status == 'ya') ? 'tidak' : 'ya';

        // Perbarui status di database
        $stmt_update = $conn->prepare("UPDATE warga SET wajib_iuran = ? WHERE id = ?");
        $stmt_update->bind_param("si", $new_status, $id_warga);
        $stmt_update->execute();

        $conn->commit();
        header('Location: ../index.php?page=warga&status=sukses');

    } catch (Exception $e) {
        $conn->rollback();
        header('Location: ../index.php?page=warga&status=gagal&pesan=' . urlencode($e->getMessage()));
    }
} else {
    header('Location: ../index.php?page=warga');
}

exit();