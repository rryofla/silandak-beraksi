

<?php $__env->startSection('content'); ?>
<div class="space-y-8 font-poppins">
    
    <div class="mb-8 flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-gray-100 rounded-lg text-gray-500">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                    <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                    <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                </svg>
            </div>
            
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Dashboard</h1>
                <p class="text-sm text-gray-500">Ringkasan data statistik kependudukan terkini.</p>
            </div>
        </div>

        <div class="text-right">
            <span class="block text-xs font-medium text-gray-500 mb-1">
                <?php echo e(\Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y')); ?>

            </span>
            <div class="flex items-center gap-2 justify-end">
                <span id="liveClock" class="text-3xl font-bold text-gray-800 font-mono leading-none tracking-tight">
                    --:--:--
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        
        <div class="group relative bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-400 mb-1">Jumlah Keluarga</p>
                    <h3 class="text-3xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                        <?php echo e($jumlahKeluarga); ?>

                    </h3>
                </div>
                <div class="p-3 bg-blue-50 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 w-full bg-gray-100 rounded-full h-1.5">
                <div class="bg-blue-500 h-1.5 rounded-full" style="width: 70%"></div>
            </div>
        </div>

        <div class="group relative bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-400 mb-1">Jumlah Anggota Keluarga</p>
                    <h3 class="text-3xl font-bold text-gray-800 group-hover:text-indigo-600 transition-colors">
                        <?php echo e($jumlahAnggotaKeluarga); ?>

                    </h3>
                </div>
                <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M12 6a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm-1.5 8a4 4 0 0 0-4 4 2 2 0 0 0 2 2h7a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-3Zm6.82-3.096a5.51 5.51 0 0 0-2.797-6.293 3.5 3.5 0 1 1 2.796 6.292ZM19.5 18h.5a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-1.1a5.503 5.503 0 0 1-.471.762A5.998 5.998 0 0 1 19.5 18ZM4 7.5a3.5 3.5 0 0 1 5.477-2.889 5.5 5.5 0 0 0-2.796 6.293A3.501 3.501 0 0 1 4 7.5ZM7.1 12H6a4 4 0 0 0-4 4 2 2 0 0 0 2 2h.5a5.998 5.998 0 0 1 3.071-5.238A5.505 5.505 0 0 1 7.1 12Z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 w-full bg-gray-100 rounded-full h-1.5">
                <div class="bg-indigo-500 h-1.5 rounded-full" style="width: 60%"></div>
            </div>
        </div>

        <div class="group relative bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-400 mb-1">Laki-laki</p>
                    <h3 class="text-3xl font-bold text-gray-800 group-hover:text-cyan-600 transition-colors">
                        <?php echo e($jumlahAnggotaKeluargaLaki); ?>

                    </h3>
                </div>
                <div class="p-3 bg-cyan-50 rounded-xl text-cyan-600 group-hover:bg-cyan-600 group-hover:text-white transition-all duration-300">
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 w-full bg-gray-100 rounded-full h-1.5">
                <div class="bg-cyan-500 h-1.5 rounded-full" style="width: <?php echo e($jumlahAnggotaKeluarga > 0 ? ($jumlahAnggotaKeluargaLaki / $jumlahAnggotaKeluarga * 100) : 0); ?>%"></div>
            </div>
        </div>

        <div class="group relative bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-400 mb-1">Perempuan</p>
                    <h3 class="text-3xl font-bold text-gray-800 group-hover:text-pink-500 transition-colors">
                        <?php echo e($jumlahAnggotaKeluargaPerempuan); ?>

                    </h3>
                </div>
                <div class="p-3 bg-pink-50 rounded-xl text-pink-500 group-hover:bg-pink-500 group-hover:text-white transition-all duration-300">
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2" d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </div>
            </div>
             <div class="mt-4 w-full bg-gray-100 rounded-full h-1.5">
                <div class="bg-pink-500 h-1.5 rounded-full" style="width: <?php echo e($jumlahAnggotaKeluarga > 0 ? ($jumlahAnggotaKeluargaPerempuan / $jumlahAnggotaKeluarga * 100) : 0); ?>%"></div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="text-xl font-bold text-gray-800">Analisis Klasifikasi Keluarga</h4>
                <p class="text-sm text-gray-500">Distribusi data keluarga berdasarkan indikator kemiskinan.</p>
            </div>
             <div class="hidden md:block">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                    <span class="w-2 h-2 mr-1 bg-blue-600 rounded-full animate-pulse"></span>
                    Live Data
                </span>
            </div>
        </div>

        <div class="relative w-full h-96">
            <canvas id="chartKeluarga"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // --- 1. SCRIPT JAM LIVE WITA ---
        function updateClock() {
            const clockElement = document.getElementById('liveClock');
            if (clockElement) {
                const now = new Date();
                
                // Set zona waktu ke WITA (Makassar)
                const options = { 
                    timeZone: 'Asia/Makassar', 
                    hour: '2-digit', 
                    minute: '2-digit', 
                    second: '2-digit',
                    hour12: false 
                };
                
                // Format waktu Indonesia
                const timeString = new Intl.DateTimeFormat('id-ID', options).format(now);
                
                // Ganti titik dengan titik dua (jika format default pakai titik)
                clockElement.textContent = timeString.replace(/\./g, ':');
            }
        }
        
        // Jalankan setiap 1 detik
        setInterval(updateClock, 1000);
        updateClock(); // Jalankan langsung saat load


        // --- 2. SCRIPT GRAFIK (Dari Kode Lama) ---
        var ctx = document.getElementById('chartKeluarga').getContext('2d');
        var data = <?php echo json_encode($klasifikasi, 15, 512) ?>;

        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Object.keys(data),
                datasets: [{
                    label: 'Jumlah Keluarga',
                    data: Object.values(data),
                    // Warna Pastel Modern
                    backgroundColor: [
                        'rgba(239, 68, 68, 0.7)',   // Merah
                        'rgba(59, 130, 246, 0.7)',  // Biru
                        'rgba(245, 158, 11, 0.7)',  // Orange
                        'rgba(16, 185, 129, 0.7)'   // Hijau
                    ],
                    borderColor: [
                        'rgba(239, 68, 68, 1)',
                        'rgba(59, 130, 246, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(16, 185, 129, 1)'
                    ],
                    borderWidth: 0,
                    borderRadius: 8,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: { family: "'Poppins', sans-serif" },
                            usePointStyle: true
                        }
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'end',
                        formatter: function(value, context) {
                            return value;
                        },
                        font: { weight: 'bold' }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f3f4f6',
                            borderDash: [5, 5]
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/dashboard.blade.php ENDPATH**/ ?>