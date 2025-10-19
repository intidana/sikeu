<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['tahun'])) {
    die("Akses ditolak atau parameter tidak lengkap.");
}

$selected_year = intval($_GET['tahun']);
$start_date = $selected_year . '-01-01';
$end_date = $selected_year . '-12-31';

$nama_file = "laporan_rinci_tahunan_" . $selected_year . ".xls";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$nama_file\"");
header("Pragma: no-cache");
header("Expires: 0");

echo "<h3>Laporan Rinci Transaksi Keuangan Tahun " . $selected_year . "</h3>";

$query_kas = "SELECT id, nama_kas FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
$result_kas = $conn->query($query_kas);

while($kas = $result_kas->fetch_assoc()):
    $id_kas = $kas['id'];
    $saldo_awal = hitung_saldo_sebelum_tanggal($conn, $id_kas, $start_date);

    // --- LOGIKA BARU UNTUK MENGGABUNGKAN IURAN ---
    $laporan_data = [];
    // 1. Ambil Iuran Rutin Bulanan (Digabungkan per bulan)
    $q_iuran_rutin = "SELECT DATE_FORMAT(t.tanggal, '%Y-%m') as periode, SUM(t.jumlah) as total FROM transaksi t JOIN iuran i ON t.id = i.id_transaksi WHERE t.id_kas = ? AND t.tanggal BETWEEN ? AND ? GROUP BY periode ORDER BY periode ASC";
    $stmt_rutin = $conn->prepare($q_iuran_rutin);
    $stmt_rutin->bind_param("iss", $id_kas, $start_date, $end_date);
    $stmt_rutin->execute();
    $result_rutin = $stmt_rutin->get_result();
    while($row = $result_rutin->fetch_assoc()){
        $nama_bulan = get_nama_bulan_indonesia(substr($row['periode'], 5, 2));
        $laporan_data[] = [ 'tanggal' => $row['periode'].'-01', 'uraian' => 'Penerimaan Iuran Warga - ' . $nama_bulan, 'debet' => $row['total'], 'kredit' => 0 ];
    }
    // 2. Ambil Iuran Khusus (Digabungkan per program)
    $q_iuran_khusus = "SELECT t.tanggal, p.nama_program, SUM(t.jumlah) as total FROM transaksi t JOIN pembayaran_iuran_khusus pik ON t.id = pik.id_transaksi JOIN program_iuran p ON pik.id_program = p.id WHERE t.id_kas = ? AND t.tanggal BETWEEN ? AND ? GROUP BY t.tanggal, p.id";
    $stmt_khusus = $conn->prepare($q_iuran_khusus);
    $stmt_khusus->bind_param("iss", $id_kas, $start_date, $end_date);
    $stmt_khusus->execute();
    $result_khusus = $stmt_khusus->get_result();
    while($row = $result_khusus->fetch_assoc()){
        $laporan_data[] = [ 'tanggal' => $row['tanggal'], 'uraian' => $row['nama_program'], 'debet' => $row['total'], 'kredit' => 0 ];
    }
    // 3. Ambil Transaksi Umum (Tidak terkait iuran)
    $q_transaksi_umum = "SELECT t.tanggal, t.keterangan, t.jenis, t.jumlah FROM transaksi t LEFT JOIN iuran i ON t.id = i.id_transaksi LEFT JOIN pembayaran_iuran_khusus pik ON t.id = pik.id_transaksi WHERE t.id_kas = ? AND i.id IS NULL AND pik.id IS NULL AND t.tanggal BETWEEN ? AND ?";
    $stmt_umum = $conn->prepare($q_transaksi_umum);
    $stmt_umum->bind_param("iss", $id_kas, $start_date, $end_date);
    $stmt_umum->execute();
    $result_umum = $stmt_umum->get_result();
    while($row = $result_umum->fetch_assoc()){
        $laporan_data[] = [ 'tanggal' => $row['tanggal'], 'uraian' => $row['keterangan'], 'debet' => ($row['jenis'] == 'debit') ? $row['jumlah'] : 0, 'kredit' => ($row['jenis'] == 'kredit') ? $row['jumlah'] : 0 ];
    }
    // Urutkan semua data berdasarkan tanggal
    usort($laporan_data, function($a, $b) { return strtotime($a['tanggal']) - strtotime($b['tanggal']); });
    
    echo "<h4>Kas: " . htmlspecialchars($kas['nama_kas']) . "</h4>";
    echo "<table border='1'>";
    echo "<thead><tr style='background-color:#4a69bd; color:#ffffff;'><th>No</th><th>Tanggal</th><th>Uraian</th><th>Debet</th><th>Kredit</th><th>Saldo</th></tr></thead>";
    echo "<tbody>";
    
    $saldo_berjalan = $saldo_awal;
    echo "<tr><td>1</td><td>" . date('d/m/Y', strtotime($start_date)) . "</td><td>Saldo awal tahun</td><td>" . $saldo_awal . "</td><td>0</td><td>" . $saldo_berjalan . "</td></tr>";
    
    $nomor = 2;
    foreach ($laporan_data as $data) {
        $saldo_berjalan += $data['debet'] - $data['kredit'];
        echo "<tr>";
        echo "<td>" . $nomor++ . "</td>";
        echo "<td>" . date('d/m/Y', strtotime($data['tanggal'])) . "</td>";
        echo "<td>" . htmlspecialchars($data['uraian']) . "</td>";
        echo "<td>" . $data['debet'] . "</td>";
        echo "<td>" . $data['kredit'] . "</td>";
        echo "<td>" . $saldo_berjalan . "</td>";
        echo "</tr>";
    }
    
    echo "</tbody>";
    echo "<tfoot><tr style='font-weight:bold; background-color:#f2f2f2;'><td colspan='5'>SALDO AKHIR TAHUN</td><td>" . $saldo_berjalan . "</td></tr></tfoot>";
    echo "</table><br/>";
endwhile;

?>