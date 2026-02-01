<?php
$page_title = 'Ganti Password';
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

<main class="max-w-lg mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <a href="profile.php" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Ganti Password</h1>
        </div>
    </div>

    <div id="alertContainer"></div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <form id="passwordForm" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                <div class="relative">
                    <input type="password" name="password_lama" id="password_lama" required
                           class="w-full pl-4 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                    <button type="button" onclick="togglePassword('password_lama')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="fas fa-eye" id="icon_password_lama"></i>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                <div class="relative">
                    <input type="password" name="password_baru" id="password_baru" required minlength="6"
                           class="w-full pl-4 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                    <button type="button" onclick="togglePassword('password_baru')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="fas fa-eye" id="icon_password_baru"></i>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <div class="relative">
                    <input type="password" name="konfirmasi_password" id="konfirmasi_password" required
                           class="w-full pl-4 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                    <button type="button" onclick="togglePassword('konfirmasi_password')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="fas fa-eye" id="icon_konfirmasi_password"></i>
                    </button>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" id="submitBtn" class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
                    <i class="fas fa-key mr-2"></i>Ganti Password
                </button>
            </div>
        </form>
    </div>
</main>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById('icon_' + inputId);

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

document.getElementById('passwordForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const btn = document.getElementById('submitBtn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

    const p1 = document.getElementById('password_baru').value;
    const p2 = document.getElementById('konfirmasi_password').value;

    if (p1 !== p2) {
        showAlert('Konfirmasi password tidak cocok', 'error');
        btn.disabled = false;
        btn.innerHTML = originalText;
        return;
    }

    const passwordLama = document.getElementById('password_lama').value;
    if (p1 === passwordLama) {
        showAlert('Password baru tidak boleh sama dengan password lama', 'error');
        btn.disabled = false;
        btn.innerHTML = originalText;
        return;
    }

    try {
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());

        const response = await fetch(`${CONFIG.API_BASE_URL}/auth/change-password`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            credentials: 'include',
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok) {
            showAlert(result.message || 'Password berhasil diubah', 'success');
            this.reset();
        } else {
            throw new Error(result.message || 'Gagal mengubah password');
        }
    } catch (error) {
        showAlert(error.message, 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});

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
