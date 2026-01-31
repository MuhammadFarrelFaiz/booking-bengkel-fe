<?php
$page_title = 'Dashboard Admin';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

cek_login();
cek_admin();


// Local Admin Includes
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<!-- Main Content -->
<main class="p-6 lg:p-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-1">Selamat datang kembali, <?= htmlspecialchars($_SESSION['nama']) ?>!</p>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Today's Booking -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                </div>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Hari Ini</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900" id="stat-booking-day">...</h3>
            <p class="text-gray-500 text-sm">Booking Hari Ini</p>
        </div>
        
        <!-- This Week -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-week text-green-600 text-xl"></i>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">Minggu Ini</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900" id="stat-booking-week">...</h3>
            <p class="text-gray-500 text-sm">Booking Minggu Ini</p>
        </div>
        
        <!-- This Month -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-purple-600 text-xl"></i>
                </div>
                <span class="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-full">Bulan Ini</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900" id="stat-booking-month">...</h3>
            <p class="text-gray-500 text-sm">Booking Bulan Ini</p>
        </div>
        
        <!-- Revenue -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-amber-600 text-xl"></i>
                </div>
                <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Pendapatan</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900" id="stat-revenue">...</h3>
            <p class="text-gray-500 text-sm">Pendapatan Bulan Ini</p>
        </div>
    </div>
    
    <!-- Second Row Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Pending Bookings -->
        <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm mb-1">Menunggu Konfirmasi</p>
                    <h3 class="text-4xl font-bold" id="stat-pending">...</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-hourglass-half text-3xl"></i>
                </div>
            </div>
            <a href="booking.php?status=menunggu" class="inline-flex items-center mt-4 text-white/90 hover:text-white text-sm">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <!-- Available Slots Today -->
        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm mb-1">Slot Tersedia Hari Ini</p>
                    <h3 class="text-4xl font-bold" id="stat-slots">...</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-clock text-3xl"></i>
                </div>
            </div>
            <a href="pengaturan.php" class="inline-flex items-center mt-4 text-white/90 hover:text-white text-sm">
                Atur Jadwal <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <!-- Total Customers -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm mb-1">Total Pelanggan</p>
                    <h3 class="text-4xl font-bold" id="stat-customers">...</h3>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-users text-3xl"></i>
                </div>
            </div>
            <a href="customer.php" class="inline-flex items-center mt-4 text-white/90 hover:text-white text-sm">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
    
    <div class="grid grid-cols-1 gap-8">
        <!-- Recent Bookings -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-gray-900">Booking Terbaru</h2>
                <a href="booking.php" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="space-y-4" id="recent-bookings-list">
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-spinner fa-spin text-4xl mb-3"></i>
                    <p>Memuat data...</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', fetchDashboardStats);

async function fetchDashboardStats() {
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/dashboard/stats`, { credentials: 'include' });
        const result = await response.json();
        
        if (result.status === 'success') {
            const data = result.data;
            
            // Update Stats
            document.getElementById('stat-booking-day').innerText = data.booking_hari_ini;
            document.getElementById('stat-booking-week').innerText = data.booking_minggu_ini;
            document.getElementById('stat-booking-month').innerText = data.booking_bulan_ini;
            document.getElementById('stat-revenue').innerText = formatRupiah(data.pendapatan_bulan_ini);
            document.getElementById('stat-pending').innerText = data.booking_pending;
            document.getElementById('stat-slots').innerText = data.total_slots;
            document.getElementById('stat-customers').innerText = data.total_customer;
            
            // Update Recent Bookings
            const listContainer = document.getElementById('recent-bookings-list');
            if (data.recent_bookings.length === 0) {
                listContainer.innerHTML = `
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-3"></i>
                        <p>Belum ada booking</p>
                    </div>`;
            } else {
                listContainer.innerHTML = data.recent_bookings.map(booking => `
                    <a href="detail-booking.php?id=${booking.id}" 
                       class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors block">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-car text-primary-600"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">${escapeHtml(booking.nama_customer)}</h4>
                                <p class="text-sm text-gray-500">
                                    ${escapeHtml(booking.merk + ' ' + booking.tipe)} • 
                                    ${new Date(booking.tanggal_booking).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
                                </p>
                            </div>
                        </div>
                        ${getStatusBadge(booking.status)}
                    </a>
                `).join('');
            }
        } else {
            console.error('Failed to load stats:', result.message);
        }
    } catch (error) {
        console.error('Error fetching stats:', error);
    }
}

function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
}

function getStatusBadge(status) {
    const badges = {
        'menunggu': '<span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"><i class="fas fa-clock mr-1"></i>Menunggu</span>',
        'dikonfirmasi': '<span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800"><i class="fas fa-check mr-1"></i>Dikonfirmasi</span>',
        'dikerjakan': '<span class="px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800"><i class="fas fa-tools mr-1"></i>Dikerjakan</span>',
        'selesai': '<span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i>Selesai</span>',
        'batal': '<span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800"><i class="fas fa-times mr-1"></i>Batal</span>'
    };
    return badges[status] || '<span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">' + status + '</span>';
}

function escapeHtml(text) {
    if (!text) return '';
    return text.toString()
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
