

<?php $__env->startSection('content'); ?>
<div class="space-y-6 font-poppins">

    <div class="flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-white rounded-xl shadow-sm border border-gray-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Manajemen Pengguna</h1>
                <p class="text-sm text-gray-500">Kelola akun dan hak akses pengguna sistem.</p>
            </div>
        </div>

        <a href="<?php echo e(route('user.create')); ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium text-sm transition-colors shadow-md shadow-blue-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah User Baru
        </a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm animate-fade-in-down">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700 font-medium">
                    <?php echo e(session('success')); ?>

                </p>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">Nama Lengkap</th>
                        <th scope="col" class="px-6 py-4 font-bold">Username</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center">Level Akses</th>
                        <th scope="col" class="px-6 py-4 font-bold">Wilayah (Kec/Desa)</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="bg-white hover:bg-gray-50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                    <?php echo e(substr($user->nama, 0, 1)); ?>

                                </div>
                                <div class="font-bold text-gray-900"><?php echo e($user->nama ?? "-"); ?></div>
                            </div>
                        </td>

                        <td class="px-6 py-4 font-mono text-xs text-gray-600">
                            <?php echo e($user->username ?? "-"); ?>

                        </td>

                        <td class="px-6 py-4 text-center">
                            <?php
                                $levelClass = match($user->level) {
                                    'admin' => 'bg-purple-100 text-purple-700 border-purple-200',
                                    'kecamatan' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'desa' => 'bg-green-100 text-green-700 border-green-200',
                                    default => 'bg-gray-100 text-gray-600 border-gray-200'
                                };
                            ?>
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-bold border <?php echo e($levelClass); ?> uppercase">
                                <?php echo e($user->level ?? "-"); ?>

                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-gray-900 font-medium text-xs">
                                    <?php echo e($user->kecamatan->nama_kecamatan ?? "-"); ?>

                                </span>
                                <span class="text-[10px] text-gray-500 uppercase mt-0.5">
                                    <?php echo e($user->desa->nama_desa ?? "-"); ?>

                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <a href="<?php echo e(route('user.show', $user->id)); ?>" 
                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm border border-gray-200 hover:border-blue-600"
                               title="Lihat Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                <p>Belum ada data user yang dibuat.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($users->hasPages()): ?>
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
            <?php echo e($users->links()); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sidatapeka-v2\resources\views/user/index.blade.php ENDPATH**/ ?>