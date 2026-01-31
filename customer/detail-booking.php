<?php
$page_title = 'Detail Booking';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$booking_id = $_GET['id'] ?? 0;
?>

<!-- Config JS -->
<script src="../../assets/js/config.js"></script>

<main class="max-w-4xl mx-auto px-4 py-8">
    <!-- Loading State -->
    <div id="pageLoading" class="text-center py-12">
        <div class="inline-block w-8 h-8 border-4 border-primary-600 border-t-transparent rounded-full animate-spin mb-4"></div>
        <p class="text-gray-500">Memuat detail booking...</p>
    </div>

    <div id="content" class="hidden space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between md:items-center gap-4">
            <div>
                <a href="riwayat-booking.php" class="text-gray-500 hover:text-gray-700 text-sm mb-2 inline-block">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Riwayat
                </a>
                <h1 class="text-2xl font-bold text-gray-900">
                    Booking <span id="bookingCode" class="text-primary-600"></span>
                </h1>
            </div>
            <div id="statusBadgeContainer"></div>
        </div>

        <!-- Alert Container -->
        <div id="alertContainer"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column: Details -->
            <div class="md:col-span-2 space-y-6">
                
                <!-- Vehicle Info -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Informasi Kendaraan</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Kendaraan</p>
                            <p id="vehicleName" class="font-medium text-gray-900"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Plat Nomor</p>
                            <p id="vehiclePlate" class="font-medium text-gray-900"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tahun / Warna</p>
                            <p id="vehicleMeta" class="font-medium text-gray-900"></p>
                        </div>
                    </div>
                </div>

                <!-- Services List -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Layanan yang Dipesan</h2>
                    <div id="servicesList" class="space-y-4">
                        <!-- Services injected here -->
                    </div>
                </div>
                
                <!-- Complaint/Notes -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Keluhan / Catatan</h2>
                    <p id="complaint" class="text-gray-700 bg-gray-50 p-4 rounded-xl"></p>
                </div>
            </div>

            <!-- Right Column: Summary & Actions -->
            <div class="space-y-6">
                <!-- Schedule -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Jadwal Booking</h2>
                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tanggal</p>
                            <p id="bookingDate" class="font-medium text-gray-900"></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Jam</p>
                            <p id="bookingTime" class="font-medium text-gray-900"></p>
                        </div>
                    </div>
                </div>

                <!-- Cost Summary -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Rincian Biaya</h2>
                    <div class="flex justify-between items-center py-2 border-t border-gray-100 mt-2">
                        <span class="text-gray-900 font-bold">Total Biaya</span>
                        <span id="totalPrice" class="text-primary-600 font-bold text-xl"></span>
                    </div>
                    <p class="text-xs text-gray-500 mt-4 text-center">Biaya dapat berubah jika ada tambahan sparepart atau layanan di tempat.</p>
                </div>

                <!-- Actions -->
                <div id="actionContainer">
                    <!-- Cancel button injected if status is 'menunggu' -->
                </div>
            </div>
        </div>
    </div>
</main>

<script>
const bookingId = <?= json_encode($booking_id) ?>;

// Helpers
const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
const formatDate = (dateStr) => {
    const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
    return new Date(dateStr).toLocaleDateString('id-ID', options);
};
const getStatusBadge = (status) => {
    const badges = {
        'menunggu': '<span class="px-4 py-2 text-sm font-medium rounded-full bg-yellow-100 text-yellow-800">Menunggu Konfirmasi</span>',
        'dikonfirmasi': '<span class="px-4 py-2 text-sm font-medium rounded-full bg-blue-100 text-blue-800">Dikonfirmasi</span>',
        'dikerjakan': '<span class="px-4 py-2 text-sm font-medium rounded-full bg-purple-100 text-purple-800">Sedang Dikerjakan</span>',
        'selesai': '<span class="px-4 py-2 text-sm font-medium rounded-full bg-green-100 text-green-800">Selesai</span>',
        'dibatalkan': '<span class="px-4 py-2 text-sm font-medium rounded-full bg-red-100 text-red-800">Dibatalkan</span>'
    };
    return badges[status] || status;
};

document.addEventListener('DOMContentLoaded', async function() {
    if (!bookingId) {
        alert('ID Booking tidak ditemukan');
        window.location.href = 'riwayat-booking.php';
        return;
    }

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/booking/` + bookingId.toString());
        // Note: Router uses get logic. /booking/123 maps to show(123) correctly.
        
        if (!response.ok) throw new Error('Booking tidak ditemukan');
        
        const result = await response.json();
        renderBooking(result.data);
        
    } catch (error) {
        console.error(error);
        document.getElementById('pageLoading').innerHTML = `<p class="text-red-500">Gagal memuat booking: ${error.message}</p>`;
    }
});

function renderBooking(data) {
    document.getElementById('pageLoading').classList.add('hidden');
    document.getElementById('content').classList.remove('hidden');

    // Header
    document.getElementById('bookingCode').textContent = data.kode_booking;
    document.getElementById('statusBadgeContainer').innerHTML = getStatusBadge(data.status);

    // Vehicle
    document.getElementById('vehicleName').textContent = `${data.merk} ${data.tipe}`;
    document.getElementById('vehiclePlate').textContent = data.plat_nomor;
    document.getElementById('vehicleMeta').textContent = `${data.tahun} / ${data.warna}`;

    // Services
    const list = document.getElementById('servicesList');
    if (data.services && data.services.length > 0) {
        data.services.forEach(svc => {
            list.innerHTML += `
                <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="font-medium text-gray-900">${svc.nama_layanan}</p>
                        <p class="text-xs text-gray-500">${svc.durasi_menit} menit</p>
                    </div>
                    <span class="font-medium text-gray-600">${formatRupiah(svc.harga)}</span>
                </div>
            `;
        });
    } else {
        list.innerHTML = '<p class="text-gray-500 italic">Tidak ada detail layanan</p>';
    }

    // Info
    document.getElementById('complaint').textContent = data.keluhan || '-';
    document.getElementById('bookingDate').textContent = formatDate(data.tanggal_booking);
    document.getElementById('bookingTime').textContent = data.jam_booking.substring(0,5) + ' WIB';
    document.getElementById('totalPrice').textContent = formatRupiah(data.total_harga);

    // Actions
    if (data.status === 'menunggu') {
        const btn = document.createElement('button');
        btn.className = 'w-full py-3 border-2 border-red-500 text-red-600 font-bold rounded-xl hover:bg-red-50 transition-colors';
        btn.innerHTML = '<i class="fas fa-times mr-2"></i>Batalkan Booking';
        btn.onclick = () => cancelBooking(data.id);
        document.getElementById('actionContainer').appendChild(btn);
    }
}

async function cancelBooking(id) {
    if (!confirm('Apakah Anda yakin ingin membatalkan booking ini?')) return;

    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/booking/cancel`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id })
        });
        
        const result = await response.json();
        
        if (response.ok) {
            alert('Booking berhasil dibatalkan');
            location.reload();
        } else {
            throw new Error(result.message || 'Gagal membatalkan booking');
        }
    } catch (error) {
        alert(error.message);
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
