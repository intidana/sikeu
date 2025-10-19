<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['start_date']) || !isset($_GET['end_date']) || !isset($_GET['id_kas'])) {
    die("Akses ditolak atau parameter tidak lengkap.");
}

$start_date = $_GET['start_date'];
$end_date = $_GET['end_date'];
$id_kas = $_GET['id_kas'];

$kas_q = $conn->prepare("SELECT nama_kas FROM kas WHERE id = ?");
$kas_q->bind_param("i", $id_kas);
$kas_q->execute();
$kas_data = $kas_q->get_result()->fetch_assoc();
$nama_kas = $kas_data['nama_kas'] ?? 'Tidak Diketahui';

// Gunakan fungsi helper baru untuk hitung saldo awal
$saldo_awal = hitung_saldo_sebelum_tanggal($conn, $id_kas, $start_date);

// Ubah kueri untuk menggunakan rentang tanggal (BETWEEN)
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
if (!empty($laporan_data)) {
    usort($laporan_data, function($a, $b) { return strtotime($a['tanggal']) - strtotime($b['tanggal']); });
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Periode <?php echo $start_date . ' - ' . $end_date; ?></title>
    <link rel="stylesheet" href="assets/css/style_cetak.css">
</head>
<body>
    <div class="surat-formal-container">
        <div class="kop-surat">
            <?php if (!empty($PENGATURAN['logo_path']) && file_exists($PENGATURAN['logo_path'])): ?>
                <img src="<?php echo $PENGATURAN['logo_path']; ?>" alt="Logo">
            <?php endif; ?>
            <div class="teks-kop">
                <div class="baris-1">PEMERINTAH KOTA <?php echo strtoupper($PENGATURAN['kota'] ?? ''); ?></div>
                <div class="baris-2">KELURAHAN <?php echo strtoupper($PENGATURAN['kelurahan'] ?? ''); ?> KECAMATAN <?php echo strtoupper($PENGATURAN['kecamatan'] ?? ''); ?></div>
                <div class="baris-3"><?php echo strtoupper($PENGATURAN['nama_rt'] ?? 'NAMA RT'); ?></div>
            </div>
        </div>
        
        <div class="judul-laporan">LAPORAN KEUANGAN</div>
        <p style="text-align:center; margin-top:-15px; margin-bottom:20px;">
            Kas: <?php echo htmlspecialchars($nama_kas); ?> | Periode: <?php echo format_tanggal_indonesia($start_date) . ' s/d ' . format_tanggal_indonesia($end_date); ?>
        </p>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Uraian</th>
                    <th>Debet (Rp)</th>
                    <th>Kredit (Rp)</th>
                    <th>Saldo (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $saldo_berjalan = $saldo_awal;
                echo "<tr>";
                echo "<td>1</td>";
                echo "<td>" . format_tanggal_indonesia($start_date) . "</td>";
                echo "<td><strong>Saldo awal periode</strong></td>";
                echo "<td style='text-align:right;'>" . ($saldo_awal != 0 ? format_rupiah($saldo_awal) : '-') . "</td>";
                echo "<td style='text-align:right;'>-</td>";
                echo "<td style='text-align:right;'><strong>" . format_rupiah($saldo_awal) . "</strong></td>";
                echo "</tr>";
                
                if (empty($laporan_data)) {
                    echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada transaksi pada periode ini.</td></tr>";
                } else {
                    $nomor = 2;
                    foreach ($laporan_data as $data) {
                        $saldo_berjalan = $saldo_berjalan + $data['debet'] - $data['kredit'];
                        echo "<tr>";
                        echo "<td>" . $nomor++ . "</td>";
                        echo "<td>" . format_tanggal_indonesia($data['tanggal']) . "</td>";
                        echo "<td>" . htmlspecialchars($data['uraian']) . "</td>";
                        echo "<td style='text-align:right;'>" . ($data['debet'] > 0 ? format_rupiah($data['debet']) : '-') . "</td>";
                        echo "<td style='text-align:right;'>" . ($data['kredit'] > 0 ? format_rupiah($data['kredit']) : '-') . "</td>";
                        echo "<td style='text-align:right;'>" . format_rupiah($saldo_berjalan) . "</td>";
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
            <tfoot>
                <tr class="total-akhir">
                    <td colspan="5">SALDO AKHIR</td>
                    <td style='text-align:right;'><?php echo format_rupiah($saldo_berjalan); ?></td>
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