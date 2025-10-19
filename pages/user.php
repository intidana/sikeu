<div class="page-header">
    <div class="page-header-title">
        <h2>Pengelolaan User</h2>
        <p>Kelola siapa saja yang dapat mengakses aplikasi ini.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
        <button class="btn btn-add" id="openModalTambahUser"><i class="fas fa-plus"></i> Tambah User</button>
    </div>
</div>

<h3>Daftar User</h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th>Username</th>
            <th>Nama Lengkap</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $query = "SELECT id, username, nama_lengkap FROM users ORDER BY username ASC";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama_lengkap']) . "</td>";
        echo "<td style='text-align:center;'>
                <a href='#' class='btn-icon btn-edit open-modal-edit-user' title='Ubah User'
                    data-id='" . $row['id'] . "'
                    data-username='" . htmlspecialchars($row['username'], ENT_QUOTES) . "'
                    data-nama='" . htmlspecialchars($row['nama_lengkap'], ENT_QUOTES) . "'>
                    <i class='fas fa-edit'></i>
                </a>";
        
        if ($_SESSION['user_id'] != $row['id']) {
            echo "<a href='actions/aksi_user.php?action=hapus&id=" . $row['id'] . "' class='btn-icon btn-danger' title='Hapus User' onclick='return confirm(\"Yakin ingin menghapus user ini?\")'>
                    <i class='fas fa-trash-alt'></i>
                  </a>";
        }
        echo "</td></tr>";
    }
    ?>
    </tbody>
</table>

<!-- Modal untuk Tambah dan Ubah User -->
<div id="userModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="userModalTitle">Form Tambah User</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_user.php" method="POST">
                <input type="hidden" name="action" id="userModalAction" value="tambah">
                <input type="hidden" name="id_user" id="modalIdUser">
                
                <div class="form-group">
                    <label for="modalUsername">Username</label>
                    <input type="text" id="modalUsername" name="username" required>
                </div>
                <div class="form-group">
                    <label for="modalNamaLengkap">Nama Lengkap</label>
                    <input type="text" id="modalNamaLengkap" name="nama_lengkap" required>
                </div>
                <hr>
                <p id="passwordHelp" class="info-text">Untuk mengubah user, kosongkan password jika tidak ingin menggantinya.</p>
                <div class="form-group">
                    <label for="modalPassword">Password</label>
                    <input type="password" id="modalPassword" name="password">
                </div>
                <div class="form-group">
                    <label for="modalKonfirmasiPassword">Konfirmasi Password</label>
                    <input type="password" id="modalKonfirmasiPassword" name="konfirmasi_password">
                </div>
                <button type="submit" class="btn btn-full-width" id="userModalButton">Tambah User</button>
            </form>
        </div>
    </div>
</div>
