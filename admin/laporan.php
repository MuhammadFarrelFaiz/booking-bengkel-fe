<?php
$page_title = 'Laporan';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

cek_login();
cek_admin();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<main class="p-6 lg:p-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Laporan</h1>
            <p class="text-gray-600 mt-1">Analisis dan laporan bengkel</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3">
            <button onclick="printReport()" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
        </div>
    </div>
    
    <div id="alert-container"></div>
    
    <!-- Period Filter -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
        <form id="filter-form" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Periode Cepat</label>
                <div class="flex gap-2">
                    <button type="button" onclick="setPeriod('hari')" id="btn-hari" class="period-btn px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-600 hover:bg-gray-200">
                        Hari Ini
                    </button>
                    <button type="button" onclick="setPeriod('minggu')" id="btn-minggu" class="period-btn px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-600 hover:bg-gray-200">
                        Minggu Ini
                    </button>
                    <button type="button" onclick="setPeriod('bulan')" id="btn-bulan" class="period-btn px-4 py-2 rounded-lg text-sm font-medium bg-primary-600 text-white">
                        Bulan Ini
                    </button>
                </div>
            </div>
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date"
                       class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
            </div>
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date"
                       class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
            </div>
            <button type="submit" class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-xl transition-colors">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </form>
    </div>
    
    <div id="loading-state" class="hidden text-center py-16">
        <i class="fas fa-spinner fa-spin text-4xl mb-3 text-primary-600"></i>
        <p class="text-gray-500">Memuat laporan...</p>
    </div>

    <div id="report-content">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-900" id="stat-total">...</h3>
                <p class="text-gray-500 text-sm">Total Booking</p>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-double text-green-600 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-900" id="stat-selesai">...</h3>
                <p class="text-gray-500 text-sm">Booking Selesai</p>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-900" id="stat-batal">...</h3>
                <p class="text-gray-500 text-sm">Booking Dibatalkan</p>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-amber-600 text-xl"></i>
                    </div>
                </div>
                <h3 class="text-2xl font-bold text-gray-900" id="stat-pendapatan">...</h3>
                <p class="text-gray-500 text-sm">Total Pendapatan</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 gap-8">
            <!-- Popular Services -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900 mb-6">Layanan Terpopuler</h2>
                <div id="popular-services-list" class="space-y-4">
                     <!-- Injected via JS -->
                </div>
                <div id="popular-services-empty" class="hidden text-gray-500 text-center py-8">Belum ada data</div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Set default period to month
    setPeriod('bulan');
    fetchReport();

    document.getElementById('filter-form').addEventListener('submit', (e) => {
        e.preventDefault();
        // Reset active buttons when manual filter
        document.querySelectorAll('.period-btn').forEach(btn => {
            btn.classList.remove('bg-primary-600', 'text-white');
            btn.classList.add('bg-gray-100', 'text-gray-600');
        });
        fetchReport();
    });
});

function setPeriod(type) {
    const today = new Date();
    let start, end;

    if (type === 'hari') {
        start = today.toISOString().split('T')[0];
        end = today.toISOString().split('T')[0];
    } else if (type === 'minggu') {
        const first = today.getDate() - today.getDay() + 1; // Monday
        const last = first + 6; // Sunday
        
        const firstDay = new Date(today.setDate(first));
        const lastDay = new Date(today.setDate(last));
        
        start = firstDay.toISOString().split('T')[0];
        end = lastDay.toISOString().split('T')[0];
    } else if (type === 'bulan') {
        start = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
        end = new Date(today.getFullYear(), today.getMonth() + 1, 0).toISOString().split('T')[0];
    }

    document.getElementById('start_date').value = start;
    document.getElementById('end_date').value = end;

    // UI Update
    document.querySelectorAll('.period-btn').forEach(btn => {
        btn.classList.remove('bg-primary-600', 'text-white');
        btn.classList.add('bg-gray-100', 'text-gray-600');
    });
    const activeBtn = document.getElementById('btn-' + type);
    if(activeBtn) {
        activeBtn.classList.remove('bg-gray-100', 'text-gray-600');
        activeBtn.classList.add('bg-primary-600', 'text-white');
    }
    
    // Auto fetch when preset clicked
    fetchReport();
}

async function fetchReport() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    const loading = document.getElementById('loading-state');
    const content = document.getElementById('report-content');
    
    loading.classList.remove('hidden');
    content.classList.add('hidden');

    try {
        const params = new URLSearchParams({ start_date: startDate, end_date: endDate });
        const response = await fetch(`${CONFIG.API_BASE_URL}/reports?${params}`, { credentials: 'include' });
        const result = await response.json();

        if (result.status === 'success') {
            renderReport(result.data);
            loading.classList.add('hidden');
            content.classList.remove('hidden');
        } else {
            showAlert('error', 'Gagal memuat laporan');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan sistem');
    }
}

function renderReport(data) {
    const stats = data.stats;
    const services = data.popular_services;

    // Stats
    document.getElementById('stat-total').innerText = stats.total;
    document.getElementById('stat-selesai').innerText = stats.selesai;
    document.getElementById('stat-batal').innerText = stats.batal;
    document.getElementById('stat-pendapatan').innerText = formatRupiah(stats.pendapatan);

    // Services
    const list = document.getElementById('popular-services-list');
    const empty = document.getElementById('popular-services-empty');

    if (services.length === 0) {
        list.innerHTML = '';
        empty.classList.remove('hidden');
    } else {
        empty.classList.add('hidden');
        list.innerHTML = services.map((service, index) => {
            const badgeClass = index === 0 ? 'bg-amber-100 text-amber-600' : (index === 1 ? 'bg-gray-200 text-gray-600' : 'bg-amber-50 text-amber-500');
            return `
                <div class="flex items-center gap-4">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold ${badgeClass}">
                        ${index + 1}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-gray-900">${escapeHtml(service.nama_layanan)}</span>
                            <span class="text-sm text-gray-500">${service.jumlah}x</span>
                        </div>
                        <div class="text-sm text-primary-600 font-medium">${formatRupiah(service.total_harga)}</div>
                    </div>
                </div>
            `;
        }).join('');
    }
}

function printReport() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    window.open(`cetak-laporan.php?tanggal_mulai=${startDate}&tanggal_akhir=${endDate}`, '_blank');
}

function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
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
    }, 3000);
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
