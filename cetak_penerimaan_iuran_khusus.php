<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    die("Akses ditolak.");
}
$id_program = intval($_GET['id']);

$program_q = $conn->prepare("SELECT nama_program FROM program_iuran WHERE id = ?");
$program_q->bind_param("i", $id_program);
$program_q->execute();
$program = $program_q->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penerimaan: <?php echo htmlspecialchars($program['nama_program']); ?></title>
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
        
        <div class="judul-laporan">LAPORAN PENERIMAAN DANA</div>
        <p style="text-align:center; margin-top:-15px; margin-bottom:20px;">
            Program: <?php echo strtoupper(htmlspecialchars($program['nama_program'])); ?>
        </p>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nama Warga</th>
                    <th style="width: 25%; text-align:right;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt_lunas = $conn->prepare("
                    SELECT w.nama_warga, pik.jumlah_bayar, pik.tanggal_bayar
                    FROM pembayaran_iuran_khusus pik
                    JOIN warga w ON pik.id_warga = w.id
                    WHERE pik.id_program = ?
                    ORDER BY pik.tanggal_bayar ASC, w.nama_warga ASC
                ");
                $stmt_lunas->bind_param("i", $id_program);
                $stmt_lunas->execute();
                $result = $stmt_lunas->get_result();
                
                $nomor = 1;
                $total_pemasukan = 0;
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $nomor++ . "</td>";
                        echo "<td>" . format_tanggal_indonesia($row['tanggal_bayar']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_warga']) . "</td>";
                        echo "<td style='text-align:right;'>" . format_rupiah($row['jumlah_bayar']) . "</td>";
                        echo "</tr>";
                        $total_pemasukan += $row['jumlah_bayar'];
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center;'>Belum ada dana yang diterima.</td></tr>";
                }
                ?>
            </tbody>
            <tfoot>
                <tr class="total-akhir">
                    <td colspan="3">TOTAL DANA TERKUMPUL</td>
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