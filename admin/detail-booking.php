<?php
$page_title = 'Detail Booking';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

cek_login();
cek_admin();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<main class="p-6 lg:p-8">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="booking.php" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Detail Booking</h1>
            </div>
            <p class="text-gray-600">Kode: <span class="font-mono font-semibold text-primary-600" id="header-kode-booking">...</span></p>
        </div>
        <div class="mt-4 md:mt-0 flex items-center gap-3" id="header-status-badge">
            <!-- Badge injected via JS -->
        </div>
    </div>

    <div id="alert-container"></div>
    
    <div id="loading-state" class="text-center py-16">
        <i class="fas fa-spinner fa-spin text-4xl mb-3 text-primary-600"></i>
        <p class="text-gray-500">Memuat detail booking...</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 hidden" id="content-wrapper">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Status Timeline -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100" id="status-timeline-card">
                <h2 class="text-lg font-semibold text-gray-900 mb-6">Status Booking</h2>
                <div class="flex items-center justify-between relative" id="timeline-container">
                    <!-- Timeline injected via JS -->
                </div>
                
                <!-- Update Status Buttons -->
                <div class="mt-8 pt-6 border-t border-gray-100 flex flex-wrap gap-3" id="action-buttons">
                    <!-- Buttons injected via JS -->
                </div>
            </div>
            
            <!-- Services -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Layanan yang Dipesan</h2>
                <div class="space-y-3" id="services-list">
                    <!-- Services injected via JS -->
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                    <span class="text-lg font-semibold text-gray-900">Total</span>
                    <span class="text-2xl font-bold text-primary-600" id="total-harga">...</span>
                </div>
            </div>
            
            <!-- Notes -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hidden" id="notes-card">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Keluhan / Catatan</h2>
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800" id="notes-content">
                    <!-- Notes injected via JS -->
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Customer Info -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Data Customer</h2>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-primary-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-primary-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900" id="cust-nama">...</h3>
                        <p class="text-sm text-gray-500" id="cust-email">...</p>
                    </div>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-3 text-gray-600">
                        <i class="fas fa-phone w-5 text-gray-400"></i>
                        <span id="cust-phone">...</span>
                    </div>
                    <div class="flex items-start gap-3 text-gray-600 hidden" id="cust-addr-container">
                        <i class="fas fa-map-marker-alt w-5 text-gray-400 mt-0.5"></i>
                        <span id="cust-address">...</span>
                    </div>
                </div>
                <a href="#" id="view-cust-profile" class="mt-4 w-full inline-flex items-center justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-sm">
                    <i class="fas fa-user mr-2"></i>Lihat Profil
                </a>
            </div>
            
            <!-- Vehicle Info -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Data Kendaraan</h2>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-car text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900" id="veh-name">...</h3>
                        <p class="text-sm text-gray-500 font-mono" id="veh-plat">...</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Tahun</span>
                        <p class="font-medium text-gray-900" id="veh-year">...</p>
                    </div>
                    <div>
                        <span class="text-gray-500">Warna</span>
                        <p class="font-medium text-gray-900" id="veh-color">...</p>
                    </div>
                </div>
            </div>
            
            <!-- Booking Info -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Info Booking</h2>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tanggal Booking</span>
                        <span class="font-medium text-gray-900" id="info-date">...</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Jam</span>
                        <span class="font-medium text-gray-900" id="info-time">...</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Dibuat pada</span>
                        <span class="font-medium text-gray-900" id="info-created">...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
const urlParams = new URLSearchParams(window.location.search);
const id = urlParams.get('id');

const statusList = ['menunggu', 'dikonfirmasi', 'dikerjakan', 'selesai'];

document.addEventListener('DOMContentLoaded', async function() {
    if (!id) {
        window.location.href = 'booking.php';
        return;
    }
    
    await fetchBookingDetail();
});

