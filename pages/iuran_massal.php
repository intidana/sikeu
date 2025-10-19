<?php
// Ambil semua data warga aktif
$query = "SELECT id, nama_warga, alamat, nominal_iuran FROM warga WHERE status = 'aktif' ORDER BY nama_warga ASC";
$result = $conn->query($query);
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Pengaturan Iuran Massal</h2>
        <p>Ubah nominal iuran bulanan untuk setiap warga dalam satu halaman.</p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=warga" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Data Warga</a>
    </div>
</div>

<form action="actions/aksi_iuran_massal.php" method="POST">
    <div class="table-responsive">
        <table class="table-ringkas">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama Warga</th>
                    <th>Alamat</th>
                    <th style="width: 20%;">Nominal Iuran (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $no = 1;
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_warga']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
                        echo "<td>
                                <input type='number' name='nominal[" . $row['id'] . "]' 
                                       value='" . htmlspecialchars($row['nominal_iuran']) . "' 
                                       class='form-control-sm' 
                                       style='width: 100%; text-align: right;' 
                                       required>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>Tidak ada data warga aktif.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <div style="text-align: right; margin-top: 1.5rem;">
        <button type="submit" class="btn btn-add" onclick="return confirm('Anda yakin ingin menyimpan semua perubahan nominal iuran ini?')">
            <i class="fas fa-save"></i> Simpan Semua Perubahan
        </button>
    </div>
</form>