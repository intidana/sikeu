<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['tahun'])) {
    die("Akses ditolak atau parameter tidak lengkap.");
}

$selected_year = intval($_GET['tahun']);

// --- PERBAIKAN LOGIKA BATAS BULAN ---
$tahun_sekarang = date('Y');
$bulan_sekarang = date('n');

$batas_bulan = 12;
if ($selected_year == $tahun_sekarang) {
    $batas_bulan = $bulan_sekarang;
} elseif ($selected_year > $tahun_sekarang) {
    $batas_bulan = 0;
}
// --- AKHIR PERBAIKAN ---
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tunggakan Global Tahun <?php echo $selected_year; ?></title>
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
        
        <div class="judul-laporan">LAPORAN TUNGGAKAN IURAN WARGA TAHUN <?php echo $selected_year; ?></div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama Warga</th>
                    <th>Bulan Menunggak</th>
                    <th style="width: 20%;">Total Tunggakan (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $warga_query = "SELECT id, nama_warga, alamat, nominal_iuran FROM warga WHERE status = 'aktif' AND wajib_iuran = 'ya' ORDER BY nama_warga ASC";
                $warga_result = mysqli_query($conn, $warga_query);
                
                $iuran_query = "SELECT id_warga, bulan FROM iuran WHERE tahun = '$selected_year'";
                $iuran_result = mysqli_query($conn, $iuran_query);
                $iuran_lunas = [];
                while($row = mysqli_fetch_assoc($iuran_result)) {
                    $iuran_lunas[$row['id_warga']][] = $row['bulan'];
                }

                $nomor = 1;
                $ada_tunggakan = false;
                $grand_total_tunggakan = 0;

                while($warga = mysqli_fetch_assoc($warga_result)) {
                    $bulan_tunggakan = [];
                    // --- PERBAIKAN: Gunakan $batas_bulan di dalam loop ---
                    for ($i = 1; $i <= $batas_bulan; $i++) {
                        $bulan = str_pad($i, 2, '0', STR_PAD_LEFT);
                        if (!isset($iuran_lunas[$warga['id']]) || !in_array($bulan, $iuran_lunas[$warga['id']])) {
                            $bulan_tunggakan[] = get_nama_bulan_indonesia($i);
                        }
                    }

                    if (!empty($bulan_tunggakan)) {
                        $ada_tunggakan = true;
                        $total_tunggakan_warga = count($bulan_tunggakan) * $warga['nominal_iuran'];
                        $grand_total_tunggakan += $total_tunggakan_warga;

                        echo "<tr>";
                        echo "<td>" . $nomor++ . "</td>";
                        echo "<td>" . htmlspecialchars($warga['nama_warga']) . "</td>";
                        //echo "<td>" . htmlspecialchars($warga['alamat']) . "</td>";
                        echo "<td>" . implode(', ', $bulan_tunggakan) . "</td>";
                        echo "<td style='text-align:right;'>" . format_rupiah($total_tunggakan_warga) . "</td>";
                        echo "</tr>";
                    }
                }

                if (!$ada_tunggakan) {
                    echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada warga yang menunggak iuran hingga saat ini pada tahun " . $selected_year . ".</td></tr>";
                }
                ?>
            </tbody>
            <?php if ($ada_tunggakan): ?>
            <tfoot>
                <tr class="total-akhir">
                    <td colspan="3" style="text-align:right; font-weight:bold;">GRAND TOTAL TUNGGAKAN</td>
                    <td style="text-align:right; font-weight:bold;"><?php echo format_rupiah($grand_total_tunggakan); ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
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
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>