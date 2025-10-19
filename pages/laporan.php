<?php
// Ambil data kas untuk filter
$query_kas = "SELECT id, nama_kas FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
$result_kas = $conn->query($query_kas);

// --- PERUBAHAN LOGIKA TANGGAL DEFAULT ---

// 1. Ambil tanggal pertemuan terakhir dari database
$q_pertemuan = "SELECT tanggal_pertemuan FROM pertemuan ORDER BY tanggal_pertemuan DESC LIMIT 1";
$result_pertemuan = $conn->query($q_pertemuan);
$last_meeting_date = $result_pertemuan->fetch_assoc()['tanggal_pertemuan'] ?? null;

// 2. Tentukan tanggal mulai dan selesai default
if ($last_meeting_date) {
    // Jika ada pertemuan, tanggal mulai = H+1 dari pertemuan terakhir
    $default_start_date = date('Y-m-d', strtotime($last_meeting_date . ' +1 day'));
} else {
    // Jika belum ada pertemuan, default ke awal bulan ini
    $default_start_date = date('Y-m-01');
}
// Tanggal selesai selalu hari ini
$default_end_date = date('Y-m-d');


// 3. Gunakan tanggal dari filter URL jika ada, jika tidak gunakan default
if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
    $start_date = $_GET['start_date'];
} else {
    $start_date = $default_start_date;
}

if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $end_date = $_GET['end_date'];
} else {
    $end_date = $default_end_date;
}
// --- AKHIR PERUBAHAN LOGIKA TANGGAL ---


$selected_kas = isset($_GET['id_kas']) ? intval($_GET['id_kas']) : ($result_kas->num_rows > 0 ? $result_kas->fetch_assoc()['id'] : 0);
mysqli_data_seek($result_kas, 0); // Kembalikan pointer
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Laporan Keuangan Periodik</h2>
        <p>Lihat, cetak, atau ekspor laporan arus kas berdasarkan rentang tanggal.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>          
        <a href="cetak_laporan.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>&id_kas=<?php echo $selected_kas; ?>" target="_blank" class="btn"><i class="fas fa-print"></i> Cetak</a>
        <a href="ekspor_laporan_bulanan.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>&id_kas=<?php echo $selected_kas; ?>" target="_blank" class="btn btn-add"><i class="fas fa-file-excel"></i> Ekspor</a>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="laporan">
        <div class="form-group">
            <label for="id_kas">Pilih Kas:</label>
            <select name="id_kas" id="id_kas" class="form-control-sm">
                <?php while($kas = $result_kas->fetch_assoc()): ?>
                    <option value="<?php echo $kas['id']; ?>" <?php echo ($selected_kas == $kas['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($kas['nama_kas']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="start_date">Dari Tanggal:</label>
            <input type="date" name="start_date" id="start_date" value="<?php echo htmlspecialchars($start_date); ?>" class="form-control-sm">
        </div>
        <div class="form-group">
             <label for="end_date">Sampai Tanggal:</label>
             <input type="date" name="end_date" id="end_date" value="<?php echo htmlspecialchars($end_date); ?>" class="form-control-sm">
        </div>
        <button type="submit" class="btn btn-sm">Tampilkan Laporan</button>
    </form>
</div>

<?php 
$id_kas = $selected_kas;

// Gunakan fungsi helper baru untuk hitung saldo awal
$saldo_awal = hitung_saldo_sebelum_tanggal($conn, $id_kas, $start_date);

// Ubah kueri untuk menggunakan rentang tanggal (BETWEEN)
$laporan_data = [];
$nama_bulan_laporan = get_nama_bulan_indonesia(date('m', strtotime($end_date)));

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
usort($laporan_data, function($a, $b) {
    return strtotime($a['tanggal']) - strtotime($b['tanggal']);
});

$saldo_berjalan = $saldo_awal;
?>
<div class="laporan-container">
    <p style="text-align:center; font-weight:bold; font-size: 1.1em;">
        Laporan Periode <?php echo format_tanggal_indonesia($start_date); ?> s/d <?php echo format_tanggal_indonesia($end_date); ?>
    </p>
    <table class="table-ringkas">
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
            echo "<tr>";
            echo "<td>1</td>";
            echo "<td>" . format_tanggal_indonesia($start_date) . "</td>";
            echo "<td><strong>Saldo awal periode</strong></td>";
            echo "<td style='text-align:right;'>" . ($saldo_awal >= 0 ? format_rupiah($saldo_awal) : '-') . "</td>";
            echo "<td style='text-align:right;'>" . ($saldo_awal < 0 ? format_rupiah(abs($saldo_awal)) : '-') . "</td>";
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
            <tr class="saldo-akhir-footer">
                <td colspan="5"><strong>SALDO AKHIR</strong></td>
                <td style='text-align:right;'><strong><?php echo format_rupiah($saldo_berjalan); ?></strong></td>
            </tr>
        </tfoot>
    </table>
</div>