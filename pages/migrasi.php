<div class="page-header">
    <div class="page-header-title">
        <h2>Migrasi & Impor Data Massal</h2>
        <p>Gunakan fitur ini untuk mengimpor data warga atau data iuran yang sudah ada dari file Excel atau CSV. Silakan unduh template yang disediakan untuk memastikan format data sudah benar.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
    </div>    
</div>


<div class="form-container">
    <form action="actions/aksi_migrasi.php" method="POST" enctype="multipart/form-data" id="form-impor">

        <div class="form-grid">
            <div class="migration-step">
                <h3>Langkah 1: Pilih Jenis & Unduh Template</h3>
                <div class="form-group">
                    <label for="jenis_data">Jenis Data</label>
                    <select name="jenis_data" id="jenis_data" required>
                        <option value="warga">Data Warga</option>
                        <option value="iuran">Data Iuran (Pembayaran)</option>
                    </select>
                </div>
                <div class="template-download">
                    <strong>Template Excel:</strong> <a href="templates_excel/template_warga.xlsx" download>unduh_template_warga.xlsx</a><br>
                    <small>Kolom: <strong>nama_warga, alamat, nominal_iuran, status</strong></small>
                </div>
                <div class="template-download">
                    <strong>Template Excel:</strong> <a href="templates_excel/template_iuran.xlsx" download>unduh_template_iuran.xlsx</a><br>
                    <small>Kolom: <strong>nama_warga, bulan, tahun, jumlah_bayar, tanggal_bayar</strong></small>
                </div>
            </div>

            <div class="migration-step">
                <h3>Langkah 2: Unggah File Anda</h3>
                <div class="form-group">
                    <label for="file_impor">Pilih File Excel (.xlsx, .xls) atau .csv</label>
                    <input type="file" id="file_impor" name="file_impor" accept=".xlsx, .xls, .csv" required>
                    <p class="info-text" style="margin-top:5px;">Penting: Pastikan nama warga di file iuran sama persis dengan yang ada di data warga.</p>
                    <button type="submit" class="btn btn-full-width" style="margin-top: 1rem;"><i class="fas fa-upload"></i> Proses Impor Data</button>
                </div>
            </div>
        </div>
    </form>
</div>