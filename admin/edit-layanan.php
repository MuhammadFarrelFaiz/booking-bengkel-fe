<?php
$page_title = 'Edit Layanan';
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
            <a href="layanan.php" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Edit Layanan</h1>
        </div>
        <p class="text-gray-600">Edit jenis layanan</p>
    </div>
    
    <div id="alert-container"></div>
    
    <div class="max-w-2xl" id="form-container">
        <div class="text-center py-16" id="loading-state">
            <i class="fas fa-spinner fa-spin text-4xl mb-3 text-primary-600"></i>
            <p class="text-gray-500">Memuat data layanan...</p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hidden" id="form-wrapper">
            <form id="form-layanan" class="space-y-6">
                
                <div>
                    <label for="nama_layanan" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Layanan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_layanan" name="nama_layanan" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none"></textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="harga" name="harga" required min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                    </div>
                    <div>
                        <label for="durasi_menit" class="block text-sm font-medium text-gray-700 mb-2">
                            Durasi (menit) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="durasi_menit" name="durasi_menit" required min="15"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <div class="flex items-center gap-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="status" value="aktif" id="status-aktif" class="mr-2 text-primary-600 focus:ring-primary-500">
                            <span>Aktif</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="status" value="nonaktif" id="status-nonaktif" class="mr-2 text-primary-600 focus:ring-primary-500">
                            <span>Nonaktif</span>
                        </label>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
                    <button type="submit" id="btn-save" class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                    <a href="layanan.php" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
const urlParams = new URLSearchParams(window.location.search);
const id = urlParams.get('id');

document.addEventListener('DOMContentLoaded', async function() {
    if (!id) {
        window.location.href = 'layanan.php';
        return;
    }
    
    await fetchServiceDetail();
});

async function fetchServiceDetail() {
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/services/detail/${id}`);
        const result = await response.json();
        
        if (result.status === 'success') {
            const data = result.data;
            document.getElementById('nama_layanan').value = data.nama_layanan;
            document.getElementById('deskripsi').value = data.deskripsi || '';
            document.getElementById('harga').value = data.harga;
            document.getElementById('durasi_menit').value = data.durasi_menit;
            
            if (data.status === 'aktif') {
                document.getElementById('status-aktif').checked = true;
            } else {
                document.getElementById('status-nonaktif').checked = true;
            }
            
            document.getElementById('loading-state').classList.add('hidden');
            document.getElementById('form-wrapper').classList.remove('hidden');
        } else {
            showAlert('error', 'Layanan tidak ditemukan');
            setTimeout(() => { window.location.href = 'layanan.php'; }, 2000);
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Gagal memuat data layanan');
    }
}

document.getElementById('form-layanan').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const btnSave = document.getElementById('btn-save');
    const originalBtnText = btnSave.innerHTML;
    btnSave.disabled = true;
    btnSave.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
    
    const formData = {
        nama_layanan: document.getElementById('nama_layanan').value,
        deskripsi: document.getElementById('deskripsi').value,
        harga: document.getElementById('harga').value,
        durasi_menit: document.getElementById('durasi_menit').value,
        status: document.querySelector('input[name="status"]:checked').value
    };
    
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/services/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
            showAlert('success', 'Layanan berhasil diupdate!');
            setTimeout(() => {
                window.location.href = 'layanan.php';
            }, 1000);
        } else {
            showAlert('error', result.message || 'Gagal update layanan');
            btnSave.disabled = false;
            btnSave.innerHTML = originalBtnText;
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan sistem');
        btnSave.disabled = false;
        btnSave.innerHTML = originalBtnText;
    }
});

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
