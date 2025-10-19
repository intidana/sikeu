<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

$action = $_REQUEST['action'] ?? '';
$redirect_page = 'iuran_khusus';
$id_program_redirect = '';

$conn->begin_transaction();

try {
    if ($action == 'tambah_program') {
        $stmt = $conn->prepare("INSERT INTO program_iuran (nama_program, id_kategori, nominal_per_warga, tanggal_dibuat) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siis", $_POST['nama_program'], $_POST['id_kategori'], $_POST['nominal_per_warga'], date('Y-m-d'));
        $stmt->execute();

    } else if ($action == 'ubah_program') {
        $stmt = $conn->prepare("UPDATE program_iuran SET nama_program = ?, id_kategori = ?, nominal_per_warga = ? WHERE id = ?");
        $stmt->bind_param("siii", $_POST['nama_program'], $_POST['id_kategori'], $_POST['nominal_per_warga'], $_POST['id_program']);
        $stmt->execute();

    } else if ($action == 'hapus_program') {
        $stmt = $conn->prepare("DELETE FROM program_iuran WHERE id = ?");
        $stmt->bind_param("i", $_GET['id']);
        $stmt->execute();

    } else if ($action == 'bayar_khusus') {
        $id_program = intval($_POST['id_program']);
        $id_warga = intval($_POST['id_warga']);
        $tanggal_bayar = date('Y-m-d');
        $redirect_page = 'iuran_khusus_detail';
        $id_program_redirect = '&id=' . $id_program;

        $prog_stmt = $conn->prepare("SELECT * FROM program_iuran WHERE id = ?");
        $prog_stmt->bind_param("i", $id_program);
        $prog_stmt->execute();
        $program = $prog_stmt->get_result()->fetch_assoc();
        
        $warga_stmt = $conn->prepare("SELECT nama_warga FROM warga WHERE id = ?");
        $warga_stmt->bind_param("i", $id_warga);
        $warga_stmt->execute();
        $warga = $warga_stmt->get_result()->fetch_assoc();

        $kat_stmt = $conn->prepare("SELECT id_kas FROM kategori WHERE id = ?");
        $kat_stmt->bind_param("i", $program['id_kategori']);
        $kat_stmt->execute();
        $id_kas = $kat_stmt->get_result()->fetch_assoc()['id_kas'];

        $keterangan = $program['nama_program'] . " - " . $warga['nama_warga'];
        $jumlah_bayar = $program['nominal_per_warga'];

        $trans_stmt = $conn->prepare("INSERT INTO transaksi (id_kas, id_kategori, tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?, 'debit', ?)");
        $trans_stmt->bind_param("iisss", $id_kas, $program['id_kategori'], $tanggal_bayar, $keterangan, $jumlah_bayar);
        $trans_stmt->execute();
        $id_transaksi_baru = $conn->insert_id;

        $pembayaran_stmt = $conn->prepare("INSERT INTO pembayaran_iuran_khusus (id_program, id_warga, id_transaksi, jumlah_bayar, tanggal_bayar) VALUES (?, ?, ?, ?, ?)");
        $pembayaran_stmt->bind_param("iiiis", $id_program, $id_warga, $id_transaksi_baru, $jumlah_bayar, $tanggal_bayar);
        $pembayaran_stmt->execute();

    } else if ($action == 'hapus_pembayaran') {
        $id_pembayaran = intval($_GET['id_pembayaran']);
        $id_transaksi = intval($_GET['id_transaksi']);
        $redirect_page = 'iuran_khusus_detail';
        $id_program_redirect = '&id=' . intval($_GET['id_program']);

        $stmt1 = $conn->prepare("DELETE FROM pembayaran_iuran_khusus WHERE id = ?");
        $stmt1->bind_param("i", $id_pembayaran);
        $stmt1->execute();

        $stmt2 = $conn->prepare("DELETE FROM transaksi WHERE id = ?");
        $stmt2->bind_param("i", $id_transaksi);
        $stmt2->execute();
    }
    
    $conn->commit();
    header("Location: ../index.php?page={$redirect_page}&status=sukses{$id_program_redirect}");

} catch (Exception $e) {
    $conn->rollback();
    header("Location: ../index.php?page={$redirect_page}&status=gagal&pesan=" . urlencode($e->getMessage()) . $id_program_redirect);
}

exit();