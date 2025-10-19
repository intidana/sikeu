<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

try {
    // Process logo upload if a file is submitted
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileName = 'logo_' . time() . '_' . basename(preg_replace("/[^a-zA-Z0-9.\-\_]/", "", $_FILES['logo']['name']));
        $targetPath = $uploadDir . $fileName;
        $dbPath = 'uploads/' . $fileName;

        if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
            $stmt = $conn->prepare("INSERT INTO pengaturan (nama_pengaturan, nilai_pengaturan) VALUES ('logo_path', ?) ON DUPLICATE KEY UPDATE nilai_pengaturan = ?");
            $stmt->bind_param("ss", $dbPath, $dbPath);
            $stmt->execute();
        } else {
             throw new Exception("Gagal memindahkan file logo.");
        }
    }

    // Process text-based settings
    // PENAMBAHAN 'nama_sekretaris' ke dalam array
    $pengaturan_teks = ['nama_aplikasi', 'nama_rt', 'nama_ketua_rt', 'nama_bendahara', 'nama_sekretaris', 'kelurahan', 'kecamatan', 'kota', 'kota_saja'];
    foreach ($pengaturan_teks as $nama) {
        if (isset($_POST[$nama])) {
            $nilai = $_POST[$nama];
            $stmt = $conn->prepare("INSERT INTO pengaturan (nama_pengaturan, nilai_pengaturan) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai_pengaturan = ?");
            $stmt->bind_param("sss", $nama, $nilai, $nilai);
            $stmt->execute();
        }
    }
    header('Location: ../index.php?page=pengaturan&status=sukses');

} catch (Exception $e) {
    header('Location: ../index.php?page=pengaturan&status=gagal&pesan=' . urlencode($e->getMessage()));
}

exit();
?>