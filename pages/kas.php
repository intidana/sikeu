<div class="page-header">
    <div class="page-header-title">
        <h2>Manajemen Kas</h2>
        <p>Kelola sumber dana terpisah, seperti kas utama, kas acara 17 Agustus, dll.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
        <button class="btn btn-add" id="openModalTambahKas"><i class="fas fa-plus"></i> Tambah Kas Baru</button>
    </div>
</div>


<h3>Daftar Kas Aktif</h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th>Nama Kas</th>
            <th>Deskripsi</th>
            <th>Saldo Awal (Rp)</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $query = "SELECT * FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nama_kas']) . "</td>";
        echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
        echo "<td>" . format_rupiah($row['saldo_awal']) . "</td>";
        echo "<td style='text-align:center;'>
                <a href='#' class='btn-icon btn-edit open-modal-edit-kas' title='Ubah Kas'
                    data-id='" . $row['id'] . "'
                    data-nama='" . htmlspecialchars($row['nama_kas'], ENT_QUOTES) . "'
                    data-deskripsi='" . htmlspecialchars($row['deskripsi'], ENT_QUOTES) . "'
                    data-saldo='" . $row['saldo_awal'] . "'>
                    <i class='fas fa-edit'></i>
                </a>
              </td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>

<!-- Modal untuk Tambah dan Ubah Kas -->
<div id="kasModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="kasModalTitle">Form Tambah Kas Baru</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_kas.php" method="POST">
                <input type="hidden" name="action" id="kasModalAction" value="tambah">
                <input type="hidden" name="id_kas" id="modalIdKas">
                
                <div class="form-group">
                    <label for="modalNamaKas">Nama Kas</label>
                    <input type="text" id="modalNamaKas" name="nama_kas" required>
                </div>
                <div class="form-group">
                    <label for="modalDeskripsiKas">Deskripsi</label>
                    <textarea id="modalDeskripsiKas" name="deskripsi" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="modalSaldoAwal">Saldo Awal (Rp)</label>
                    <input type="number" id="modalSaldoAwal" name="saldo_awal" required value="0">
                </div>
                <button type="submit" class="btn btn-full-width" id="kasModalButton">Simpan</button>
            </form>
        </div>
    </div>
</div>
