<?php
// --- LOGIKA FILTER DAN PAGING ---
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');
$selected_month = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');

$month_names_full = [
    "01"=>"Januari", "02"=>"Februari", "03"=>"Maret", "04"=>"April", "05"=>"Mei", "06"=>"Juni",
    "07"=>"Juli", "08"=>"Agustus", "09"=>"September", "10"=>"Oktober", "11"=>"November", "12"=>"Desember"
];

// Ambil data untuk dropdown di modal
$query_template = "SELECT * FROM transaksi_template ORDER BY uraian ASC";
$result_template = mysqli_query($conn, $query_template);

$query_kategori = "SELECT * FROM kategori ORDER BY jenis_kategori, nama_kategori ASC";
$result_kategori = mysqli_query($conn, $query_kategori);

$query_warga = "SELECT id, nama_warga FROM warga WHERE status = 'aktif' ORDER BY nama_warga ASC";
$result_warga = mysqli_query($conn, $query_warga);

// Logika Paging
$limit = 15;
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($page > 1) ? ($page * $limit) - $limit : 0;

// Logika Pencarian dan Filter Tanggal
$search = isset($_GET['search']) ? $_GET['search'] : '';

$where_conditions = [];
$params = [];
$types = "";

if (!empty($search)) {
    $where_conditions[] = "(t.keterangan LIKE ? OR t.pihak_kedua LIKE ?)";
    $search_param = "%" . $search . "%";
    array_push($params, $search_param, $search_param);
    $types .= "ss";
}

if ($selected_year) {
    $where_conditions[] = "YEAR(t.tanggal) = ?";
    $params[] = $selected_year;
    $types .= "i";
}

if ($selected_month != 'semua') {
    $where_conditions[] = "MONTH(t.tanggal) = ?";
    $params[] = $selected_month;
    $types .= "i";
}

$where_clause = "";
if (!empty($where_conditions)) {
    $where_clause = "WHERE " . implode(" AND ", $where_conditions);
}

// Kueri untuk menghitung total data dengan filter
$total_query_sql = "SELECT COUNT(*) AS total FROM transaksi t {$where_clause}";
$total_stmt = $conn->prepare($total_query_sql);
if (!empty($params)) {
    $total_stmt->bind_param($types, ...$params);
}
$total_stmt->execute();
$total_rows = $total_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Manajemen Transaksi</h2>
        <p>Catat semua pemasukan dan pengeluaran kas umum di halaman ini.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>
        <button class="btn btn-add" id="openModalTambahTransaksi"><i class="fas fa-plus"></i> Tambah Transaksi</button>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="transaksi">
        
        <div class="form-group">
            <label for="bulan">Bulan:</label>
            <select name="bulan" id="bulan" class="form-control-sm">
                <option value="semua" <?php echo ($selected_month == 'semua') ? 'selected' : ''; ?>>Semua Bulan</option>
                <?php foreach($month_names_full as $num => $name): ?>
                    <option value="<?php echo $num; ?>" <?php echo ($selected_month == $num) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tahun">Tahun:</label>
            <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        </div>
        
        <div class="form-group">
            <label for="search">Cari:</label>
            <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Keterangan..." class="form-control-sm" style="width: 200px;">
        </div>
        <button type="submit" class="btn btn-sm">Filter</button>
    </form>
</div>

<h3>
    Riwayat Transaksi 
    (<?php echo ($selected_month != 'semua' ? $month_names_full[$selected_month] . ' ' : '') . $selected_year; ?>)
