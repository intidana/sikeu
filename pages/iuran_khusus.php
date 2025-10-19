<?php
// Ambil tahun dari URL, jika tidak ada, gunakan tahun saat ini
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');

// Ambil data kategori untuk dropdown di modal
$query_kategori = "SELECT * FROM kategori WHERE jenis_kategori = 'pemasukan' ORDER BY nama_kategori ASC";
$result_kategori = mysqli_query($conn, $query_kategori);
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Program Iuran Khusus</h2>
        <p>Kelola iuran per kejadian, seperti dana sosial, sumbangan, dll.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
        <button class="btn btn-add" id="openModalTambahProgram"><i class="fas fa-plus"></i> Buat Program Baru</button>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="iuran_khusus">
        <label for="tahun">Tampilkan Tahun:</label>
        <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        <button type="submit" class="btn btn-sm">Lihat</button>
    </form>
</div>

<h3>Daftar Program Iuran Tahun <?php echo $selected_year; ?></h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th>Nama Program</th>
            <th>Kategori</th>
            <th>Nominal per Warga</th>
            <th>Tanggal Dibuat</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    // Query diubah untuk memfilter berdasarkan tahun
    $query = "
        SELECT p.*, k.nama_kategori 
        FROM program_iuran p 
        JOIN kategori k ON p.id_kategori = k.id 
        WHERE YEAR(p.tanggal_dibuat) = ?
        ORDER BY p.tanggal_dibuat DESC
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $selected_year);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nama_program']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_kategori']) . "</td>";
            echo "<td>Rp " . format_rupiah($row['nominal_per_warga']) . "</td>";
            echo "<td>" . format_tanggal_indonesia($row['tanggal_dibuat']) . "</td>";
            echo "<td style='text-align:center;'>
                    <a href='index.php?page=iuran_khusus_detail&id=" . $row['id'] . "' class='btn btn-sm'><i class='fas fa-list-check'></i> Detail</a>
                    <a href='#' class='btn-icon btn-edit open-modal-edit-program' title='Ubah Program'
                        data-id='" . $row['id'] . "'
                        data-nama='" . htmlspecialchars($row['nama_program'], ENT_QUOTES) . "'
                        data-id_kategori='" . $row['id_kategori'] . "'
                        data-nominal='" . $row['nominal_per_warga'] . "'>
                        <i class='fas fa-edit'></i>
                    </a>
                    <a href='actions/aksi_iuran_khusus.php?action=hapus_program&id=" . $row['id'] . "' class='btn-icon btn-danger' title='Hapus Program' onclick='return confirm(\"Yakin ingin menghapus program ini? Semua data pembayaran terkait akan ikut terhapus.\")'>
                        <i class='fas fa-trash-alt'></i>
                    </a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada program iuran khusus yang dibuat pada tahun " . $selected_year . ".</td></tr>";
    }
    ?>
    </tbody>
</table>

<div id="programModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="programModalTitle">Form Program Iuran Baru</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_iuran_khusus.php" method="POST">
                <input type="hidden" name="action" id="programModalAction" value="tambah_program">
                <input type="hidden" name="id_program" id="modalIdProgram">
                <div class="form-group">
                    <label for="modalNamaProgram">Nama Program</label>
                    <input type="text" id="modalNamaProgram" name="nama_program" placeholder="Contoh: Iuran Dana Sosial Agustus" required>
                </div>
                <div class="form-group">
                    <label for="modalIdKategoriProgram">Kategori Pemasukan</label>
                    <select id="modalIdKategoriProgram" name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php mysqli_data_seek($result_kategori, 0); while($kat = mysqli_fetch_assoc($result_kategori)) { echo "<option value='" . $kat['id'] . "'>" . htmlspecialchars($kat['nama_kategori']) . "</option>"; } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="modalNominalProgram">Nominal per Warga (Rp)</label>
                    <input type="number" id="modalNominalProgram" name="nominal_per_warga" required>
                </div>
                <button type="submit" class="btn btn-full-width" id="programModalButton">Buat Program</button>
            </form>
        </div>
    </div>
</div>