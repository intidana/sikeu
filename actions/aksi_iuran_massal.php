<?php
session_start();
require '../config/database.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

// Pastikan ada data yang dikirim
if (isset($_POST['nominal']) && is_array($_POST['nominal'])) {
    
    $conn->begin_transaction();
    try {
        // Siapkan statement SQL untuk efisiensi
        $stmt = $conn->prepare("UPDATE warga SET nominal_iuran = ? WHERE id = ?");

        foreach ($_POST['nominal'] as $id_warga => $nominal) {
            $id_warga_int = intval($id_warga);
            $nominal_int = intval($nominal);

            // Bind parameter dan eksekusi untuk setiap warga
            $stmt->bind_param("ii", $nominal_int, $id_warga_int);
            $stmt->execute();
        }

        // Jika semua berhasil, commit transaksi
        $conn->commit();
        header('Location: ../index.php?page=iuran_massal&status=sukses');

    } catch (Exception $e) {
        // Jika terjadi error, batalkan semua perubahan
        $conn->rollback();
        header('Location: ../index.php?page=iuran_massal&status=gagal&pesan=' . urlencode($e->getMessage()));
    }
    $stmt->close();
} else {
    // Jika tidak ada data yang dikirim, kembalikan ke halaman sebelumnya
    header('Location: ../index.php?page=iuran_massal&status=gagal&pesan=Tidak_ada_data');
}

exit();