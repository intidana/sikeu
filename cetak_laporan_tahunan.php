<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['tahun'])) {
    die("Akses ditolak atau parameter tidak lengkap.");
}

$selected_year = intval($_GET['tahun']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Tahunan <?php echo $selected_year; ?></title>
    <link rel="stylesheet" href="assets/css/style_cetak.css">
</head>
<body>
    <div class="surat-formal-container">
        <div class="kop-surat">
            <?php if (!empty($PENGATURAN['logo_path']) && file_exists($PENGATURAN['logo_path'])): ?>
                <img src="<?php echo htmlspecialchars($PENGATURAN['logo_path']); ?>" alt="Logo">
            <?php endif; ?>
            <div class="teks-kop">
                <div class="baris-1">PEMERINTAH KOTA <?php echo strtoupper(htmlspecialchars($PENGATURAN['kota'] ?? '')); ?></div>
                <div class="baris-2">KELURAHAN <?php echo strtoupper(htmlspecialchars($PENGATURAN['kelurahan'] ?? '')); ?> KECAMATAN <?php echo strtoupper(htmlspecialchars($PENGATURAN['kecamatan'] ?? '')); ?></div>
                <div class="baris-3"><?php echo strtoupper(htmlspecialchars($PENGATURAN['nama_rt'] ?? 'NAMA RT')); ?></div>
            </div>
        </div>
        
        <div class="judul-laporan">LAPORAN KEUANGAN TAHUNAN PERIODE TAHUN <?php echo $selected_year; ?></div>
        
        <?php
        $query_kas = "SELECT * FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
        $result_kas = $conn->query($query_kas);
        while($kas = $result_kas->fetch_assoc()):
            // Logika pengambilan data sama persis dengan halaman laporan tahunan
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
        ?>
        <h4 style="margin-top: 20px; text-decoration: underline;"><?php echo htmlspecialchars($kas['nama_kas']); ?></h4>
        <table>
            <thead>
                <tr>
                    <th>Uraian</th>
                    <th style="text-align:right;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Saldo Awal Tahun</td><td style="text-align:right;"><?php echo format_rupiah($saldo_awal_tahun); ?></td></tr>
                
                <tr><td colspan="2" style="background-color:#f2f2f2; font-weight:bold;">Pemasukan</td></tr>
                <?php while($row = $pemasukan_per_kategori->fetch_assoc()): $total_debit_tahun_ini += $row['total']; ?>
                <tr><td>&nbsp;&nbsp;&nbsp;<?php echo htmlspecialchars($row['nama_kategori']); ?></td><td style="text-align:right;"><?php echo format_rupiah($row['total']); ?></td></tr>
                <?php endwhile; ?>
                <tr style="font-weight:bold;"><td>Total Pemasukan</td><td style="text-align:right;"><?php echo format_rupiah($total_debit_tahun_ini); ?></td></tr>

                <tr><td colspan="2" style="background-color:#f2f2f2; font-weight:bold;">Pengeluaran</td></tr>
                <?php while($row = $pengeluaran_per_kategori->fetch_assoc()): $total_kredit_tahun_ini += $row['total']; ?>
                <tr><td>&nbsp;&nbsp;&nbsp;<?php echo htmlspecialchars($row['nama_kategori']); ?></td><td style="text-align:right;"><?php echo format_rupiah($row['total']); ?></td></tr>
                <?php endwhile; ?>
                <tr style="font-weight:bold;"><td>Total Pengeluaran</td><td style="text-align:right;"><?php echo format_rupiah($total_kredit_tahun_ini); ?></td></tr>
            </tbody>
            <tfoot>
                <tr class="total-akhir">
                    <td>Saldo Akhir Tahun</td>
                    <td style="text-align:right;"><?php echo format_rupiah($saldo_awal_tahun + $total_debit_tahun_ini - $total_kredit_tahun_ini); ?></td>
                </tr>
            </tfoot>
        </table>
        <?php endwhile; ?>

        <div class="tanda-tangan-container">
             </div>
    </div>
    <script> window.onload = function() { window.print(); } </script>
</body>
</html>