<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['bulan']) || !isset($_GET['tahun'])) {
    die("Akses ditolak atau parameter tidak lengkap.");
}

$selected_year = intval($_GET['tahun']);
$selected_month = str_pad($_GET['bulan'], 2, '0', STR_PAD_LEFT);
$nama_bulan_laporan = get_nama_bulan_indonesia($selected_month);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penerimaan Iuran <?php echo $nama_bulan_laporan . ' ' . $selected_year; ?></title>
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
        
        <div class="judul-laporan">LAPORAN PENERIMAAN IURAN RUTIN WARGA</div>
        <p style="text-align:center; margin-top:-15px; margin-bottom:20px;">
            Periode Penerimaan: <?php echo htmlspecialchars($nama_bulan_laporan) . " " . $selected_year; ?>
        </p>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nama Warga</th>
                    <th>Iuran Untuk</th>
                    <th style="width: 25%; text-align:right;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->prepare("
                    SELECT i.tanggal_bayar, i.jumlah_bayar, w.nama_warga, i.bulan AS bulan_iuran, i.tahun AS tahun_iuran
                    FROM iuran i
                    JOIN warga w ON i.id_warga = w.id
                    WHERE MONTH(i.tanggal_bayar) = ? AND YEAR(i.tanggal_bayar) = ?
                    ORDER BY i.tanggal_bayar ASC, w.nama_warga ASC
                ");
                $stmt->bind_param("ss", $selected_month, $selected_year);
                $stmt->execute();
                $result = $stmt->get_result();
                
                $nomor = 1;
                $total_pemasukan = 0;
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $iuran_untuk = get_nama_bulan_indonesia($row['bulan_iuran']) . ' ' . $row['tahun_iuran'];
                        echo "<tr>";
                        echo "<td>" . $nomor++ . "</td>";
                        echo "<td>" . format_tanggal_indonesia($row['tanggal_bayar']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_warga']) . "</td>";
                        echo "<td>" . $iuran_untuk . "</td>";
                        echo "<td style='text-align:right;'>" . format_rupiah($row['jumlah_bayar']) . "</td>";
                        echo "</tr>";
                        $total_pemasukan += $row['jumlah_bayar'];
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada iuran yang diterima pada periode ini.</td></tr>";
                }
                ?>
            </tbody>
            <tfoot>
                <tr class="total-akhir">
                    <td colspan="4">TOTAL IURAN DITERIMA</td>
                    <td style='text-align:right;'><?php echo format_rupiah($total_pemasukan); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="tanda-tangan-container">
            <div class="tanda-tangan">
                <p>Mengetahui,</p>
                <p class="jabatan">Ketua RT</p>
                <p>( <?php echo htmlspecialchars($PENGATURAN['nama_ketua_rt'] ?? '..................'); ?> )</p>
            </div>
            <div class="tanda-tangan">
                <p><?php echo htmlspecialchars($PENGATURAN['kota_saja'] ?? ''); ?>, <?php echo format_tanggal_indonesia(date('Y-m-d')); ?></p>
                <p class="jabatan">Bendahara RT</p>
                <p>( <?php echo htmlspecialchars($PENGATURAN['nama_bendahara'] ?? '..................'); ?> )</p>
            </div>
        </div>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>