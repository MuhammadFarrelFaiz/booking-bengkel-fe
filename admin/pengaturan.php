<?php
$page_title = 'Pengaturan Jadwal';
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
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Pengaturan Jadwal</h1>
        <p class="text-gray-600 mt-1">Atur jam operasional, slot waktu, dan tanggal libur</p>
    </div>
    
    <div id="alert-container"></div>
    
    <div id="loading-state" class="text-center py-16">
        <i class="fas fa-spinner fa-spin text-4xl mb-3 text-primary-600"></i>
        <p class="text-gray-500">Memuat pengaturan...</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 hidden" id="content-wrapper">
        <!-- Operating Hours -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">
                <i class="fas fa-clock text-primary-600 mr-2"></i>Jam Operasional
            </h2>
            <form id="hours-form" class="space-y-4">
                 <div id="hours-container" class="space-y-4"></div>
                <button type="submit" class="mt-6 w-full px-4 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
                    <i class="fas fa-save mr-2"></i>Simpan Jam Operasional
                </button>
            </form>
        </div>
        
        <!-- Time Slots -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">
                <i class="fas fa-list text-primary-600 mr-2"></i>Slot Waktu Booking
            </h2>
            <form id="slots-form" class="space-y-3">
                 <div id="slots-container" class="space-y-3 max-h-80 overflow-y-auto"></div>
                <button type="submit" class="mt-6 w-full px-4 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
                    <i class="fas fa-save mr-2"></i>Simpan Slot Waktu
                </button>
            </form>
        </div>
        
        <!-- Holidays -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-calendar-times text-red-500 mr-2"></i>Tanggal Libur
                </h2>
            </div>
            
            <form id="holiday-form" class="flex flex-wrap gap-4 p-4 bg-gray-50 rounded-xl mb-6">
                <div class="flex-1 min-w-48">
                    <input type="date" name="tanggal" required id="holiday-date" min="<?= date('Y-m-d') ?>"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                <div class="flex-1 min-w-48">
                    <input type="text" name="keterangan" id="holiday-desc" placeholder="Keterangan (opsional)"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                <button type="submit" class="px-6 py-2.5 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>Tambah
                </button>
            </form>
            
            <div id="holidays-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                 <!-- Holidays injected via JS -->
            </div>
            <div id="holidays-empty" class="hidden text-gray-500 text-center py-8">Belum ada tanggal libur yang dijadwalkan</div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', fetchSettings);

