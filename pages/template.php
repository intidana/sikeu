<?php
// Ambil data kategori untuk dropdown
$query_kategori = "SELECT * FROM kategori ORDER BY jenis_kategori, nama_kategori ASC";
$result_kategori = mysqli_query($conn, $query_kategori);
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Manajemen Template Transaksi</h2>
        <p>Gunakan template untuk mempercepat pengisian transaksi rutin.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
        <button class="btn btn-add" id="openModalTambahTemplate"><i class="fas fa-plus"></i> Tambah Template</button>
    </div>
</div>

<h3>Daftar Template</h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th>Uraian Template</th>
            <th>Pihak Kedua</th>
            <th>Jenis</th>
            <th>Nominal (Rp)</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $query = "
        SELECT tt.*, k.nama_kategori 
        FROM transaksi_template tt 
        LEFT JOIN kategori k ON tt.id_kategori = k.id 
        ORDER BY tt.uraian ASC
    ";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)){
        $jenis_class = ($row['jenis'] == 'debit') ? 'debit' : 'kredit';
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['uraian']) . "</td>";
        echo "<td>" . htmlspecialchars($row['pihak_kedua'] ?? '-') . "</td>";
        echo "<td><span class='chip " . $jenis_class . "'>" . ucfirst($row['jenis']) . "</span></td>";
        echo "<td>" . format_rupiah($row['jumlah']) . "</td>";
        echo "<td style='text-align:center;'>
                <a href='#' class='btn-icon btn-edit open-modal-edit-template' title='Ubah Template'
                    data-id='" . $row['id'] . "'
                    data-uraian='" . htmlspecialchars($row['uraian'], ENT_QUOTES) . "'
                    data-pihak_kedua='" . htmlspecialchars($row['pihak_kedua'] ?? '', ENT_QUOTES) . "'
                    data-id_kategori='" . $row['id_kategori'] . "'
                    data-jenis='" . $row['jenis'] . "'
                    data-jumlah='" . $row['jumlah'] . "'>
                    <i class='fas fa-edit'></i>
                </a>
                <a href='actions/aksi_template.php?action=hapus&id=" . $row['id'] . "' class='btn-icon btn-danger' title='Hapus Template' onclick='return confirm(\"Yakin ingin menghapus template ini?\")'>
                    <i class='fas fa-trash-alt'></i>
                </a>
              </td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>

<div id="templateModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="templateModalTitle">Form Tambah Template</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_template.php" method="POST">
                <input type="hidden" name="action" id="templateModalAction" value="tambah">
                <input type="hidden" name="id_template" id="modalIdTemplate">
                
                <div class="form-group">
                    <label for="modalUraianTemplate">Uraian</label>
                    <input type="text" id="modalUraianTemplate" name="uraian" required>
                </div>
                <div class="form-group">
                    <label for="modalPihakKeduaTemplate">Pihak Kedua (Opsional)</label>
                    <input type="text" id="modalPihakKeduaTemplate" name="pihak_kedua">
                </div>
                <div class="form-group">
                    <label for="modalIdKategoriTemplate">Hubungkan ke Kategori</label>
                    <select id="modalIdKategoriTemplate" name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        mysqli_data_seek($result_kategori, 0);
                        while($kat = mysqli_fetch_assoc($result_kategori)) {
                            echo "<option value='" . $kat['id'] . "'>" . htmlspecialchars($kat['nama_kategori']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="modalJenisTemplate">Jenis Transaksi</label>
                    <select id="modalJenisTemplate" name="jenis" required>
                        <option value="debit">Debit (Pemasukan)</option>
                        <option value="kredit">Kredit (Pengeluaran)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="modalJumlahTemplate">Nominal (Rp)</label>
                    <input type="number" id="modalJumlahTemplate" name="jumlah" required>
                </div>
                <button type="submit" class="btn btn-full-width" id="templateModalButton">Tambah Template</button>
            </form>
        </div>
    </div>
</div>