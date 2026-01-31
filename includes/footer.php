    <!-- Footer -->
    <footer class="bg-secondary-800 text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Info Bengkel -->
                <div>
                    <h3 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-car-side mr-2 text-accent"></i>
                        Bengkel AutoCare
                    </h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Bengkel terpercaya dengan layanan profesional dan harga bersahabat. 
                        Melayani berbagai jenis kendaraan roda 4.
                    </p>
                </div>
                
                <!-- Jam Operasional -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">
                        <i class="fas fa-clock mr-2 text-accent"></i>
                        Jam Operasional
                    </h3>
                    <ul class="text-gray-300 text-sm space-y-1">
                        <li class="flex justify-between">
                            <span>Senin - Jumat</span>
                            <span>08:00 - 17:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Sabtu</span>
                            <span>08:00 - 15:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Minggu</span>
                            <span class="text-red-400">Tutup</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Kontak -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">
                        <i class="fas fa-phone mr-2 text-accent"></i>
                        Hubungi Kami
                    </h3>
                    <ul class="text-gray-300 text-sm space-y-2">
                        <li>
                            <i class="fas fa-map-marker-alt w-5"></i>
                            Jl. Raya Otomotif No. 88, Jakarta Timur
                        </li>
                        <li>
                            <i class="fas fa-phone w-5"></i>
                            021-12345678
                        </li>
                        <li>
                            <i class="fas fa-envelope w-5"></i>
                            info@bengkelautocare.com
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400 text-sm">
                <p>&copy; <?= date('Y') ?> Bengkel AutoCare. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Main JS -->
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
    
    <?php if (isset($extra_js)): ?>
        <?= $extra_js ?>
    <?php endif; ?>
</body>
</html>
