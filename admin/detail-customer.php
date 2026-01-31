<?php
$page_title = 'Detail Pelanggan';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

cek_login();
cek_admin();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<main class="p-6 lg:p-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <a href="customer.php" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Detail Pelanggan</h1>
        </div>
    </div>
    
    <div id="alert-container"></div>

    <div id="loading-state" class="text-center py-16">
        <i class="fas fa-spinner fa-spin text-4xl mb-3 text-primary-600"></i>
        <p class="text-gray-500">Memuat data pelanggan...</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 hidden" id="content-wrapper">
        <!-- Customer Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user text-primary-600 text-3xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900" id="cust-name">...</h2>
                    <p class="text-gray-500" id="cust-email">...</p>
                    <div id="cust-status-badge"></div>
                </div>
                
                <div class="space-y-4 text-sm">
                    <div class="flex items-center gap-3 text-gray-600">
                        <i class="fas fa-phone w-5 text-gray-400"></i>
                        <span id="cust-phone">...</span>
                    </div>
                    <div class="flex items-start gap-3 text-gray-600">
                        <i class="fas fa-map-marker-alt w-5 text-gray-400 mt-0.5"></i>
                        <span id="cust-address">...</span>
                    </div>
                    <div class="flex items-center gap-3 text-gray-600">
                        <i class="fas fa-calendar w-5 text-gray-400"></i>
                        <span id="cust-joined">...</span>
                    </div>
                </div>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 text-center">
                    <div class="text-2xl font-bold text-primary-600" id="stat-total-booking">...</div>
                    <div class="text-sm text-gray-500">Total Booking</div>
                </div>
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 text-center">
                    <div class="text-lg font-bold text-primary-600" id="stat-total-spending">...</div>
                    <div class="text-sm text-gray-500">Total Transaksi</div>
                </div>
            </div>
            
            <!-- Vehicles -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Kendaraan</h3>
                <div id="vehicles-list" class="space-y-3">
                     <!-- Vehicles injected via JS -->
                </div>
            </div>
        </div>
        
        <!-- Booking History -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Riwayat Booking</h3>
                <div id="bookings-list" class="space-y-4">
                    <!-- Bookings injected via JS -->
                </div>
            </div>
        </div>
    </div>
</main>

<script>
const urlParams = new URLSearchParams(window.location.search);
const id = urlParams.get('id');

document.addEventListener('DOMContentLoaded', async function() {
    if (!id) {
        window.location.href = 'customer.php';
        return;
    }
    
    await fetchCustomerDetail();
});

async function fetchCustomerDetail() {
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/customers/detail/${id}`);
        const result = await response.json();
        
        if (result.status === 'success') {
            const data = result.data;
            renderCustomer(data);
            document.getElementById('loading-state').classList.add('hidden');
            document.getElementById('content-wrapper').classList.remove('hidden');
        } else {
            showAlert('error', 'Pelanggan tidak ditemukan');
            setTimeout(() => { window.location.href = 'customer.php'; }, 2000);
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Gagal memuat data pelanggan');
    }
}

function renderCustomer(data) {
    const cust = data.customer;
    const stats = data.stats;
    const vehicles = data.vehicles;
    const bookings = data.bookings;

    // Customer Info
    document.getElementById('cust-name').innerText = cust.nama;
    document.getElementById('cust-email').innerText = cust.email;
    document.getElementById('cust-phone').innerText = cust.no_hp || '-';
    document.getElementById('cust-address').innerText = cust.alamat || '-';
    document.getElementById('cust-joined').innerText = 'Bergabung: ' + formatDate(cust.created_at);
    
    document.getElementById('cust-status-badge').innerHTML = cust.status === 'aktif' ? 
        `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2"><i class="fas fa-check-circle mr-1"></i>Aktif</span>` :
        `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 mt-2"><i class="fas fa-ban mr-1"></i>Diblokir</span>`;

    // Stats
    document.getElementById('stat-total-booking').innerText = stats.total_booking;
    document.getElementById('stat-total-spending').innerText = formatRupiah(stats.total_spending);

    // Vehicles
    const vehContainer = document.getElementById('vehicles-list');
    if(vehicles.length === 0) {
        vehContainer.innerHTML = `<p class="text-gray-500 text-sm">Belum ada kendaraan terdaftar</p>`;
    } else {
        vehContainer.innerHTML = vehicles.map(k => `
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-car text-blue-600"></i>
                </div>
                <div>
                    <div class="font-medium text-gray-900">${escapeHtml(k.merk)} ${escapeHtml(k.tipe)}</div>
                    <div class="text-sm text-gray-500">${escapeHtml(k.plat_nomor)}</div>
                </div>
            </div>
        `).join('');
    }

    // Bookings
    const bookingContainer = document.getElementById('bookings-list');
    if(bookings.length === 0) {
        bookingContainer.innerHTML = `
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-times text-gray-400 text-2xl"></i>
                </div>
                <p class="text-gray-500">Belum ada riwayat booking</p>
            </div>
        `;
    } else {
        bookingContainer.innerHTML = bookings.map(booking => `
            <a href="detail-booking.php?id=${booking.id}" 
               class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-car text-primary-600"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm text-primary-600">${escapeHtml(booking.kode_booking)}</span>
                        </div>
                        <p class="text-sm text-gray-500">
                            ${escapeHtml(booking.merk)} ${escapeHtml(booking.tipe)} • 
                            ${formatDate(booking.tanggal_booking)}
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    ${getStatusBadge(booking.status)}
                    <div class="text-sm font-semibold text-gray-900 mt-1">${formatRupiah(booking.total_harga)}</div>
                </div>
            </a>
        `).join('');
    }
}

function formatDate(dateString) {
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
}

function getStatusBadge(status) {
    const styles = {
        'menunggu': 'bg-yellow-100 text-yellow-800',
        'dikonfirmasi': 'bg-blue-100 text-blue-800',
        'dikerjakan': 'bg-purple-100 text-purple-800',
        'selesai': 'bg-green-100 text-green-800',
        'dibatalkan': 'bg-red-100 text-red-800'
    };
    return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ${styles[status] || 'bg-gray-100 text-gray-800'}">
        ${status.charAt(0).toUpperCase() + status.slice(1)}
    </span>`;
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

function showAlert(type, message) {
    const container = document.getElementById('alert-container');
    const color = type === 'success' ? 'green' : 'red';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    
    container.innerHTML = `
        <div class="bg-${color}-50 border-l-4 border-${color}-500 text-${color}-700 p-4 rounded-lg mb-4 flex items-center shadow-sm animate-fade-in-down">
            <i class="fas fa-${icon} mr-3"></i>
            <p>${message}</p>
        </div>
    `;
    
    setTimeout(() => {
        container.innerHTML = '';
    }, 5000);
}
</script>

<style>
@keyframes fade-in-down {
    0% { opacity: 0; transform: translateY(-10px); }
    100% { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-down {
    animation: fade-in-down 0.3s ease-out;
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
