<?php
$page_title = 'Edit Kendaraan';
session_start();

// Simple Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<!-- Config JS -->
<script src="../../assets/js/config.js"></script>

<main class="max-w-2xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <a href="kendaraan.php" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Edit Kendaraan</h1>
        </div>
    </div>
    
    <div id="alertContainer"></div>

    <div id="loadingState" class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center">
        <div class="inline-block w-8 h-8 border-4 border-primary-600 border-t-transparent rounded-full animate-spin mb-4"></div>
        <p class="text-gray-500">Memuat data kendaraan...</p>
    </div>

    <div id="formContainer" class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hidden">
        <form id="vehicleForm" class="space-y-6">
            <input type="hidden" name="id" id="vehicleId">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Merk <span class="text-red-500">*</span></label>
                    <input type="text" name="merk" id="merk" required 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipe <span class="text-red-500">*</span></label>
                    <input type="text" name="tipe" id="tipe" required 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Plat Nomor <span class="text-red-500">*</span></label>
                <input type="text" name="plat_nomor" id="plat_nomor" required style="text-transform: uppercase"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <input type="number" name="tahun" id="tahun"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Warna</label>
                    <input type="text" name="warna" id="warna"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
            </div>
            
            <div class="flex gap-4 pt-4">
                <button type="submit" id="submitBtn" class="flex-1 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
                <a href="kendaraan.php" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');

    if (!id) {
        window.location.href = 'kendaraan.php';
        return;
    }

    // Load Data
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/kendaraan/${id}`);
        const result = await response.json();

        if (!response.ok) throw new Error(result.message || 'Gagal memuat data');

        const data = result.data;
        document.getElementById('vehicleId').value = data.id;
        document.getElementById('merk').value = data.merk;
        document.getElementById('tipe').value = data.tipe;
        document.getElementById('plat_nomor').value = data.plat_nomor;
        document.getElementById('tahun').value = data.tahun;
        document.getElementById('warna').value = data.warna;

        document.getElementById('loadingState').classList.add('hidden');
        document.getElementById('formContainer').classList.remove('hidden');

    } catch (error) {
        console.error(error);
        alert('Gagal memuat data: ' + error.message);
        window.location.href = 'kendaraan.php';
    }
});

// Submit Form
document.getElementById('vehicleForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const id = document.getElementById('vehicleId').value;
    const btn = document.getElementById('submitBtn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    
    try {
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        data.plat_nomor = data.plat_nomor.toUpperCase();

        const response = await fetch(`${CONFIG.API_BASE_URL}/kendaraan/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok) {
            window.location.href = 'kendaraan.php';
        } else {
            throw new Error(result.message || 'Gagal mengubah data');
        }
    } catch (error) {
        console.error(error);
        const container = document.getElementById('alertContainer');
        container.innerHTML = `
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-center justify-between">
                <div><i class="fas fa-exclamation-circle mr-2"></i>${error.message}</div>
            </div>
        `;
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
