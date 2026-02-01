<?php
$page_title = 'Riwayat Booking';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}
?>

<main class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Riwayat Booking</h1>
            <p class="text-gray-600 mt-1">Daftar booking yang pernah Anda lakukan</p>
        </div>
        <a href="booking-baru.php" class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors shadow-sm shadow-primary-200">
            <i class="fas fa-plus mr-2"></i>Booking Baru
        </a>
    </div>

    <div id="bookingList" class="space-y-4">

        <div id="loadingState" class="text-center py-12">
            <div class="inline-block w-8 h-8 border-4 border-primary-600 border-t-transparent rounded-full animate-spin mb-4"></div>
            <p class="text-gray-500">Memuat riwayat booking...</p>
        </div>
    </div>

    <template id="emptyStateTemplate">
        <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
            </div>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">Belum ada riwayat booking</h2>
            <p class="text-gray-500 mb-6">Anda belum pernah melakukan booking service</p>
            <a href="booking-baru.php" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium">
                Buat booking sekarang <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </template>
</main>

<script src="../../assets/js/config.js"></script>
<script>
    const getStatusBadge = (status) => {
        const badges = {
            'menunggu': '<span class="px-3 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Menunggu Konfirmasi</span>',
            'dikonfirmasi': '<span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Dikonfirmasi</span>',
            'dikerjakan': '<span class="px-3 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800">Sedang Dikerjakan</span>',
            'selesai': '<span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Selesai</span>',
            'dibatalkan': '<span class="px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Dibatalkan</span>'
        };
        return badges[status] || status;
    };

    const formatDate = (dateStr) => {
        const options = {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        };
        return new Date(dateStr).toLocaleDateString('id-ID', options);
    };

    document.addEventListener('DOMContentLoaded', async function() {
        const listContainer = document.getElementById('bookingList');
        const loadingState = document.getElementById('loadingState');
        const emptyTemplate = document.getElementById('emptyStateTemplate');

        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}/booking`, { credentials: 'include' });
            const result = await response.json();

            loadingState.remove();

            if (!result.data || result.data.length === 0) {
                listContainer.appendChild(emptyTemplate.content.cloneNode(true));
                return;
            }

            result.data.forEach(booking => {
                const card = document.createElement('div');
                card.className = 'bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow';

                card.innerHTML = `
                <div class="flex flex-col md:flex-row justify-between md:items-center gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar-alt text-primary-600"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="font-semibold text-gray-900">${booking.kode_booking}</h3>
                                ${getStatusBadge(booking.status)}
                            </div>
                            <p class="text-sm text-gray-500 mb-1">
                                <i class="fas fa-car mr-1"></i> ${booking.merk} ${booking.tipe} (${booking.plat_nomor})
                            </p>
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-clock mr-1"></i> ${formatDate(booking.tanggal_booking)}, ${booking.jam_booking.substring(0,5)} WIB
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between md:justify-end gap-4 w-full md:w-auto mt-4 md:mt-0 pt-4 md:pt-0 border-t md:border-0 border-gray-100">
                        <div class="text-left md:text-right mr-4">
                            <p class="text-xs text-gray-500">Total Biaya</p>
                            <p class="font-bold text-primary-600">Rp ${Number(booking.total_harga).toLocaleString('id-ID')}</p>
                        </div>
                        <a href="detail-booking.php?id=${booking.id}" class="px-4 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 font-medium rounded-lg transition-colors text-sm">
                            Detail
                        </a>
                    </div>
                </div>
            `;
                listContainer.appendChild(card);
            });
        } catch (error) {
            console.error(error);
            listContainer.innerHTML = '<div class="text-center text-red-500 py-12">Gagal memuat data booking</div>';
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>