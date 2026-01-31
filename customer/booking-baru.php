<?php
$page_title = 'Booking Baru';
session_start();

// Simple Auth Check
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

<main class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Booking Baru</h1>
        <p class="text-gray-600 mt-1">Booking layanan bengkel dengan mudah</p>
    </div>
    
    <div id="alertContainer"></div>

    <!-- Loading State -->
    <div id="pageLoading" class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center">
        <div class="inline-block w-8 h-8 border-4 border-primary-600 border-t-transparent rounded-full animate-spin mb-4"></div>
        <p class="text-gray-500">Memuat data...</p>
    </div>

    <!-- Empty State (No Vehicles) -->
    <div id="emptyState" class="hidden bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center">
        <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-car text-amber-600 text-3xl"></i>
        </div>
        <h2 class="text-xl font-semibold text-gray-900 mb-2">Belum ada kendaraan</h2>
        <p class="text-gray-500 mb-6">Tambahkan kendaraan terlebih dahulu sebelum melakukan booking</p>
        <a href="tambah-kendaraan.php" class="inline-flex items-center px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors">
            <i class="fas fa-plus mr-2"></i>Tambah Kendaraan
        </a>
    </div>

    <!-- Booking Form -->
    <form id="bookingForm" class="hidden space-y-6">
        
        <!-- Step 1: Select Vehicle -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full inline-flex items-center justify-center text-sm mr-2">1</span>
                Pilih Kendaraan
            </h2>
            <div id="vehicleList" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Vehicles injected here -->
            </div>
            <a href="tambah-kendaraan.php" class="inline-flex items-center mt-4 text-sm text-primary-600 hover:text-primary-700">
                <i class="fas fa-plus mr-2"></i>Tambah Kendaraan Baru
            </a>
        </div>
        
        <!-- Step 2: Select Services -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full inline-flex items-center justify-center text-sm mr-2">2</span>
                Pilih Layanan
            </h2>
            <div id="serviceList" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <!-- Services injected here -->
            </div>
        </div>
        
        <!-- Step 3: Select Date & Time -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full inline-flex items-center justify-center text-sm mr-2">3</span>
                Pilih Tanggal & Waktu
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Booking</label>
                    <input type="date" name="tanggal_booking" id="tanggal_booking" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Slot Waktu</label>
                    <select name="jam_booking" id="jam_booking" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none">
                        <option value="">Pilih tanggal terlebih dahulu</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Step 4: Notes -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full inline-flex items-center justify-center text-sm mr-2">4</span>
                Keluhan / Catatan
            </h2>
            <textarea name="keluhan" id="keluhan" rows="3" placeholder="Jelaskan keluhan atau catatan tambahan (opsional)..."
                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-200 focus:border-primary-500 outline-none"></textarea>
        </div>
        
        <!-- Summary -->
        <div class="bg-gradient-to-br from-primary-600 to-primary-800 rounded-2xl p-6 text-white">
            <h2 class="text-lg font-semibold mb-4">Ringkasan Booking</h2>
            <div class="space-y-3 mb-6">
                <div class="flex justify-between">
                    <span class="text-white/80">Total Layanan</span>
                    <span id="totalLayanan" class="font-semibold">0 layanan</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-white/80">Estimasi Durasi</span>
                    <span id="totalDurasi" class="font-semibold">0 menit</span>
                </div>
                <div class="flex justify-between text-xl pt-3 border-t border-white/20">
                    <span>Total Biaya</span>
                    <span id="totalHarga" class="font-bold">Rp 0</span>
                </div>
            </div>
            <button type="submit" id="submitBtn" disabled
                    class="w-full py-4 bg-white text-primary-600 font-bold rounded-xl hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="fas fa-calendar-check mr-2"></i>Konfirmasi Booking
            </button>
        </div>
    </form>
</main>

<script>
// Format Rupiah Helper
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
};

document.addEventListener('DOMContentLoaded', async function() {
    const pageLoading = document.getElementById('pageLoading');
    const emptyState = document.getElementById('emptyState');
    const bookingForm = document.getElementById('bookingForm');
    
    // Set min date to today, max 30 days
    const dateInput = document.getElementById('tanggal_booking');
    const today = new Date().toISOString().split('T')[0];
    const maxDate = new Date();
    maxDate.setDate(maxDate.getDate() + 30);
    dateInput.min = today;
    dateInput.max = maxDate.toISOString().split('T')[0];

    try {
        // Load Vehicles and Services in parallel
        const [vehiclesRes, servicesRes] = await Promise.all([
            fetch(`${CONFIG.API_BASE_URL}/kendaraan`),
            fetch(`${CONFIG.API_BASE_URL}/services`)
        ]);

        const vehiclesData = await vehiclesRes.json();
        const servicesData = await servicesRes.json();

        // Check Vehicles
        if (!vehiclesData.data || vehiclesData.data.length === 0) {
            pageLoading.classList.add('hidden');
            emptyState.classList.remove('hidden');
            return;
        }

        // Render Vehicles
        const vehicleList = document.getElementById('vehicleList');
        vehiclesData.data.forEach(v => {
            vehicleList.innerHTML += `
                <label class="cursor-pointer">
                    <input type="radio" name="kendaraan_id" value="${v.id}" required class="peer hidden vehicle-radio">
                    <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-primary-500 peer-checked:bg-primary-50 transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gray-100 peer-checked:bg-primary-100 rounded-xl flex items-center justify-center icon-container">
                                <i class="fas fa-car text-gray-400 peer-checked:text-primary-600 icon-el"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">${v.merk} ${v.tipe}</h4>
                                <p class="text-sm text-gray-500">${v.plat_nomor}</p>
                            </div>
                        </div>
                    </div>
                </label>
            `;
        });

        // Render Services
        const serviceList = document.getElementById('serviceList');
        servicesData.data.forEach(s => {
            if(s.status === 'aktif' || !s.status) { // Assuming active if status not set or explicitly active
                serviceList.innerHTML += `
                    <label class="cursor-pointer">
                        <input type="checkbox" name="layanan_id[]" value="${s.id}" 
                               data-harga="${s.harga}" data-durasi="${s.durasi_menit}"
                               class="peer hidden service-checkbox">
                        <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-primary-500 peer-checked:bg-primary-50 transition-all">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-5 h-5 border-2 border-gray-300 rounded peer-checked:bg-primary-500 peer-checked:border-primary-500 flex items-center justify-center checkbox-indicator">
                                        <i class="fas fa-check text-white text-xs hidden"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">${s.nama_layanan}</h4>
                                        <p class="text-xs text-gray-500">${s.durasi_menit} menit</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-primary-600">${formatRupiah(s.harga)}</span>
                            </div>
                        </div>
                    </label>
                `;
            }
        });

        pageLoading.classList.add('hidden');
        bookingForm.classList.remove('hidden');

        // Attach Events
        attachVisualEvents();
        
    } catch (error) {
        console.error(error);
        alert('Gagal memuat data sistem. Silakan refresh halaman.');
    }
});

