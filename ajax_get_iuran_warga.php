<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id_warga']) || !isset($_GET['tahun'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
    exit();
}

$id_warga = intval($_GET['id_warga']);
$selected_year = intval($_GET['tahun']);

try {
    // Ambil data iuran yang sudah lunas
    $iuran_q = $conn->prepare("SELECT id, id_transaksi, bulan, jumlah_bayar, tanggal_bayar FROM iuran WHERE id_warga = ? AND tahun = ?");
    $iuran_q->bind_param("is", $id_warga, $selected_year);
    $iuran_q->execute();
    $result_iuran = $iuran_q->get_result();
    $pembayaran = [];
    while($row = $result_iuran->fetch_assoc()) {
        $pembayaran[$row['bulan']] = $row;
    }
    
    // Ambil nominal iuran default warga
    $warga_q = $conn->prepare("SELECT nominal_iuran FROM warga WHERE id = ?");
    $warga_q->bind_param("i", $id_warga);
    $warga_q->execute();
    $warga = $warga_q->get_result()->fetch_assoc();
    $nominal_iuran_default = $warga['nominal_iuran'] ?? 0;

    // Siapkan data untuk 12 bulan
    $response_data = [];
    for ($i = 1; $i <= 12; $i++) {
        $bulan_num = str_pad($i, 2, '0', STR_PAD_LEFT);
        if (isset($pembayaran[$bulan_num])) {
            $response_data[$bulan_num] = [
                'status'        => 'lunas',
                'id_iuran'      => $pembayaran[$bulan_num]['id'],
                'id_transaksi'  => $pembayaran[$bulan_num]['id_transaksi'],
                'tanggal_bayar' => $pembayaran[$bulan_num]['tanggal_bayar'],
                'jumlah_bayar'  => $pembayaran[$bulan_num]['jumlah_bayar']
            ];
        } else {
            $response_data[$bulan_num] = [
                'status' => 'belum_lunas'
            ];
        }
    }

    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'sukses', 
        'iuran' => $response_data,
        'nominal_iuran' => $nominal_iuran_default
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit();