<?php
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');
// Ambil parameter pencarian untuk tabel utama
$search_warga = isset($_GET['search_warga']) ? trim($_GET['search_warga']) : '';

$current_month_num = ($selected_year == date('Y')) ? date('m') : '99'; 
$months_short = ["01"=>"Jan", "02"=>"Feb", "03"=>"Mar", "04"=>"Apr", "05"=>"Mei", "06"=>"Jun", "07"=>"Jul", "08"=>"Agu", "09"=>"Sep", "10"=>"Okt", "11"=>"Nov", "12"=>"Des"];
$month_names_full = [
    "01"=>"Januari", "02"=>"Februari", "03"=>"Maret", "04"=>"April", "05"=>"Mei", "06"=>"Juni",
    "07"=>"Juli", "08"=>"Agustus", "09"=>"September", "10"=>"Oktober", "11"=>"November", "12"=>"Desember"
];

// Logika untuk Mode Pembayaran Cepat via Modal
$warga_fokus = null;
$tunggakan_fokus = [];
$nama_warga_fokus = isset($_GET['nama_warga_fokus']) ? trim($_GET['nama_warga_fokus']) : '';
$show_payment_modal = false;

if (!empty($nama_warga_fokus)) {
    $stmt_fokus = $conn->prepare("SELECT id, nama_warga, nominal_iuran FROM warga WHERE nama_warga LIKE ? AND status = 'aktif' LIMIT 1");
    $search_term = "%" . $nama_warga_fokus . "%";
    $stmt_fokus->bind_param("s", $search_term);
    $stmt_fokus->execute();
    $result_fokus = $stmt_fokus->get_result();
    if ($result_fokus->num_rows > 0) {
        $warga_fokus = $result_fokus->fetch_assoc();
        $show_payment_modal = true; // Tandai untuk buka modal pembayaran
        
        $iuran_lunas_q = $conn->prepare("SELECT bulan FROM iuran WHERE id_warga = ? AND tahun = ?");
        $iuran_lunas_q->bind_param("is", $warga_fokus['id'], $selected_year);
        $iuran_lunas_q->execute();
        $result_lunas = $iuran_lunas_q->get_result();
        $bulan_lunas = [];
        while($row = $result_lunas->fetch_assoc()){
            $bulan_lunas[] = $row['bulan'];
        }

        foreach($month_names_full as $num => $nama) {
            if (!in_array($num, $bulan_lunas)) {
                $tunggakan_fokus[$num] = $nama;
            }
        }
    } else {
        $_SESSION['search_error'] = "Warga dengan nama \"".htmlspecialchars($nama_warga_fokus)."\" tidak ditemukan.";
    }
}
?>

<div class="page-header">
    <div class="page-header-title">
        <h2>Manajemen Iuran Warga</h2>
        <p>Catat, koreksi, atau hapus pembayaran iuran bulanan warga.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>
        <button class="btn btn-add" id="openSearchModalButton"><i class="fas fa-bolt"></i> Pembayaran Cepat</button>
        <a href="index.php?page=rekap_iuran&tahun=<?php echo $selected_year; ?>" class="btn"><i class="fas fa-list-alt"></i> Lihat Rekapitulasi</a>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="iuran">
        <div class="form-group">
            <label for="search_warga">Cari Warga:</label>
            <input type="text" name="search_warga" id="search_warga" value="<?php echo htmlspecialchars($search_warga); ?>" placeholder="Ketik nama..." class="form-control-sm">
        </div>
        <div class="form-group">
            <label for="tahun">Tahun:</label>
            <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        </div>
        <button type="submit" class="btn btn-sm">Filter</button>
    </form>
