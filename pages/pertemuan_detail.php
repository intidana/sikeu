<?php
// Pastikan ada ID pertemuan yang dikirim
if (!isset($_GET['id'])) {
    header('Location: index.php?page=pertemuan&status=gagal&pesan=ID_tidak_ditemukan');
    exit();
}
$id_pertemuan = intval($_GET['id']);

// Ambil data pertemuan yang akan ditampilkan, termasuk tanggal pertemuan sebelumnya
$stmt = $conn->prepare("
    SELECT 
        p.*, 
        w.nama_warga,
        (SELECT MAX(prev_p.tanggal_pertemuan) 
         FROM pertemuan prev_p 
         WHERE prev_p.tanggal_pertemuan < p.tanggal_pertemuan) AS tanggal_sebelumnya
    FROM pertemuan p 
    LEFT JOIN warga w ON p.id_warga_tuan_rumah = w.id 
    WHERE p.id = ?
");
$stmt->bind_param("i", $id_pertemuan);
$stmt->execute();
$pertemuan = $stmt->get_result()->fetch_assoc();

if (!$pertemuan) {
    header('Location: index.php?page=pertemuan&status=gagal&pesan=Data_tidak_ditemukan');
    exit();
}

// Menentukan detail lokasi, waktu, dan periode laporan keuangan
$lokasi = !empty($pertemuan['nama_warga']) ? 'Rumah Bapak ' . htmlspecialchars($pertemuan['nama_warga']) : htmlspecialchars($pertemuan['lokasi_tambahan']);
if (empty($lokasi)) $lokasi = '<em>Belum ditentukan</em>';
$waktu = !empty($pertemuan['waktu_pertemuan']) ? date('H:i', strtotime($pertemuan['waktu_pertemuan'])) . ' WIB' : '<em>Tidak ditentukan</em>';

$end_date = $pertemuan['tanggal_pertemuan'];
$previous_date = $pertemuan['tanggal_sebelumnya'];
$start_date = $previous_date ? date('Y-m-d', strtotime($previous_date . ' +1 day')) : date('Y-m-01', strtotime($end_date));
$laporan_url = "index.php?page=laporan&id_kas=1&start_date={$start_date}&end_date={$end_date}";
?>

<div class="page-header">
    <div class="page-header-title">
        <h2>Detail Pertemuan</h2>
        <p>Notulensi pertemuan pada tanggal <?php echo format_tanggal_indonesia($pertemuan['tanggal_pertemuan']); ?></p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=pertemuan" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Riwayat</a>
        <a href="<?php echo $laporan_url; ?>" target="_blank" class="btn"><i class="fas fa-file-invoice-dollar"></i> Laporan Keuangan</a>
        <a href="cetak_pertemuan.php?id=<?php echo $pertemuan['id']; ?>" target="_blank" class="btn"><i class="fas fa-print"></i> Cetak Notulensi</a>
        <a href="index.php?page=pertemuan_edit&id=<?php echo $pertemuan['id']; ?>" class="btn btn-add"><i class="fas fa-edit"></i> Ubah</a>
        <a href="actions/aksi_pertemuan.php?action=hapus&id=<?php echo $pertemuan['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data pertemuan ini?')"><i class="fas fa-trash-alt"></i> Hapus</a>
    </div>
</div>

<div class="detail-container" style="background-color: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <h3>Detail Informasi Pertemuan</h3>
    <table class="table-detail" style="width:100%; border: none;">
        <tr style="border: none;"><td style="width: 150px; font-weight: bold; border: none;">Tanggal</td><td style="border: none;">: <?php echo format_tanggal_indonesia($pertemuan['tanggal_pertemuan']); ?></td></tr>
        <tr style="border: none;"><td style="font-weight: bold; border: none;">Waktu</td><td style="border: none;">: <?php echo $waktu; ?></td></tr>
        <tr style="border: none;"><td style="font-weight: bold; border: none;">Tempat</td><td style="border: none;">: <?php echo $lokasi; ?></td></tr>
    </table>

    <hr style="margin: 2rem 0;">

    <h3>Agenda Pertemuan</h3>
    <div class="notulensi-content" style="white-space: pre-wrap; line-height: 1.6;">
        <?php echo !empty($pertemuan['agenda']) ? htmlspecialchars($pertemuan['agenda']) : '<em>Tidak ada agenda yang dicatat.</em>'; ?>
    </div>

    <hr style="margin: 2rem 0;">

    <h3>Notulensi / Hasil Pertemuan</h3>
    <div class="notulensi-content" style="white-space: pre-wrap; line-height: 1.6;">
        <?php echo !empty($pertemuan['notulensi']) ? htmlspecialchars($pertemuan['notulensi']) : '<em>Tidak ada notulensi yang dicatat.</em>'; ?>
    </div>
</div>