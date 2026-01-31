<?php
$page_title = 'Dashboard';
session_start();

// Simple Auth Check (Hybrid)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

// We still include backend header/navbar to maintain layout consistency for now
// In a full decoupling, these would be converted to JS components or static HTML includes
require_once __DIR__ . '/../config.php'; 
// Note: header.php requires config.php, so we might not need to include it explicitly if header does, 
// but header.php uses __DIR__ relative path so it should be fine.
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<!-- Config JS -->
<script src="../../assets/js/config.js"></script>

<main class="max-w-7xl mx-auto px-4 py-8">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-3xl p-8 mb-8 relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full"></div>
            <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-white/5 rounded-full"></div>
        </div>
        <div class="relative">
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
                Selamat Datang, <span id="userName"><?= htmlspecialchars($_SESSION['nama']) ?></span>! 👋
            </h1>
            <p class="text-white/80 mb-6">
                Kelola booking dan kendaraan Anda dengan mudah
            </p>
            <a href="booking-baru.php" 
               class="inline-flex items-center px-6 py-3 bg-white text-primary-600 font-semibold rounded-xl hover:bg-gray-100 transition-colors">
                <i class="fas fa-calendar-plus mr-2"></i>
                Booking Sekarang
            </a>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8" id="statsContainer">
        <!-- Stats will be populated by JS -->
        <div class="animate-pulse bg-white rounded-2xl p-5 shadow-sm border border-gray-100 h-32"></div>
        <div class="animate-pulse bg-white rounded-2xl p-5 shadow-sm border border-gray-100 h-32"></div>
        <div class="animate-pulse bg-white rounded-2xl p-5 shadow-sm border border-gray-100 h-32"></div>
        <div class="animate-pulse bg-white rounded-2xl p-5 shadow-sm border border-gray-100 h-32"></div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Active Bookings -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-gray-900">Booking Aktif</h2>
                    <a href="riwayat-booking.php" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <div id="activeBookingsList" class="space-y-4">
                     <!-- Loading State -->
                     <div class="animate-pulse flex p-4 bg-gray-50 rounded-xl">
                        <div class="flex-1 space-y-3">
                            <div class="h-4 bg-gray-200 rounded w-1/4"></div>
                            <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                        </div>
                     </div>
                </div>
            </div>
        </div>
        
        <!-- Services Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Layanan Tersedia</h2>
                <div id="servicesList" class="space-y-3">
                     <!-- Loading State -->
                     <div class="h-10 bg-gray-50 rounded-lg animate-pulse"></div>
                     <div class="h-10 bg-gray-50 rounded-lg animate-pulse"></div>
                     <div class="h-10 bg-gray-50 rounded-lg animate-pulse"></div>
                </div>
                <a href="booking-baru.php" class="mt-4 w-full inline-flex items-center justify-center px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
                    <i class="fas fa-calendar-plus mr-2"></i>Booking Sekarang
                </a>
            </div>
            
            <!-- Info Card -->
            <div class="bg-gradient-to-br from-secondary-800 to-secondary-900 rounded-2xl p-6 text-white">
                <h3 class="font-semibold mb-4">Info Bengkel</h3>
                <div class="space-y-3 text-sm" id="workshopInfo">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-clock text-amber-400"></i>
                        <span>Senin-Jumat: 08:00-17:00</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-phone text-green-400"></i>
                        <span id="workshopPhone">Loading...</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-red-400 mt-0.5"></i>
                        <span id="workshopAddress" class="text-white/80">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/dashboard/customer`, { credentials: 'include' });
        if (!response.ok) throw new Error('Gagal memuat data dashboard');
        
        const data = await response.json();
        const stats = data.stats;
        const bookings = data.active_bookings;
        const services = data.services;
        const settings = data.settings;

        // Render Stats
        document.getElementById('statsContainer').innerHTML = `
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mb-3">
                    <i class="fas fa-calendar-check text-blue-600"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900">${stats.total_booking}</div>
                <div class="text-sm text-gray-500">Total Booking</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center mb-3">
                    <i class="fas fa-hourglass-half text-amber-600"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900">${stats.booking_aktif}</div>
                <div class="text-sm text-gray-500">Booking Aktif</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center mb-3">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900">${stats.booking_selesai}</div>
                <div class="text-sm text-gray-500">Selesai</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center mb-3">
                    <i class="fas fa-car text-purple-600"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900">${stats.jumlah_kendaraan}</div>
                <div class="text-sm text-gray-500">Kendaraan</div>
            </div>
        `;

        // Render Active Bookings
        const bookingsList = document.getElementById('activeBookingsList');
        if (bookings.length === 0) {
            bookingsList.innerHTML = `
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-times text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-gray-900 font-medium mb-1">Tidak ada booking aktif</h3>
                    <p class="text-gray-500 text-sm mb-4">Booking layanan bengkel sekarang</p>
                    <a href="booking-baru.php" class="inline-flex items-center text-primary-600 hover:text-primary-700 text-sm font-medium">
                        <i class="fas fa-plus mr-2"></i>Buat Booking Baru
                    </a>
                </div>
            `;
        } else {
            bookingsList.innerHTML = bookings.map(booking => {
                // Formatting Date & Time
                const date = new Date(booking.tanggal_booking).toLocaleDateString('id-ID', {
                    day: 'numeric', month: 'long', year: 'numeric'
                });
                const time = booking.jam_booking.substring(0, 5); // HH:MM

                // Use simple raw output for now or replicate PHP helper badge logic
                let badgeClass = 'bg-gray-100 text-gray-800';
                if(booking.status === 'menunggu') badgeClass = 'bg-amber-100 text-amber-800';
                if(booking.status === 'dikonfirmasi') badgeClass = 'bg-blue-100 text-blue-800';
                if(booking.status === 'dikerjakan') badgeClass = 'bg-purple-100 text-purple-800';
                
                return `
                    <a href="detail-booking.php?id=${booking.id}" 
                       class="block p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <span class="font-mono text-sm text-primary-600">${booking.kode_booking}</span>
                                <h4 class="font-medium text-gray-900">
                                    ${booking.merk} ${booking.tipe}
                                </h4>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium ${badgeClass}">
                                ${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}
                            </span>
                        </div>
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-calendar mr-1"></i>${date}</span>
                            <span><i class="fas fa-clock mr-1"></i>${time}</span>
                        </div>
                    </a>
                `;
            }).join('');
        }

        // Render Services
        const servicesList = document.getElementById('servicesList');
        servicesList.innerHTML = services.map(svc => `
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-wrench text-primary-600 text-sm"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-900">${svc.nama_layanan}</span>
                </div>
                <span class="text-sm text-primary-600 font-semibold">
                    Rp ${parseInt(svc.harga).toLocaleString('id-ID')}
                </span>
            </div>
        `).join('');

        // Render Workshop Info
        if(settings) {
            document.getElementById('workshopPhone').textContent = settings.no_telp || '021-12345678';
            document.getElementById('workshopAddress').textContent = settings.alamat_bengkel || 'Jakarta';
        }

    } catch (error) {
        console.error('Error:', error);
        // Optional: Show error state in UI
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

