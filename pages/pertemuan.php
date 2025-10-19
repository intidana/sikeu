<?php
// Ambil tahun dari URL, jika tidak ada, gunakan tahun saat ini
$selected_year = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');

// Ambil data warga untuk dropdown Tuan Rumah di modal TAMBAH
$query_warga = "SELECT id, nama_warga FROM warga WHERE status = 'aktif' ORDER BY nama_warga ASC";
$result_warga = mysqli_query($conn, $query_warga);
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Dokumentasi Pertemuan</h2>
        <p>Catat dan kelola agenda serta hasil pertemuan rutin warga.</p>
    </div>
    <div class="page-header-actions">
        <button class="btn btn-add" id="openModalTambahPertemuan"><i class="fas fa-plus"></i> Tambah Jadwal Pertemuan</button>
    </div>
</div>

<div class="filter-container">
    <form method="GET" class="form-inline">
        <input type="hidden" name="page" value="pertemuan">
        <label for="tahun">Tampilkan Tahun:</label>
        <input type="number" name="tahun" id="tahun" value="<?php echo $selected_year; ?>" min="2020" max="2099" class="form-control-sm">
        <button type="submit" class="btn btn-sm">Lihat</button>
    </form>
</div>

<h3>Riwayat Pertemuan Tahun <?php echo $selected_year; ?></h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th style="width: 20%;">Tanggal</th>
            <th>Tempat</th>
            <th>Ringkasan Agenda</th>
            <th style="text-align:center; width: 15%;">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $query = "
        SELECT p.id, p.tanggal_pertemuan, p.lokasi_tambahan, p.agenda, w.nama_warga 
        FROM pertemuan p 
        LEFT JOIN warga w ON p.id_warga_tuan_rumah = w.id 
        WHERE YEAR(p.tanggal_pertemuan) = ?
        ORDER BY p.tanggal_pertemuan DESC
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $selected_year);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            $lokasi = !empty($row['nama_warga']) ? 'Rumah Bpk. ' . htmlspecialchars($row['nama_warga']) : htmlspecialchars($row['lokasi_tambahan']);
            if (empty($lokasi)) $lokasi = '<em>Belum ditentukan</em>';

            echo "<tr>";
            echo "<td>" . format_tanggal_indonesia($row['tanggal_pertemuan']) . "</td>";
            echo "<td>" . $lokasi . "</td>";
            echo "<td>" . htmlspecialchars(substr($row['agenda'], 0, 150)) . (strlen($row['agenda']) > 150 ? '...' : '') . "</td>";
            echo "<td style='text-align:center;'>
                    <a href='index.php?page=pertemuan_detail&id=" . $row['id'] . "' class='btn btn-sm'>
                        <i class='fas fa-info-circle'></i> Detail
                    </a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>Belum ada data pertemuan yang dicatat pada tahun " . $selected_year . ".</td></tr>";
    }
    ?>
    </tbody>
</table>

<div id="pertemuanModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="pertemuanModalTitle">Form Jadwal Pertemuan</h3>
            <button class="close-button">&times;</button>
        </div>
        <div class="modal-body">
            <form action="actions/aksi_pertemuan.php" method="POST">
                <input type="hidden" name="action" id="pertemuanModalAction" value="tambah">
                <input type="hidden" name="id_pertemuan" id="modalIdPertemuan">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="modalTanggalPertemuan">Tanggal Pertemuan</label>
                        <input type="date" id="modalTanggalPertemuan" name="tanggal_pertemuan" required>
                    </div>
                    <div class="form-group">
                        <label for="modalWaktuPertemuan">Waktu Pertemuan</label>
                        <input type="time" id="modalWaktuPertemuan" name="waktu_pertemuan">
                    </div>
                </div>
                <div class="form-group">
                    <label for="modalIdWarga">Tuan Rumah (Pilih dari daftar warga)</label>
                    <select id="modalIdWarga" name="id_warga_tuan_rumah">
                        <option value="">-- Tidak Ada / Lokasi Lain --</option>
                        <?php
                        mysqli_data_seek($result_warga, 0);
                        while($warga = mysqli_fetch_assoc($result_warga)) {
                            echo "<option value='" . $warga['id'] . "'>" . htmlspecialchars($warga['nama_warga']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="modalLokasiTambahan">Lokasi Tambahan (Jika bukan di rumah warga)</label>
                    <input type="text" id="modalLokasiTambahan" name="lokasi_tambahan" placeholder="Contoh: Balai RT">
                </div>
                <div class="form-group">
                    <label for="modalAgenda">Agenda Pertemuan</label>
                    <textarea id="modalAgenda" name="agenda" rows="4" placeholder="Contoh:&#10;1. Laporan Keuangan&#10;2. Rencana Kerja Bakti"></textarea>
                </div>
                <div class="form-group">
                    <label for="modalNotulensi">Notulensi / Hasil Pertemuan</label>
                    <textarea id="modalNotulensi" name="notulensi" rows="6" placeholder="Isi hasil rapat di sini..."></textarea>
                </div>
                <button type="submit" class="btn btn-full-width" id="pertemuanModalButton">Simpan Data</button>
            </form>
        </div>
    </div>
</div>