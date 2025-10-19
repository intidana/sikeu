<?php
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');
$search_warga = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$where_clause_warga = "WHERE status = 'aktif'";
if (!empty($search_warga)) {
    $where_clause_warga .= " AND (nama_warga LIKE '%$search_warga%' OR alamat LIKE '%$search_warga%')";
}
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Manajemen Data Warga</h2>
        <p>Kelola data warga yang aktif terdaftar.</p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=iuran_massal" class="btn"><i class="fas fa-edit"></i> Ubah Iuran Massal</a>
        <a href="index.php?page=warga_arsip" class="btn btn-secondary"><i class="fas fa-archive"></i> Arsip Warga</a>
        <button class="btn btn-add" id="openModalTambahWarga"><i class="fas fa-plus"></i> Tambah Warga</button>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="warga">
        <div class="form-group">
            <label for="search">Cari Warga Aktif:</label>
            <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search_warga); ?>" placeholder="Nama atau Alamat" class="form-control-sm" style="width: 200px;">
        </div>
        <div class="form-group">
            <label for="tahun">Tahun Kartu Iuran:</label>
            <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        </div>
        <button type="submit" class="btn btn-sm">Filter</button>
    </form>
</div>

<h3>Daftar Warga Aktif</h3>

<div class="table-responsive">
    <table class="table-ringkas">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama Warga</th>
                <th>Alamat</th>
                <th style="text-align:center;">Wajib Iuran Rutin</th>
                <th style="text-align:center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = "SELECT * FROM warga $where_clause_warga ORDER BY nama_warga ASC";
        $result = $conn->query($query);
        if ($result->num_rows === 0) {
            // Colspan disesuaikan menjadi 5
            echo '<tr><td colspan="5" style="text-align:center;">Tidak ada data warga aktif yang ditemukan.</td></tr>';
        }
        
        // Inisialisasi variabel nomor
        $nomor = 1; 
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            // Tampilkan dan increment nomor
            echo "<td>" . $nomor++ . "</td>"; 
            echo "<td>" . htmlspecialchars($row['nama_warga']) . "</td>";
            echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
            
            if ($row['wajib_iuran'] == 'ya') {
                echo "<td style='text-align:center;'><span class='chip lunas'>Ya</span></td>";
                $iuran_toggle_icon = 'fa-toggle-off';
                $iuran_toggle_title = 'Nonaktifkan Iuran Rutin';
            } else {
                echo "<td style='text-align:center;'><span class='chip'>Tidak</span></td>";
                $iuran_toggle_icon = 'fa-toggle-on';
                $iuran_toggle_title = 'Aktifkan Iuran Rutin';
            }

            echo "<td style='text-align:center;'>
                    <a href='actions/aksi_warga_iuran.php?action=toggle&id=" . $row['id'] . "' class='btn-icon' title='" . $iuran_toggle_title . "'><i class='fas " . $iuran_toggle_icon . "'></i></a>
                    <a href='cetak_kartu_iuran.php?id_warga=" . $row['id'] . "&tahun=" . $selected_year . "' target='_blank' class='btn-icon' title='Cetak Kartu Iuran'><i class='fas fa-id-card'></i> </a>
                    <a href='#' class='btn-icon btn-edit open-modal-edit-warga' title='Ubah Data'
                        data-id='" . $row['id'] . "'
                        data-nama='" . htmlspecialchars($row['nama_warga'], ENT_QUOTES) . "'
                        data-alamat='" . htmlspecialchars($row['alamat'], ENT_QUOTES) . "'
                        data-iuran='" . $row['nominal_iuran'] . "'
                        data-status='" . $row['status'] . "'>
                        <i class='fas fa-edit'></i>
                    </a>
                  </td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<div id="wargaModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="wargaModalTitle">Form Tambah Warga</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_warga.php" method="POST">
                <input type="hidden" name="action" id="wargaModalAction" value="tambah">
                <input type="hidden" name="id_warga" id="modalIdWarga">
                
                <div class="form-group">
                    <label for="modalNamaWarga">Nama Lengkap</label>
                    <input type="text" id="modalNamaWarga" name="nama_warga" required>
                </div>
                <div class="form-group">
                    <label for="modalAlamat">Alamat</label>
                    <input type="text" id="modalAlamat" name="alamat" required>
                </div>
                <div class="form-group">
                    <label for="modalNominalIuran">Nominal Iuran (Rp)</label>
                    <input type="number" id="modalNominalIuran" name="nominal_iuran" required>
                </div>
                <div class="form-group">
                    <label for="modalStatusWarga">Status</label>
                    <select id="modalStatusWarga" name="status" required>
                        <option value="aktif">Aktif</option>
                        <option value="pindah">Tidak Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-full-width" id="wargaModalButton">Tambah Warga</button>
            </form>
        </div>
    </div>
</div>