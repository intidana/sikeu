<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

if (isset($_FILES['backup_file']) && $_FILES['backup_file']['error'] == UPLOAD_ERR_OK) {
    
    $file_tmp_path = $_FILES['backup_file']['tmp_name'];
    $file_name = $_FILES['backup_file']['name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if ($file_ext !== 'sql') {
        header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('Format file tidak valid. Harap unggah file .sql'));
        exit();
    }

    $sql_content = file_get_contents($file_tmp_path);

    if ($sql_content === false) {
        header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('Gagal membaca file backup.'));
        exit();
    }
    
    // Nonaktifkan foreign key checks untuk sementara
    $conn->query('SET foreign_key_checks = 0');

    // Eksekusi query dari file backup
    if ($conn->multi_query($sql_content)) {
        // Penting: Kosongkan buffer hasil dari multi_query
        while ($conn->next_result()) {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        }
    } else {
        // Jika terjadi error saat eksekusi
        $error_message = $conn->error;
        $conn->query('SET foreign_key_checks = 1'); // Aktifkan kembali meskipun gagal
        header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('Restore Gagal: ' . $error_message));
        exit();
    }
    
    // Aktifkan kembali foreign key checks
    $conn->query('SET foreign_key_checks = 1');

    header('Location: ../index.php?page=backup_restore&status=sukses&pesan=' . urlencode('Data berhasil dipulihkan dari backup.'));
    exit();

} else {
    header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('Tidak ada file yang diunggah atau terjadi error.'));
    exit();
}