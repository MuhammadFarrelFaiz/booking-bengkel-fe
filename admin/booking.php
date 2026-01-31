<?php
$page_title = 'Manajemen Booking';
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
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Manajemen Booking</h1>
            <p class="text-gray-600 mt-1">Kelola semua booking bengkel</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="cetak-laporan.php" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors">
                <i class="fas fa-print mr-2"></i>Cetak Laporan
            </a>
        </div>
    </div>
    
    <div id="alert-container"></div>
    
    <!-- Filters -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
        <form id="filter-form" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="text" id="search" name="search"
                       placeholder="Nama, kode, atau plat nomor..."
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="status" name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="dikonfirmasi">Dikonfirmasi</option>
                    <option value="dikerjakan">Dikerjakan</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal"
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-xl transition-colors">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <button type="button" onclick="resetFilters()" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors">
                    <i class="fas fa-undo"></i>
                </button>
            </div>
        </form>
    </div>
    
    <!-- Status Pills -->
    <div class="flex flex-wrap gap-2 mb-6" id="status-pills">
        <button onclick="setStatus('')" class="px-4 py-2 rounded-full text-sm font-medium transition-colors bg-primary-600 text-white" id="pill-all">
            Semua
        </button>
        <button onclick="setStatus('menunggu')" class="px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200" id="pill-menunggu">
            <i class="fas fa-clock mr-1"></i>Menunggu
        </button>
        <button onclick="setStatus('dikonfirmasi')" class="px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200" id="pill-dikonfirmasi">
            <i class="fas fa-check-circle mr-1"></i>Dikonfirmasi
        </button>
        <button onclick="setStatus('dikerjakan')" class="px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200" id="pill-dikerjakan">
            <i class="fas fa-wrench mr-1"></i>Dikerjakan
        </button>
        <button onclick="setStatus('selesai')" class="px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200" id="pill-selesai">
            <i class="fas fa-check-double mr-1"></i>Selesai
        </button>
        <button onclick="setStatus('dibatalkan')" class="px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200" id="pill-dibatalkan">
            <i class="fas fa-times-circle mr-1"></i>Dibatalkan
        </button>
    </div>
    
    <!-- Bookings Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="bookings-table">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kode</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kendaraan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Jadwal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="bookings-table-body">
                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-500">
                            <i class="fas fa-spinner fa-spin text-4xl mb-3"></i>
                            <p>Memuat data booking...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <!-- Empty State -->
            <div id="empty-state" class="hidden text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Tidak ada booking</h3>
                <p class="text-gray-500">Belum ada booking yang sesuai dengan filter</p>
            </div>

            <!-- Pagination -->
            <div id="pagination-container" class="px-6 py-4 border-t border-gray-100 flex items-center justify-between hidden">
                <p class="text-sm text-gray-600" id="pagination-info">
                    Menampilkan 0 - 0 dari 0 booking
                </p>
                <div class="flex items-center gap-2" id="pagination-buttons">
                    <!-- Buttons will be injected here -->
                </div>
            </div>
        </div>
    </div>
</main>

<script>
let currentPage = 1;
let currentFilters = {
    search: '',
    status: '',
    tanggal: ''
};

document.addEventListener('DOMContentLoaded', function() {
    // Check URL params for initial state
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.get('status')) currentFilters.status = urlParams.get('status');
    if(urlParams.get('tanggal')) currentFilters.tanggal = urlParams.get('tanggal');
    if(urlParams.get('search')) currentFilters.search = urlParams.get('search');
    if(urlParams.get('page')) currentPage = parseInt(urlParams.get('page'));

    // Set form values
    document.getElementById('search').value = currentFilters.search;
    document.getElementById('status').value = currentFilters.status;
    document.getElementById('tanggal').value = currentFilters.tanggal;
    
    updateStatusPills(currentFilters.status);

    fetchBookings();

    document.getElementById('filter-form').addEventListener('submit', function(e) {
        e.preventDefault();
        currentFilters.search = document.getElementById('search').value;
        currentFilters.status = document.getElementById('status').value;
        currentFilters.tanggal = document.getElementById('tanggal').value;
        currentPage = 1;
        updateStatusPills(currentFilters.status);
        fetchBookings();
    });
});

function setStatus(status) {
    currentFilters.status = status;
    document.getElementById('status').value = status;
    currentPage = 1;
    updateStatusPills(status);
    fetchBookings();
}

function updateStatusPills(status) {
    // Reset all pills
    document.querySelectorAll('#status-pills button').forEach(btn => {
        btn.className = 'px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200';
    });
    
    // Activate selected pill
    const activeId = status ? 'pill-' + status : 'pill-all';
    const activeBtn = document.getElementById(activeId);
    if(activeBtn) {
        const colorClass = getPillColor(status);
        activeBtn.className = `px-4 py-2 rounded-full text-sm font-medium transition-colors ${colorClass}`;
    }
}

