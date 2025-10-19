<?php
// Fungsi pembantu
function formatBytes($bytes, $precision = 2) { 
    $units = ['B', 'KB', 'MB', 'GB', 'TB']; 
    $bytes = max($bytes, 0); 
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024)); 
    $pow = min($pow, count($units) - 1); 
    $bytes /= (1 << (10 * $pow)); 
    return round($bytes, $precision) . ' ' . $units[$pow]; 
}

// Logika membaca file backup
$backup_dir = '_backups/';
$backup_files = [];
if (is_dir($backup_dir)) {
    $files = array_diff(scandir($backup_dir, SCANDIR_SORT_DESCENDING), ['..', '.']);
    foreach ($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) == 'sql') {
            $backup_files[] = [
                'name' => $file,
                'path' => $backup_dir . $file,
                'size' => formatBytes(filesize($backup_dir . $file)),
                'date' => date("d M Y, H:i", filemtime($backup_dir . $file))
            ];
        }
    }
}
?>

<div class="page-header">
    <div class="page-header-title">
        <h2>Backup & Restore Data</h2>
        <p>Amankan atau pulihkan data aplikasi Anda dari satu tempat.</p>
    </div>
    <div class="page-header-actions">
        <?php if (isset($parentPage)): ?>
            <a href="index.php?page=<?php echo $parentPage; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke <?php echo $parentPageText; ?></a>
        <?php endif; ?>        
    </div>       
</div>


    <div class="card-body">
        <div class="actions-container">
            <div class="action-item">
                <h4><i class="fas fa-database"></i> Buat Backup Baru</h4>
                <p>Simpan snapshot data aplikasi Anda saat ini ke dalam sebuah file `.sql`.</p>
                <a href="actions/aksi_backup.php" class="btn btn-add">
                    <i class="fas fa-plus-circle"></i> Buat File Backup
                </a>
            </div>
            
            <div class="action-item">
                <h4><i class="fas fa-upload"></i> Restore dari File</h4>
                <p>Unggah file `.sql` untuk memulihkan data. File yang diunggah akan menimpa semua data saat ini.</p>
                <form action="actions/aksi_restore.php" method="POST" enctype="multipart/form-data" id="form-restore-upload">
                    <label for="backup_file" class="btn btn-secondary">
                        <i class="fas fa-file-import"></i> Pilih File...
                    </label>
                    <input type="file" id="backup_file" name="backup_file" accept=".sql" hidden>
                    <span id="file-chosen">Belum ada file dipilih</span>
                    <button type="submit" id="btn-restore-upload" class="btn btn-danger">
                        <i class="fas fa-history"></i> Restore Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>


<div class="card" style="margin-top: 2rem;">
    <div class="card-header">
        <h3><i class="fas fa-list-ul"></i> Daftar File Backup Tersimpan</h3>
    </div>
    <div class="card-body">
        <div class="alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>PERINGATAN!</strong> Melakukan restore akan <strong>MENGHAPUS SEMUA DATA SAAT INI</strong> secara permanen. Lanjutkan dengan hati-hati.
        </div>

        <div class="backup-list">
            <?php if (empty($backup_files)): ?>
                <div class="backup-item empty">
                    Belum ada file backup yang tersimpan.
                </div>
            <?php else: ?>
                <?php foreach ($backup_files as $file): ?>
                <div class="backup-item">
                    <div class="file-icon">
                        <i class="fas fa-file-code"></i>
                    </div>
                    <div class="file-info">
                        <strong><?= htmlspecialchars($file['name']); ?></strong>
                        <small>
                            <i class="fas fa-calendar-alt"></i> <?= $file['date']; ?>
                            <span class="separator">|</span>
                            <i class="fas fa-hdd"></i> <?= $file['size']; ?>
                        </small>
                    </div>
                    <div class="file-actions">
                        <a href="actions/aksi_backup_manager.php?action=restore&file=<?= urlencode($file['name']); ?>" 
                           class="btn-icon btn-restore" title="Restore dari file ini" 
                           onclick="return confirmAction('restore', '<?= htmlspecialchars($file['name']); ?>');">
                           <i class="fas fa-history"></i>
                        </a>
                        <a href="actions/aksi_backup_manager.php?action=download&file=<?= urlencode($file['name']); ?>" 
                           class="btn-icon" title="Download file ini">
                           <i class="fas fa-download"></i>
                        </a>
                        <a href="actions/aksi_backup_manager.php?action=delete&file=<?= urlencode($file['name']); ?>" 
                           class="btn-icon btn-danger" title="Hapus file ini" 
                           onclick="return confirmAction('delete', '<?= htmlspecialchars($file['name']); ?>');">
                           <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const backupFileInput = document.getElementById('backup_file');
    const fileChosenSpan = document.getElementById('file-chosen');
    const formUpload = document.getElementById('form-restore-upload');
    const btnRestoreUpload = document.getElementById('btn-restore-upload');

    // Awal: Nonaktifkan tombol restore dan set teks default
    fileChosenSpan.textContent = 'Belum ada file dipilih';
    btnRestoreUpload.disabled = true;

    // Event listener saat file dipilih
    backupFileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            fileChosenSpan.textContent = this.files[0].name;
           btnRestoreUpload.disabled = false; // Aktifkan tombol
        } else {
            fileChosenSpan.textContent = 'Belum ada file dipilih';
            btnRestoreUpload.disabled = true; // Nonaktifkan tombol
        }
    });

    // Konfirmasi sebelum submit
    formUpload.addEventListener('submit', function(e) {
        if (!backupFileInput.files.length) {
            alert('Silakan pilih file backup terlebih dahulu.');
            e.preventDefault();
            return;
        }

        if (!confirm("YAKIN RESTORE DARI FILE UNGGAHAN?\n\nSemua data saat ini akan dihapus permanen.")) {
            e.preventDefault();
        }
    });
});

function confirmAction(action, fileName) {
    let message = (action === 'restore') 
        ? `YAKIN RESTORE DARI FILE INI?\n\nFile: ${fileName}\n\nSemua data sekarang akan terhapus permanen.`
        : `Yakin hapus file backup ini?\n\nFile: ${fileName}`;
    return confirm(message);
}
</script>