async function fetchSettings() {
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/settings`, { credentials: 'include' });
        const result = await response.json();
        
        if (result.status === 'success') {
            renderSettings(result.data);
            document.getElementById('loading-state').classList.add('hidden');
            document.getElementById('content-wrapper').classList.remove('hidden');
        } else {
            showAlert('error', 'Gagal memuat pengaturan');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan sistem');
    }
}

function renderSettings(data) {
    // Hours
    const hoursContainer = document.getElementById('hours-container');
    hoursContainer.innerHTML = data.hours.map(jam => `
        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl" data-id="${jam.id}">
            <div class="flex items-center gap-4">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" class="hour-active w-5 h-5 rounded text-primary-600 focus:ring-primary-500" 
                           ${jam.is_buka ? 'checked' : ''}>
                </label>
                <span class="font-medium text-gray-900 w-20 capitalize">${jam.hari}</span>
            </div>
            <div class="flex items-center gap-2">
                <input type="time" class="hour-open px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none text-sm" 
                       value="${jam.jam_buka.substring(0, 5)}">
                <span class="text-gray-400">-</span>
                <input type="time" class="hour-close px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none text-sm" 
                       value="${jam.jam_tutup.substring(0, 5)}">
            </div>
        </div>
    `).join('');

    // Slots
    const slotsContainer = document.getElementById('slots-container');
    slotsContainer.innerHTML = data.slots.map(slot => `
        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl" data-id="${slot.id}">
            <div class="flex items-center gap-3">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" class="slot-active w-4 h-4 rounded text-primary-600 focus:ring-primary-500"
                           ${slot.status === 'aktif' ? 'checked' : ''}>
                </label>
                <span class="text-gray-900 font-medium">
                    ${slot.jam_mulai.substring(0, 5)} - ${slot.jam_selesai.substring(0, 5)}
                </span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500">Kapasitas:</span>
                <input type="number" class="slot-capacity w-16 px-2 py-1 border border-gray-200 rounded-lg text-center text-sm focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none" 
                       value="${slot.kapasitas}" min="1" max="10">
            </div>
        </div>
    `).join('');

    // Holidays
    renderHolidays(data.holidays);
}

function renderHolidays(holidays) {
    const list = document.getElementById('holidays-list');
    const empty = document.getElementById('holidays-empty');
    
    if (holidays.length === 0) {
        list.innerHTML = '';
        empty.classList.remove('hidden');
    } else {
        empty.classList.add('hidden');
        list.innerHTML = holidays.map(libur => `
            <div class="flex items-center justify-between p-4 bg-red-50 border border-red-100 rounded-xl">
                <div>
                    <div class="font-medium text-gray-900">${formatDate(libur.tanggal)}</div>
                    <div class="text-sm text-gray-500">${escapeHtml(libur.keterangan || 'Libur')}</div>
                </div>
                <button onclick="deleteHoliday(${libur.id})" 
                   class="p-2 text-red-400 hover:text-red-600 hover:bg-red-100 rounded-lg transition-colors">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `).join('');
    }
}

// Event Listeners
document.getElementById('hours-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const rows = document.querySelectorAll('#hours-container > div');
    const data = Array.from(rows).map(row => ({
        id: row.dataset.id,
        is_buka: row.querySelector('.hour-active').checked,
        jam_buka: row.querySelector('.hour-open').value,
        jam_tutup: row.querySelector('.hour-close').value
    }));

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/settings/hours`, {
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            credentials: 'include',
            body: JSON.stringify(data)
        });
        const result = await response.json();
        showAlert(result.status, result.message);
    } catch(err) {
        console.error(err);
        showAlert('error', 'Gagal menyimpan');
    }
});

document.getElementById('slots-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const rows = document.querySelectorAll('#slots-container > div');
    const data = Array.from(rows).map(row => ({
        id: row.dataset.id,
        status: row.querySelector('.slot-active').checked ? 'aktif' : 'nonaktif',
        kapasitas: row.querySelector('.slot-capacity').value
    }));

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/settings/slots`, {
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            credentials: 'include',
            body: JSON.stringify(data)
        });
        const result = await response.json();
        showAlert(result.status, result.message);
    } catch(err) {
         console.error(err);
         showAlert('error', 'Gagal menyimpan');
    }
});

document.getElementById('holiday-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const tanggal = document.getElementById('holiday-date').value;
    const keterangan = document.getElementById('holiday-desc').value;

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/settings/holidays`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            credentials: 'include',
            body: JSON.stringify({ tanggal, keterangan })
        });
        const result = await response.json();
        showAlert(result.status, result.message);
        if (result.status === 'success') {
            document.getElementById('holiday-form').reset();
            fetchSettings(); // Refresh all to be safe, or just holidays logic
        }
    } catch(err) {
         console.error(err);
         showAlert('error', 'Gagal menambahkan libur');
    }
});

async function deleteHoliday(id) {
    if (!confirm('Yakin ingin menghapus tanggal libur ini?')) return;
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/settings/holidays/${id}`, {
            method: 'DELETE',
            credentials: 'include'
        });
        const result = await response.json();
        showAlert(result.status, result.message);
        if(result.status === 'success') fetchSettings();
    } catch(err) {
         console.error(err);
         showAlert('error', 'Gagal menghapus');
    }
}

function formatDate(dateString) {
    const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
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
