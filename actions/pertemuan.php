<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

$action = $_REQUEST['action'] ?? '';
$conn->begin_transaction();

try {
    if ($action == 'tambah' || $action == 'ubah') {
        $tanggal_pertemuan = $_POST['tanggal_pertemuan'];
        // Jika tidak ada warga dipilih, set ke NULL
        $id_warga_tuan_rumah = !empty($_POST['id_warga_tuan_rumah']) ? intval($_POST['id_warga_tuan_rumah']) : null;
        $lokasi_tambahan = trim($_POST['lokasi_tambahan']);
        $agenda = trim($_POST['agenda']);
        $notulensi = trim($_POST['notulensi']);

        if ($action == 'tambah') {
            $stmt = $conn->prepare("INSERT INTO pertemuan (tanggal_pertemuan, id_warga_tuan_rumah, lokasi_tambahan, agenda, notulensi) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sisss", $tanggal_pertemuan, $id_warga_tuan_rumah, $lokasi_tambahan, $agenda, $notulensi);
        } else { // ubah
            $id_pertemuan = intval($_POST['id_pertemuan']);
            $stmt = $conn->prepare("UPDATE pertemuan SET tanggal_pertemuan = ?, id_warga_tuan_rumah = ?, lokasi_tambahan = ?, agenda = ?, notulensi = ? WHERE id = ?");
            $stmt->bind_param("sisssi", $tanggal_pertemuan, $id_warga_tuan_rumah, $lokasi_tambahan, $agenda, $notulensi, $id_pertemuan);
        }
        $stmt->execute();

    } else if ($action == 'hapus') {
        $id_pertemuan = intval($_GET['id']);
        $stmt = $conn->prepare("DELETE FROM pertemuan WHERE id = ?");
        $stmt->bind_param("i", $id_pertemuan);
        $stmt->execute();
    }
    
    $conn->commit();
    header('Location: ../index.php?page=pertemuan&status=sukses');

} catch (Exception $e) {
    $conn->rollback();
    header('Location: ../index.php?page=pertemuan&status=gagal&pesan=' . urlencode($e->getMessage()));
}

exit();
?>