async function fetchBookingDetail() {
    try {
        const apiUrl = `${CONFIG.API_BASE_URL}/booking/${id}`;
        
        const res = await fetch(apiUrl, { credentials: 'include' });
        const result = await res.json();
        
        if (result.status === 'success') {
            const data = result.data;
            renderBooking(data);
            document.getElementById('loading-state').classList.add('hidden');
            document.getElementById('content-wrapper').classList.remove('hidden');
        } else {
            showAlert('error', 'Booking tidak ditemukan');
            setTimeout(() => { window.location.href = 'booking.php'; }, 2000);
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Gagal memuat data booking');
    }
}

function renderBooking(data) {
    // Header
    document.getElementById('header-kode-booking').innerText = data.kode_booking;
    document.getElementById('header-status-badge').innerHTML = getStatusBadge(data.status);
    
    // Status Timeline
    renderTimeline(data.status);
    renderActionButtons(data.status, data.id);
    
    if (data.status === 'dibatalkan') {
        document.getElementById('status-timeline-card').classList.add('opacity-50', 'pointer-events-none');
    }

    // Services
    const servicesList = document.getElementById('services-list');
    servicesList.innerHTML = data.services.map(service => `
        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-wrench text-primary-600"></i>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900">${escapeHtml(service.nama_layanan)}</h4>
                    <p class="text-sm text-gray-500">Estimasi: ${service.durasi_menit} menit</p>
                </div>
            </div>
            <span class="font-semibold text-gray-900">${formatRupiah(service.harga)}</span>
        </div>
    `).join('');
    document.getElementById('total-harga').innerText = formatRupiah(data.total_harga);
    
    // Notes
    if (data.keluhan) {
        document.getElementById('notes-card').classList.remove('hidden');
        document.getElementById('notes-content').innerText = data.keluhan;
    }
    
    // Customer Info
    document.getElementById('cust-nama').innerText = data.nama_customer;
    document.getElementById('cust-email').innerText = data.email;
    document.getElementById('cust-phone').innerText = data.no_hp;
    if (data.alamat) {
        document.getElementById('cust-addr-container').classList.remove('hidden');
        document.getElementById('cust-address').innerText = data.alamat;
    }
    document.getElementById('view-cust-profile').href = `detail-customer.php?id=${data.user_id}`;
    
    // Vehicle Info
    document.getElementById('veh-name').innerText = `${data.merk} ${data.tipe}`;
    document.getElementById('veh-plat').innerText = data.plat_nomor;
    document.getElementById('veh-year').innerText = data.tahun || '-';
    document.getElementById('veh-color').innerText = data.warna || '-';
    
    // Booking Info
    document.getElementById('info-date').innerText = formatDate(data.tanggal_booking);
    document.getElementById('info-time').innerText = data.jam_booking;
    document.getElementById('info-created').innerText = formatDateTime(data.created_at);
}

function renderTimeline(currentStatus) {
    const currentIndex = statusList.indexOf(currentStatus);
    const container = document.getElementById('timeline-container');
    
    if (currentStatus === 'dibatalkan') {
        container.innerHTML = `<div class="w-full text-center text-red-600 font-bold p-4">Booking Dibatalkan</div>`;
        return;
    }

    let progressWidth = 0;
    if (currentIndex >= 0) {
        progressWidth = (currentIndex / (statusList.length - 1)) * 100;
    }

    let stepsHtml = statusList.map((status, index) => {
        const isActive = index <= currentIndex;
        const isCurrent = index === currentIndex;
        
        let iconClass = '';
        if (status === 'menunggu') iconClass = 'fa-clock';
        else if (status === 'dikonfirmasi') iconClass = 'fa-check-circle';
        else if (status === 'dikerjakan') iconClass = 'fa-wrench';
        else if (status === 'selesai') iconClass = 'fa-check-double';
        
        if (isActive && !isCurrent) iconClass = 'fa-check';

        return `
            <div class="relative z-10 flex flex-col items-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all
                            ${isActive ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-400'}
                            ${isCurrent ? 'ring-4 ring-primary-100' : ''}">
                    <i class="fas ${iconClass}"></i>
                </div>
                <span class="text-xs mt-2 font-medium ${isActive ? 'text-primary-600' : 'text-gray-400'}">
                    ${status.charAt(0).toUpperCase() + status.slice(1)}
                </span>
            </div>
        `;
    }).join('');

    container.innerHTML = `
        <div class="absolute left-0 right-0 top-5 h-1 bg-gray-200 z-0">
            <div class="h-full bg-primary-500 transition-all duration-500" style="width: ${progressWidth}%"></div>
        </div>
        ${stepsHtml}
    `;
}

function renderActionButtons(status, id) {
    const container = document.getElementById('action-buttons');
    let html = '';
    
    if (status === 'menunggu') {
        html = `
            <button onclick="updateBookingStatus(${id}, 'dikonfirmasi')" 
               class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                <i class="fas fa-check mr-2"></i>Konfirmasi
            </button>
            <button onclick="updateBookingStatus(${id}, 'dibatalkan')" 
               class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                <i class="fas fa-times mr-2"></i>Tolak
            </button>
        `;
    } else if (status === 'dikonfirmasi') {
        html = `
            <button onclick="updateBookingStatus(${id}, 'dikerjakan')" 
               class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg transition-colors">
                <i class="fas fa-wrench mr-2"></i>Mulai Pengerjaan
            </button>
        `;
    } else if (status === 'dikerjakan') {
        html = `
            <button onclick="updateBookingStatus(${id}, 'selesai')" 
               class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                <i class="fas fa-check-double mr-2"></i>Selesaikan
            </button>
        `;
    }
    
    container.innerHTML = html;
}

async function updateBookingStatus(id, status) {
    let confirmMsg = `Yakin ingin mengubah status booking menjadi ${status}?`;
    if (status === 'dibatalkan') confirmMsg = 'Yakin ingin menolak/membatalkan booking ini?';
    
    if (!confirm(confirmMsg)) return;

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/booking/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            credentials: 'include',
            body: JSON.stringify({ status: status })
        });
        const result = await response.json();

        if (result.status === 'success') {
            showAlert('success', result.message);
            fetchBookingDetail(); // Refresh data
        } else {
            showAlert('error', result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Gagal memperbarui status');
    }
}

function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
}

function formatDate(dateString) {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

function formatDateTime(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

function getStatusBadge(status) {
    const styles = {
        'menunggu': 'bg-yellow-100 text-yellow-800',
        'dikonfirmasi': 'bg-blue-100 text-blue-800',
        'dikerjakan': 'bg-purple-100 text-purple-800',
        'selesai': 'bg-green-100 text-green-800',
        'dibatalkan': 'bg-red-100 text-red-800'
    };
    const icon = {
        'menunggu': 'clock',
        'dikonfirmasi': 'check-circle',
        'dikerjakan': 'wrench',
        'selesai': 'check-double',
        'dibatalkan': 'times-circle'
    };
    
    return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ${styles[status] || 'bg-gray-100 text-gray-800'}">
        <i class="fas fa-${icon[status] || 'info-circle'} mr-1"></i>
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
    
    container.scrollIntoView({ behavior: 'smooth', block: 'start' });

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
