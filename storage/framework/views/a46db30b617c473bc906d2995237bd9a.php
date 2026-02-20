

<?php $__env->startSection('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="font-poppins">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard <?php echo e(auth()->user()->level == 'kecamatan' ? 'Kecamatan' : 'Desa'); ?></h1>
            <p class="text-gray-500 mt-1">
                Selamat datang, <span class="font-bold text-blue-600"><?php echo e(auth()->user()->nama); ?></span>!
            </p>
        </div>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(auth()->user()->level, ['admin', 'kecamatan'])): ?>
        <form action="<?php echo e(route('dashboard')); ?>" method="GET" class="flex items-center gap-2 bg-gray-50 p-2 rounded-xl border border-gray-200">
            <span class="text-sm font-bold text-gray-500 hidden md:block px-2">Data Bulan:</span>
            <select name="bulan" class="border-gray-300 rounded-lg text-sm py-1.5 focus:ring-blue-500 focus:border-blue-500">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bln): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($bln); ?>" <?php echo e($filterBulan == $bln ? 'selected' : ''); ?>><?php echo e($bln); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
            <input type="number" name="tahun" value="<?php echo e($filterTahun); ?>" class="w-20 border-gray-300 rounded-lg text-sm py-1.5 focus:ring-blue-500 focus:border-blue-500">
            <button type="submit" class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm font-bold hover:bg-blue-700 transition">Lihat</button>
        </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->level == 'desa'): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($tunggakanBulan) > 0): ?>
            <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-3xl p-8 text-white shadow-xl shadow-red-200 relative overflow-hidden mb-8">
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-6">
                        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center animate-pulse shrink-0">
                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold mb-2">Peringatan Tunggakan Laporan!</h2>
                            <p class="text-red-100 text-lg">Desa Anda belum mengirimkan laporan untuk bulan: 
                                <b class="text-white bg-red-800/50 px-3 py-1 rounded-lg ml-2 border border-red-400">
                                    <?php echo e(implode(', ', $tunggakanBulan)); ?> (<?php echo e(date('Y')); ?>)
                                </b>
                            </p>
                            <p class="text-sm mt-3 text-red-100 opacity-90">*Segera laporkan data warga yang meninggal. Jika tidak ada, wajib mengirim form dengan status <b class="text-white">Laporan NIHIL</b>.</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('kematian.create')); ?>" class="whitespace-nowrap bg-white text-red-600 font-bold px-8 py-4 rounded-xl shadow-lg hover:bg-gray-50 hover:scale-105 transition-transform duration-300 flex items-center gap-2 text-lg shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Masukan Laporan
                    </a>
                </div>
                <div class="absolute -right-10 -top-10 w-64 h-64 bg-white opacity-10 rounded-full"></div>
            </div>
        <?php else: ?>
            <div class="bg-gradient-to-r from-green-500 to-teal-500 rounded-3xl p-8 text-white shadow-xl shadow-green-200 flex items-center gap-6 mb-8">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold mb-1">Luar Biasa, Operator <?php echo e(auth()->user()->desa->nama_desa ?? ''); ?>!</h2>
                    <p class="text-green-100">Desa Anda <b>disiplin</b> dan tidak memiliki tunggakan laporan di tahun ini.</p>
                    <p class="text-sm mt-2"><a href="<?php echo e(route('kematian.index')); ?>" class="underline hover:text-white">Lihat riwayat laporan</a></p>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(auth()->user()->level, ['admin', 'kecamatan'])): ?>
    
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-2xl text-white shadow-lg shadow-blue-200 relative overflow-hidden">
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-blue-100 font-medium mb-1">Total Warga Meninggal</p>
                        <h3 class="text-4xl font-bold"><?php echo e($total_meninggal); ?> <span class="text-lg font-normal text-blue-200">Jiwa</span></h3>
                    </div>
                    <div class="p-2 bg-white/20 rounded-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                <div class="relative z-10 mt-4 text-xs text-blue-100 font-bold bg-blue-700/50 inline-block px-3 py-1 rounded-full">
                    Bulan: <?php echo e($filterBulan); ?> <?php echo e($filterTahun); ?>

                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 font-medium mb-1">Proses Pengajuan</p>
                        <h3 class="text-4xl font-bold text-yellow-500"><?php echo e($proses_pengajuan); ?> <span class="text-lg font-normal text-gray-400">Data</span></h3>
                    </div>
                    <div class="p-2 bg-yellow-50 rounded-lg group-hover:bg-yellow-100 transition">
                        <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($proses_pengajuan > 0): ?>
                        <a href="<?php echo e(route('kematian.verifikasi_page')); ?>" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1">
                            Cek Data Masuk <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    <?php else: ?>
                        <span class="text-xs text-gray-400">Belum ada pengajuan baru</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm relative overflow-hidden group hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 font-medium mb-1">Desa Sudah Melapor</p>
                        <h3 class="text-4xl font-bold text-green-500">
                            <?php echo e($desa_melapor); ?>

                            <span class="text-lg font-bold text-gray-300">/ <?php echo e($total_desa); ?></span>
                        </h3>
                    </div>
                    <div class="p-2 bg-green-50 rounded-lg group-hover:bg-green-100 transition">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 text-xs text-gray-400">
                    Desa yang telah mengirim laporan (termasuk Nihil)
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <div class="flex justify-between items-center mb-4 border-b pb-3">
                    <h3 class="text-lg font-bold text-gray-800">Grafik Kematian per Desa</h3>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded"><?php echo e($filterBulan); ?> <?php echo e($filterTahun); ?></span>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="kematianChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 border-b border-gray-100 bg-red-50">
                    <h3 class="text-lg font-bold text-red-800 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Belum Melapor
                    </h3>
                    <p class="text-xs text-red-600 mt-1">Bulan <?php echo e($filterBulan); ?> <?php echo e($filterTahun); ?></p>
                </div>
                
                <div class="p-0 flex-1 overflow-y-auto max-h-72">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($desaBelumLapor) > 0): ?>
                        <ul class="divide-y divide-gray-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $desaBelumLapor; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="p-4 flex items-center gap-3 hover:bg-red-50/50 transition">
                                    <div class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_5px_rgba(239,68,68,0.8)]"></div>
                                    <span class="text-sm font-semibold text-gray-700"><?php echo e($desa->nama_desa); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </ul>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center h-full p-6 text-center">
                            <div class="w-12 h-12 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h4 class="font-bold text-gray-800">Luar Biasa!</h4>
                            <p class="text-xs text-gray-500 mt-1">Seluruh desa sudah mengirim laporan bulan ini.</p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('kematianChart').getContext('2d');
                
                const labels = <?php echo json_encode($chartLabels, 15, 512) ?>;
                const dataCounts = <?php echo json_encode($chartData, 15, 512) ?>;

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Meninggal',
                            data: dataCounts,
                            backgroundColor: 'rgba(37, 99, 235, 0.8)',
                            borderColor: 'rgba(29, 78, 216, 1)',
                            borderWidth: 1,
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.raw + ' Orang Meninggal';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 }
                            },
                            x: {
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 45,
                                    font: { size: 10 }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\silapor-mati\resources\views/home.blade.php ENDPATH**/ ?>