
<?php
// Tentukan halaman aktif sebelum memanggil file ini.
// Contoh: $activePage = 'dashboard';

$activePage = $activePage ?? '';

$menuItems = [
    'dashboard' => [
        'label' => 'Dashboard',
        'url' => 'dashboard.php'
    ],
    'cari_lowongan' => [
        'label' => 'Cari Lowongan',
        'url' => 'cari_lowongan.php'
    ],
    'lamaran_saya' => [
        'label' => 'Lamaran Saya',
        'url' => 'lamaran_saya.php'
    ],
    'lowongan_disimpan' => [
        'label' => 'Lowongan Disimpan',
        'url' => 'lowongan_disimpan.php'
    ],
    'profile' => [
        'label' => 'Profil Saya',
        'url' => 'profile.php'
    ]
];
?>

<aside class="sidebar">

    <a href="dashboard.php" class="brand">
        <img src="../assets/images/logo-uajy.jpg" alt="Logo UAJY" />
        <span>CareerMap</span>
    </a>

    <div class="role-label">MAHASISWA</div>

    <nav class="navigation">
        <?php foreach ($menuItems as $key => $item): ?>
            <a
                href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>"
                class="nav-link <?php echo $activePage === $key ? 'active' : ''; ?>"
                <?php echo $activePage === $key ? 'aria-current="page"' : ''; ?>
            >
                <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">

       <a
    href="index.php"
    class="nav-link <?php echo $activePage === 'bantuan' ? 'active' : ''; ?>"
    <?php echo $activePage === 'bantuan' ? 'aria-current="page"' : ''; ?>
>
    Bantuan &amp; Pusat Dukungan
</a>

        <a href="../auth/logout.php" class="logout">
            Keluar
        </a>

    </div>

</aside>
