<?php
// Ambil tahun dari URL, jika tidak ada, gunakan tahun saat ini
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');

// --- PERBAIKAN LOGIKA BATAS BULAN ---
$tahun_sekarang = date('Y');
$bulan_sekarang = date('n'); // Ambil bulan saat ini (1-12)

$batas_bulan = 12; // Default untuk tahun-tahun sebelumnya
if ($selected_year == $tahun_sekarang) {
    $batas_bulan = $bulan_sekarang; // Jika tahun ini, batasnya adalah bulan ini
} elseif ($selected_year > $tahun_sekarang) {
    $batas_bulan = 0; // Jika tahun depan, tidak ada tunggakan
}
// --- AKHIR PERBAIKAN ---
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Laporan Tunggakan Iuran Warga</h2>
        <p>Kelola tunggakan iuran warga.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
        <a href="cetak_tunggakan_global.php?tahun=<?php echo $selected_year; ?>" target="_blank" class="btn"><i class="fas fa-print"></i> Cetak Laporan Global</a>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="tunggakan">
        <label for="tahun">Tampilkan Tunggakan Tahun:</label>
        <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        <button type="submit" class="btn btn-sm">Lihat</button>
    </form>
</div>

<table class="table-ringkas"> <thead>
        <tr>
            <th>Nama Warga</th>
            <th>Jumlah Tunggakan</th>
            <th>Bulan Menunggak</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $warga_query = "SELECT id, nama_warga FROM warga WHERE status = 'aktif' AND wajib_iuran = 'ya' ORDER BY nama_warga ASC";
        $warga_result = mysqli_query($conn, $warga_query);
        
        $iuran_query = "SELECT id_warga, bulan FROM iuran WHERE tahun = '$selected_year'";
        $iuran_result = mysqli_query($conn, $iuran_query);
        $iuran_lunas = [];
        while($row = mysqli_fetch_assoc($iuran_result)) {
            $iuran_lunas[$row['id_warga']][] = $row['bulan'];
        }

        $ada_tunggakan = false;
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
                echo "<tr>";
                echo "<td>" . htmlspecialchars($warga['nama_warga']) . "</td>";
                echo "<td>" . count($bulan_tunggakan) . " bulan</td>";
                echo "<td>" . implode(', ', $bulan_tunggakan) . "</td>";
                echo "<td style='text-align:center;'>
                        <a href='cetak_tunggakan.php?id_warga=" . $warga['id'] . "&tahun=" . $selected_year . "' target='_blank' class='btn btn-sm'><i class='fas fa-print'></i> Cetak Tagihan</a>
                      </td>";
                echo "</tr>";
            }
        }

        if (!$ada_tunggakan) {
            echo "<tr><td colspan='4' style='text-align:center;'>Tidak ada warga yang menunggak iuran hingga saat ini pada tahun " . $selected_year . ".</td></tr>";
        }
        ?>
    </tbody>
</table>