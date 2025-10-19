<?php
// Pastikan ada ID pertemuan yang dikirim
if (!isset($_GET['id'])) {
    header('Location: index.php?page=pertemuan&status=gagal&pesan=ID_tidak_ditemukan');
    exit();
}
$id_pertemuan = intval($_GET['id']);

// Ambil data pertemuan yang akan di-edit
$stmt = $conn->prepare("SELECT * FROM pertemuan WHERE id = ?");
$stmt->bind_param("i", $id_pertemuan);
$stmt->execute();
$pertemuan = $stmt->get_result()->fetch_assoc();

if (!$pertemuan) {
    header('Location: index.php?page=pertemuan&status=gagal&pesan=Data_tidak_ditemukan');
    exit();
}

// Ambil data warga untuk dropdown Tuan Rumah
$query_warga = "SELECT id, nama_warga FROM warga WHERE status = 'aktif' ORDER BY nama_warga ASC";
$result_warga = mysqli_query($conn, $query_warga);
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Ubah Detail Pertemuan</h2>
        <p>Lakukan perubahan pada agenda, notulensi, atau detail lainnya.</p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=pertemuan_detail&id=<?php echo $pertemuan['id']; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Detail Pertemuan</a>
    </div>
</div>

<div class="form-container" style="max-width: 800px; margin: auto;">
    <form action="actions/aksi_pertemuan.php" method="POST">
        <input type="hidden" name="action" value="ubah">
        <input type="hidden" name="id_pertemuan" value="<?php echo $pertemuan['id']; ?>">
        
        <div class="form-grid">
            <div class="form-group">
                <label for="tanggal_pertemuan">Tanggal Pertemuan</label>
                <input type="date" id="tanggal_pertemuan" name="tanggal_pertemuan" value="<?php echo htmlspecialchars($pertemuan['tanggal_pertemuan']); ?>" required>
            </div>
            <div class="form-group">
                <label for="waktu_pertemuan">Waktu Pertemuan</label>
                <input type="time" id="waktu_pertemuan" name="waktu_pertemuan" value="<?php echo htmlspecialchars($pertemuan['waktu_pertemuan']); ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="id_warga_tuan_rumah">Tuan Rumah (Pilih dari daftar warga)</label>
            <select id="id_warga_tuan_rumah" name="id_warga_tuan_rumah">
                <option value="">-- Tidak Ada / Lokasi Lain --</option>
                <?php
                while($warga = mysqli_fetch_assoc($result_warga)) {
                    $selected = ($warga['id'] == $pertemuan['id_warga_tuan_rumah']) ? 'selected' : '';
                    echo "<option value='" . $warga['id'] . "' " . $selected . ">" . htmlspecialchars($warga['nama_warga']) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="lokasi_tambahan">Lokasi Tambahan (Jika bukan di rumah warga)</label>
            <input type="text" id="lokasi_tambahan" name="lokasi_tambahan" value="<?php echo htmlspecialchars($pertemuan['lokasi_tambahan']); ?>" placeholder="Contoh: Balai RT">
        </div>
         <div class="form-group">
            <label for="agenda">Agenda Pertemuan</label>
            <textarea id="agenda" name="agenda" rows="6" placeholder="Contoh:&#10;1. Laporan Keuangan&#10;2. Rencana Kerja Bakti"><?php echo htmlspecialchars($pertemuan['agenda']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="notulensi">Notulensi / Hasil Pertemuan</label>
            <textarea id="notulensi" name="notulensi" rows="10" placeholder="Isi hasil rapat di sini..."><?php echo htmlspecialchars($pertemuan['notulensi']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-full-width"><i class="fas fa-save"></i> Simpan Perubahan</button>
    </form>
</div>