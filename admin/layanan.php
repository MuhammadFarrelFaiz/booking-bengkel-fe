<?php
$page_title = 'Manajemen Layanan';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

cek_login();
cek_admin();

// Data fetched via API in JS

$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<main class="p-6 lg:p-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Manajemen Layanan</h1>
            <p class="text-gray-600 mt-1">Kelola jenis layanan bengkel</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="tambah-layanan.php" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-xl transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah Layanan
            </a>
        </div>
    </div>
    
    <div id="alert-container"></div>
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="services-table">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Nama Layanan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Harga</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Durasi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="services-table-body">
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-500">
                            <i class="fas fa-spinner fa-spin text-4xl mb-3"></i>
                            <p>Memuat data...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div id="empty-state" class="hidden text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tools text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada layanan</h3>
                <p class="text-gray-500 mb-4">Tambahkan layanan bengkel pertama Anda</p>
                <a href="tambah-layanan.php" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-xl transition-colors">
                    <i class="fas fa-plus mr-2"></i>Tambah Layanan
                </a>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', fetchServices);

async function fetchServices() {
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/services`, { credentials: 'include' });
        const result = await response.json();
        
        const tbody = document.getElementById('services-table-body');
        const emptyState = document.getElementById('empty-state');
        const table = document.getElementById('services-table');

        if (result.status === 'success') {
            const services = result.data;
            
            if (services.length === 0) {
                table.classList.add('hidden');
                emptyState.classList.remove('hidden');
            } else {
                table.classList.remove('hidden');
                emptyState.classList.add('hidden');
                
                tbody.innerHTML = services.map(service => `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-wrench text-primary-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">${escapeHtml(service.nama_layanan)}</h4>
                                    ${service.deskripsi ? `<p class="text-sm text-gray-500 line-clamp-1">${escapeHtml(service.deskripsi)}</p>` : ''}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-gray-900">${formatRupiah(service.harga)}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-gray-600">${service.durasi_menit} menit</span>
                        </td>
                        <td class="px-6 py-4">
                            ${service.status === 'aktif' ? 
                                `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i>Aktif</span>` : 
                                `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600"><i class="fas fa-times-circle mr-1"></i>Nonaktif</span>`
                            }
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="edit-layanan.php?id=${service.id}" 
                                   class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteService(${service.id})" 
                                   class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }
        } else {
            showAlert('error', 'Gagal memuat data layanan');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan saat memuat data');
    }
}

async function deleteService(id) {
    if (!confirm('Yakin ingin menghapus layanan ini?')) return;
    
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/services/${id}`, {
            method: 'DELETE',
            credentials: 'include'
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            showAlert('success', result.message);
            fetchServices(); // Refresh list
        } else {
            showAlert('error', result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Gagal menghapus layanan');
    }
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
    
    // Auto remove after 3s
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
