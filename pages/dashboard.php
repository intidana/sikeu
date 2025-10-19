<div class="page-header">
    <div class="page-header-title">
        <h2>Dashboard</h2>
    </div>
</div>

<div class="dashboard-summary-grid">
    <?php
    // Ambil data saldo untuk setiap kas
    $query_all_kas = "SELECT * FROM kas WHERE status = 'aktif' ORDER BY nama_kas ASC";
    $result_all_kas = $conn->query($query_all_kas);

    while($kas = $result_all_kas->fetch_assoc()) {
        $saldo_akhir_kas = hitung_saldo_pada_tanggal($conn, $kas['id'], '9999-12');
    ?>
    <div class="summary-card">
        <div class="card-icon" style="background-color: #e3f2fd;">
            <i class="fas fa-wallet" style="color: #1e88e5;"></i>
        </div>
        <div class="card-content">
            <p>Saldo <?php echo htmlspecialchars($kas['nama_kas']); ?></p>
            <h3>Rp <?php echo format_rupiah($saldo_akhir_kas); ?></h3>
        </div>
    </div>
    <?php 
    } 

    // Ambil data warga
    $query_warga = "SELECT COUNT(id) as jumlah_warga FROM warga WHERE status = 'aktif' AND wajib_iuran = 'ya'";
    $result_warga = $conn->query($query_warga);
    $jumlah_warga = $result_warga->fetch_assoc()['jumlah_warga'];

    // Ambil data iuran bulan ini
    $bulan_ini = date('m');
    $tahun_ini = date('Y');
    $query_iuran = "SELECT COUNT(id) as sudah_bayar FROM iuran WHERE bulan = '$bulan_ini' AND tahun = '$tahun_ini'";
    $result_iuran = $conn->query($query_iuran);
    $sudah_bayar = $result_iuran->fetch_assoc()['sudah_bayar'];
    ?>
    
    <div class="summary-card">
        <div class="card-icon" style="background-color: #e8f5e9;">
            <i class="fas fa-users" style="color: #43a047;"></i>
        </div>
        <div class="card-content">
            <p>Jumlah Warga Aktif</p>
            <h3><?php echo $jumlah_warga; ?> Warga</h3>
        </div>
    </div>
    
    <div class="summary-card">
        <div class="card-icon" style="background-color: #fff3e0;">
            <i class="fas fa-calendar-check" style="color: #fb8c00;"></i>
        </div>
        <div class="card-content">
            <p>Iuran Bulan Ini (Lunas)</p>
            <h3><?php echo $sudah_bayar; ?> / <?php echo $jumlah_warga; ?> Warga</h3>
        </div>
    </div>
</div>

<div class="dashboard-shortcuts">
    <a href="index.php?page=iuran" class="shortcut-card">
        <i class="fas fa-bolt"></i>
        <span>Pembayaran Cepat Iuran</span>
    </a>
    <a href="index.php?page=transaksi" class="shortcut-card">
        <i class="fas fa-plus-circle"></i>
        <span>Catat Transaksi Baru</span>
    </a>
     <a href="index.php?page=pertemuan" class="shortcut-card">
        <i class="fas fa-calendar-check"></i>
        <span>Dokumentasi Pertemuan</span>
    </a>
</div>


<h3>Transaksi Terakhir (Semua Kas)</h3>
<table class="table-ringkas">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Jenis Kas</th>
            <th>Jenis</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query_transaksi = "
            SELECT t.*, k.nama_kas 
            FROM transaksi t
            JOIN kas k ON t.id_kas = k.id
            ORDER BY t.tanggal DESC, t.id DESC LIMIT 5
        ";
        $result_transaksi = $conn->query($query_transaksi);
        
        if ($result_transaksi->num_rows > 0) {
            while($row = $result_transaksi->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . format_tanggal_indonesia($row['tanggal']) . "</td>";
                echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_kas']) . "</td>";
                echo "<td><span class='chip " . $row['jenis'] . "'>" . ucfirst($row['jenis']) . "</span></td>";
                echo "<td style='text-align:right;'>Rp " . format_rupiah($row['jumlah']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>Belum ada riwayat transaksi.</td></tr>";
        }
        ?>
    </tbody>
</table>