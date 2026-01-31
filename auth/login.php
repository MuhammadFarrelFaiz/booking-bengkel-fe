<?php
$page_title = 'Login';
session_start();

// Redirect if already logged in (This logic should ideally be client-side checked too, or via session if same domain)
// For now, we keep PHP session check for simplicity if running on same domain, 
// but we remove the backend includes.
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
         // This path relies on the file structure, ideally this should be a client-side redirect
        // Jika sudah login sebagai admin, redirect ke dashboard admin (Frontend)
    header('Location: ../admin/dashboard.php');  
    } else {
        header('Location: ../customer/dashboard.php');
    }
    exit;
}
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
    
    <!-- Config JS -->
    <script src="../../assets/js/config.js"></script>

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
            <a href="../index.php" class="inline-flex items-center space-x-3">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-lg flex items-center justify-center">
                    <i class="fas fa-car-side text-blue-600 text-2xl"></i>
                </div>
                <div class="text-left">
                    <h1 class="text-2xl font-bold text-white">AutoCare</h1>
                    <p class="text-blue-200 text-sm">Bengkel Booking System</p>
                </div>
            </a>
        </div>
        
        <!-- Login Card -->
        <div class="glass-card rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Selamat Datang!</h2>
                <p class="text-gray-500 mt-1">Masuk ke akun Anda untuk melanjutkan</p>
            </div>
            
            <div id="alertContainer"></div>
            
            <form id="loginForm" class="space-y-5">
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
                               placeholder="••••••••"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all outline-none pr-12">
                        <button type="button" 
                                onclick="togglePassword()" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" 
                        id="submitBtn"
                        class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-200 flex items-center justify-center space-x-2">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk</span>
                </button>
            </form>

            <script>
            function showAlert(message, type = 'error') {
                const container = document.getElementById('alertContainer');
                const colorClass = type === 'success' ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700';
                const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
                
                container.innerHTML = `
                    <div class="${colorClass} border-l-4 p-4 rounded-lg mb-4 flex items-center animate-pulse">
                        <i class="fas ${icon} mr-3"></i>
                        <p>${message}</p>
                    </div>
                `;
            }

            document.getElementById('loginForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const btn = document.getElementById('submitBtn');
                const container = document.getElementById('alertContainer');
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Loading...</span>';
                container.innerHTML = ''; // Clear previous alerts

                try {
                    const formData = new FormData(this);
                    const data = Object.fromEntries(formData.entries());

                    // Use API_BASE_URL from config.js
                    const response = await fetch(`${CONFIG.API_BASE_URL}/auth/login`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data),
                        credentials: 'include'
                    });
                    
                    const result = await response.json();
                    
                    if (response.ok && result.status === 'success') {
                        showAlert('Login berhasil, mengalihkan...', 'success');
                        
                        // Use the redirect provided by backend, OR manage manually
                        setTimeout(() => {
                            // If backend returns absolute URL, good. If not, handle here.
                            // Assuming backend returns a relative or absolute path we can use.
                            // If you need to force frontend path:
                            if (result.user.role === 'admin') {
                                 window.location.href = '../admin/dashboard.php'; 
                                 // Note: Since dashboard.php is PHP, it might expect SESSION to be set on SERVER side.
                                 // Since we called API, the API must set SESSION.
                                 // If configured correctly, session cookie is shared (same domain).
                            } else {
                                 window.location.href = '../customer/dashboard.php';
                            }
                        }, 1000);
                    } else {
                        throw new Error(result.message || 'Login gagal');
                    }
                } catch (error) {
                    showAlert(error.message);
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
                    <span class="px-4 bg-white text-gray-500">Belum punya akun?</span>
                </div>
            </div>
            
            <!-- Register Link -->
            <a href="register.php" 
               class="w-full py-3 px-4 border-2 border-gray-200 hover:border-blue-500 hover:bg-blue-50 text-gray-700 font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                <i class="fas fa-user-plus"></i>
                <span>Daftar Sekarang</span>
            </a>
        </div>
        
        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="../index.php" class="text-white/80 hover:text-white transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Beranda
            </a>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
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
    </script>
</body>
</html>
