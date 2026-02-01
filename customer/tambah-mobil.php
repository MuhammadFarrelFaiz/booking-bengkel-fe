<?php
$page_title = 'Tambah Mobil';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<script src="../../assets/js/config.js"></script>

<main class="max-w-2xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <a href="mobil.php" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Tambah Mobil</h1>
        </div>
    </div>

    <div id="alertContainer"></div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <form id="vehicleForm" class="space-y-6">

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="merk" class="block text-sm font-medium text-gray-700 mb-2">Merk <span class="text-red-500">*</span></label>
                    <input type="text" name="merk" id="merk" required placeholder="Toyota, Honda, dll"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                <div>
                    <label for="tipe" class="block text-sm font-medium text-gray-700 mb-2">Tipe <span class="text-red-500">*</span></label>
                    <input type="text" name="tipe" id="tipe" required placeholder="Avanza, Jazz, dll"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
            </div>

            <div>
                <label for="plat_nomor" class="block text-sm font-medium text-gray-700 mb-2">Plat Nomor <span class="text-red-500">*</span></label>
                <input type="text" name="plat_nomor" id="plat_nomor" required placeholder="B 1234 ABC" style="text-transform: uppercase"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <input type="number" name="tahun" id="tahun" min="1990" max="<?= date('Y') + 1 ?>" placeholder="2020"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                <div>
                    <label for="warna" class="block text-sm font-medium text-gray-700 mb-2">Warna</label>
                    <input type="text" name="warna" id="warna" placeholder="Putih, Hitam, dll"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" id="submitBtn" class="flex-1 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
                <a href="mobil.php" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</main>

<script>
document.getElementById('vehicleForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const btn = document.getElementById('submitBtn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

    try {
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        data.plat_nomor = data.plat_nomor.toUpperCase();

        const response = await fetch(`${CONFIG.API_BASE_URL}/mobil`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data),
            credentials: 'include'
        });

        const result = await response.json();

        if (response.ok) {
            window.location.href = 'mobil.php';
        } else {
            throw new Error(result.message || 'Gagal menyimpan data');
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
