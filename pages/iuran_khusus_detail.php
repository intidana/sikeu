<?php
if (!isset($_GET['id'])) { header('Location: index.php?page=iuran_khusus'); exit(); }
$id_program = intval($_GET['id']);

$program_q = $conn->prepare("SELECT p.*, k.nama_kategori FROM program_iuran p JOIN kategori k ON p.id_kategori = k.id WHERE p.id = ?");
$program_q->bind_param("i", $id_program);
$program_q->execute();
$program = $program_q->get_result()->fetch_assoc();
?>
<div class="page-header">
    <div class="page-header-title">
        <h2>Detail Iuran: <?php echo htmlspecialchars($program['nama_program']); ?></h2>
        <p>Nominal: <strong>Rp <?php echo format_rupiah($program['nominal_per_warga']); ?></strong> | Kategori: <strong><?php echo htmlspecialchars($program['nama_kategori']); ?></strong></p>
    </div>
    <div class="page-header-actions">
        <a href="index.php?page=iuran_khusus" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Program</a>
    </div>
</div>

<div class="tab-container">
    <div class="tab-nav">
        <button class="tab-button active" data-tab="aturPeserta"><i class="fas fa-user-check"></i> Atur Peserta</button>
        <button class="tab-button" data-tab="statusPembayaran"><i class="fas fa-users"></i> Status Pembayaran</button>
        <button class="tab-button" data-tab="laporanPenerimaan"><i class="fas fa-file-invoice-dollar"></i> Laporan Penerimaan</button>
    </div>

    <div id="aturPeserta" class="tab-content active">
        <form action="actions/aksi_iuran_khusus_partisipasi.php" method="POST">
            <input type="hidden" name="id_program" value="<?php echo $id_program; ?>">
            <p style="margin-top: 1.5rem;" class="info-text">Centang warga yang diwajibkan untuk mengikuti program iuran ini. Warga yang tidak dicentang tidak akan dianggap menunggak.</p>
            <table class="table-ringkas">
                <thead>
                    <tr>
                        <th style="width:5%;"><input type="checkbox" id="checkAllPeserta"></th>
                        <th>Nama Warga</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $warga_q_all = "SELECT id, nama_warga, alamat FROM warga WHERE status = 'aktif' ORDER BY nama_warga ASC";
                $warga_res_all = mysqli_query($conn, $warga_q_all);
                $peserta_q = $conn->prepare("SELECT id_warga FROM program_iuran_peserta WHERE id_program = ?");
                $peserta_q->bind_param("i", $id_program);
                $peserta_q->execute();
                $peserta_res = $peserta_q->get_result();
                $peserta_ids = array_column($peserta_res->fetch_all(MYSQLI_ASSOC), 'id_warga');

                while($warga = mysqli_fetch_assoc($warga_res_all)) {
                    $is_checked = in_array($warga['id'], $peserta_ids) ? 'checked' : '';
                    echo "<tr>";
                    echo "<td><input type='checkbox' name='peserta[]' value='" . $warga['id'] . "' " . $is_checked . " class='peserta-checkbox'></td>";
                    echo "<td>" . htmlspecialchars($warga['nama_warga']) . "</td>";
                    echo "<td>" . htmlspecialchars($warga['alamat']) . "</td>";
                    echo "</tr>";
                }
                ?>
                </tbody>
            </table>
            <div style="text-align: right; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-add"><i class="fas fa-save"></i> Simpan Daftar Peserta</button>
            </div>
        </form>
    </div>

    <div id="statusPembayaran" class="tab-content">
        <div class="page-header-actions" style="padding: 1.5rem 0 1rem 0;">
             <a href="cetak_iuran_khusus.php?id=<?php echo $id_program; ?>" target="_blank" class="btn"><i class="fas fa-print"></i> Cetak Daftar Partisipasi</a>
        </div>
        <table class="table-ringkas">
            <thead>
                <tr>
                    <th>Nama Warga Peserta</th>
                    <th>Alamat</th>
                    <th style="text-align:center;">Status & Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $warga_peserta_q = $conn->prepare("
                SELECT w.id, w.nama_warga, w.alamat 
                FROM warga w
                JOIN program_iuran_peserta pip ON w.id = pip.id_warga
                WHERE pip.id_program = ? AND w.status = 'aktif'
                ORDER BY w.nama_warga ASC
            ");
            $warga_peserta_q->bind_param("i", $id_program);
            $warga_peserta_q->execute();
            $warga_peserta_res = $warga_peserta_q->get_result();

            $pembayaran_q = $conn->prepare("SELECT id, id_warga, id_transaksi FROM pembayaran_iuran_khusus WHERE id_program = ?");
            $pembayaran_q->bind_param("i", $id_program);
            $pembayaran_q->execute();
            $pembayaran_res = $pembayaran_q->get_result();
            $sudah_bayar = [];
            while($row = $pembayaran_res->fetch_assoc()) { 
                $sudah_bayar[$row['id_warga']] = ['id' => $row['id'], 'id_transaksi' => $row['id_transaksi']];
            }
            
            if ($warga_peserta_res->num_rows > 0) {
                while($warga = $warga_peserta_res->fetch_assoc()) {
                    // --- KODE YANG HILANG SEBELUMNYA, KINI DIKEMBALIKAN ---
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($warga['nama_warga']) . "</td>";
                    echo "<td>" . htmlspecialchars($warga['alamat']) . "</td>";
                    echo "<td style='text-align:center;'>";
                    if (array_key_exists($warga['id'], $sudah_bayar)) {
                        $pembayaran = $sudah_bayar[$warga['id']];
                        echo "<span class='chip lunas'><i class='fas fa-check'></i> Lunas</span>";
                        echo "<a href='cetak_bukti_transaksi.php?id_transaksi=" . $pembayaran['id_transaksi'] . "' target='_blank' class='btn-icon' title='Cetak Bukti Transaksi'><i class='fas fa-receipt'></i></a>";
                        echo "<a href='actions/aksi_iuran_khusus.php?action=hapus_pembayaran&id_pembayaran=" . $pembayaran['id'] . "&id_transaksi=" . $pembayaran['id_transaksi'] . "&id_program=" . $id_program . "' 
                               class='btn-icon btn-danger' title='Hapus Pembayaran' 
                               onclick='return confirm(\"Yakin hapus pembayaran ini?\")'>
                               <i class='fas fa-trash-alt'></i></a>";
                    } else {
                        echo "<form action='actions/aksi_iuran_khusus.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='action' value='bayar_khusus'>
                                <input type='hidden' name='id_program' value='" . $id_program . "'>
                                <input type='hidden' name='id_warga' value='" . $warga['id'] . "'>
                                <button type='submit' class='btn btn-sm'>Bayar</button>
                              </form>";
                    }
                    echo "</td></tr>";
                    // --- AKHIR DARI KODE YANG DIKEMBALIKAN ---
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>Belum ada warga yang diatur sebagai peserta iuran ini. Silakan atur di tab 'Atur Peserta'.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    <div id="laporanPenerimaan" class="tab-content">
        <div class="page-header-actions" style="padding: 1.5rem 0 1rem 0;">
             <a href="cetak_penerimaan_iuran_khusus.php?id=<?php echo $id_program; ?>" target="_blank" class="btn"><i class="fas fa-print"></i> Cetak Laporan Penerimaan</a>
        </div>
        <table class="table-ringkas">
            <thead>
                <tr>
                    <th style="width:5%;">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nama Warga</th>
                    <th style="text-align:right;">Jumlah Bayar (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt_lunas = $conn->prepare("
                    SELECT w.nama_warga, pik.jumlah_bayar, pik.tanggal_bayar
                    FROM pembayaran_iuran_khusus pik
                    JOIN warga w ON pik.id_warga = w.id
                    WHERE pik.id_program = ?
                    ORDER BY pik.tanggal_bayar ASC, w.nama_warga ASC
                ");
                $stmt_lunas->bind_param("i", $id_program);
                $stmt_lunas->execute();
                $result_lunas = $stmt_lunas->get_result();
                
                $nomor = 1;
                $total_terkumpul = 0;
                if ($result_lunas->num_rows > 0) {
                    while($row = $result_lunas->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $nomor++ . "</td>";
                        echo "<td>" . format_tanggal_indonesia($row['tanggal_bayar']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_warga']) . "</td>";
                        echo "<td style='text-align:right;'>" . format_rupiah($row['jumlah_bayar']) . "</td>";
                        echo "</tr>";
                        $total_terkumpul += $row['jumlah_bayar'];
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center;'>Belum ada warga yang membayar iuran ini.</td></tr>";
                }
                ?>
            </tbody>
            <tfoot>
                <tr class="total-akhir">
                    <td colspan="3" style="text-align:right; font-weight:bold;">TOTAL TERKUMPUL</td>
                    <td style="text-align:right; font-weight:bold;"><?php echo format_rupiah($total_terkumpul); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkAll = document.getElementById('checkAllPeserta');
    if (checkAll) {
        checkAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.peserta-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
            });
        });
    }
});
</script>