</div>
<div class="table-responsive">
    <table class="table-ringkas table-iuran">
        <thead>
            <tr>
                <th>Nama Warga</th>
                <?php foreach($months_short as $month_name) { echo "<th>$month_name</th>"; } ?>
                <th style="width:120px;">Detail Tahunan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Kueri warga kini menggunakan filter pencarian
            $warga_query_sql = "SELECT id, nama_warga, nominal_iuran FROM warga WHERE status = 'aktif' AND wajib_iuran = 'ya'";
            $params = [];
            $types = "";

            if (!empty($search_warga)) {
                $warga_query_sql .= " AND nama_warga LIKE ?";
                $search_param = "%" . $search_warga . "%";
                $params[] = &$search_param;
                $types .= "s";
            }
            $warga_query_sql .= " ORDER BY nama_warga ASC";
            
            $warga_stmt = $conn->prepare($warga_query_sql);
            if (!empty($params)) {
                $warga_stmt->bind_param($types, ...$params);
            }
            $warga_stmt->execute();
            $warga_result = $warga_stmt->get_result();
            
            // Mengambil semua data iuran sekaligus untuk efisiensi
            $iuran_query = "SELECT id, id_warga, id_transaksi, bulan, jumlah_bayar, tanggal_bayar FROM iuran WHERE tahun = ?";
            $iuran_stmt = $conn->prepare($iuran_query);
            $iuran_stmt->bind_param("s", $selected_year);
            $iuran_stmt->execute();
            $iuran_result = $iuran_stmt->get_result();
            $iuran_data = [];
            while($iuran_row = $iuran_result->fetch_assoc()){
                $iuran_data[$iuran_row['id_warga']][$iuran_row['bulan']] = $iuran_row;
            }

            if ($warga_result->num_rows > 0) {
                while($warga_row = $warga_result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($warga_row['nama_warga']) . "</td>";
                    foreach($months_short as $month_num => $month_name) {
                        echo "<td>";
                        if(isset($iuran_data[$warga_row['id']][$month_num])) {
                            $iuran = $iuran_data[$warga_row['id']][$month_num];
                            echo "<div class='status-lunas' title='Dibayar pada " . date('d M Y', strtotime($iuran['tanggal_bayar'])) . "'>";
                            echo "<i class='fas fa-check-circle'></i>";
                            echo "<div class='action-links-hover'>
                                    <a href='#' class='edit-link' title='Koreksi'
                                        data-id_iuran='" . $iuran['id'] . "' data-id_transaksi='" . $iuran['id_transaksi'] . "' data-tanggal='" . $iuran['tanggal_bayar'] . "'
                                        data-jumlah='" . $iuran['jumlah_bayar'] . "' data-nama_warga='" . htmlspecialchars($warga_row['nama_warga'], ENT_QUOTES) . "'
                                        data-bulan_tahun='" . $month_names_full[$month_num] . " " . $selected_year . "'><i class='fas fa-edit'></i></a>
                                    <a href='actions/aksi_iuran.php?action=hapus&id_iuran=" . $iuran['id'] . "&id_transaksi=" . $iuran['id_transaksi'] . "' title='Hapus' onclick='return confirm(\"Yakin hapus data pembayaran ini?\")'><i class='fas fa-trash-alt'></i></a>
                                  </div>";
                            echo "</div>";
                        } else {
                            echo "<button class='btn btn-bayar-minimalis open-modal-bayar' title='Bayar Iuran'
                                    data-id_warga='" . $warga_row['id'] . "' data-nama_warga='" . htmlspecialchars($warga_row['nama_warga'], ENT_QUOTES) . "' 
                                    data-nominal_iuran='" . $warga_row['nominal_iuran'] . "' data-bulan='" . $month_num . "'
                                    data-tahun='" . $selected_year . "' data-bulan_tahun='" . $month_names_full[$month_num] . " " . $selected_year . "'><i class='fas fa-money-bill'></i></button>";
                        }
                        echo "</td>";
                    }
                    echo "<td class='aksi-cepat-cell'>
                            <button class='btn btn-sm open-detail-iuran' 
                                    data-id_warga='" . $warga_row['id'] . "' 
                                    data-nama_warga='" . htmlspecialchars($warga_row['nama_warga'], ENT_QUOTES) . "'
                                    data-tahun='" . $selected_year . "'>
                                <i class='fas fa-list'></i> Detail
                            </button>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='14' style='text-align: center; padding: 1.5rem;'>Tidak ada warga yang cocok dengan kriteria pencarian.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<div id="searchModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Pembayaran Cepat</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
             <?php
                if (isset($_SESSION['search_error'])) {
                    echo '<div class="alert alert-danger">' . $_SESSION['search_error'] . '</div>';
                    unset($_SESSION['search_error']);
                }
            ?>
            <form method="GET">
                <input type="hidden" name="page" value="iuran">
                <input type="hidden" name="tahun" value="<?php echo $selected_year; ?>">
                <div class="form-group">
                    <label for="nama_warga_fokus_modal">Masukkan Nama Warga</label>
                    <input type="text" name="nama_warga_fokus" id="nama_warga_fokus_modal" required>
                </div>
                <button type="submit" class="btn btn-full-width">Cari & Lanjutkan Pembayaran</button>
            </form>
        </div>
    </div>
</div>

<?php if ($show_payment_modal && $warga_fokus): ?>
<div id="paymentModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Pembayaran Iuran: <?php echo htmlspecialchars($warga_fokus['nama_warga']); ?></h3>
            <button class="close-button" onclick="location.href='index.php?page=iuran&tahun=<?php echo $selected_year; ?>'">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_iuran.php" method="POST">
                <input type="hidden" name="action" value="bayar_multi">
                <input type="hidden" name="id_warga" value="<?php echo $warga_fokus['id']; ?>">
                <input type="hidden" name="tahun" value="<?php echo $selected_year; ?>">
                <p>Nominal Iuran per Bulan: Rp <?php echo format_rupiah($warga_fokus['nominal_iuran']); ?></p>

                <?php if (empty($tunggakan_fokus)): ?>
                    <div class="alert alert-success">Semua iuran tahun <?php echo $selected_year; ?> sudah lunas!</div>
                <?php else: ?>
                    <div class="form-group">
                        <label>Pilih Bulan yang Akan Dibayar (Tahun <?php echo $selected_year; ?>):</label>
                        <div class="checkbox-group">
                            <?php foreach($tunggakan_fokus as $num => $nama): ?>
                                <label class="checkbox-label"><input type="checkbox" name="bulan_bayar[]" value="<?php echo $num; ?>"><?php echo $nama; ?></label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_bayar_multi">Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" id="tanggal_bayar_multi" value="<?php echo date('Y-m-d'); ?>" required class="form-control-sm" style="width: 150px;">
                    </div>
                    <button type="submit" class="btn btn-add btn-full-width"><i class="fas fa-check-circle"></i> Bayar Iuran Terpilih</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div id="iuranModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Form Pembayaran Iuran</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <div class="modal-info">
                <div>
                    <span>Warga:</span>
                    <strong id="modalNamaWarga"></strong>
                </div>
                <div>
                    <span>Periode:</span>
                    <strong id="modalBulanTahun"></strong>
                </div>
            </div>
            <form action="actions/aksi_iuran.php" method="POST">
                <input type="hidden" name="action" id="modalAction">
                <input type="hidden" name="id_warga" id="modalIdWarga">
                <input type="hidden" name="bulan" id="modalBulan">
                <input type="hidden" name="tahun" id="modalTahun">
                <input type="hidden" name="id_iuran" id="modalIdIuran">
                <input type="hidden" name="id_transaksi" id="modalIdTransaksi">

                <div class="form-group">
                    <label for="modalTanggalBayar">Tanggal Bayar</label>
                    <input type="date" name="tanggal_bayar" id="modalTanggalBayar" required>
                </div>
                <div class="form-group">
                    <label for="modalJumlahBayar">Jumlah Bayar (Rp)</label>
                    <input type="number" name="jumlah_bayar" id="modalJumlahBayar" required>
                </div>
                <button type="submit" class="btn btn-full-width">Simpan Pembayaran</button>
            </form>
        </div>
    </div>
</div>

<div id="detailIuranModal" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <div class="modal-header">
            <h3 id="detailIuranModalTitle">Detail Iuran Tahunan</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <div id="detailIuranWargaInfo" class="modal-info"></div>
            <div class="table-responsive">
                <table id="detailIuranTable">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah Bayar (Rp)</th>
                            <th style="width: 120px; text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="detailIuranTbody">
                        </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php if(isset($_GET['payment_status']) && $_GET['payment_status'] == 'success'): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            document.getElementById('openSearchModalButton').click();
        }, 100);
    });
</script>
<?php endif; ?>

<?php if ($show_payment_modal): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentModal = document.getElementById('paymentModal');
        if (paymentModal) {
            paymentModal.style.display = 'block';
        }
    });
</script>
<?php endif; ?>