

<?php $__env->startSection('content'); ?>
<div class="space-y-6 font-poppins">

    <div class="flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-gray-100 rounded-lg text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Detail Anggota Keluarga</h1>
                <p class="text-sm text-gray-500">Informasi lengkap dan riwayat perubahan data.</p>
            </div>
        </div>
        
        <a href="<?php echo e(route('keluarga.show', $anggota->keluarga->id)); ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 hover:text-gray-800 transition-colors font-medium text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Keluarga
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="border-b border-gray-100">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500">
                <li class="mr-2">
                    <button class="inline-flex items-center gap-2 p-4 border-b-2 rounded-t-lg group text-blue-600 border-blue-600 active" id="profile-tab" data-tabs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                        Profil & Identitas
                    </button>
                </li>
                <li class="mr-2">
                    <button class="inline-flex items-center gap-2 p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 group" id="riwayat-tab" data-tabs-target="#riwayat" type="button" role="tab" aria-controls="riwayat" aria-selected="false">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Riwayat Perubahan
                    </button>
                </li>
            </ul>
        </div>

        <div id="tabContent" class="p-6">
            
            <div class="hidden" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="flex flex-col lg:flex-row gap-8">
                    
                    <div class="w-full lg:w-1/4 flex flex-col gap-4">
                        <div class="relative group">
                            <div class="rounded-2xl overflow-hidden border border-gray-100 shadow-sm aspect-[3/4] bg-gray-50 flex items-center justify-center">
                                <img src="<?php echo e($anggota->foto ? asset('storage/' . $anggota->foto->filename) : asset('foto_default.jpg')); ?>" 
                                    class="w-full h-full object-cover" alt="Foto Anggota">
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <h3 class="text-xs font-bold uppercase text-gray-500 mb-3">Update Foto</h3>
                            <form action="<?php echo e(route('anggota.uploadFoto', $anggota->id)); ?>" method="POST" enctype="multipart/form-data" class="flex flex-col gap-2">
                                <?php echo csrf_field(); ?>
                                <input type="file" name="filename" class="block w-full text-xs text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white focus:outline-none">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition-colors">
                                    Upload Foto
                                </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anggota->foto): ?>
                                <a href="<?php echo e(route('anggota.deleteFoto', $anggota->id)); ?>" class="w-full bg-white border border-red-200 text-red-600 hover:bg-red-50 font-bold py-2 px-4 rounded-lg text-xs text-center transition-colors">
                                    Hapus Foto
                                </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </form>
                        </div>
                    </div>

                    <div class="w-full lg:w-3/4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                            
                            <div class="md:col-span-2 pb-4 border-b border-gray-100 mb-2">
                                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                    Identitas Utama
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anggota->pendingChanges->where('status','pending')->count() > 0): ?>
                                        <span class="bg-yellow-100 text-yellow-800 text-[10px] px-2 py-0.5 rounded-full border border-yellow-300">Pending Review</span>
                                    <?php else: ?>
                                        <span class="bg-green-100 text-green-800 text-[10px] px-2 py-0.5 rounded-full border border-green-300">Verified</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </h3>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Nama Lengkap</label>
                                <div class="text-gray-900 font-bold text-base"><?php echo e($anggota->nama ?? "-"); ?></div>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">NIK</label>
                                <div class="text-gray-900 font-mono text-base"><?php echo e($anggota->nik ?? "-"); ?></div>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">No. Kartu Keluarga (KK)</label>
                                <div class="text-blue-600 font-bold"><?php echo e($anggota->keluarga->kk ?? "Belum Diatur"); ?></div>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Hubungan Keluarga</label>
                                <div class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-bold border border-indigo-100">
                                    <?php echo e($anggota->hubunganKeluarga->value ?? "-"); ?>

                                </div>
                            </div>

                             <div class="md:col-span-2 pb-2 border-b border-gray-100 mt-4 mb-2">
                                <h3 class="text-sm font-bold text-gray-800">Domisili & Alamat</h3>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Alamat Lengkap</label>
                                <div class="text-gray-800"><?php echo e($anggota->keluarga->alamat ?? "-"); ?></div>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">RT / RW</label>
                                <div class="text-gray-800 font-medium"><?php echo e($anggota->keluarga->rt ?? "-"); ?> / <?php echo e($anggota->keluarga->rw ?? "-"); ?></div>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Wilayah</label>
                                <div class="text-gray-800">
                                    <span class="font-bold"><?php echo e($anggota->keluarga->desa->nama_desa ?? "-"); ?></span>, 
                                    <span class="text-gray-500"><?php echo e($anggota->keluarga->kecamatan->nama_kecamatan ?? "-"); ?></span>
                                </div>
                            </div>

                            <div class="md:col-span-2 pb-2 border-b border-gray-100 mt-4 mb-2">
                                <h3 class="text-sm font-bold text-gray-800">Informasi Pribadi</h3>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">TTL (Usia)</label>
                                <div class="text-gray-800">
                                    <?php echo e($anggota->tmp_lahir ?? "-"); ?>, 
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($anggota->tgl_lahir): ?>
                                        <?php echo e(\Carbon\Carbon::parse($anggota->tgl_lahir)->format('d-m-Y')); ?> 
                                        <span class="text-gray-500 text-sm">(<?php echo e(\Carbon\Carbon::parse($anggota->tgl_lahir)->age); ?> th)</span>
                                    <?php else: ?> - <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Jenis Kelamin</label>
                                <div class="text-gray-800"><?php echo e($anggota->sex == '1' ? 'Laki-laki' : 'Perempuan'); ?></div>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Status Pernikahan</label>
                                <div class="text-gray-800"><?php echo e($anggota->statusPerkawinan->value ?? "-"); ?></div>
                            </div>

                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Pendidikan Terakhir</label>
                                <div class="text-gray-800"><?php echo e($anggota->pendidikan->value ?? "-"); ?></div>
                            </div>

                            <div class="md:col-span-2 pb-2 border-b border-gray-100 mt-4 mb-2">
                                <h3 class="text-sm font-bold text-gray-800">Status Sosial & Kesehatan</h3>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Jaminan Kesehatan</label>
                                <div class="text-gray-800"><?php echo e($anggota->jamkes->value ?? "-"); ?></div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Disabilitas</label>
                                <div class="text-gray-800"><?php echo e($anggota->disabilitas->value ?? "-"); ?></div>
                            </div>
                             <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Status Lansia</label>
                                <div class="text-gray-800"><?php echo e($anggota->status_lansia ?? "-"); ?></div>
                            </div>
                             <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Gepeng</label>
                                <div class="text-gray-800"><?php echo e($anggota->gepeng ?? "-"); ?></div>
                            </div>

                        </div>
                        
                        <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-end gap-3">
                            <form action="<?php echo e(route('anggota.destroy', $anggota->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="px-5 py-2.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl font-bold text-sm transition-all">
                                    Hapus Data
                                </button>
                            </form>
                            <a href="<?php echo e(route('anggota.edit', $anggota->id)); ?>" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm shadow-md shadow-blue-500/30 transition-all">
                                Edit Data Anggota
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden" id="riwayat" role="tabpanel" aria-labelledby="riwayat-tab">
                <div class="relative overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th scope="col" class="px-6 py-3">Tanggal</th>
                                <th scope="col" class="px-6 py-3">Aksi</th>
                                <th scope="col" class="px-6 py-3">Status</th>
                                <th scope="col" class="px-6 py-3">Parameter</th>
                                <th scope="col" class="px-6 py-3">Sebelum</th>
                                <th scope="col" class="px-6 py-3">Sesudah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingChanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $riwayat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php echo e(\Carbon\Carbon::parse($riwayat['created_at'])->format('d M Y H:i')); ?>

                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-gray-100 rounded text-xs font-bold"><?php echo e($riwayat['action']); ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($riwayat['status'] == 'pending'): ?>
                                        <span class="text-yellow-600 font-bold text-xs uppercase">Pending</span>
                                    <?php elseif($riwayat['status'] == 'approved'): ?>
                                        <span class="text-green-600 font-bold text-xs uppercase">Approved</span>
                                    <?php else: ?>
                                        <span class="text-red-600 font-bold text-xs uppercase"><?php echo e($riwayat['status']); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-gray-700">
                                    <?php echo e($riwayat['field']); ?>

                                </td>
                                <td class="px-6 py-4 text-red-500 line-through text-xs">
                                    <?php echo e($riwayat['old_value']); ?>

                                </td>
                                <td class="px-6 py-4 text-green-600 font-bold text-xs">
                                    <?php echo e($riwayat['new_value']); ?>

                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                    Belum ada riwayat perubahan data.
                                </td>
                            </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tabButtons = document.querySelectorAll('[role="tab"]');
        const tabContents = document.querySelectorAll('[role="tabpanel"]');

        function switchTab(targetId) {
            tabContents.forEach(content => content.classList.add('hidden'));
            tabButtons.forEach(btn => {
                btn.classList.remove('text-blue-600', 'border-blue-600');
                btn.classList.add('text-gray-500', 'border-transparent');
                btn.setAttribute('aria-selected', 'false');
            });
            const targetContent = document.querySelector(targetId);
            if (targetContent) targetContent.classList.remove('hidden');
            const activeBtn = document.querySelector(`[data-tabs-target="${targetId}"]`);
            if (activeBtn) {
                activeBtn.classList.remove('text-gray-500', 'border-transparent');
                activeBtn.classList.add('text-blue-600', 'border-blue-600');
                activeBtn.setAttribute('aria-selected', 'true');
            }
        }

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-tabs-target');
                switchTab(targetId);
            });
        });

        switchTab('#profile');
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/anggota/show.blade.php ENDPATH**/ ?>