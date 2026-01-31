<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Customer Navbar -->
<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="<?= BASE_URL ?>customer/dashboard.php" class="flex items-center space-x-2">
                <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center">
                    <i class="fas fa-car-side text-white text-lg"></i>
                </div>
                <span class="text-xl font-bold text-secondary-800">AutoCare</span>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="<?= BASE_URL ?>customer/dashboard.php" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
                          <?= $current_page == 'dashboard.php' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
                <a href="<?= BASE_URL ?>customer/booking-baru.php" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
                          <?= $current_page == 'booking-baru.php' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i class="fas fa-calendar-plus mr-2"></i>Booking Baru
                </a>
                <a href="<?= BASE_URL ?>customer/riwayat-booking.php" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
                          <?= $current_page == 'riwayat-booking.php' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i class="fas fa-history mr-2"></i>Riwayat
                </a>
                <a href="<?= BASE_URL ?>customer/kendaraan.php" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
                          <?= $current_page == 'kendaraan.php' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' ?>">
                    <i class="fas fa-car mr-2"></i>Kendaraan
                </a>
            </div>
            
            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                <!-- User Dropdown -->
                <div class="relative" id="userDropdown">
                    <button onclick="toggleUserMenu()" 
                            class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-primary-600"></i>
                        </div>
                        <span class="hidden md:block text-sm font-medium text-gray-700">
                            <?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?>
                        </span>
                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-2 fade-in">
                        <a href="<?= BASE_URL ?>customer/profile.php" 
                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-user-circle w-5 text-gray-400"></i>
                            Profil Saya
                        </a>
                        <a href="<?= BASE_URL ?>customer/ganti-password.php" 
                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-key w-5 text-gray-400"></i>
                            Ganti Password
                        </a>
                        <hr class="my-2 border-gray-100">
                        <a href="<?= BASE_URL ?>auth/logout.php" 
                           class="flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            Logout
                        </a>
                    </div>
                </div>
                
                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                    <i class="fas fa-bars text-gray-600"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden pb-4 border-t border-gray-100 mt-2 pt-4">
            <a href="<?= BASE_URL ?>customer/dashboard.php" 
               class="block px-4 py-3 rounded-lg text-sm font-medium
                      <?= $current_page == 'dashboard.php' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' ?>">
                <i class="fas fa-home mr-3 w-5"></i>Dashboard
            </a>
            <a href="<?= BASE_URL ?>customer/booking-baru.php" 
               class="block px-4 py-3 rounded-lg text-sm font-medium
                      <?= $current_page == 'booking-baru.php' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' ?>">
                <i class="fas fa-calendar-plus mr-3 w-5"></i>Booking Baru
            </a>
            <a href="<?= BASE_URL ?>customer/riwayat-booking.php" 
               class="block px-4 py-3 rounded-lg text-sm font-medium
                      <?= $current_page == 'riwayat-booking.php' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' ?>">
                <i class="fas fa-history mr-3 w-5"></i>Riwayat Booking
            </a>
            <a href="<?= BASE_URL ?>customer/kendaraan.php" 
               class="block px-4 py-3 rounded-lg text-sm font-medium
                      <?= $current_page == 'kendaraan.php' ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' ?>">
                <i class="fas fa-car mr-3 w-5"></i>Kendaraan Saya
            </a>
        </div>
    </div>
</nav>

<script>
function toggleUserMenu() {
    document.getElementById('userMenu').classList.toggle('hidden');
}

function toggleMobileMenu() {
    document.getElementById('mobileMenu').classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('userDropdown');
    const menu = document.getElementById('userMenu');
    if (dropdown && !dropdown.contains(e.target)) {
        menu.classList.add('hidden');
    }
});
</script>
