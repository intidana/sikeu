<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) { die("Akses ditolak."); }

$action = $_GET['action'] ?? '';
$file = $_GET['file'] ?? '';

$backup_dir = '../_backups/';
$file_path = $backup_dir . basename($file); // Keamanan: basename() untuk mencegah directory traversal

// Validasi file
if (empty($file) || !file_exists($file_path) || pathinfo($file_path, PATHINFO_EXTENSION) !== 'sql') {
    header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('File tidak valid atau tidak ditemukan.'));
    exit();
}

switch ($action) {
    case 'restore':
        $sql_content = file_get_contents($file_path);
        if ($sql_content === false) {
            header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('Gagal membaca file backup.'));
            exit();
        }

        $conn->query('SET foreign_key_checks = 0');
        if ($conn->multi_query($sql_content)) {
            while ($conn->next_result()) { if ($res = $conn->store_result()) { $res->free(); } }
        } else {
            $error_message = $conn->error;
            $conn->query('SET foreign_key_checks = 1');
            header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('Restore Gagal: ' . $error_message));
            exit();
        }
        $conn->query('SET foreign_key_checks = 1');
        header('Location: ../index.php?page=backup_restore&status=sukses&pesan=' . urlencode('Data berhasil dipulihkan dari file ' . basename($file)));
        break;

    case 'download':
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        break;

    case 'delete':
        if (unlink($file_path)) {
            header('Location: ../index.php?page=backup_restore&status=sukses&pesan=' . urlencode('File backup berhasil dihapus.'));
        } else {
            header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('Gagal menghapus file backup.'));
        }
        break;

    default:
        header('Location: ../index.php?page=backup_restore');
        break;
}
exit();