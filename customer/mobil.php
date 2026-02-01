<?php
$page_title = 'Mobil Saya';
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

<main class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Mobil Saya</h1>
            <p class="text-gray-600 mt-1">Kelola data mobil Anda</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="tambah-mobil.php"
                class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-xl transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah Mobil
            </a>
        </div>
    </div>

    <div id="alertContainer"></div>

    <div id="loadingState" class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center hidden">
        <div
            class="inline-block w-8 h-8 border-4 border-primary-600 border-t-transparent rounded-full animate-spin mb-4">
        </div>
        <p class="text-gray-500">Memuat data mobil...</p>
    </div>

    <div id="emptyState" class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center hidden">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-car text-gray-400 text-3xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada mobil</h3>
        <p class="text-gray-500 mb-6">Tambahkan mobil untuk mulai booking</p>
        <a href="tambah-mobil.php"
            class="inline-flex items-center px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
            <i class="fas fa-plus mr-2"></i>Tambah Mobil
        </a>
    </div>

    <div id="mobilList" class="grid grid-cols-1 md:grid-cols-2 gap-6 hidden">

    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        loadMobil();
    });

    async function loadMobil() {
        const loading = document.getElementById('loadingState');
        const empty = document.getElementById('emptyState');
        const list = document.getElementById('mobilList');

        loading.classList.remove('hidden');
        empty.classList.add('hidden');
        list.classList.add('hidden');

        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}/mobil`, { credentials: 'include' });
            const result = await response.json();

            if (!response.ok) throw new Error(result.message || 'Gagal memuat data');

            loading.classList.add('hidden');

            if (result.data.length === 0) {
                empty.classList.remove('hidden');
            } else {
                list.classList.remove('hidden');
                renderMobil(result.data);
            }

        } catch (error) {
            console.error(error);
            loading.classList.add('hidden');
            showAlert('Gagal memuat data mobil', 'error');
        }
    }

    function renderMobil(data) {
        const list = document.getElementById('mobilList');
        list.innerHTML = data.map(k => `
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-car text-primary-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">${k.merk} ${k.tipe}</h3>
                        <p class="text-sm text-gray-500 font-mono">${k.plat_nomor}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="edit-mobil.php?id=${k.id}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button onclick="deleteMobil(${k.id})"
                       class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-500">Tahun</span>
                    <p class="font-medium text-gray-900">${k.tahun || '-'}</p>
                </div>
                <div>
                    <span class="text-gray-500">Warna</span>
                    <p class="font-medium text-gray-900">${k.warna || '-'}</p>
                </div>
            </div>
        </div>
    `).join('');
    }

    async function deleteMobil(id) {
        if (!confirm('Yakin ingin menghapus mobil ini?')) return;

        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}/mobil/${id}`, {
                method: 'DELETE',
                credentials: 'include'
            });
            const result = await response.json();

            if (response.ok) {
                showAlert('Mobil berhasil dihapus', 'success');
                loadMobil();
            } else {
                throw new Error(result.message || 'Gagal menghapus');
            }
        } catch (error) {
            showAlert(error.message, 'error');
        }
    }

    function showAlert(message, type = 'error') {
        const container = document.getElementById('alertContainer');
        const colorClass = type === 'success' ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700';

        container.innerHTML = `
        <div class="${colorClass} border-l-4 p-4 rounded-lg mb-6 flex items-center justify-between animate-fade-in">
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-3"></i>
                <p>${message}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-sm hover:opacity-75"><i class="fas fa-times"></i></button>
        </div>
    `;
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>