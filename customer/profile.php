<?php
$page_title = 'Profil Saya';
session_start();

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
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Profil Saya</h1>
        <p class="text-gray-600 mt-1">Kelola data pribadi Anda</p>
    </div>
    
    <div id="alertContainer"></div>
    
    <!-- Loading State -->
    <div id="loadingState" class="text-center py-12">
        <div class="inline-block w-8 h-8 border-4 border-primary-600 border-t-transparent rounded-full animate-spin mb-4"></div>
        <p class="text-gray-500">Memuat data profil...</p>
    </div>

    <div id="profileContent" class="hidden">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-primary-600 text-3xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900" id="displayNama"></h2>
                    <p class="text-gray-500" id="displayEmail"></p>
                </div>
            </div>
            
            <form id="profileForm" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" disabled
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-500">
                    <p class="text-xs text-gray-500 mt-1">Email tidak dapat diubah</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Handphone</label>
                    <input type="tel" name="no_hp" id="no_hp"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none"></textarea>
                </div>
                
                <button type="submit" id="submitBtn" class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
            </form>
        </div>
        
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Keamanan</h3>
            <a href="ganti-password.php" class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-key text-amber-600"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900">Ganti Password</div>
                        <div class="text-sm text-gray-500">Perbarui kata sandi akun Anda</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-400"></i>
            </a>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    loadProfile();
});

async function loadProfile() {
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/auth/profile`);
        const result = await response.json();
        
        if (!response.ok) throw new Error(result.message || 'Gagal memuat profil');
        
        const user = result.data;
        
        // Populate display
        document.getElementById('displayNama').textContent = user.nama;
        document.getElementById('displayEmail').textContent = user.email;
        
        // Populate form
        document.getElementById('nama').value = user.nama;
        document.getElementById('email').value = user.email;
        document.getElementById('no_hp').value = user.no_hp || '';
        document.getElementById('alamat').value = user.alamat || '';
        
        document.getElementById('loadingState').classList.add('hidden');
        document.getElementById('profileContent').classList.remove('hidden');
        
    } catch (error) {
        console.error(error);
        showAlert(error.message, 'error');
    }
}

document.getElementById('profileForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('submitBtn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    
    try {
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        
        const response = await fetch(`${CONFIG.API_BASE_URL}/auth/profile`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (response.ok) {
            showAlert(result.message || 'Profil berhasil diperbarui', 'success');
            // Update display name immediately without reload
            document.getElementById('displayNama').textContent = data.nama;
            document.getElementById('userName').textContent = data.nama; // Update navbar/dashboard if present
        } else {
            throw new Error(result.message || 'Gagal memperbarui profil');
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
