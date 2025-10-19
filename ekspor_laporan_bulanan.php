<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

// --- PERUBAHAN 1: Ganti pengecekan parameter dari bulan/tahun menjadi start_date/end_date ---
if (!isset($_SESSION['user_id']) || !isset($_GET['start_date']) || !isset($_GET['end_date']) || !isset($_GET['id_kas'])) {
    die("Akses ditolak atau parameter tidak lengkap.");
}

$start_date = $_GET['start_date'];
$end_date = $_GET['end_date'];
$id_kas = $_GET['id_kas'];

// --- PERUBAHAN 2: Ganti nama file agar sesuai dengan rentang tanggal ---
$nama_file = "laporan_kas_" . str_replace('-', '', $start_date) . "_" . str_replace('-', '', $end_date) . ".xls";

// Header HTTP untuk mengunduh file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$nama_file\"");
header("Pragma: no-cache");
header("Expires: 0");

// Ambil nama kas untuk judul
$kas_q = $conn->prepare("SELECT nama_kas FROM kas WHERE id = ?");
$kas_q->bind_param("i", $id_kas);
$kas_q->execute();
$nama_kas = $kas_q->get_result()->fetch_assoc()['nama_kas'] ?? 'Tidak Diketahui';


// =================================================================
// LOGIKA PENGAMBILAN DATA (Disesuaikan dengan Rentang Tanggal)
// =================================================================

// 1. HITUNG SALDO AWAL (menggunakan fungsi helper yang sudah ada)
$saldo_awal = hitung_saldo_sebelum_tanggal($conn, $id_kas, $start_date);

// --- PERUBAHAN 3: Ubah semua kueri untuk menggunakan BETWEEN ? AND ? ---

// 2. Mengambil dan Menggabungkan Data Transaksi
$laporan_data = [];
$q_iuran_rutin = "SELECT t.tanggal, SUM(t.jumlah) as total FROM transaksi t JOIN iuran i ON t.id = i.id_transaksi WHERE t.id_kas = ? AND t.tanggal BETWEEN ? AND ? GROUP BY t.tanggal";
$stmt_rutin = $conn->prepare($q_iuran_rutin);
$stmt_rutin->bind_param("iss", $id_kas, $start_date, $end_date);
$stmt_rutin->execute();
$result_rutin = $stmt_rutin->get_result();
while($row = $result_rutin->fetch_assoc()){
    $laporan_data[] = [ 'tanggal' => $row['tanggal'], 'uraian' => 'Penerimaan iuran warga', 'debet' => $row['total'], 'kredit' => 0 ];
}

$q_iuran_khusus = "SELECT t.tanggal, p.nama_program, SUM(t.jumlah) as total FROM transaksi t JOIN pembayaran_iuran_khusus pik ON t.id = pik.id_transaksi JOIN program_iuran p ON pik.id_program = p.id WHERE t.id_kas = ? AND t.tanggal BETWEEN ? AND ? GROUP BY t.tanggal, p.id";
$stmt_khusus = $conn->prepare($q_iuran_khusus);
$stmt_khusus->bind_param("iss", $id_kas, $start_date, $end_date);
$stmt_khusus->execute();
$result_khusus = $stmt_khusus->get_result();
while($row = $result_khusus->fetch_assoc()){
    $laporan_data[] = [ 'tanggal' => $row['tanggal'], 'uraian' => $row['nama_program'], 'debet' => $row['total'], 'kredit' => 0 ];
}

$q_transaksi_umum = "SELECT t.tanggal, t.keterangan, t.jenis, t.jumlah FROM transaksi t LEFT JOIN iuran i ON t.id = i.id_transaksi LEFT JOIN pembayaran_iuran_khusus pik ON t.id = pik.id_transaksi WHERE t.id_kas = ? AND i.id IS NULL AND pik.id IS NULL AND t.tanggal BETWEEN ? AND ?";
$stmt_umum = $conn->prepare($q_transaksi_umum);
$stmt_umum->bind_param("iss", $id_kas, $start_date, $end_date);
$stmt_umum->execute();
$result_umum = $stmt_umum->get_result();
while($row = $result_umum->fetch_assoc()){
    $laporan_data[] = [ 'tanggal' => $row['tanggal'], 'uraian' => $row['keterangan'], 'debet' => ($row['jenis'] == 'debit') ? $row['jumlah'] : 0, 'kredit' => ($row['jenis'] == 'kredit') ? $row['jumlah'] : 0 ];
}

// Urutkan data berdasarkan tanggal
usort($laporan_data, function($a, $b) {
    return strtotime($a['tanggal']) - strtotime($b['tanggal']);
});

// Membuat output tabel HTML untuk Excel
echo "<h3>Laporan Kas: " . htmlspecialchars($nama_kas) . "</h3>";
echo "<h4>Periode: " . htmlspecialchars(format_tanggal_indonesia($start_date)) . " s/d " . htmlspecialchars(format_tanggal_indonesia($end_date)) . "</h4>";
echo "<table border='1'>";
echo "<thead>
        <tr style='background-color:#4a69bd; color:#ffffff;'>
            <th>No</th>
            <th>Tanggal</th>
            <th>Uraian</th>
            <th>Debet (Rp)</th>
            <th>Kredit (Rp)</th>
            <th>Saldo (Rp)</th>
        </tr>
      </thead>";
echo "<tbody>";

// Baris Saldo Awal
$saldo_berjalan = $saldo_awal;
echo "<tr>";
echo "<td>1</td>";
echo "<td>" . htmlspecialchars(date('d/m/Y', strtotime($start_date))) . "</td>";
echo "<td><strong>Saldo awal periode</strong></td>";
echo "<td>" . ($saldo_awal >= 0 ? $saldo_awal : '0') . "</td>";
echo "<td>" . ($saldo_awal < 0 ? abs($saldo_awal) : '0') . "</td>";
echo "<td>" . $saldo_berjalan . "</td>";
echo "</tr>";

// Baris Transaksi
$nomor = 2;
foreach ($laporan_data as $data) {
    $saldo_berjalan = $saldo_berjalan + $data['debet'] - $data['kredit'];
    echo "<tr>";
    echo "<td>" . $nomor++ . "</td>";
    echo "<td>" . date('d/m/Y', strtotime($data['tanggal'])) . "</td>";
    echo "<td>" . htmlspecialchars($data['uraian']) . "</td>";
    echo "<td>" . ($data['debet'] > 0 ? $data['debet'] : '0') . "</td>";
    echo "<td>" . ($data['kredit'] > 0 ? $data['kredit'] : '0') . "</td>";
    echo "<td>" . $saldo_berjalan . "</td>";
    echo "</tr>";
}
echo "</tbody>";
echo "<tfoot>
        <tr style='font-weight:bold; background-color:#f2f2f2;'>
            <td colspan='5' style='text-align:right;'>SALDO AKHIR</td>
            <td>" . $saldo_berjalan . "</td>
        </tr>
      </tfoot>";
echo "</table>";
?>