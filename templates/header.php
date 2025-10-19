<main class="content">
    <button id="sidebar-toggle" class="btn-icon" title="Tutup/Buka Menu">
        <i class="fas fa-bars"></i>
    </button>
<?php
// Tentukan halaman aktif dan menu induknya
$currentPage = $_GET['page'] ?? 'dashboard';
$parentPage = null; 
$parentPageText = null;

// Definisikan struktur menu untuk menentukan induk
$menuGroups = [
    'keuangan' => [
        'text' => 'Menu Keuangan',
        'pages' => ['transaksi', 'iuran', 'rekap_iuran', 'iuran_khusus', 'iuran_khusus_detail', 'tunggakan', 'laporan', 'laporan_tahunan']
    ],
    'administrasi' => [
        'text' => 'Menu Administrasi',
        'pages' => ['kas', 'kategori', 'template', 'migrasi', 'user', 'pengaturan', 'backup_restore']
    ]
];

// Cari induk dari halaman saat ini
foreach ($menuGroups as $groupName => $groupData) {
    if (in_array($currentPage, $groupData['pages'])) {
        $parentPage = $groupName;
        $parentPageText = $groupData['text'];
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($PENGATURAN['nama_aplikasi'] ?? 'SIKeu-RT'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <nav class="sidebar">
            <div class="sidebar-header">
            <div class="sidebar-header">
                <h3><?php echo htmlspecialchars($PENGATURAN['nama_aplikasi'] ?? 'SIKeu-RT'); ?></h3>
                <p><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></p>
            </div>
            <ul class="menu-list">
                <li><a href="index.php?page=dashboard" class="<?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt fa-fw"></i> Dashboard</a></li>
                <li><a href="index.php?page=warga" class="<?php echo ($currentPage == 'warga') ? 'active' : ''; ?>"><i class="fas fa-users fa-fw"></i> Data Warga</a></li>
                <li><a href="index.php?page=pertemuan" class="<?php echo ($currentPage == 'pertemuan') ? 'active' : ''; ?>"><i class="fas fa-calendar-check fa-fw"></i> Pertemuan Warga</a></li>
                <li><a href="index.php?page=keuangan" class="<?php echo ($currentPage == 'keuangan' || $parentPage == 'keuangan') ? 'active' : ''; ?>"><i class="fas fa-wallet fa-fw"></i> Keuangan</a></li>
                <li><a href="index.php?page=administrasi" class="<?php echo ($currentPage == 'administrasi' || $parentPage == 'administrasi') ? 'active' : ''; ?>"><i class="fas fa-cogs fa-fw"></i> Administrasi</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt fa-fw"></i> Logout</a></li>
            </ul>
        </nav>