</h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Kas</th>
            <th>Jumlah</th>
            <th style="text-align:center;">Bukti</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $query_sql = "
        SELECT t.*, i.id as id_iuran, pik.id as id_iuran_khusus, k.nama_kas, kat.nama_kategori 
        FROM transaksi t 
        LEFT JOIN iuran i ON t.id = i.id_transaksi 
        LEFT JOIN pembayaran_iuran_khusus pik ON t.id = pik.id_transaksi
        JOIN kas k ON t.id_kas = k.id
        LEFT JOIN kategori kat ON t.id_kategori = kat.id
        $where_clause
        ORDER BY t.tanggal DESC, t.id DESC
        LIMIT ? OFFSET ?
    ";
    
    $limit_param = $limit;
    $offset_param = $offset;
    $types .= "ii";
    $params[] = $limit_param;
    $params[] = $offset_param;

    $stmt = $conn->prepare($query_sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            $jenis_class = ($row['jenis'] == 'debit') ? 'debit' : 'kredit';
            echo "<tr>";
            echo "<td>" . format_tanggal_indonesia($row['tanggal']) . "</td>";
            echo "<td>" . htmlspecialchars($row['keterangan']) . "<br><small>Pihak: " . htmlspecialchars($row['pihak_kedua'] ?? '-') . "</small></td>";
            echo "<td>" . htmlspecialchars($row['nama_kas']) . "</td>";
            echo "<td style='text-align:right;'><span class='chip " . $jenis_class . "'>Rp " . format_rupiah($row['jumlah']) . "</span></td>";
            echo "<td style='text-align:center;'>";
            if (!empty($row['path_bukti']) && file_exists($row['path_bukti'])) {
                echo "<a href='" . htmlspecialchars($row['path_bukti']) . "' target='_blank' class='btn-icon' title='Lihat Bukti'><i class='fas fa-file-image'></i></a>";
            } else {
                echo "-";
            }
            echo "</td>";
            echo "<td style='text-align:center;'>";
            
            echo "<a href='cetak_bukti_transaksi.php?id_transaksi=" . $row['id'] . "' target='_blank' class='btn-icon' title='Cetak Kuitansi'><i class='fas fa-receipt'></i></a>";
            
            if (is_null($row['id_iuran']) && is_null($row['id_iuran_khusus'])) {
                echo "<a href='#' class='btn-icon btn-edit open-modal-edit-transaksi' title='Ubah Transaksi'
                        data-id='" . $row['id'] . "'
                        data-id_kategori='" . $row['id_kategori'] . "'
                        data-tanggal='" . $row['tanggal'] . "'
                        data-keterangan='" . htmlspecialchars($row['keterangan'], ENT_QUOTES) . "'
                        data-pihak_kedua='" . htmlspecialchars($row['pihak_kedua'] ?? '', ENT_QUOTES) . "'
                        data-jenis='" . $row['jenis'] . "'
                        data-jumlah='" . $row['jumlah'] . "'
                        data-path_bukti='" . htmlspecialchars($row['path_bukti'] ?? '', ENT_QUOTES) . "'>
                        <i class='fas fa-edit'></i>
                    </a>";
            } else {
                echo "<span class='btn-icon-disabled' title='Transaksi ini terkait iuran dan hanya dapat diubah melalui menunya masing-masing.'><i class='fas fa-edit'></i></span>";
            }

            echo "<a href='actions/aksi_transaksi.php?action=hapus&id=" . $row['id'] . "' class='btn-icon btn-danger' title='Hapus Transaksi' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'><i class='fas fa-trash-alt'></i></a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada data transaksi yang cocok dengan filter yang dipilih.</td></tr>";
    }
    ?>
    </tbody>
</table>

<div class="pagination-container">
    <nav class="pagination">
        <?php
        $query_params = "page=transaksi&bulan=$selected_month&tahun=$selected_year&search=" . urlencode($search);
        if($page > 1): ?>
            <a href="index.php?<?php echo $query_params; ?>&halaman=<?php echo $page - 1; ?>">&laquo; Sebelumnya</a>
        <?php endif; ?>

        <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <a href="index.php?<?php echo $query_params; ?>&halaman=<?php echo $i; ?>" class="<?php echo ($page == $i) ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        
        <?php if($page < $total_pages): ?>
            <a href="index.php?<?php echo $query_params; ?>&halaman=<?php echo $page + 1; ?>">Berikutnya &raquo;</a>
        <?php endif; ?>
    </nav>
</div>

