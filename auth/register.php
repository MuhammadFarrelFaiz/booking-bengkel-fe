<?php
$page_title = 'Daftar Akun';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';

session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'customer/dashboard.php');
    exit;
}

$error = '';
if (isset($_SESSION['register_error'])) {
    $error = $_SESSION['register_error'];
    unset($_SESSION['register_error']);
}

$old_input = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - Bengkel AutoCare</title>
    <!-- Favicon (Car Icon SVG) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='12' fill='%233b82f6'/%3E%3Cpath d='M48 36l-4-12c-1-3-4-5-7-5H27c-3 0-6 2-7 5l-4 12c-2 1-4 3-4 6v8c0 1 1 2 2 2h4c1 0 2-1 2-2v-2h24v2c0 1 1 2 2 2h4c1 0 2-1 2-2v-8c0-3-2-5-4-6zm-26-9c1-2 2-3 5-3h10c3 0 4 1 5 3l3 9H19l3-9zm-2 17c-2 0-4-2-4-4s2-4 4-4 4 2 4 4-2 4-4 4zm24 0c-2 0-4-2-4-4s2-4 4-4 4 2 4 4-2 4-4 4z' fill='%23fff'/%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #60a5fa 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="min-h-screen gradient-bg flex items-center justify-center p-4">
    
    <!-- Decorative Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="w-full max-w-md relative">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="<?= BASE_URL ?>" class="inline-flex items-center space-x-3">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-lg flex items-center justify-center">
                    <i class="fas fa-car-side text-blue-600 text-2xl"></i>
                </div>
                <div class="text-left">
                    <h1 class="text-2xl font-bold text-white">AutoCare</h1>
                    <p class="text-blue-200 text-sm">Bengkel Booking System</p>
                </div>
            </a>
        </div>
        
        <!-- Register Card -->
        <div class="glass-card rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h2>
                <p class="text-gray-500 mt-1">Daftar untuk mulai booking layanan</p>
            </div>
            
            <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 flex items-center">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <p><?= htmlspecialchars($error) ?></p>
                </div>
            <?php endif; ?>
            
            <form id="registerForm" class="space-y-4">
                <!-- Nama -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-gray-400"></i>Nama Lengkap
                    </label>
                    <input type="text" 
                           id="nama" 
                           name="nama" 
                           required 
                           placeholder="John Doe"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none">
                </div>
                
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-gray-400"></i>Email
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required 
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none">
                </div>
                
                <!-- No HP -->
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-phone mr-2 text-gray-400"></i>No. Handphone
                    </label>
                    <input type="tel" 
                           id="no_hp" 
                           name="no_hp" 
                           required 
                           placeholder="08xxxxxxxxxx"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none">
                </div>
                
                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-gray-400"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               minlength="6"
                               placeholder="Minimal 6 karakter"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none pr-12">
                        <button type="button" 
                                onclick="togglePassword('password', 'eyeIcon1')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="eyeIcon1"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Confirm Password -->
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-gray-400"></i>Konfirmasi Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               required 
                               placeholder="Ulangi password"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none pr-12">
                        <button type="button" 
                                onclick="togglePassword('confirm_password', 'eyeIcon2')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                    <p id="passwordMatch" class="text-sm mt-1 hidden"></p>
                </div>
                
                <!-- Terms -->
                <div class="flex items-start">
                    <input type="checkbox" 
                           id="terms" 
                           name="terms" 
                           required 
                           class="mt-1 rounded text-blue-600 focus:ring-blue-500">
                    <label for="terms" class="ml-2 text-sm text-gray-600">
                        Saya setuju dengan <a href="#" class="text-blue-600 hover:underline">Syarat & Ketentuan</a> yang berlaku
                    </label>
                </div>
                
                <div id="formMessage" class="hidden mb-4 p-3 rounded-lg text-sm"></div>

                <!-- Submit Button -->
                <button type="submit" 
                        id="submitBtn"
                        class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-200 flex items-center justify-center space-x-2">
                    <i class="fas fa-user-plus"></i>
                    <span>Daftar Sekarang</span>
                </button>
            </form>

            <script>
            document.getElementById('registerForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                if (document.getElementById('password').value !== document.getElementById('confirm_password').value) {
                    alert('Password tidak cocok!');
                    return;
                }

                const btn = document.getElementById('submitBtn');
                const msg = document.getElementById('formMessage');
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Loading...</span>';
                msg.classList.add('hidden');

                try {
                    const formData = new FormData(this);
                    const response = await fetch('<?= BASE_URL ?>be/api/auth/register', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.status === 'success') {
                        msg.className = 'mb-4 p-3 rounded-lg text-sm bg-green-50 text-green-700 flex items-center';
                        msg.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Registrasi berhasil, silakan login...';
                        msg.classList.remove('hidden');
                        setTimeout(() => {
                            window.location.href = result.data.redirect;
                        }, 1500);
                    } else {
                        throw new Error(result.message || 'Gagal mendaftar');
                    }
                } catch (error) {
                    msg.className = 'mb-4 p-3 rounded-lg text-sm bg-red-50 text-red-700 flex items-center';
                    msg.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>' + error.message;
                    msg.classList.remove('hidden');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            });
            </script>
            
            <!-- Divider -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500">Sudah punya akun?</span>
                </div>
            </div>
            
            <!-- Login Link -->
            <a href="login.php" 
               class="w-full py-3 px-4 border-2 border-gray-200 hover:border-blue-500 hover:bg-blue-50 text-gray-700 font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                <i class="fas fa-sign-in-alt"></i>
                <span>Masuk</span>
            </a>
        </div>
        
        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="<?= BASE_URL ?>" class="text-white/80 hover:text-white transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Beranda
            </a>
        </div>
    </div>
    
    <script>
        function togglePassword(inputId, iconId) {
            const password = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);
            
            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
        
        // Password match validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const passwordMatch = document.getElementById('passwordMatch');
        
        confirmPassword.addEventListener('input', function() {
            if (this.value !== password.value) {
                passwordMatch.textContent = 'Password tidak cocok';
                passwordMatch.className = 'text-sm mt-1 text-red-500';
                passwordMatch.classList.remove('hidden');
            } else {
                passwordMatch.textContent = 'Password cocok';
                passwordMatch.className = 'text-sm mt-1 text-green-500';
                passwordMatch.classList.remove('hidden');
            }
        });
        
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if (password.value !== confirmPassword.value) {
                e.preventDefault();
                alert('Password tidak cocok!');
            }
        });
    </script>
</body>
</html>
