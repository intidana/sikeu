<?php
session_start();
require '../config/database.php';
require '../helpers/tanggal_helper.php';
// Panggil autoloader dari Composer
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Validasi dasar
if (!isset($_FILES['file_impor']) || $_FILES['file_impor']['error'] != UPLOAD_ERR_OK) {
    header('Location: ../index.php?page=migrasi&status=gagal&pesan=' . urlencode('Tidak ada file yang diunggah atau terjadi error.'));
    exit();
}

$jenis_data = $_POST['jenis_data'];
$file_path = $_FILES['file_impor']['tmp_name'];
$sukses = 0;
$gagal = 0;

try {
    // Baca file Excel/CSV menggunakan PhpSpreadsheet
    $spreadsheet = IOFactory::load($file_path);
    $worksheet = $spreadsheet->getActiveSheet();
    $dataRows = $worksheet->toArray(null, true, true, true);
    // Hapus baris header
    unset($dataRows[1]);

    if ($jenis_data == 'warga') {
        foreach ($dataRows as $row) {
            $nama_warga = trim($row['A']);
            $alamat = trim($row['B']);
            $nominal_iuran = intval($row['C']);
            $status = in_array(trim($row['D']), ['aktif', 'pindah']) ? trim($row['D']) : 'aktif';

            if (empty($nama_warga) || empty($alamat)) {
                $gagal++; continue;
            }

            $stmt_cek = $conn->prepare("SELECT id FROM warga WHERE nama_warga = ? AND alamat = ?");
            $stmt_cek->bind_param("ss", $nama_warga, $alamat);
            $stmt_cek->execute();
            if ($stmt_cek->get_result()->num_rows > 0) {
                $gagal++; continue;
            }

            $stmt_insert = $conn->prepare("INSERT INTO warga (nama_warga, alamat, nominal_iuran, status) VALUES (?, ?, ?, ?)");
            $stmt_insert->bind_param("ssis", $nama_warga, $alamat, $nominal_iuran, $status);
            if ($stmt_insert->execute()) {
                $sukses++;
            } else {
                $gagal++;
            }
        }
        header('Location: ../index.php?page=migrasi&status=sukses&pesan=' . urlencode("Impor data warga selesai. Berhasil: $sukses, Gagal/Duplikat: $gagal"));

    } elseif ($jenis_data == 'iuran') {
        $id_kas_utama = 1;
        $id_kategori_iuran = 1;

        foreach ($dataRows as $row) {
            $nama_warga = trim($row['A']);
            $bulan = str_pad(intval($row['B']), 2, '0', STR_PAD_LEFT);
            $tahun = trim($row['C']);
            $jumlah_bayar = intval($row['D']);
            // Konversi tanggal dari format Excel (jika numerik) atau format teks
            $tanggal_bayar_excel = $row['E'];
            $tanggal_bayar = is_numeric($tanggal_bayar_excel) ? Date::excelToDateTimeObject($tanggal_bayar_excel)->format('Y-m-d') : date('Y-m-d', strtotime($tanggal_bayar_excel));

            if (empty($nama_warga) || empty($bulan) || empty($tahun) || empty($tanggal_bayar)) {
                $gagal++; continue;
            }

            $stmt_warga = $conn->prepare("SELECT id FROM warga WHERE nama_warga = ?");
            $stmt_warga->bind_param("s", $nama_warga);
            $stmt_warga->execute();
            $result_warga = $stmt_warga->get_result();
            if ($result_warga->num_rows == 0) {
                $gagal++; continue;
            }
            $id_warga = $result_warga->fetch_assoc()['id'];

            $conn->begin_transaction();
            try {
                $nama_bulan = get_nama_bulan_indonesia($bulan);
                $keterangan = "Iuran Warga (Impor) - $nama_warga - $nama_bulan $tahun";
                
                $stmt_trans = $conn->prepare("INSERT INTO transaksi (id_kas, id_kategori, tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?, 'debit', ?)");
                $stmt_trans->bind_param("iisss", $id_kas_utama, $id_kategori_iuran, $tanggal_bayar, $keterangan, $jumlah_bayar);
                $stmt_trans->execute();
                $id_transaksi_baru = $conn->insert_id;

                $stmt_iuran = $conn->prepare("INSERT INTO iuran (id_warga, id_transaksi, bulan, tahun, jumlah_bayar, tanggal_bayar) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt_iuran->bind_param("iisiss", $id_warga, $id_transaksi_baru, $bulan, $tahun, $jumlah_bayar, $tanggal_bayar);
                $stmt_iuran->execute();

                $conn->commit();
                $sukses++;
            } catch (Exception $e) {
                $conn->rollback();
                $gagal++;
            }
        }
        header('Location: ../index.php?page=migrasi&status=sukses&pesan=' . urlencode("Impor data iuran selesai. Berhasil: $sukses, Gagal: $gagal"));
    }

} catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
    header('Location: ../index.php?page=migrasi&status=gagal&pesan=' . urlencode('Error membaca file: ' . $e->getMessage()));
}
exit();