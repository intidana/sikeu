<?php
// helpers/tanggal_helper.php

/**
 * Mengubah string tanggal ke format Indonesia standar.
 * Contoh: '2025-08-20' menjadi '20 Agustus 2025'
 *
 * @param string $tanggal String tanggal (misal: Y-m-d).
 * @return string Tanggal yang sudah diformat.
 */
function format_tanggal_indonesia($tanggal) {
    if (empty($tanggal) || $tanggal == '0000-00-00') {
        return '';
    }
    $nama_bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $timestamp = strtotime($tanggal);
    $hari = date('d', $timestamp);
    $bulan_angka = (int)date('m', $timestamp);
    $tahun = date('Y', $timestamp);

    return $hari . ' ' . $nama_bulan[$bulan_angka] . ' ' . $tahun;
}

/**
 * Mendapatkan nama bulan Indonesia dari nomor bulan.
 * Contoh: 8 menjadi 'Agustus'
 *
 * @param int|string $bulan_angka Nomor bulan (1-12).
 * @return string Nama bulan.
 */
function get_nama_bulan_indonesia($bulan_angka) {
    $nama_bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    return $nama_bulan[(int)$bulan_angka] ?? '';
}

/**
 * Mengubah angka menjadi format Rupiah.
 * @param int|float $angka Angka yang akan diformat.
 * @return string Angka dalam format Rupiah.
 */
function format_rupiah($angka) {
    return number_format($angka, 0, ',', '.');
}

/**
 * Menghitung saldo akhir sebuah kas berdasarkan filter bulan-tahun.
 * Berguna untuk menghitung saldo awal bulan/tahun berikutnya.
 *
 * @param mysqli $conn Koneksi database.
 * @param int $id_kas ID kas yang akan dihitung.
 * @param string $tanggal_batas Tanggal batas perhitungan (format 'Y-m').
 * @return float Saldo akhir.
 */
function hitung_saldo_pada_tanggal($conn, $id_kas, $tanggal_batas) {
    // 1. Ambil Saldo Awal dari tabel kas
    $kas_q = $conn->prepare("SELECT saldo_awal FROM kas WHERE id = ?");
    $kas_q->bind_param("i", $id_kas);
    $kas_q->execute();
    $saldo_awal_kas = $kas_q->get_result()->fetch_assoc()['saldo_awal'] ?? 0;

    // 2. Hitung total debit sampai sebelum tanggal batas
    $q_debit = "SELECT SUM(jumlah) as total FROM transaksi WHERE id_kas = ? AND DATE_FORMAT(tanggal, '%Y-%m') < ? AND jenis = 'debit'";
    $stmt_d = $conn->prepare($q_debit);
    $stmt_d->bind_param("is", $id_kas, $tanggal_batas);
    $stmt_d->execute();
    $total_debit = $stmt_d->get_result()->fetch_assoc()['total'] ?? 0;

    // 3. Hitung total kredit sampai sebelum tanggal batas
    $q_kredit = "SELECT SUM(jumlah) as total FROM transaksi WHERE id_kas = ? AND DATE_FORMAT(tanggal, '%Y-%m') < ? AND jenis = 'kredit'";
    $stmt_k = $conn->prepare($q_kredit);
    $stmt_k->bind_param("is", $id_kas, $tanggal_batas);
    $stmt_k->execute();
    $total_kredit = $stmt_k->get_result()->fetch_assoc()['total'] ?? 0;

    // 4. Kembalikan saldo akhir
    return $saldo_awal_kas + $total_debit - $total_kredit;
}

/**
 * Menghitung saldo akhir sebuah kas TEPAT SEBELUM tanggal tertentu.
 * Berguna untuk laporan periodik.
 *
 * @param mysqli $conn Koneksi database.
 * @param int $id_kas ID kas yang akan dihitung.
 * @param string $tanggal_mulai Tanggal mulai periode laporan (format 'Y-m-d').
 * @return float Saldo akhir sebelum tanggal mulai.
 */
function hitung_saldo_sebelum_tanggal($conn, $id_kas, $tanggal_mulai) {
    // 1. Ambil Saldo Awal dari tabel kas
    $kas_q = $conn->prepare("SELECT saldo_awal FROM kas WHERE id = ?");
    $kas_q->bind_param("i", $id_kas);
    $kas_q->execute();
    $saldo_awal_kas = $kas_q->get_result()->fetch_assoc()['saldo_awal'] ?? 0;

    // 2. Hitung total debit sampai sebelum tanggal mulai
    $q_debit = "SELECT SUM(jumlah) as total FROM transaksi WHERE id_kas = ? AND tanggal < ? AND jenis = 'debit'";
    $stmt_d = $conn->prepare($q_debit);
    $stmt_d->bind_param("is", $id_kas, $tanggal_mulai);
    $stmt_d->execute();
    $total_debit = $stmt_d->get_result()->fetch_assoc()['total'] ?? 0;

    // 3. Hitung total kredit sampai sebelum tanggal mulai
    $q_kredit = "SELECT SUM(jumlah) as total FROM transaksi WHERE id_kas = ? AND tanggal < ? AND jenis = 'kredit'";
    $stmt_k = $conn->prepare($q_kredit);
    $stmt_k->bind_param("is", $id_kas, $tanggal_mulai);
    $stmt_k->execute();
    $total_kredit = $stmt_k->get_result()->fetch_assoc()['total'] ?? 0;

    // 4. Kembalikan saldo akhir
    return $saldo_awal_kas + $total_debit - $total_kredit;
}
?>