<?php
// ... (kode php di awal file tidak berubah)
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');
$selected_month = isset($_GET['bulan']) ? str_pad($_GET['bulan'], 2, '0', STR_PAD_LEFT) : date('m');
$month_names_full = [ "01"=>"Januari", "02"=>"Februari", "03"=>"Maret", "04"=>"April", "05"=>"Mei", "06"=>"Juni", "07"=>"Juli", "08"=>"Agustus", "09"=>"September", "10"=>"Oktober", "11"=>"November", "12"=>"Desember" ];
$nama_bulan_laporan = $month_names_full[$selected_month];
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Laporan Iuran Rutin Warga</h2>
        <p>Menampilkan daftar iuran yang uangnya diterima pada periode yang dipilih.</p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=keuangan" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Menu Keuangan</a>
        <a href="cetak_laporan_iuran.php?bulan=<?php echo $selected_month; ?>&tahun=<?php echo $selected_year; ?>" target="_blank" class="btn"><i class="fas fa-print"></i> Cetak Laporan</a>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="laporan_iuran">
        <div class="form-group">
            <label for="bulan">Bulan Diterima:</label>
            <select name="bulan" id="bulan" class="form-control-sm">
                <?php foreach($month_names_full as $num => $name): ?>
                    <option value="<?php echo $num; ?>" <?php echo ($selected_month == $num) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="tahun">Tahun Diterima:</label>
            <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        </div>
        <button type="submit" class="btn btn-sm">Tampilkan</button>
    </form>
</div>

<h3>Laporan Iuran Diterima Bulan <?php echo htmlspecialchars($nama_bulan_laporan) . " " . $selected_year; ?></h3>
<table class="table-ringkas"> <thead>
        <tr>
            <th style="width:5%;">No</th>
            <th>Tanggal Bayar</th>
            <th>Nama Warga</th>
            <th>Iuran Untuk</th>
            <th style="width:20%; text-align:right;">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // ... (kode php untuk menampilkan isi tabel tidak berubah)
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
            <td colspan="4" style="text-align:right; font-weight:bold;">TOTAL IURAN DITERIMA</td>
            <td style="text-align:right; font-weight:bold;"><?php echo format_rupiah($total_pemasukan); ?></td>
        </tr>
    </tfoot>
</table>