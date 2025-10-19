<?php
session_start();
require 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['tahun'])) {
    die("Akses ditolak atau parameter tidak lengkap.");
}

$selected_year = intval($_GET['tahun']);
$nama_file = "laporan_tahunan_rinci_" . $selected_year . ".xls";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$nama_file\"");
header("Pragma: no-cache");
header("Expires: 0");

echo "<h3>Laporan Keuangan Tahunan Rinci " . $selected_year . "</h3>";

$query_kas = "SELECT * FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
$result_kas = $conn->query($query_kas);

if ($result_kas->num_rows > 0) {
    while($kas = $result_kas->fetch_assoc()) {
        // Logika pengambilan data sama persis
        $stmt_debit_lalu = $conn->prepare("SELECT SUM(jumlah) as total FROM transaksi WHERE id_kas = ? AND YEAR(tanggal) < ? AND jenis = 'debit'");
        $stmt_debit_lalu->bind_param("is", $kas['id'], $selected_year);
        $stmt_debit_lalu->execute();
        $debit_lalu = $stmt_debit_lalu->get_result()->fetch_assoc()['total'] ?? 0;
        
        $stmt_kredit_lalu = $conn->prepare("SELECT SUM(jumlah) as total FROM transaksi WHERE id_kas = ? AND YEAR(tanggal) < ? AND jenis = 'kredit'");
        $stmt_kredit_lalu->bind_param("is", $kas['id'], $selected_year);
        $stmt_kredit_lalu->execute();
        $kredit_lalu = $stmt_kredit_lalu->get_result()->fetch_assoc()['total'] ?? 0;
        $saldo_awal_tahun = $kas['saldo_awal'] + $debit_lalu - $kredit_lalu;

        $stmt_pemasukan = $conn->prepare("SELECT k.nama_kategori, SUM(t.jumlah) as total FROM transaksi t JOIN kategori k ON t.id_kategori = k.id WHERE t.id_kas = ? AND YEAR(t.tanggal) = ? AND t.jenis = 'debit' GROUP BY t.id_kategori ORDER BY total DESC");
        $stmt_pemasukan->bind_param("is", $kas['id'], $selected_year);
        $stmt_pemasukan->execute();
        $pemasukan_per_kategori = $stmt_pemasukan->get_result();
        $total_debit_tahun_ini = 0;

        $stmt_pengeluaran = $conn->prepare("SELECT k.nama_kategori, SUM(t.jumlah) as total FROM transaksi t JOIN kategori k ON t.id_kategori = k.id WHERE t.id_kas = ? AND YEAR(t.tanggal) = ? AND t.jenis = 'kredit' GROUP BY t.id_kategori ORDER BY total DESC");
        $stmt_pengeluaran->bind_param("is", $kas['id'], $selected_year);
        $stmt_pengeluaran->execute();
        $pengeluaran_per_kategori = $stmt_pengeluaran->get_result();
        $total_kredit_tahun_ini = 0;

        // Tampilkan tabel untuk setiap kas
        echo "<h4>Kas: " . htmlspecialchars($kas['nama_kas']) . "</h4>";
        echo "<table border='1'>";
        echo "<thead><tr><th>Uraian</th><th>Jumlah</th></tr></thead>";
        echo "<tbody>";
        echo "<tr><td>Saldo Awal Tahun</td><td>" . $saldo_awal_tahun . "</td></tr>";
        
        echo "<tr><td colspan='2' style='background-color:#f2f2f2; font-weight:bold;'>Rincian Pemasukan</td></tr>";
        while($row = $pemasukan_per_kategori->fetch_assoc()){
            $total_debit_tahun_ini += $row['total'];
            echo "<tr><td>" . htmlspecialchars($row['nama_kategori']) . "</td><td>" . $row['total'] . "</td></tr>";
        }
        echo "<tr style='font-weight:bold;'><td>Total Pemasukan</td><td>" . $total_debit_tahun_ini . "</td></tr>";

        echo "<tr><td colspan='2' style='background-color:#f2f2f2; font-weight:bold;'>Rincian Pengeluaran</td></tr>";
        while($row = $pengeluaran_per_kategori->fetch_assoc()){
            $total_kredit_tahun_ini += $row['total'];
            echo "<tr><td>" . htmlspecialchars($row['nama_kategori']) . "</td><td>" . $row['total'] . "</td></tr>";
        }
        echo "<tr style='font-weight:bold;'><td>Total Pengeluaran</td><td>" . $total_kredit_tahun_ini . "</td></tr>";
        
        echo "<tr style='font-weight:bold; background-color:#f2f2f2;'><td>Saldo Akhir Tahun</td><td>" . ($saldo_awal_tahun + $total_debit_tahun_ini - $total_kredit_tahun_ini) . "</td></tr>";
        echo "</tbody>";
        echo "</table><br>";
    }
}
?>