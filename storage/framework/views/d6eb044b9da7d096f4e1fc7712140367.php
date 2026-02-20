

<?php $__env->startSection('content'); ?>
<div class="space-y-6 font-poppins">

    <div class="flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-white rounded-xl shadow-sm border border-gray-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
            </div>
            <div>
                
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Tinjauan Perubahan Data</h1>
                <p class="text-sm text-gray-500">Verifikasi Keluarga No. KK: <span class="font-bold text-gray-700 font-mono"><?php echo e($data->kk); ?></span></p>
            </div>
        </div>
        
        
        <a href="<?php echo e(route('verifikasi.index', ['model_type' => 'keluarga'])); ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-gray-800 transition-colors font-medium text-sm shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Batal / Kembali
        </a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm">
        <div class="flex items-center">
            <div class="ml-3">
                <p class="text-sm text-green-700 font-medium"><?php echo e(session('success')); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center sticky top-6">
                
                <div class="w-24 h-24 rounded-full bg-blue-50 flex items-center justify-center mb-4 border-4 border-white shadow-sm">
                    <span class="text-3xl font-bold text-blue-600">KK</span>
                </div>
                
                <h2 class="text-lg font-bold text-gray-800 font-mono tracking-wider"><?php echo e($data->kk); ?></h2>
                <div class="inline-block mt-2 px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-bold border border-blue-100 uppercase">
                    Kepala Keluarga: <?php echo e($data->kepalaKeluarga->nama ?? 'Belum Set'); ?>

                </div>

                <div class="w-full mt-6 space-y-4 text-left bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-400 mb-0.5">Alamat</label>
                        <div class="font-medium text-sm text-gray-700"><?php echo e($data->alamat); ?></div>
                    </div>
                    <div class="border-t border-gray-200 pt-3">
                        <label class="block text-[10px] uppercase font-bold text-gray-400 mb-0.5">Wilayah</label>
                        <div class="font-medium text-sm text-gray-700">
                            <?php echo e($data->desa->nama_desa ?? '-'); ?>, <?php echo e($data->kecamatan->nama_kecamatan ?? '-'); ?>

                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-3 flex justify-between">
                         <div>
                            <label class="block text-[10px] uppercase font-bold text-gray-400 mb-0.5">RT / RW</label>
                            <div class="font-medium text-sm text-gray-700"><?php echo e($data->rt); ?> / <?php echo e($data->rw); ?></div>
                         </div>
                         <div class="text-right">
                            <label class="block text-[10px] uppercase font-bold text-gray-400 mb-0.5">Anggota</label>
                            <div class="font-medium text-sm text-gray-700"><?php echo e($data->anggota->count()); ?> Orang</div>
                         </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-800 text-lg">Detail Riwayat Perubahan</h3>
                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-lg border border-gray-200"><?php echo e($data->pendingChanges->count()); ?> Item</span>
            </div>

            <div class="space-y-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $data->pendingChanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                    
                    <div class="bg-gray-50/80 p-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white rounded-lg border border-gray-200 text-gray-500 shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </div>
                            <div>
                                <div class="text-[10px] uppercase font-bold text-gray-400 tracking-wide">PARAMETER</div>
                                <div class="font-bold text-gray-800 text-sm"><?php echo e(str_replace('_', ' ', $p->field)); ?></div>
                            </div>
                        </div>

                        <div class="text-right">
                            <div class="text-[10px] uppercase font-bold text-red-400 tracking-wide mb-0.5">SEBELUMNYA</div>
                            <div class="text-sm font-medium text-gray-500 line-through decoration-red-300">
                                <?php echo e($p->old_value ?? '(Kosong)'); ?>

                            </div>
                        </div>
                    </div>

                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        
                        <div class="flex-1">
                            <div class="text-[10px] uppercase font-bold text-green-600 tracking-wide mb-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                MENJADI (BARU)
                            </div>
                            <div class="text-base font-bold text-gray-900 bg-green-50 inline-block px-3 py-1 rounded-lg border border-green-100">
                                <?php echo e($p->new_value); ?>

                            </div>
                            <div class="text-[10px] text-gray-400 mt-1 pl-1">
                                Update: <?php echo e(\Carbon\Carbon::parse($p->created_at)->format('d M Y, H:i')); ?>

                            </div>
                        </div>

                        <div class="flex-shrink-0">
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($p->status == "pending"): ?>
                                <div class="flex items-center gap-2">

                                    <a href="<?php echo e(route('verifikasi.approve', $p->id)); ?>" 
                                       class="inline-flex items-center px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-bold transition-all shadow-md shadow-green-500/20 group"
                                       onclick="return confirm('Setujui perubahan ini?')">
                                        <svg class="w-4 h-4 mr-1.5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Setujui
                                    </a>
                                    <a href="<?php echo e(route('verifikasi.reject', $p->id)); ?>" 
                                       class="inline-flex items-center px-4 py-2 bg-white border border-red-200 text-red-600 hover:bg-red-50 hover:border-red-300 rounded-xl text-sm font-bold transition-all shadow-sm group"
                                       onclick="return confirm('Tolak perubahan ini?')">
                                        <svg class="w-4 h-4 mr-1.5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Tolak
                                    </a>

                                    
                                </div>
                            <?php elseif($p->status == "approved"): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                    DISETUJUI
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                    DITOLAK
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center text-gray-400">
                    <p>Tidak ada perubahan data yang perlu diverifikasi.</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/verifikasi/show_keluarga.blade.php ENDPATH**/ ?>