<div class="page-header">
    <div class="page-header-title">
        <h2>Pengaturan Aplikasi</h2>
        <p>Atur identitas RT dan informasi lain yang akan ditampilkan pada laporan.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
    </div>       
</div>

<div class="form-container">
    <form action="actions/aksi_pengaturan.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-grid">
            <div>
                <div class="form-section">
                    <h3>Identitas Aplikasi & Wilayah</h3>
                    <div class="form-group">
                        <label for="nama_aplikasi">Nama Aplikasi</label>
                        <input type="text" id="nama_aplikasi" name="nama_aplikasi" value="<?php echo htmlspecialchars($PENGATURAN['nama_aplikasi'] ?? 'SIKeu-RT'); ?>" placeholder="Contoh: SIKeu-RT">
                    </div>
                    <div class="form-group">
                        <label for="nama_rt">Nama RT / RW</label>
                        <input type="text" id="nama_rt" name="nama_rt" value="<?php echo htmlspecialchars($PENGATURAN['nama_rt'] ?? ''); ?>" placeholder="Contoh: RT. 01 / RW. 01">
                    </div>
                    <div class="form-group">
                        <label for="kelurahan">Kelurahan</label>
                        <input type="text" id="kelurahan" name="kelurahan" value="<?php echo htmlspecialchars($PENGATURAN['kelurahan'] ?? ''); ?>" placeholder="Contoh: Kelurahan Tlogosari Kulon">
                    </div>
                    <div class="form-group">
                        <label for="kecamatan">Kecamatan</label>
                        <input type="text" id="kecamatan" name="kecamatan" value="<?php echo htmlspecialchars($PENGATURAN['kecamatan'] ?? ''); ?>" placeholder="Contoh: Kecamatan Pedurungan">
                    </div>
                    <div class="form-group">
                        <label for="kota">Kota / Kabupaten (untuk Kop Surat)</label>
                        <input type="text" id="kota" name="kota" value="<?php echo htmlspecialchars($PENGATURAN['kota'] ?? ''); ?>" placeholder="Contoh: Kota Semarang">
                    </div>
                </div>

                <div class="form-section">
                    <h3>Logo</h3>
                    <div class="form-group">
                        <input type="file" id="logo" name="logo" accept="image/png, image/jpeg">
                        <p class="info-text" style="margin-top:5px;">Kosongkan jika tidak ingin mengubah logo. Format: PNG, JPG.</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="form-section">
                    <h3>Penanggung Jawab Laporan</h3>
                    <div class="form-group">
                        <label for="nama_ketua_rt">Nama Ketua RT</label>
                        <input type="text" id="nama_ketua_rt" name="nama_ketua_rt" value="<?php echo htmlspecialchars($PENGATURAN['nama_ketua_rt'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="nama_bendahara">Nama Bendahara</label>
                        <input type="text" id="nama_bendahara" name="nama_bendahara" value="<?php echo htmlspecialchars($PENGATURAN['nama_bendahara'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="nama_sekretaris">Nama Sekretaris</label>
                        <input type="text" id="nama_sekretaris" name="nama_sekretaris" value="<?php echo htmlspecialchars($PENGATURAN['nama_sekretaris'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="kota_saja">Nama Kota (untuk Tanda Tangan)</label>
                        <input type="text" id="kota_saja" name="kota_saja" value="<?php echo htmlspecialchars($PENGATURAN['kota_saja'] ?? ''); ?>" placeholder="Contoh: Semarang">
                    </div>
                    <?php if (!empty($PENGATURAN['logo_path']) && file_exists($PENGATURAN['logo_path'])): ?>
                        <p>Logo Saat Ini:</p>
                        <img src="<?php echo $PENGATURAN['logo_path']; ?>" alt="Logo Kota" style="max-width: 100px; height: auto; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-full-width">Simpan Pengaturan</button>
    </form>
</div>