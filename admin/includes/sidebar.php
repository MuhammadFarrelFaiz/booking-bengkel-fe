<?php
$current_page = basename($_SERVER['PHP_SELF']);
define('IS_ADMIN_PANEL', true);

// Menu items
$menu_items = [
    [
        'title' => 'Dashboard',
        'icon' => 'fas fa-tachometer-alt',
        'url' => BASE_URL . 'admin/dashboard.php',
        'pages' => ['dashboard.php']
    ],
    [
        'title' => 'Manajemen Booking',
        'icon' => 'fas fa-calendar-check',
        'url' => BASE_URL . 'admin/booking.php',
        'pages' => ['booking.php', 'detail-booking.php', 'approve-booking.php', 'tolak-booking.php']
    ],
    [
        'title' => 'Manajemen Layanan',
        'icon' => 'fas fa-tools',
        'url' => BASE_URL . 'admin/layanan.php',
        'pages' => ['layanan.php', 'tambah-layanan.php', 'edit-layanan.php']
    ],
    [
        'title' => 'Manajemen Jadwal',
        'icon' => 'fas fa-clock',
        'url' => BASE_URL . 'admin/pengaturan.php',
        'pages' => ['pengaturan.php', 'proses-pengaturan.php']
    ],

    [
        'title' => 'Manajemen Pelanggan',
        'icon' => 'fas fa-users',
        'url' => BASE_URL . 'admin/customer.php',
        'pages' => ['customer.php', 'detail-customer.php']
    ],
    [
        'title' => 'Laporan',
        'icon' => 'fas fa-chart-bar',
        'url' => BASE_URL . 'admin/laporan.php',
        'pages' => ['laporan.php', 'cetak-laporan.php', 'export-laporan.php']
    ],
];
?>

<!-- Sidebar Overlay for Mobile -->
<div id="sidebarOverlay" onclick="toggleSidebar()" 
     class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

<!-- Admin Sidebar -->
<aside id="adminSidebar" 
       class="fixed left-0 top-0 h-screen w-64 bg-secondary-900 text-white z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
    
    <!-- Logo Section -->
    <div class="p-6 border-b border-secondary-700">
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="flex items-center space-x-3">
            <div class="w-10 h-10 gradient-accent rounded-lg flex items-center justify-center">
                <i class="fas fa-car-side text-white text-lg"></i>
            </div>
            <div>
                <span class="text-lg font-bold">AutoCare</span>
                <span class="block text-xs text-secondary-400">Admin Panel</span>
            </div>
        </a>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="flex-1 py-4 overflow-y-auto">
        <ul class="space-y-1 px-3">
            <?php foreach ($menu_items as $item): ?>
                <?php $is_active = in_array($current_page, $item['pages']); ?>
                <li>
                    <a href="<?= $item['url'] ?>" 
                       class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200
                              <?= $is_active 
                                  ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/30' 
                                  : 'text-secondary-300 hover:bg-secondary-800 hover:text-white' ?>">
                        <i class="<?= $item['icon'] ?> w-5 mr-3"></i>
                        <?= $item['title'] ?>
                        <?php if ($is_active): ?>
                            <div class="ml-auto w-2 h-2 bg-white rounded-full"></div>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    
    <!-- User Section -->
    <div class="p-4 border-t border-secondary-700">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 bg-secondary-700 rounded-full flex items-center justify-center">
                <i class="fas fa-user-shield text-secondary-300"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate">
                    <?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?>
                </p>
                <p class="text-xs text-secondary-400">Administrator</p>
            </div>
        </div>
        <a href="<?= BASE_URL ?>auth/logout.php" 
           class="flex items-center justify-center w-full px-4 py-2 bg-red-600/20 text-red-400 rounded-lg text-sm font-medium hover:bg-red-600 hover:text-white transition-colors">
            <i class="fas fa-sign-out-alt mr-2"></i>
            Logout
        </a>
    </div>
</aside>

<!-- Mobile Header -->
<header class="lg:hidden fixed top-0 left-0 right-0 h-16 bg-secondary-900 text-white z-40 flex items-center px-4 shadow-lg">
    <button onclick="toggleSidebar()" class="p-2 rounded-lg hover:bg-secondary-800 transition-colors">
        <i class="fas fa-bars text-xl"></i>
    </button>
    <a href="<?= BASE_URL ?>admin/dashboard.php" class="flex items-center space-x-2 ml-4">
        <div class="w-8 h-8 gradient-accent rounded-lg flex items-center justify-center">
            <i class="fas fa-car-side text-white"></i>
        </div>
        <span class="font-bold">AutoCare Admin</span>
    </a>
</header>

<!-- Main Content Wrapper -->
<div class="lg:ml-64 pt-16 lg:pt-0 min-h-screen">

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}

// Close sidebar on window resize to desktop
window.addEventListener('resize', function() {
    if (window.innerWidth >= 1024) {
        document.getElementById('adminSidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.add('hidden');
    }
});
</script>
