<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    die("Akses ditolak.");
}
$id_program = intval($_GET['id']);

$program_q = $conn->prepare("SELECT p.*, k.nama_kategori FROM program_iuran p JOIN kategori k ON p.id_kategori = k.id WHERE p.id = ?");
$program_q->bind_param("i", $id_program);
$program_q->execute();
$program = $program_q->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Iuran <?php echo htmlspecialchars($program['nama_program']); ?></title>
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
        
        <div class="judul-laporan">LAPORAN PARTISIPASI: <?php echo strtoupper(htmlspecialchars($program['nama_program'])); ?></div>
        <p style="text-align:center; margin-top:-15px; margin-bottom:20px;">
            Tanggal Cetak: <?php echo format_tanggal_indonesia(date('Y-m-d')); ?>
        </p>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama Warga Peserta</th>
                    <th>Alamat</th>
                    <th style="width: 20%;">Status</th>
                    <th style="width: 20%;">Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // --- PERBAIKAN QUERY DI SINI ---
                // Mengambil data warga yang terdaftar sebagai peserta saja
                $warga_peserta_q = $conn->prepare("
                    SELECT w.id, w.nama_warga, w.alamat 
                    FROM warga w
                    JOIN program_iuran_peserta pip ON w.id = pip.id_warga
                    WHERE pip.id_program = ? AND w.status = 'aktif'
                    ORDER BY w.nama_warga ASC
                ");
                $warga_peserta_q->bind_param("i", $id_program);
                $warga_peserta_q->execute();
                $warga_res = $warga_peserta_q->get_result();

                $pembayaran_q = $conn->prepare("SELECT id_warga FROM pembayaran_iuran_khusus WHERE id_program = ?");
                $pembayaran_q->bind_param("i", $id_program);
                $pembayaran_q->execute();
                $pembayaran_res = $pembayaran_q->get_result();
                $sudah_bayar = [];
                while($row = $pembayaran_res->fetch_assoc()) { $sudah_bayar[] = $row['id_warga']; }

                $nomor = 1;
                if ($warga_res->num_rows > 0) {
                    while($warga = mysqli_fetch_assoc($warga_res)) {
                        echo "<tr>";
                        echo "<td>" . $nomor++ . "</td>";
                        echo "<td>" . htmlspecialchars($warga['nama_warga']) . "</td>";
                        echo "<td>" . htmlspecialchars($warga['alamat']) . "</td>";
                        echo "<td style='text-align:center;'>" . (in_array($warga['id'], $sudah_bayar) ? 'LUNAS' : 'BELUM BAYAR') . "</td>";
                        echo "<td></td>"; // Kolom tanda tangan kosong
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada warga yang diatur sebagai peserta.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="tanda-tangan-container">
            </div>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>