<div id="transaksiModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="transaksiModalTitle">Form Tambah Transaksi Baru</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_transaksi.php" method="POST" id="formTransaksi" enctype="multipart/form-data">
                <input type="hidden" name="action" id="transaksiModalAction" value="tambah">
                <input type="hidden" name="id_transaksi" id="modalIdTransaksi">
                <input type="hidden" name="existing_path_bukti" id="modalExistingPathBukti">
                
                <div class="form-group">
                    <label for="pilihTemplate">Gunakan Template (Opsional)</label>
                    <select id="pilihTemplate">
                        <option value="">-- Pilih Template --</option>
                        <?php
                        mysqli_data_seek($result_template, 0);
                        while($template = mysqli_fetch_assoc($result_template)) {
                            echo "<option 
                                    value='" . $template['id'] . "'
                                    data-uraian='" . htmlspecialchars($template['uraian'], ENT_QUOTES) . "'
                                    data-pihak_kedua='" . htmlspecialchars($template['pihak_kedua'] ?? '', ENT_QUOTES) . "'
                                    data-jenis='" . $template['jenis'] . "'
                                    data-jumlah='" . $template['jumlah'] . "'
                                    data-id_kategori='" . $template['id_kategori'] . "'>"
                                    . htmlspecialchars($template['uraian']) . 
                                 "</option>";
                        }
                        ?>
                    </select>
                </div>
                <hr style="margin-bottom:1rem;">
                
                <div class="form-grid-modal">
                    <div class="form-group">
                        <label for="modalTanggal">Tanggal</label>
                        <input type="date" id="modalTanggal" name="tanggal" required>
                    </div>
                     <div class="form-group">
                        <label for="modalJenis">Jenis Transaksi</label>
                        <select id="modalJenis" name="jenis" required>
                            <option value="debit">Debit (Pemasukan)</option>
                            <option value="kredit">Kredit (Pengeluaran)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="modalIdKategori">Kategori</label>
                    <select id="modalIdKategori" name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        mysqli_data_seek($result_kategori, 0);
                        while($kat = mysqli_fetch_assoc($result_kategori)) {
                            $jenis_transaksi = ($kat['jenis_kategori'] == 'pemasukan') ? 'debit' : 'kredit';
                            echo "<option value='" . $kat['id'] . "' data-jenis='" . $jenis_transaksi . "'>" 
                                 . htmlspecialchars($kat['nama_kategori']) . " (" . $kat['jenis_kategori'] . ")</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="modalKeterangan">Keterangan</label>
                    <input type="text" id="modalKeterangan" name="keterangan" required>
                </div>
                
                <div class="form-group">
                    <label for="modalPihakKedua" id="labelPihakKedua">Pihak Kedua</label>
                    <input type="text" id="modalPihakKedua" name="pihak_kedua" placeholder="Ketik nama atau pilih dari daftar" list="warga-list">
                    <datalist id="warga-list">
                        <?php
                        mysqli_data_seek($result_warga, 0);
                        while($warga = mysqli_fetch_assoc($result_warga)) {
                            echo "<option value='" . htmlspecialchars($warga['nama_warga'], ENT_QUOTES) . "'>";
                        }
                        ?>
                    </datalist>
                </div>
                
                <div class="form-group">
                    <label for="modalJumlah">Jumlah (Rp)</label>
                    <input type="number" id="modalJumlah" name="jumlah" required>
                </div>
                
                <div class="form-group">
                    <label for="modalPathBukti">Unggah Bukti (Opsional)</label>
                    <div id="bukti-preview-container" style="margin-bottom: 10px;"></div>
                    <input type="file" id="modalPathBukti" name="path_bukti" accept="image/*,.pdf">
                    <p id="buktiHelpText" class="info-text" style="margin-top:5px;">Kosongkan jika tidak ingin mengubah bukti yang sudah ada.</p>
                </div>
                <button type="submit" class="btn btn-full-width" id="transaksiModalButton">Simpan Transaksi</button>
            </form>
        </div>
    </div>
</div>