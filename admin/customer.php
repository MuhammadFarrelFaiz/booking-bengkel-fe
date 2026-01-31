<?php
$page_title = 'Manajemen Pelanggan';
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
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Manajemen Pelanggan</h1>
            <p class="text-gray-600 mt-1">Kelola data pelanggan bengkel</p>
        </div>
    </div>
    
    <div id="alert-container"></div>
    
    <!-- Search -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
        <form id="search-form" class="flex gap-4">
            <div class="flex-1">
                <input type="text" id="search" name="search"
                       placeholder="Cari nama, email, atau no HP..."
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
            </div>
            <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-xl transition-colors">
                <i class="fas fa-search mr-2"></i>Cari
            </button>
            <button type="button" onclick="resetSearch()" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors hidden" id="reset-btn">
                <i class="fas fa-times"></i>
            </button>
        </form>
    </div>
    
    <!-- Customers Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
         <div class="overflow-x-auto">
            <table class="w-full" id="customers-table">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Pelanggan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kontak</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Total Booking</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Terdaftar</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="customers-table-body">
                    <tr>
                         <td colspan="6" class="text-center py-16 text-gray-500">
                            <i class="fas fa-spinner fa-spin text-4xl mb-3"></i>
                            <p>Memuat data pelanggan...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            
             <!-- Empty State -->
            <div id="empty-state" class="hidden text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Tidak ada pelanggan</h3>
                <p class="text-gray-500">Belum ada pelanggan yang sesuai dengan pencarian</p>
            </div>
            
            <!-- Pagination -->
            <div id="pagination-container" class="px-6 py-4 border-t border-gray-100 flex items-center justify-between hidden">
                <p class="text-sm text-gray-600" id="pagination-info">
                    Menampilkan 0 - 0 dari 0 pelanggan
                </p>
                <div class="flex items-center gap-2" id="pagination-buttons">
                    <!-- Buttons injected via JS -->
                </div>
            </div>
         </div>
    </div>
</main>

<script>
let currentPage = 1;
let currentSearch = '';

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.get('search')) {
        currentSearch = urlParams.get('search');
        document.getElementById('search').value = currentSearch;
        document.getElementById('reset-btn').classList.remove('hidden');
    }
    if(urlParams.get('page')) currentPage = parseInt(urlParams.get('page'));

    fetchCustomers();

    document.getElementById('search-form').addEventListener('submit', function(e) {
        e.preventDefault();
        currentSearch = document.getElementById('search').value;
        currentPage = 1;
        if(currentSearch) document.getElementById('reset-btn').classList.remove('hidden');
        else document.getElementById('reset-btn').classList.add('hidden');
        fetchCustomers();
    });
});

function resetSearch() {
    document.getElementById('search').value = '';
    currentSearch = '';
    currentPage = 1;
    document.getElementById('reset-btn').classList.add('hidden');
    fetchCustomers();
}

async function fetchCustomers() {
    const tableBody = document.getElementById('customers-table-body');
    const emptyState = document.getElementById('empty-state');
    const table = document.getElementById('customers-table');
    const paginationContainer = document.getElementById('pagination-container');

    // Loading
    tableBody.innerHTML = `<tr><td colspan="6" class="text-center py-16 text-gray-500"><i class="fas fa-spinner fa-spin text-4xl mb-3"></i><p>Memuat data...</p></td></tr>`;

    const params = new URLSearchParams({
        page: currentPage,
        search: currentSearch
    });
    // Remove if empty
    if(!currentSearch) params.delete('search');

    window.history.replaceState({}, '', `${window.location.pathname}?${params}`);

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/customers?${params}`, { credentials: 'include' });
        const result = await response.json();

        if (result.status === 'success') {
            const customers = result.data;
            const pagination = result.pagination;

            if (customers.length === 0) {
                table.classList.add('hidden');
                emptyState.classList.remove('hidden');
                paginationContainer.classList.add('hidden');
            } else {
                table.classList.remove('hidden');
                emptyState.classList.add('hidden');
                paginationContainer.classList.remove('hidden');

                tableBody.innerHTML = customers.map(customer => `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-primary-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">${escapeHtml(customer.nama)}</h4>
                                    <p class="text-sm text-gray-500">${escapeHtml(customer.email)}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            ${escapeHtml(customer.no_hp || '-')}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">${customer.total_booking}</span>
                                <span class="text-sm text-gray-500">(${customer.booking_selesai} selesai)</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            ${customer.status === 'aktif' ? 
                                `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i>Aktif</span>` : 
                                `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800"><i class="fas fa-ban mr-1"></i>Diblokir</span>`
                            }
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-sm">
                            ${formatDate(customer.created_at)}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="detail-customer.php?id=${customer.id}" 
                                   class="p-2 text-gray-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                ${customer.status === 'aktif' ? `
                                    <button onclick="updateStatus(${customer.id}, 'nonaktif')"
                                       class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                       title="Blokir">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                ` : `
                                    <button onclick="updateStatus(${customer.id}, 'aktif')"
                                       class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                       title="Aktifkan">
                                        <i class="fas fa-check"></i>
                                    </button>
                                `}
                            </div>
                        </td>
                    </tr>
                `).join('');
                
                renderPagination(pagination);
            }
        } else {
             showAlert('error', 'Gagal memuat data pelanggan');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan sistem');
    }
}

async function updateStatus(id, status) {
    const action = status === 'aktif' ? 'mengaktifkan' : 'memblokir';
    if (!confirm(`Yakin ingin ${action} pelanggan ini?`)) return;
    
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/customers/${id}`, {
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
            fetchCustomers();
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
        `Menampilkan ${Math.min(offset + 1, total)} - ${Math.min(offset + per_page, total)} dari ${total} pelanggan`;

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
    fetchCustomers();
}

function formatDate(dateString) {
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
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
