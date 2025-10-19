<?php
// Ambil data kas untuk dropdown
$query_kas = "SELECT * FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
$result_kas = mysqli_query($conn, $query_kas);
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Manajemen Kategori Transaksi</h2>
        <p>Kelompokkan transaksi Anda dan hubungkan ke kas yang sesuai.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
        <button class="btn btn-add" id="openModalTambahKategori"><i class="fas fa-plus"></i> Tambah Kategori</button>
    </div>
</div>

<h3>Daftar Kategori</h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th>Nama Kategori</th>
            <th>Jenis</th>
            <th>Tercatat di Kas</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $query = "SELECT kat.*, k.nama_kas FROM kategori kat LEFT JOIN kas k ON kat.id_kas = k.id ORDER BY kat.jenis_kategori, kat.nama_kategori ASC";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)){
        $jenis_class = ($row['jenis_kategori'] == 'pemasukan') ? 'debit' : 'kredit';
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nama_kategori']) . "</td>";
        echo "<td><span class='chip " . $jenis_class . "'>" . ucfirst($row['jenis_kategori']) . "</span></td>";
        echo "<td>" . htmlspecialchars($row['nama_kas'] ?? '<em>Belum diatur</em>') . "</td>";
        echo "<td style='text-align:center;'>
                <a href='#' class='btn-icon btn-edit open-modal-edit-kategori' title='Ubah Kategori'
                    data-id='" . $row['id'] . "'
                    data-nama='" . htmlspecialchars($row['nama_kategori'], ENT_QUOTES) . "'
                    data-jenis='" . $row['jenis_kategori'] . "'
                    data-id_kas='" . $row['id_kas'] . "'>
                    <i class='fas fa-edit'></i>
                </a>
                <a href='actions/aksi_kategori.php?action=hapus&id=" . $row['id'] . "' class='btn-icon btn-danger' title='Hapus Kategori' onclick='return confirm(\"Yakin ingin menghapus kategori ini?\")'>
                    <i class='fas fa-trash-alt'></i>
                </a>
              </td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>

<!-- Modal untuk Tambah dan Ubah Kategori -->
<div id="kategoriModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="kategoriModalTitle">Form Tambah Kategori</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_kategori.php" method="POST">
                <input type="hidden" name="action" id="kategoriModalAction" value="tambah">
                <input type="hidden" name="id_kategori" id="modalIdKategori">
                
                <div class="form-group">
                    <label for="modalNamaKategori">Nama Kategori</label>
                    <input type="text" id="modalNamaKategori" name="nama_kategori" required>
                </div>
                <div class="form-group">
                    <label for="modalJenisKategori">Jenis Kategori</label>
                    <select id="modalJenisKategori" name="jenis_kategori" required>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="modalIdKasKategori">Hubungkan ke Kas</label>
                    <select id="modalIdKasKategori" name="id_kas" required>
                        <option value="">-- Pilih Kas --</option>
                        <?php
                        mysqli_data_seek($result_kas, 0);
                        while($kas = mysqli_fetch_assoc($result_kas)) {
                            echo "<option value='" . $kas['id'] . "'>" . htmlspecialchars($kas['nama_kas']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-full-width" id="kategoriModalButton">Simpan</button>
            </form>
        </div>
    </div>
</div>
