<?php
// Ambil tahun dari URL, jika tidak ada, gunakan tahun saat ini
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');

// Tentukan tanggal mulai dan selesai untuk satu tahun penuh
$start_date = $selected_year . '-01-01';
$end_date = $selected_year . '-12-31';

// Ambil data kas untuk kedua tab
$query_kas = "SELECT * FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
$result_kas = $conn->query($query_kas);

?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Laporan Keuangan Tahunan</h2>
        <p>Lihat ringkasan per kategori atau rincian semua transaksi dalam setahun.</p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=keuangan" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Menu Keuangan</a>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="laporan_tahunan">
        <label for="tahun">Tampilkan Tahun:</label>
        <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        <button type="submit" class="btn btn-sm">Lihat</button>
    </form>
</div>

<div class="tab-container">
    <div class="tab-nav">
        <button class="tab-button active" data-tab="ringkasan">
            <i class="fas fa-chart-pie"></i> Ringkasan per Kategori
        </button>
        <button class="tab-button" data-tab="rinci">
            <i class="fas fa-file-invoice-dollar"></i> Rincian Transaksi
        </button>
    </div>

    <div id="ringkasan" class="tab-content active">
        <div class="page-header" style="margin-top:1rem; border:none; padding-bottom:0;">
            <div class="page-header-title">
                <h3>Ringkasan Laporan Tahun <?php echo $selected_year; ?></h3>
            </div>
            <div class="page-header-actions">
                <a href="cetak_laporan_tahunan.php?tahun=<?php echo $selected_year; ?>" target="_blank" class="btn"><i class="fas fa-print"></i> Cetak</a>
                <a href="ekspor_laporan_tahunan.php?tahun=<?php echo $selected_year; ?>" target="_blank" class="btn btn-add"><i class="fas fa-file-excel"></i> Ekspor</a>
            </div>
        </div>

        <?php
        if ($result_kas->num_rows > 0) {
            mysqli_data_seek($result_kas, 0); 
            while($kas = $result_kas->fetch_assoc()):
                $saldo_awal_tahun = hitung_saldo_sebelum_tanggal($conn, $kas['id'], $start_date);
                
                $stmt_pemasukan = $conn->prepare("SELECT k.nama_kategori, SUM(t.jumlah) as total FROM transaksi t JOIN kategori k ON t.id_kategori = k.id WHERE t.id_kas = ? AND YEAR(t.tanggal) = ? AND t.jenis = 'debit' GROUP BY t.id_kategori ORDER BY total DESC");
                $stmt_pemasukan->bind_param("is", $kas['id'], $selected_year);
                $stmt_pemasukan->execute();
                $pemasukan_per_kategori = $stmt_pemasukan->get_result();
                $total_debit_tahun_ini = 0;

                $stmt_pengeluaran = $conn->prepare("SELECT k.nama_kategori, SUM(t.jumlah) as total FROM transaksi t JOIN kategori k ON t.id_kategori = k.id WHERE t.id_kas = ? AND YEAR(t.tanggal) = ? AND t.jenis = 'kredit' GROUP BY t.id_kategori ORDER BY total DESC");
                $stmt_pengeluaran->bind_param("is", $kas['id'], $selected_year);
                $stmt_pengeluaran->execute();
                $pengeluaran_per_kategori = $stmt_pengeluaran->get_result();
                $total_kredit_tahun_ini = 0;
            ?>
            <div class="laporan-container">
                <h4>Kas: <?php echo htmlspecialchars($kas['nama_kas']); ?></h4>
                <table class="table-ringkas">
                     <tbody>
                        <tr><td>Saldo Awal Tahun (1 Januari <?php echo $selected_year; ?>)</td><td style="text-align:right;">Rp <?php echo format_rupiah($saldo_awal_tahun); ?></td></tr>
                        <tr class="subheader"><td colspan="2">Rincian Pemasukan</td></tr>
                        <?php if($pemasukan_per_kategori->num_rows > 0): while($row = $pemasukan_per_kategori->fetch_assoc()): $total_debit_tahun_ini += $row['total']; ?>
                            <tr><td>&nbsp;&nbsp;&nbsp;<?php echo htmlspecialchars($row['nama_kategori']); ?></td><td style="text-align:right;">Rp <?php echo format_rupiah($row['total']); ?></td></tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="2" style="text-align:center;"><em>Tidak ada pemasukan pada tahun ini.</em></td></tr>
                        <?php endif; ?>
                        <tr class="total-row"><td><strong>Total Pemasukan</strong></td><td style="text-align:right;"><strong>Rp <?php echo format_rupiah($total_debit_tahun_ini); ?></strong></td></tr>
                        <tr class="subheader"><td colspan="2">Rincian Pengeluaran</td></tr>
                        <?php if($pengeluaran_per_kategori->num_rows > 0): while($row = $pengeluaran_per_kategori->fetch_assoc()): $total_kredit_tahun_ini += $row['total']; ?>
                            <tr><td>&nbsp;&nbsp;&nbsp;<?php echo htmlspecialchars($row['nama_kategori']); ?></td><td style="text-align:right;">Rp <?php echo format_rupiah($row['total']); ?></td></tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="2" style="text-align:center;"><em>Tidak ada pengeluaran pada tahun ini.</em></td></tr>
                        <?php endif; ?>
                        <tr class="total-row"><td><strong>Total Pengeluaran</strong></td><td style="text-align:right;"><strong>Rp <?php echo format_rupiah($total_kredit_tahun_ini); ?></strong></td></tr>
                        <?php $saldo_akhir_tahun = $saldo_awal_tahun + $total_debit_tahun_ini - $total_kredit_tahun_ini; ?>
                        <tr class="saldo-akhir-footer"><td>Saldo Akhir Tahun (31 Desember <?php echo $selected_year; ?>)</td><td style="text-align:right;">Rp <?php echo format_rupiah($saldo_akhir_tahun); ?></td></tr>
                    </tbody>
                </table>
            </div>
            <?php endwhile; 
        } else {
            echo "<p>Belum ada data kas yang dibuat.</p>";
        }
        ?>
    </div>

    <div id="rinci" class="tab-content">
         <div class="page-header" style="margin-top:1rem; border:none; padding-bottom:0;">
            <div class="page-header-title">
                <h3>Rincian Transaksi Tahun <?php echo $selected_year; ?></h3>
            </div>
            <div class="page-header-actions">
                <a href="cetak_laporan_tahunan_rinci.php?tahun=<?php echo $selected_year; ?>" target="_blank" class="btn"><i class="fas fa-print"></i> Cetak</a>
                <a href="ekspor_laporan_tahunan_rinci.php?tahun=<?php echo $selected_year; ?>" target="_blank" class="btn btn-add"><i class="fas fa-file-excel"></i> Ekspor</a>
            </div>
        </div>

        <?php
        if ($result_kas->num_rows > 0) {
            mysqli_data_seek($result_kas, 0);
            while($kas = $result_kas->fetch_assoc()):
                $id_kas = $kas['id'];
                $saldo_awal = hitung_saldo_sebelum_tanggal($conn, $id_kas, $start_date);
                
                // --- LOGIKA BARU UNTUK MENGGABUNGKAN IURAN ---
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
                
                $saldo_berjalan = $saldo_awal;
        ?>
        <div class="laporan-container">
            <h4>Kas: <?php echo htmlspecialchars($kas['nama_kas']); ?></h4>
             <table class="table-ringkas">
                <thead>
                    <tr>
                        <th>No</th> <th>Tanggal</th> <th>Uraian</th> <th>Debet (Rp)</th> <th>Kredit (Rp)</th> <th>Saldo (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><?php echo format_tanggal_indonesia($start_date); ?></td>
                        <td><strong>Saldo awal tahun</strong></td>
                        <td style='text-align:right;'><?php echo ($saldo_awal >= 0 ? format_rupiah($saldo_awal) : '-'); ?></td>
                        <td style='text-align:right;'><?php echo ($saldo_awal < 0 ? format_rupiah(abs($saldo_awal)) : '-'); ?></td>
                        <td style='text-align:right;'><strong><?php echo format_rupiah($saldo_awal); ?></strong></td>
                    </tr>
                    <?php if (empty($laporan_data)): ?>
                        <tr><td colspan='6' style='text-align:center;'>Tidak ada transaksi pada tahun ini.</td></tr>
                    <?php else:
                        $nomor = 2;
                        foreach ($laporan_data as $data):
                            $saldo_berjalan += $data['debet'] - $data['kredit'];
                            echo "<tr><td>" . $nomor++ . "</td><td>" . format_tanggal_indonesia($data['tanggal']) . "</td><td>" . htmlspecialchars($data['uraian']) . "</td><td style='text-align:right;'>" . ($data['debet'] > 0 ? format_rupiah($data['debet']) : '-') . "</td><td style='text-align:right;'>" . ($data['kredit'] > 0 ? format_rupiah($data['kredit']) : '-') . "</td><td style='text-align:right;'>" . format_rupiah($saldo_berjalan) . "</td></tr>";
                        endforeach;
                    endif; ?>
                </tbody>
                <tfoot>
                    <tr class="saldo-akhir-footer">
                        <td colspan="5"><strong>SALDO AKHIR TAHUN</strong></td>
                        <td style='text-align:right;'><strong><?php echo format_rupiah($saldo_berjalan); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php endwhile;
        }
        ?>
    </div>
</div>

<style>
.laporan-container table .subheader td { background-color: #f2f2f2; font-weight: bold; padding-left: 15px; }
.laporan-container table .total-row td { border-top: 1px solid #ddd; }
</style>