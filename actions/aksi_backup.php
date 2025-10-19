<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak.");
}

// Tentukan direktori backup
$backup_dir = '../_backups/';

// Buat direktori jika belum ada
if (!is_dir($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

// Nama file backup
$backup_file_name = 'backup-' . $DB_NAME . '-' . date("Y-m-d_H-i-s") . '.sql';
$file_path = $backup_dir . $backup_file_name;

$content = "-- SIKeu-RT SQL Backup\n";
$content .= "-- Tanggal: " . date('Y-m-d H:i:s') . "\n";
$content .= "-- Database: " . $DB_NAME . "\n";
$content .= "-- --------------------------------------------------------\n\n";

// Ambil semua tabel
$tables = [];
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_row()) {
    $tables[] = $row[0];
}

// Loop setiap tabel untuk membuat struktur dan data
foreach ($tables as $table) {
    $result_create = $conn->query("SHOW CREATE TABLE `" . $table . "`");
    $row_create = $result_create->fetch_row();
    $content .= "\n\n-- Struktur tabel untuk `" . $table . "`\n";
    $content .= "DROP TABLE IF EXISTS `" . $table . "`;\n";
    $content .= $row_create[1] . ";\n\n";

    $result_data = $conn->query("SELECT * FROM `" . $table . "`");
    $num_fields = $result_data->field_count;
    
    if ($result_data->num_rows > 0) {
        $content .= "-- Data untuk tabel `" . $table . "`\n";
        while ($row_data = $result_data->fetch_row()) {
            $content .= "INSERT INTO `" . $table . "` VALUES(";
            
            // --- KODE YANG DIPERBAIKI ---
            for ($j = 0; $j < $num_fields; $j++) {
                // Periksa apakah nilainya NULL sebelum diproses
                if (is_null($row_data[$j])) {
                    $content .= 'NULL';
                } else {
                    // Jika tidak NULL, baru proses string-nya
                    $escaped_string = $conn->real_escape_string($row_data[$j]);
                    $escaped_string = str_replace("\n", "\\n", $escaped_string);
                    $content .= '"' . $escaped_string . '"';
                }
                
                if ($j < ($num_fields - 1)) {
                    $content .= ',';
                }
            }
            // --- AKHIR KODE YANG DIPERBAIKI ---

            $content .= ");\n";
        }
    }
}

// Tulis konten ke file
if (file_put_contents($file_path, $content) !== false) {
    header('Location: ../index.php?page=backup_restore&status=sukses&pesan=' . urlencode('File backup berhasil dibuat.'));
} else {
    header('Location: ../index.php?page=backup_restore&status=gagal&pesan=' . urlencode('Gagal menulis file backup.'));
}
exit();