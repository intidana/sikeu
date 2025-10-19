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

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Rinci Tahun <?php echo $selected_year; ?></title>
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
        
        <div class="judul-laporan">LAPORAN RINCI TRANSAKSI KEUANGAN TAHUN <?php echo $selected_year; ?></div>
        
        <?php
        $query_kas = "SELECT id, nama_kas FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
        $result_kas = $conn->query($query_kas);

        while($kas = $result_kas->fetch_assoc()):
            $id_kas = $kas['id'];
            $saldo_awal = hitung_saldo_sebelum_tanggal($conn, $id_kas, $start_date);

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
        ?>
        <h4 style="margin-top: 25px; margin-bottom: 10px; text-decoration: underline;">Kas: <?php echo htmlspecialchars($kas['nama_kas']); ?></h4>
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Tanggal</th><th>Uraian</th><th>Debet (Rp)</th><th>Kredit (Rp)</th><th>Saldo (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $saldo_berjalan = $saldo_awal;
                echo "<tr><td>1</td><td>" . format_tanggal_indonesia($start_date) . "</td><td><strong>Saldo awal tahun</strong></td><td style='text-align:right;'>" . format_rupiah($saldo_awal) . "</td><td>-</td><td style='text-align:right;'><strong>" . format_rupiah($saldo_awal) . "</strong></td></tr>";
                
                if (empty($laporan_data)) {
                    echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada transaksi pada tahun ini.</td></tr>";
                } else {
                    $nomor = 2;
                    foreach ($laporan_data as $data) {
                        $saldo_berjalan += $data['debet'] - $data['kredit'];
                        echo "<tr><td>" . $nomor++ . "</td><td>" . format_tanggal_indonesia($data['tanggal']) . "</td><td>" . htmlspecialchars($data['uraian']) . "</td><td style='text-align:right;'>" . ($data['debet'] > 0 ? format_rupiah($data['debet']) : '-') . "</td><td style='text-align:right;'>" . ($data['kredit'] > 0 ? format_rupiah($data['kredit']) : '-') . "</td><td style='text-align:right;'>" . format_rupiah($saldo_berjalan) . "</td></tr>";
                    }
                }
                ?>
            </tbody>
            <tfoot>
                <tr class="total-akhir">
                    <td colspan="5">SALDO AKHIR TAHUN</td>
                    <td style='text-align:right;'><?php echo format_rupiah($saldo_berjalan); ?></td>
                </tr>
            </tfoot>
        </table>
        <?php endwhile; ?>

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