<?php
session_start();
require 'config/database.php';
require 'helpers/tanggal_helper.php';

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Include the main header template
include 'templates/header.php';
?>
<main class="content">
    <?php
    // Display success or error messages from GET parameters
    if (isset($_GET['status'])) {
        $status = $_GET['status'];
        $pesan = isset($_GET['pesan']) ? htmlspecialchars($_GET['pesan']) : '';
        if ($status == 'sukses') {
            echo '<div class="alert alert-success">Aksi berhasil dilakukan!</div>';
        } else if ($status == 'gagal') {
            echo '<div class="alert alert-danger">Aksi gagal! ' . $pesan . '</div>';
        }
    }

    // Simple router to include page content based on the 'page' parameter
    $page = $_GET['page'] ?? 'dashboard';
    // Ganti blok $allowed_pages Anda menjadi seperti ini:
    $allowed_pages = [
        'dashboard', 'warga', 'pertemuan', 'pertemuan_detail', 'pertemuan_edit', 'keuangan', 'administrasi', 'transaksi', 
        'iuran', 'iuran_massal', 'rekap_iuran', 'laporan', 'template', 'user', 'pengaturan', 
        'tunggakan', 'kas', 'laporan_tahunan', 'kategori', 'iuran_khusus', 
        'iuran_khusus_detail', 'warga_arsip',  'migrasi', 'backup_restore',
        'laporan_iuran'
    ];
    
    if (in_array($page, $allowed_pages) && file_exists("pages/{$page}.php")) {
        include "pages/{$page}.php";
    } else {
        // Fallback for non-existent pages
        echo "<h2>Halaman Tidak Ditemukan</h2>";
        echo "<p>Maaf, halaman yang Anda cari tidak ada.</p>";
    }
    ?>
</main>
<?php
// Include the main footer template
include 'templates/footer.php';
?>