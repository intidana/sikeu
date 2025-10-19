<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id_transaksi'])) {
    die("Akses ditolak.");
}

$id_transaksi = intval($_GET['id_transaksi']);

$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id = ?");
$stmt->bind_param("i", $id_transaksi);
$stmt->execute();
$transaksi = $stmt->get_result()->fetch_assoc();

if (!$transaksi) { die("Data transaksi tidak ditemukan."); }

// Fungsi Terbilang
function terbilang($nilai) {
    $nilai = abs($nilai);
    $huruf = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
    $temp = "";
    if ($nilai < 12) { $temp = " ". $huruf[$nilai]; } 
    else if ($nilai < 20) { $temp = terbilang($nilai - 10). " belas"; } 
    else if ($nilai < 100) { $temp = terbilang($nilai/10)." puluh". terbilang($nilai % 10); } 
    else if ($nilai < 200) { $temp = " seratus" . terbilang($nilai - 100); } 
    else if ($nilai < 1000) { $temp = terbilang($nilai/100) . " ratus" . terbilang($nilai % 100); } 
    else if ($nilai < 2000) { $temp = " seribu" . terbilang($nilai - 1000); } 
    else if ($nilai < 1000000) { $temp = terbilang($nilai/1000) . " ribu" . terbilang($nilai % 1000); }     
    return $temp;
}
$terbilang_str = trim(terbilang($transaksi['jumlah'])) . " rupiah";


// =======================================================================
// --- LOGIKA KUITANSI BERDASARKAN JENIS TRANSAKSI (PERMINTAAN FINAL) ---
// =======================================================================

$judul_kuitansi = "KUITANSI";
$label_diterima = "Telah diterima dari"; // Label ini sekarang statis

if ($transaksi['jenis'] == 'debit') {
    // KASUS 1: BENDAHARA MENERIMA UANG (PEMASUKAN)
    // Tanda tangan oleh: Bendahara
    // Diterima dari: Pihak Kedua (Warga atau lainnya)
    
    $jabatan_penandatangan = "Bendahara";
    $nama_penandatangan = htmlspecialchars($PENGATURAN['nama_bendahara'] ?? '..................');
    
    // Logika cerdas untuk mencari nama pembayar
    $pihak_pembayar = ".........................................";
    $stmt_iuran = $conn->prepare("SELECT w.nama_warga FROM iuran i JOIN warga w ON i.id_warga = w.id WHERE i.id_transaksi = ?");
    $stmt_iuran->bind_param("i", $id_transaksi);
    $stmt_iuran->execute();
    $iuran_result = $stmt_iuran->get_result();

    if ($iuran_result->num_rows > 0) {
        $warga = $iuran_result->fetch_assoc();
        $pihak_pembayar = htmlspecialchars($warga['nama_warga']);
        $judul_kuitansi = "KUITANSI PEMBAYARAN IURAN";
    } else if (!empty($transaksi['pihak_kedua'])) {
        $pihak_pembayar = htmlspecialchars($transaksi['pihak_kedua']);
    }

} else { // jenis == 'kredit'
    // KASUS 2: BENDAHARA MEMBAYAR UANG (PENGELUARAN)
    // Tanda tangan oleh: Pihak Kedua (Penerima)
    // Diterima dari: Bendahara RT

    $pihak_pembayar = "Bendahara " . htmlspecialchars($PENGATURAN['nama_rt'] ?? 'RT');
    $penerima_uang = !empty($transaksi['pihak_kedua']) ? htmlspecialchars($transaksi['pihak_kedua']) : '..................';
    
    $jabatan_penandatangan = "Penerima";
    $nama_penandatangan = $penerima_uang;
}
// =======================================================================
// --- AKHIR LOGIKA BARU ---
// =======================================================================
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $judul_kuitansi; ?></title>
    <link rel="stylesheet" href="assets/css/style_cetak.css">
</head>
<body>
    <div class="kuitansi-container">
        <div class="kuitansi-header">
            <h3><?php echo $judul_kuitansi; ?></h3>
            <p><?php echo strtoupper(htmlspecialchars($PENGATURAN['nama_rt'] ?? 'NAMA RT')); ?></p>
        </div>
        <div class="kuitansi-body">
            <table>
                <tr>
                    <td style="width: 180px;"><?php echo $label_diterima; ?></td>
                    <td>: <?php echo $pihak_pembayar; ?></td>
                </tr>
                <tr>
                    <td>Uang sejumlah</td>
                    <td>: Rp <?php echo number_format($transaksi['jumlah'], 0, ',', '.'); ?>,-</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Terbilang</td>
                    <td style="font-style: italic; font-weight: bold;">: <?php echo ucwords($terbilang_str); ?></td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Untuk Pembayaran</td>
                    <td>: <?php echo htmlspecialchars($transaksi['keterangan']); ?></td>
                </tr>
            </table>
        </div>
        <div class="kuitansi-footer-wrapper">
            <div class="kuitansi-footer ttd-kanan">
                <div class="tanggal">
                    <?php echo htmlspecialchars($PENGATURAN['kota_saja'] ?? 'Salatiga'); ?>, <?php echo format_tanggal_indonesia($transaksi['tanggal']); ?>
                </div>
                <div class="jabatan"><?php echo $jabatan_penandatangan; ?></div>
                <div class="penerima">
                    ( <?php echo $nama_penandatangan; ?> )
                </div>
            </div>
        </div>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>