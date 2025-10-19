<?php
$search_warga = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$where_clause_warga = "WHERE status = 'pindah'";
if (!empty($search_warga)) {
    $where_clause_warga .= " AND (nama_warga LIKE '%$search_warga%' OR alamat LIKE '%$search_warga%')";
}
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Arsip Data Warga</h2>
        <p>Lihat atau aktifkan kembali data warga yang sudah pindah.</p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=warga" class="btn"><i class="fas fa-users"></i> Kembali ke Warga Aktif</a>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="warga_arsip">
        <label for="search">Cari Arsip Warga:</label>
        <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search_warga); ?>" placeholder="Nama atau Alamat" class="form-control-sm" style="width: 200px;">
        <button type="submit" class="btn btn-sm">Cari</button>
    </form>
</div>

<h3>Daftar Warga Berstatus Pindah</h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Warga</th>
            <th>Alamat</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $query = "SELECT * FROM warga $where_clause_warga ORDER BY nama_warga ASC";
    $result = $conn->query($query);
    $no = 1;
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_warga']) . "</td>";
            echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
            echo "<td style='text-align:center;'>
                    <a href='#' class='btn-icon btn-edit open-modal-edit-warga' title='Ubah Data / Aktifkan Kembali'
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
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>Tidak ada data warga yang diarsipkan.</td></tr>";
    }
    ?>
    </tbody>
</table>

<div id="wargaModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="wargaModalTitle">Form Ubah Data Warga</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_warga.php" method="POST">
                <input type="hidden" name="action" id="wargaModalAction" value="ubah">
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
                        <option value="pindah">Pindah (Arsipkan)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-full-width" id="wargaModalButton">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>