<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

cek_login();
cek_admin();

$tanggal_mulai = $_GET['tanggal_mulai'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-t');

$pengaturan = get_pengaturan($pdo);

// Get stats
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai,
        SUM(CASE WHEN status = 'dibatalkan' THEN 1 ELSE 0 END) as batal,
        COALESCE(SUM(CASE WHEN status = 'selesai' THEN total_harga ELSE 0 END), 0) as pendapatan
    FROM tb_booking
    WHERE tanggal_booking BETWEEN ? AND ?
");
$stmt->execute([$tanggal_mulai, $tanggal_akhir]);
$stats = $stmt->fetch();

// Get bookings
$stmt = $pdo->prepare("
    SELECT b.kode_booking, b.tanggal_booking, b.jam_booking, b.total_harga, b.status,
           u.nama as nama_customer, k.merk, k.tipe, k.plat_nomor
    FROM tb_booking b
    JOIN tb_master_users u ON b.user_id = u.id
    JOIN tb_kendaraan k ON b.kendaraan_id = k.id
    WHERE b.tanggal_booking BETWEEN ? AND ?
    ORDER BY b.tanggal_booking DESC
");
$stmt->execute([$tanggal_mulai, $tanggal_akhir]);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Booking - <?= format_tanggal($tanggal_mulai) ?> s/d <?= format_tanggal($tanggal_akhir) ?></title>
    <!-- Favicon (Car Icon SVG) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='12' fill='%233b82f6'/%3E%3Cpath d='M48 36l-4-12c-1-3-4-5-7-5H27c-3 0-6 2-7 5l-4 12c-2 1-4 3-4 6v8c0 1 1 2 2 2h4c1 0 2-1 2-2v-2h24v2c0 1 1 2 2 2h4c1 0 2-1 2-2v-8c0-3-2-5-4-6zm-26-9c1-2 2-3 5-3h10c3 0 4 1 5 3l3 9H19l3-9zm-2 17c-2 0-4-2-4-4s2-4 4-4 4 2 4 4-2 4-4 4zm24 0c-2 0-4-2-4-4s2-4 4-4 4 2 4 4-2 4-4 4z' fill='%23fff'/%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-white p-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8 border-b-2 border-gray-800 pb-6">
            <h1 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($pengaturan['nama_bengkel'] ?? 'Bengkel AutoCare') ?></h1>
            <p class="text-gray-600"><?= htmlspecialchars($pengaturan['alamat_bengkel'] ?? '') ?></p>
            <p class="text-gray-600"><?= htmlspecialchars($pengaturan['no_telp'] ?? '') ?></p>
        </div>
        
        <h2 class="text-xl font-bold text-center mb-2">LAPORAN BOOKING</h2>
        <p class="text-center text-gray-600 mb-8">Periode: <?= format_tanggal($tanggal_mulai) ?> - <?= format_tanggal($tanggal_akhir) ?></p>
        
        <!-- Stats -->
        <div class="grid grid-cols-4 gap-4 mb-8">
            <div class="bg-gray-100 p-4 rounded-lg text-center">
                <div class="text-2xl font-bold"><?= $stats['total'] ?></div>
                <div class="text-sm text-gray-600">Total Booking</div>
            </div>
            <div class="bg-green-100 p-4 rounded-lg text-center">
                <div class="text-2xl font-bold text-green-700"><?= $stats['selesai'] ?></div>
                <div class="text-sm text-green-600">Selesai</div>
            </div>
            <div class="bg-red-100 p-4 rounded-lg text-center">
                <div class="text-2xl font-bold text-red-700"><?= $stats['batal'] ?></div>
                <div class="text-sm text-red-600">Dibatalkan</div>
            </div>
            <div class="bg-blue-100 p-4 rounded-lg text-center">
                <div class="text-lg font-bold text-blue-700"><?= format_rupiah($stats['pendapatan']) ?></div>
                <div class="text-sm text-blue-600">Pendapatan</div>
            </div>
        </div>
        
        <!-- Table -->
        <table class="w-full text-sm border-collapse border border-gray-300 mb-8">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border border-gray-300 px-3 py-2 text-left">No</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Kode</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Tanggal</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Customer</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Kendaraan</th>
                    <th class="border border-gray-300 px-3 py-2 text-right">Total</th>
                    <th class="border border-gray-300 px-3 py-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $i => $booking): ?>
                <tr>
                    <td class="border border-gray-300 px-3 py-2"><?= $i + 1 ?></td>
                    <td class="border border-gray-300 px-3 py-2 font-mono text-xs"><?= htmlspecialchars($booking['kode_booking']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= format_tanggal($booking['tanggal_booking']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($booking['nama_customer']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($booking['merk'] . ' ' . $booking['tipe']) ?></td>
                    <td class="border border-gray-300 px-3 py-2 text-right"><?= format_rupiah($booking['total_harga']) ?></td>
                    <td class="border border-gray-300 px-3 py-2 text-center"><?= ucfirst($booking['status']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Footer -->
        <div class="text-right text-sm text-gray-600">
            <p>Dicetak pada: <?= format_datetime(date('Y-m-d H:i:s')) ?></p>
        </div>
        
        <!-- Print Button -->
        <div class="mt-8 text-center no-print">
            <button onclick="window.print()" class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
            <button onclick="window.close()" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg ml-2">
                Tutup
            </button>
        </div>
    </div>
</body>
</html>
