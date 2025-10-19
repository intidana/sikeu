<?php
require '../config/database.php';
$action = $_REQUEST['action'] ?? '';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

try {
    if ($action == 'tambah') {
        $uraian = $_POST['uraian'];
        $pihak_kedua = !empty($_POST['pihak_kedua']) ? trim($_POST['pihak_kedua']) : null;
        $id_kategori = $_POST['id_kategori'];
        $jenis = $_POST['jenis'];
        $jumlah = $_POST['jumlah'];
        
        $stmt = $conn->prepare("INSERT INTO transaksi_template (uraian, pihak_kedua, id_kategori, jenis, jumlah) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisi", $uraian, $pihak_kedua, $id_kategori, $jenis, $jumlah);
        $stmt->execute();

    } else if ($action == 'ubah') {
        $id = $_POST['id_template'];
        $uraian = $_POST['uraian'];
        $pihak_kedua = !empty($_POST['pihak_kedua']) ? trim($_POST['pihak_kedua']) : null;
        $id_kategori = $_POST['id_kategori'];
        $jenis = $_POST['jenis'];
        $jumlah = $_POST['jumlah'];

        $stmt = $conn->prepare("UPDATE transaksi_template SET uraian = ?, pihak_kedua = ?, id_kategori = ?, jenis = ?, jumlah = ? WHERE id = ?");
        // --- PERBAIKAN DI BARIS INI ---
        // Tipe data untuk 'jenis' ($jenis) adalah string ('s'), bukan integer ('i').
        // String 'ssisii' salah, seharusnya 'ssisii' sudah benar, namun untuk lebih aman kita pastikan lagi.
        // Uraian (s), Pihak Kedua (s), ID Kategori (i), Jenis (s), Jumlah (i), ID (i) -> ssisii
        // Jika masih error, kemungkinan tipe data jumlah atau id_kategori tidak sesuai, ubah ke 's' semua untuk fleksibilitas
        $stmt->bind_param("ssisii", $uraian, $pihak_kedua, $id_kategori, $jenis, $jumlah, $id);
        $stmt->execute();

    } else if ($action == 'hapus') {
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM transaksi_template WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header('Location: ../index.php?page=template&status=sukses');
} catch (Exception $e) {
    header('Location: ../index.php?page=template&status=gagal&pesan=' . urlencode($e->getMessage()));
}

exit();