function attachVisualEvents() {
    // Determine visuals for radios and checkboxes
    document.querySelectorAll('.vehicle-radio').forEach(radio => {
        radio.addEventListener('change', () => {
             updateTotals();
             // Visual update handled by CSS mostly, but specific icon classes toggling can be done if needed logic depends on it
             // Actually Tailwind peer-checked handles most constraints
        });
    });

    document.querySelectorAll('.service-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            // Toggle check icon
            const indicator = this.nextElementSibling.querySelector('.checkbox-indicator i');
            if (this.checked) indicator.classList.remove('hidden');
            else indicator.classList.add('hidden');
            
            updateTotals();
        });
    });
    
    // Date Change
    const dateInput = document.getElementById('tanggal_booking');
    dateInput.addEventListener('change', async function() {
        const date = this.value;
        if (!date) return;
        
        const slotSelect = document.getElementById('jam_booking');
        slotSelect.innerHTML = '<option value="">Memuat slot...</option>';
        slotSelect.disabled = true;
        
        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}/booking/slots?tanggal=${date}`);
            const result = await response.json();
            
            slotSelect.innerHTML = '';
            
            if (result.message && result.message.includes('libur')) {
                slotSelect.innerHTML = '<option value="">Hari Libur / Tutup</option>';
            } else if (!result.data || result.data.length === 0) {
                 if (result.message && result.message.includes('Tutup')) {
                     slotSelect.innerHTML = '<option value="">Bengkel Tutup</option>';
                 } else {
                     slotSelect.innerHTML = '<option value="">Penuh / Tidak Tersedia</option>';
                 }
            } else {
                slotSelect.innerHTML = '<option value="">Pilih Slot Waktu</option>';
                result.data.forEach(slot => {
                    const label = `${slot.jam_mulai.substring(0,5)} - ${slot.jam_selesai ? slot.jam_selesai.substring(0,5) : '?'} (Sisa: ${slot.tersedia})`;
                    slotSelect.innerHTML += `<option value="${slot.jam_mulai}">${label}</option>`;
                });
                slotSelect.disabled = false;
            }
            updateTotals(); // Check submit button
        } catch (error) {
            console.error(error);
            slotSelect.innerHTML = '<option value="">Error memuat slot</option>';
        }
    });
    
    document.getElementById('jam_booking').addEventListener('change', updateTotals);
}

function updateTotals() {
    const checkboxes = document.querySelectorAll('.service-checkbox:checked');
    let total = 0, durasi = 0;
    
    checkboxes.forEach(cb => {
        total += parseFloat(cb.dataset.harga);
        durasi += parseInt(cb.dataset.durasi);
    });
    
    document.getElementById('totalLayanan').textContent = checkboxes.length + ' layanan';
    document.getElementById('totalDurasi').textContent = durasi + ' menit';
    document.getElementById('totalHarga').textContent = formatRupiah(total);
    
    // Enable/Disable Submit
    const vehicle = document.querySelector('input[name="kendaraan_id"]:checked');
    const date = document.getElementById('tanggal_booking').value;
    const time = document.getElementById('jam_booking').value;
    const btn = document.getElementById('submitBtn');
    
    btn.disabled = !(vehicle && checkboxes.length > 0 && date && time);
}

// Handle Submit
document.getElementById('bookingForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('submitBtn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    
    const formData = new FormData(this);
    const data = {
        kendaraan_id: formData.get('kendaraan_id'),
        layanan_id: formData.getAll('layanan_id[]'),
        tanggal_booking: formData.get('tanggal_booking'),
        jam_booking: formData.get('jam_booking'),
        keluhan: formData.get('keluhan')
    };
    
    try {
        const response = await fetch(`${CONFIG.API_BASE_URL}/booking`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (response.ok) {
            window.location.href = `detail-booking.php?id=${result.data.id}&status=new`;
        } else {
            throw new Error(result.message || 'Gagal membuat booking');
        }
    } catch (error) {
        console.error(error);
        const container = document.getElementById('alertContainer');
        container.innerHTML = `
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-center justify-between">
                <div><i class="fas fa-exclamation-circle mr-2"></i>${error.message}</div>
            </div>
        `;
        window.scrollTo(0, 0);
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
