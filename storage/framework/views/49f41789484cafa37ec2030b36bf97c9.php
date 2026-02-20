<div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-0 overflow-hidden">
        
        <div class="p-4 bg-white border-b border-gray-100">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                
                <div class="flex gap-2 w-full md:w-3/4">
                    <div class="w-1/3 md:w-1/4">
                        <select wire:model.live="filter" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 p-2.5 outline-none">
                            <option value="nama">Nama</option>
                            <option value="alamat">Alamat</option>
                            <option value="kk">No. KK</option>
                        </select>
                    </div>

                    <div class="flex w-full gap-2">
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                </svg>
                            </div>
                            <input type="text" wire:model.live.debounce.300ms="search" wire:keydown.enter="doSearch"
                                class="block w-full p-2.5 pl-10 text-sm text-gray-900 border border-gray-300 rounded-xl bg-gray-50 focus:ring-blue-500 focus:border-blue-500 outline-none" 
                                placeholder="Ketik kata kunci pencarian...">
                        </div>
                        
                        <button wire:click="doSearch" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl border border-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 transition-colors shadow-sm">
                            Cari
                        </button>
                    </div>
                </div>

                <div wire:loading class="text-blue-600 font-medium text-sm animate-pulse">
                    Sedang mencari...
                </div>
            </div>
        </div>

        <div class="overflow-x-auto relative">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-center">No. KK</th>
                        <th scope="col" class="px-6 py-3">Nama</th>
                        <th scope="col" class="px-6 py-3">NIK</th>
                        <th scope="col" class="px-6 py-3">Alamat</th>
                        <th scope="col" class="px-6 py-3 text-center">RT/RW</th>
                        
                        <th scope="col" class="px-6 py-3">Desa</th>
                        <th scope="col" class="px-6 py-3">Kecamatan</th>
                        
                        <th scope="col" class="px-6 py-3 text-center">Hubungan</th>
                        <th scope="col" class="px-6 py-3 text-center">Status</th>
                        <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $anggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap text-center">
                            <?php echo e($a->keluarga->kk ?? "-"); ?>

                        </th>
                        <td class="px-6 py-4 font-semibold text-gray-700 uppercase">
                            <?php echo e($a->nama ?? "-"); ?>

                        </td>
                        <td class="px-6 py-4">
                            <?php echo e($a->nik); ?>

                        </td>
                        <td class="px-6 py-4 truncate max-w-xs">
                            <?php echo e($a->keluarga->alamat ?? "-"); ?>

                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php echo e($a->keluarga->rt); ?>/<?php echo e($a->keluarga->rw); ?>

                        </td>

                        <td class="px-6 py-4">
                            <span class="font-bold block text-gray-800 text-xs uppercase"><?php echo e($a->keluarga->desa->nama_desa ?? "-"); ?></span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-gray-400 text-xs uppercase"><?php echo e($a->keluarga->kecamatan->nama_kecamatan ?? "-"); ?></span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <span class="text-[10px] font-bold text-gray-600 uppercase"><?php echo e($a->hubunganKeluarga->value ?? "-"); ?></span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($a->pendingChanges->where('status','pending')->count() > 0): ?>
                                <span class="bg-yellow-100 text-yellow-800 text-[10px] font-medium px-2.5 py-0.5 rounded border border-yellow-300">Pending</span>
                            <?php else: ?>
                                <span class="bg-green-100 text-green-800 text-[10px] font-medium px-2.5 py-0.5 rounded border border-green-300">Verified</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="<?php echo e(route('anggota.show', $a->id)); ?>" class="font-medium text-blue-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="px-6 py-10 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <p>Data tidak ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anggota->hasPages()): ?>
        <div class="p-4 border-t border-gray-100 bg-gray-50">
            <?php echo e($anggota->links()); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/livewire/data-table-anggota.blade.php ENDPATH**/ ?>