function getPillColor(status) {
    switch(status) {
        case 'menunggu': return 'bg-yellow-500 text-white';
        case 'dikonfirmasi': return 'bg-blue-500 text-white';
        case 'dikerjakan': return 'bg-purple-500 text-white';
        case 'selesai': return 'bg-green-500 text-white';
        case 'dibatalkan': return 'bg-red-500 text-white';
        default: return 'bg-primary-600 text-white';
    }
}

function resetFilters() {
    document.getElementById('search').value = '';
    document.getElementById('status').value = '';
    document.getElementById('tanggal').value = '';
    currentFilters = { search: '', status: '', tanggal: '' };
    currentPage = 1;
    updateStatusPills('');
    fetchBookings();
}

async function fetchBookings() {
    const tableBody = document.getElementById('bookings-table-body');
    const emptyState = document.getElementById('empty-state');
    const table = document.getElementById('bookings-table');
    const paginationContainer = document.getElementById('pagination-container');

    // Show loading
    tableBody.innerHTML = `<tr><td colspan="7" class="text-center py-8 text-gray-500"><i class="fas fa-spinner fa-spin text-4xl mb-3"></i><p>Memuat data...</p></td></tr>`;

    // Construct URL
    const params = new URLSearchParams({
        page: currentPage,
        ...currentFilters
    });
    // Remove empty params
    for (const [key, value] of params.entries()) {
        if (!value) params.delete(key);
    }

    // Update Browser URL (optional)
    window.history.replaceState({}, '', `${window.location.pathname}?${params}`);

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/booking?${params}`);
        const result = await response.json();

        if (result.status === 'success') {
            const bookings = result.data;
            const pagination = result.pagination;

            if (bookings.length === 0) {
                table.classList.add('hidden');
                emptyState.classList.remove('hidden');
                paginationContainer.classList.add('hidden');
            } else {
                table.classList.remove('hidden');
                emptyState.classList.add('hidden');
                paginationContainer.classList.remove('hidden');

                tableBody.innerHTML = bookings.map(booking => `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-mono text-sm font-medium text-primary-600">${escapeHtml(booking.kode_booking)}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">${escapeHtml(booking.nama_customer)}</div>
                            <div class="text-sm text-gray-500">${escapeHtml(booking.no_hp)}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">${escapeHtml(booking.merk)} ${escapeHtml(booking.tipe)}</div>
                            <div class="text-sm text-gray-500">${escapeHtml(booking.plat_nomor)}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">${formatDate(booking.tanggal_booking)}</div>
                            <div class="text-sm text-gray-500">${booking.jam_booking}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-gray-900">${formatRupiah(booking.total_harga)}</span>
                        </td>
                        <td class="px-6 py-4">
                            ${getStatusBadge(booking.status)}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="detail-booking.php?id=${booking.id}" 
                                   class="p-2 text-gray-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                ${booking.status === 'menunggu' ? `
                                    <button onclick="updateBookingStatus(${booking.id}, 'dikonfirmasi')" 
                                       class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                       title="Konfirmasi">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="updateBookingStatus(${booking.id}, 'dibatalkan')" 
                                       class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                       title="Tolak">
                                        <i class="fas fa-times"></i>
                                    </button>
                                ` : ''}
                            </div>
                        </td>
                    </tr>
                `).join('');

                renderPagination(pagination);
            }
        } else {
            showAlert('error', 'Gagal memuat data booking');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan saat memuat data');
    }
}

async function updateBookingStatus(id, status) {
    if (!confirm(`Yakin ingin mengubah status booking menjadi ${status}?`)) return;

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/booking/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ status: status })
        });
        const result = await response.json();

        if (result.status === 'success') {
            showAlert('success', result.message);
            fetchBookings();
        } else {
            showAlert('error', result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Gagal memperbarui status');
    }
}

function renderPagination(pagination) {
    const { total, page, last_page, per_page } = pagination;
    const offset = (page - 1) * per_page;
    
    document.getElementById('pagination-info').innerText = 
        `Menampilkan ${Math.min(offset + 1, total)} - ${Math.min(offset + per_page, total)} dari ${total} booking`;

    const buttonsContainer = document.getElementById('pagination-buttons');
    let buttonsHtml = '';

    if (last_page > 1) {
        if (page > 1) {
            buttonsHtml += `
                <button onclick="changePage(${page - 1})" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    <i class="fas fa-chevron-left"></i>
                </button>
            `;
        }

        for (let i = Math.max(1, page - 2); i <= Math.min(last_page, page + 2); i++) {
            buttonsHtml += `
                <button onclick="changePage(${i})" class="px-3 py-2 rounded-lg transition-colors ${i === page ? 'bg-primary-600 text-white' : 'bg-gray-100 hover:bg-gray-200'}">
                    ${i}
                </button>
            `;
        }

        if (page < last_page) {
            buttonsHtml += `
                 <button onclick="changePage(${page + 1})" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    <i class="fas fa-chevron-right"></i>
                </button>
            `;
        }
    }
    
    buttonsContainer.innerHTML = buttonsHtml;
}

function changePage(page) {
    currentPage = page;
    fetchBookings();
}

function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
}

function formatDate(dateString) {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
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
