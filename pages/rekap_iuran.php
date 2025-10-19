<?php
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');
$months_short = ["01"=>"Jan", "02"=>"Feb", "03"=>"Mar", "04"=>"Apr", "05"=>"Mei", "06"=>"Jun", "07"=>"Jul", "08"=>"Agu", "09"=>"Sep", "10"=>"Okt", "11"=>"Nov", "12"=>"Des"];

// DATA FETCHING UNTUK TAB 1: REKAP PER BULAN TERUTANG (LOGIKA INI TETAP)
$iuran_query = $conn->prepare("SELECT id_warga, bulan, jumlah_bayar, tanggal_bayar FROM iuran WHERE tahun = ?");
$iuran_query->bind_param("s", $selected_year);
$iuran_query->execute();
$iuran_result = $iuran_query->get_result();
$iuran_data = [];
while($iuran_row = $iuran_result->fetch_assoc()){
    $iuran_data[$iuran_row['id_warga']][$iuran_row['bulan']] = $iuran_row;
}

// --- PERBAIKAN: DATA FETCHING BARU KHUSUS UNTUK TAB 2 (KROSCEK LINTAS TAHUN) ---
$kroscek_query = $conn->prepare("
    SELECT
        i.id_warga,
        i.jumlah_bayar,
        i.tanggal_bayar,
        i.bulan AS bulan_iuran,
        i.tahun AS tahun_iuran
    FROM iuran i
    WHERE YEAR(i.tanggal_bayar) = ?
");
$kroscek_query->bind_param("s", $selected_year);
$kroscek_query->execute();
$kroscek_result = $kroscek_query->get_result();

$pembayaran_lintas_tahun = [];
while ($row = $kroscek_result->fetch_assoc()) {
    $pembayaran_lintas_tahun[$row['id_warga']][] = $row;
}
// --- AKHIR PERBAIKAN ---

$warga_query = "SELECT id, nama_warga FROM warga WHERE status = 'aktif' ORDER BY nama_warga ASC";
$warga_result = $conn->query($warga_query);
?>

<div class="page-header">
    <div class="page-header-title">
        <h2>Rekapitulasi & Kroscek Iuran</h2>
        <p>Gunakan tab untuk beralih antara mode Rekap dan Kroscek.</p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=iuran" class="btn"><i class="fas fa-arrow-left"></i> Kembali ke Pembayaran</a>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="rekap_iuran">
        <label for="tahun">Tampilkan Tahun:</label>
        <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        <button type="submit" class="btn btn-sm">Lihat</button>
    </form>
</div>

<div class="tab-container">
    <div class="tab-nav">
        <button class="tab-button active" data-tab="rekapTerutang">
            <i class="fas fa-calendar-alt"></i> Rekap per Bulan Terutang
        </button>
        <button class="tab-button" data-tab="rekapKroscek">
            <i class="fas fa-money-check-alt"></i> Kroscek per Bulan Bayar
        </button>
    </div>

    <div id="rekapTerutang" class="tab-content active">
        <h3>Rekap Iuran per Bulan Terutang (Tahun <?php echo $selected_year; ?>)</h3>
        <div class="table-responsive">
        <table class="table-rekap">
            <thead>
                <tr>
                    <th>Nama Warga</th>
                    <?php foreach($months_short as $month_name) { echo "<th>$month_name</th>"; } ?>
                </tr>
            </thead>
            <tbody>
                <?php
                mysqli_data_seek($warga_result, 0);
                while($warga_row = $warga_result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($warga_row['nama_warga']) . "</td>";
                    foreach($months_short as $month_num => $month_name) {
                        if(isset($iuran_data[$warga_row['id']][$month_num])) {
                            $pembayaran = $iuran_data[$warga_row['id']][$month_num];
                            $tgl_bayar_formatted = date('d/m/y', strtotime($pembayaran['tanggal_bayar']));
                            echo "<td class='lunas' title='Dibayar pada " . format_tanggal_indonesia($pembayaran['tanggal_bayar']) . "'>" . format_rupiah($pembayaran['jumlah_bayar']) . "<span class='rekap-tanggal'>{$tgl_bayar_formatted}</span></td>";
                        } else {
                            echo "<td>-</td>";
                        }
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        </div>
    </div>

    <div id="rekapKroscek" class="tab-content">
        <h3>Kroscek Total Pembayaran per Bulan Transaksi (Tahun <?php echo $selected_year; ?>)</h3>
        <div class="table-responsive">
        <table class="table-rekap table-kroscek">
            <thead>
                <tr>
                    <th>Nama Warga</th>
                    <?php foreach($months_short as $month_name) { echo "<th>$month_name</th>"; } ?>
                </tr>
            </thead>
            <tbody>
                <?php
                mysqli_data_seek($warga_result, 0);
                while($warga_row = $warga_result->fetch_assoc()) {
                    $id_warga = $warga_row['id'];
                    $total_bayar_per_bulan = array_fill(1, 12, 0);
                    $detail_pembayaran_per_bulan = [];

                    // --- PERBAIKAN: Gunakan data baru $pembayaran_lintas_tahun ---
                    if (isset($pembayaran_lintas_tahun[$id_warga])) {
                        foreach ($pembayaran_lintas_tahun[$id_warga] as $pembayaran) {
                            $bulan_transaksi = (int)date('m', strtotime($pembayaran['tanggal_bayar']));
                            $total_bayar_per_bulan[$bulan_transaksi] += $pembayaran['jumlah_bayar'];
                            
                            $nama_bulan_iuran = get_nama_bulan_indonesia($pembayaran['bulan_iuran']);
                            $detail_pembayaran_per_bulan[$bulan_transaksi][] = "Iuran {$nama_bulan_iuran} {$pembayaran['tahun_iuran']}";
                        }
                    }
                    
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($warga_row['nama_warga']) . "</td>";
                    for ($i = 1; $i <= 12; $i++) {
                        $total = $total_bayar_per_bulan[$i];
                        $bulan_num_str = str_pad($i, 2, '0', STR_PAD_LEFT);
                        
                        if ($total > 0) {
                            $tooltip_text = "Pembayaran di bulan ini mencakup:\n" . implode("\n", $detail_pembayaran_per_bulan[$i] ?? []);
                            echo "<td class='bayar' title='" . htmlspecialchars($tooltip_text) . "'>" . format_rupiah($total) . "</td>";
                        } else {
                            if(isset($iuran_data[$id_warga][$bulan_num_str])) {
                                $tgl_bayar_obj = strtotime($iuran_data[$id_warga][$bulan_num_str]['tanggal_bayar']);
                                $tgl_bayar = date('d/m/y', $tgl_bayar_obj);
                                $bln_bayar_nama = get_nama_bulan_indonesia(date('n', $tgl_bayar_obj));
                                $thn_bayar = date('Y', $tgl_bayar_obj);
                                echo "<td class='tercakup' title='Iuran bulan " . $months_short[$bulan_num_str] . " {$selected_year} telah dibayar pada bulan {$bln_bayar_nama} {$thn_bayar}'>{$tgl_bayar}</td>";
                            } else {
                                echo "<td>-</td>";
                            }
                        }
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td><strong>TOTAL PEMASUKAN</strong></td>
                    <?php
                    // --- PERBAIKAN: Kalkulasi Grand Total berdasarkan data baru ---
                    $grand_total_per_bulan = array_fill(1, 12, 0);
                    foreach ($pembayaran_lintas_tahun as $pembayaran_warga) {
                        foreach ($pembayaran_warga as $pembayaran) {
                            $bulan_transaksi = (int)date('m', strtotime($pembayaran['tanggal_bayar']));
                            $grand_total_per_bulan[$bulan_transaksi] += $pembayaran['jumlah_bayar'];
                        }
                    }
                    
                    for ($i = 1; $i <= 12; $i++) {
                        $total_bulanan = $grand_total_per_bulan[$i];
                        echo "<td><strong>" . ($total_bulanan > 0 ? format_rupiah($total_bulanan) : '-') . "</strong></td>";
                    }
                    ?>
                </tr>
            </tfoot>
        </table>
        </div>
    </div>
</div>