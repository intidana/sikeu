<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    die("Akses ditolak.");
}

$id_pertemuan = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT p.*, w.nama_warga 
    FROM pertemuan p 
    LEFT JOIN warga w ON p.id_warga_tuan_rumah = w.id 
    WHERE p.id = ?
");
$stmt->bind_param("i", $id_pertemuan);
$stmt->execute();
$pertemuan = $stmt->get_result()->fetch_assoc();

if (!$pertemuan) {
    die("Data pertemuan tidak ditemukan.");
}

$lokasi = !empty($pertemuan['nama_warga']) ? 'Rumah Bapak ' . htmlspecialchars($pertemuan['nama_warga']) : htmlspecialchars($pertemuan['lokasi_tambahan']);
if (empty($lokasi)) {
    $lokasi = 'Belum ditentukan';
}
$waktu = !empty($pertemuan['waktu_pertemuan']) ? date('H:i', strtotime($pertemuan['waktu_pertemuan'])) . ' WIB' : 'Tidak ditentukan';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pertemuan <?php echo format_tanggal_indonesia($pertemuan['tanggal_pertemuan']); ?></title>
    <link rel="stylesheet" href="assets/css/style_cetak_pertemuan.css">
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
        
        <div class="judul-laporan">NOTULENSI PERTEMUAN WARGA</div>
        
        <div class="detail-pertemuan">
            <table class="detail-pertemuan-table">
                <tr>
                    <td class="label">Hari, Tanggal</td>
                    <td class="separator">:</td>
                    <td><?php echo format_tanggal_indonesia($pertemuan['tanggal_pertemuan']); ?></td>
                </tr>
                <tr>
                    <td class="label">Waktu</td>
                    <td class="separator">:</td>
                    <td><?php echo $waktu; ?></td>
                </tr>
                <tr>
                    <td class="label">Tempat</td>
                    <td class="separator">:</td>
                    <td><?php echo $lokasi; ?></td>
                </tr>
            </table>
        </div>

        <div class="section-title">A. AGENDA PERTEMUAN</div>
        <div class="section-content">
            <?php echo !empty($pertemuan['agenda']) ? nl2br(htmlspecialchars($pertemuan['agenda'])) : '<em>Tidak ada agenda yang dicatat.</em>'; ?>
        </div>

        <div class="section-title">B. HASIL PERTEMUAN (NOTULENSI)</div>
        <div class="section-content">
             <?php echo !empty($pertemuan['notulensi']) ? nl2br(htmlspecialchars($pertemuan['notulensi'])) : '<em>Tidak ada notulensi yang dicatat.</em>'; ?>
        </div>

        <div class="tanda-tangan-container">
            <div class="tanda-tangan">
                <p>Mengetahui,</p>
                <p class="jabatan">Ketua RT</p>
                <p>( <?php echo htmlspecialchars($PENGATURAN['nama_ketua_rt'] ?? '..................'); ?> )</p>
            </div>
            <div class="tanda-tangan">
                <p><?php echo htmlspecialchars($PENGATURAN['kota_saja'] ?? ''); ?>, <?php echo format_tanggal_indonesia($pertemuan['tanggal_pertemuan']); ?></p>
                <p class="jabatan">Sekretaris</p>
                <p>( <?php echo htmlspecialchars($PENGATURAN['nama_sekretaris'] ?? '..................'); ?> )</p>
            </div>
        </div>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>