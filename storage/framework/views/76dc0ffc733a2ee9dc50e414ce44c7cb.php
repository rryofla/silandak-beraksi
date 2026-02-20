

<?php $__env->startSection('content'); ?>
<div class="space-y-6 font-poppins">

    <div class="flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-white rounded-xl shadow-sm border border-gray-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Tinjauan Perubahan Data</h1>
                <p class="text-sm text-gray-500">Verifikasi Anggota: <span class="font-bold text-gray-700"><?php echo e($data->nama); ?></span></p>
            </div>
        </div>
        
        <a href="<?php echo e(route('verifikasi.index', ['model_type' => 'anggota'])); ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-gray-800 transition-colors font-medium text-sm shadow-sm">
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
                
                <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-gray-50 mb-4 shadow-md group bg-gray-100">
                    <img src="<?php echo e($data->foto ? asset('storage/' . $data->foto->filename) : asset('foto_default.jpg')); ?>" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Foto">
                </div>
                
                <h2 class="text-lg font-bold text-gray-800"><?php echo e($data->nama ?? '-'); ?></h2>
                <div class="inline-block mt-2 px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-mono font-bold border border-blue-100">
                    <?php echo e($data->nik); ?>

                </div>

                <div class="w-full mt-6 space-y-4 text-left bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-400 mb-0.5">Keluarga (KK)</label>
                        <div class="font-medium text-sm text-gray-700"><?php echo e($data->keluarga->kk ?? '-'); ?></div>
                    </div>
                    <div class="border-t border-gray-200 pt-3">
                        <label class="block text-[10px] uppercase font-bold text-gray-400 mb-0.5">Status</label>
                        <div class="font-medium text-sm">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data->pendingChanges->where('status', 'pending')->count() > 0): ?>
                                <span class="text-yellow-600 font-bold flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span> Perlu Tindakan
                                </span>
                            <?php else: ?>
                                <span class="text-green-600 font-bold flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span> Bersih
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                                <div class="font-bold text-gray-800 text-sm"><?php echo e($p->friendly_column_name ?? $p->field); ?></div>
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
                                Diupdate: <?php echo e(\Carbon\Carbon::parse($p->created_at)->format('d M Y, H:i')); ?>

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
                                <div class="flex flex-col items-end">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        DISETUJUI
                                    </span>
                                    <span class="text-[10px] text-gray-400 mt-1">
                                        <?php echo e(\Carbon\Carbon::parse($p->updated_at)->format('d/m/Y H:i')); ?>

                                    </span>
                                </div>
                            <?php else: ?>
                                <div class="flex flex-col items-end">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                        DITOLAK
                                    </span>
                                    <span class="text-[10px] text-gray-400 mt-1">
                                        <?php echo e(\Carbon\Carbon::parse($p->updated_at)->format('d/m/Y H:i')); ?>

                                    </span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p>Tidak ada riwayat perubahan data untuk ditampilkan.</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/verifikasi/show_anggota.blade.php ENDPATH**/ ?>