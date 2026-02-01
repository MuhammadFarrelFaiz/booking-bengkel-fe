<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pengaturan = get_pengaturan($pdo);

$stmt = $pdo->query("SELECT * FROM tb_master_layanan WHERE status = 'aktif' ORDER BY nama_layanan LIMIT 6");
$layanan = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pengaturan['deskripsi'] ?? 'Bengkel terpercaya dengan layanan profesional') ?>">
    <title><?= htmlspecialchars($pengaturan['nama_bengkel'] ?? 'Bengkel AutoCare') ?> - Booking Layanan Online</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='12' fill='%233b82f6'/%3E%3Cpath d='M48 36l-4-12c-1-3-4-5-7-5H27c-3 0-6 2-7 5l-4 12c-2 1-4 3-4 6v8c0 1 1 2 2 2h4c1 0 2-1 2-2v-2h24v2c0 1 1 2 2 2h4c1 0 2-1 2-2v-8c0-3-2-5-4-6zm-26-9c1-2 2-3 5-3h10c3 0 4 1 5 3l3 9H19l3-9zm-2 17c-2 0-4-2-4-4s2-4 4-4 4 2 4 4-2 4-4 4zm24 0c-2 0-4-2-4-4s2-4 4-4 4 2 4 4-2 4-4 4z' fill='%23fff'/%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af'
                        },
                        secondary: {
                            800: '#1e293b',
                            900: '#0f172a'
                        },
                        accent: {
                            DEFAULT: '#f59e0b',
                            light: '#fbbf24'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #3b82f6 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>

<body class="bg-gray-50">

    <nav class="fixed top-0 left-0 right-0 z-50 bg-transparent transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="#" class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-white rounded-xl shadow-lg flex items-center justify-center">
                        <i class="fas fa-car-side text-primary-600 text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-white">AutoCare</span>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#layanan" class="text-white/80 hover:text-white transition-colors">Layanan</a>
                    <a href="#tentang" class="text-white/80 hover:text-white transition-colors">Tentang Kami</a>
                    <a href="#kontak" class="text-white/80 hover:text-white transition-colors">Kontak</a>
                </div>

                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?= $_SESSION['role'] === 'admin' ? BASE_URL . 'admin/dashboard.php' : BASE_URL . 'customer/dashboard.php' ?>"
                            class="px-6 py-2.5 bg-white text-primary-600 font-semibold rounded-xl hover:bg-gray-100 transition-colors">
                            Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>auth/login.php"
                            class="text-white/80 hover:text-white transition-colors hidden sm:block">
                            Masuk
                        </a>
                        <a href="<?= BASE_URL ?>auth/register.php"
                            class="px-6 py-2.5 bg-accent text-white font-semibold rounded-xl hover:bg-accent-light transition-colors shadow-lg">
                            Daftar Gratis
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-gradient min-h-screen flex items-center relative overflow-hidden">

        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 relative">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center px-4 py-2 bg-white/10 rounded-full text-white/80 text-sm mb-6 backdrop-blur-sm">
                        <i class="fas fa-check-circle mr-2 text-green-400"></i>
                        Booking Online 24/7
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white mb-6 leading-tight">
                        Perawatan Mobil <br>
                        <span class="text-accent">Terpercaya</span> & Profesional
                    </h1>
                    <p class="text-lg text-white/70 mb-8 max-w-lg mx-auto lg:mx-0">
                        Booking layanan bengkel dengan mudah dan cepat. Tidak perlu antri, cukup pilih waktu yang sesuai dengan jadwal Anda.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        <a href="<?= isset($_SESSION['user_id']) ? BASE_URL . 'customer/booking-baru.php' : BASE_URL . 'auth/register.php' ?>"
                            class="w-full sm:w-auto px-8 py-4 bg-accent hover:bg-accent-light text-white font-bold rounded-xl shadow-lg shadow-amber-500/30 transition-all flex items-center justify-center space-x-2">
                            <i class="fas fa-calendar-plus"></i>
                            <span>Booking Sekarang</span>
                        </a>
                        <a href="#layanan"
                            class="w-full sm:w-auto px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl backdrop-blur-sm transition-all flex items-center justify-center space-x-2">
                            <i class="fas fa-tools"></i>
                            <span>Lihat Layanan</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-white/10">
                        <div class="text-center lg:text-left">
                            <div class="text-3xl font-bold text-white">500+</div>
                            <div class="text-white/60 text-sm">Customer Puas</div>
                        </div>
                        <div class="text-center lg:text-left">
                            <div class="text-3xl font-bold text-white">10+</div>
                            <div class="text-white/60 text-sm">Tahun Pengalaman</div>
                        </div>
                        <div class="text-center lg:text-left">
                            <div class="text-3xl font-bold text-white">24/7</div>
                            <div class="text-white/60 text-sm">Booking Online</div>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:block relative">
                    <div class="w-full h-96 bg-gradient-to-br from-white/10 to-white/5 rounded-3xl backdrop-blur-sm flex items-center justify-center float">
                        <i class="fas fa-car text-white/30 text-9xl"></i>
                    </div>

                    <div class="absolute -top-4 -right-4 bg-white rounded-xl shadow-xl p-4 animate-pulse">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-500"></i>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-800">Booking Sukses!</div>
                                <div class="text-xs text-gray-500">Service Rutin - 10:00</div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-white rounded-xl shadow-xl p-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-wrench text-blue-500"></i>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-800">Mekanik Berpengalaman</div>
                                <div class="text-xs text-gray-500">Teknisi Tersertifikasi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center px-4 py-2 bg-primary-100 rounded-full text-primary-600 text-sm font-medium mb-4">
                    <i class="fas fa-tools mr-2"></i>
                    Layanan Kami
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Layanan Bengkel Terlengkap
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Kami menyediakan berbagai layanan perawatan dan perbaikan mobil dengan harga terjangkau dan kualitas terbaik.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($layanan as $item): ?>
                    <div class="bg-gray-50 rounded-2xl p-8 card-hover border border-gray-100">
                        <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center mb-6">
                            <i class="fas fa-wrench text-primary-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3"><?= htmlspecialchars($item['nama_layanan']) ?></h3>
                        <p class="text-gray-600 mb-4"><?= htmlspecialchars($item['deskripsi'] ?? 'Layanan profesional untuk mobil Anda') ?></p>
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                            <div>
                                <span class="text-2xl font-bold text-primary-600"><?= format_rupiah($item['harga']) ?></span>
                            </div>
                            <div class="text-sm text-gray-500">
                                <i class="fas fa-clock mr-1"></i>
                                <?= $item['durasi_menit'] ?> menit
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-12">
                <a href="<?= isset($_SESSION['user_id']) ? BASE_URL . 'customer/booking-baru.php' : BASE_URL . 'auth/register.php' ?>"
                    class="inline-flex items-center px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl transition-colors shadow-lg shadow-primary-500/30">
                    <i class="fas fa-calendar-check mr-2"></i>
                    Booking Layanan
                </a>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="inline-flex items-center px-4 py-2 bg-accent/10 rounded-full text-accent text-sm font-medium mb-4">
                        <i class="fas fa-star mr-2"></i>
                        Mengapa Memilih Kami
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        Bengkel Terpercaya dengan Layanan Berkualitas
                    </h2>
                    <p class="text-gray-600 mb-8">
                        <?= htmlspecialchars($pengaturan['deskripsi'] ?? 'Kami berkomitmen memberikan layanan terbaik dengan harga yang kompetitif.') ?>
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user-check text-green-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Mekanik Berpengalaman</h3>
                                <p class="text-gray-600 text-sm">Teknisi kami tersertifikasi dan berpengalaman lebih dari 10 tahun.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Booking Online 24/7</h3>
                                <p class="text-gray-600 text-sm">Booking kapan saja, pilih waktu yang sesuai jadwal Anda.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shield-alt text-amber-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Garansi Layanan</h3>
                                <p class="text-gray-600 text-sm">Garansi untuk setiap layanan yang kami berikan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="bg-gradient-to-br from-primary-600 to-primary-800 rounded-3xl p-8 text-white">
                        <h3 class="text-2xl font-bold mb-6">Jam Operasional</h3>
                        <div class="space-y-4">
                            <?php 
                            $jam_operasional = get_grouped_jam_operasional($pdo);
                            $last_index = count($jam_operasional) - 1;
                            foreach ($jam_operasional as $index => $group): 
                                $border_class = ($index !== $last_index) ? 'border-b border-white/20' : '';
                            ?>
                            <div class="flex justify-between items-center py-3 <?= $border_class ?>">
                                <span>
                                    <?= $group['start_day'] ?>
                                    <?= ($group['start_day'] !== $group['end_day']) ? ' - ' . $group['end_day'] : '' ?>
                                </span>
                                <?php if ($group['is_buka']): ?>
                                    <span class="font-semibold"><?= $group['jam'] ?></span>
                                <?php else: ?>
                                    <span class="font-semibold text-red-300">Tutup</span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-8 pt-6 border-t border-white/20">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-phone text-xl"></i>
                                </div>
                                <div>
                                    <div class="text-white/70 text-sm">Hubungi Kami</div>
                                    <div class="font-semibold text-lg"><?= htmlspecialchars($pengaturan['no_telp'] ?? '021-12345678') ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 hero-gradient relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Siap Merawat Mobil Anda?
            </h2>
            <p class="text-white/70 text-lg mb-8 max-w-2xl mx-auto">
                Daftar sekarang dan dapatkan kemudahan booking layanan bengkel kapan saja dan di mana saja.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?= isset($_SESSION['user_id']) ? BASE_URL . 'customer/booking-baru.php' : BASE_URL . 'auth/register.php' ?>"
                    class="px-8 py-4 bg-accent hover:bg-accent-light text-white font-bold rounded-xl shadow-lg transition-all">
                    <i class="fas fa-calendar-plus mr-2"></i>
                    Booking Sekarang
                </a>
                <a href="tel:<?= htmlspecialchars($pengaturan['no_telp'] ?? '021-12345678') ?>"
                    class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl backdrop-blur-sm transition-all">
                    <i class="fas fa-phone mr-2"></i>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <footer id="kontak" class="bg-secondary-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">
                <div class="lg:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-accent rounded-xl flex items-center justify-center">
                            <i class="fas fa-car-side text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold">AutoCare</span>
                    </div>
                    <p class="text-gray-400 mb-6 max-w-md">
                        <?= htmlspecialchars($pengaturan['deskripsi'] ?? 'Bengkel terpercaya dengan layanan profesional dan harga bersahabat.') ?>
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-6">Kontak</h3>
                    <ul class="space-y-4 text-gray-400">
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt mt-1 text-accent"></i>
                            <span><?= htmlspecialchars($pengaturan['alamat_bengkel'] ?? 'Jl. Raya Otomotif No. 88, Jakarta') ?></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-phone text-accent"></i>
                            <span><?= htmlspecialchars($pengaturan['no_telp'] ?? '021-12345678') ?></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-accent"></i>
                            <span><?= htmlspecialchars($pengaturan['email_bengkel'] ?? 'info@bengkelautocare.com') ?></span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-6">Layanan</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#layanan" class="hover:text-white transition-colors">Service Rutin</a></li>
                        <li><a href="#layanan" class="hover:text-white transition-colors">Ganti Oli</a></li>
                        <li><a href="#layanan" class="hover:text-white transition-colors">Tune Up</a></li>
                        <li><a href="#layanan" class="hover:text-white transition-colors">AC Service</a></li>
                        <li><a href="#layanan" class="hover:text-white transition-colors">Spooring Balancing</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($pengaturan['nama_bengkel'] ?? 'Bengkel AutoCare') ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('bg-secondary-900', 'shadow-lg');
                navbar.classList.remove('bg-transparent');
            } else {
                navbar.classList.remove('bg-secondary-900', 'shadow-lg');
                navbar.classList.add('bg-transparent');
            }
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>