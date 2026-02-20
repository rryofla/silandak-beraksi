

<?php $__env->startSection('content'); ?>
<div class="mb-4 w-full bg-white border border-gray-200 shadow darkbg-gray-800 darkborder-gray-700 p-2 border">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 my-3 rounded relative" role="alert">
        <ul>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-blue-100 p-4 font-bold mb-2">
        EDIT USER
    </div>

    <form action="<?php echo e(route('user.update', $user->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="mb-4">
            <label for="nama" class="block text-gray-700">Nama</label>
            <input type="text" name="nama" id="nama" class="w-full p-2 border border-gray-300 rounded"
                value="<?php echo e($user->nama); ?>" required>
        </div>
        <div class="mb-4">
            <label for="username" class="block text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="w-full p-2 border border-gray-300 rounded"
                value="<?php echo e($user->username); ?>" required>
        </div>
        <div class="mb-4">
            <label for="password" class="block text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="w-full p-2 border border-gray-300 rounded">
            <small class="text-gray-600">biarkan kosong jika tidak ingin merubah password</small>
        </div>
        <div class="mb-4">
            <label for="level" class="block text-gray-700">Level</label>
            <select name="level" id="level" class="w-full p-2 border border-gray-300 rounded" required>
                <option value="admin" <?php echo e($user->level == 'admin' ? 'selected' : ''); ?>>Admin</option>
                <option value="operator" <?php echo e($user->level == 'operator' ? 'selected' : ''); ?>>Operator</option>
                <option value="viewer" <?php echo e($user->level == 'viewer' ? 'selected' : ''); ?>>Viewer</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="kecamatan_id" class="block text-gray-700">Kecamatan</label>
            <select name="kecamatan_id" id="kecamatan_id" class="w-full p-2 border border-gray-300"
                onchange="updateDesa(this.value)" required>
                <option value="">Pilih Kecamatan</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kecamatans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kecamatan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($kecamatan->id); ?>" <?php echo e($user->kecamatan_id == $kecamatan->id ? 'selected': ''); ?>><?php echo e($kecamatan->nama_kecamatan); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
        </div>
        <div class="mb-4">
            <label for="desa_id" class="block text-gray-700">Desa</label>
            <select name="desa_id" id="desa_id" class="w-full p-2 border border-gray-300 rounded" required>
                <option value="">Pilih Desa</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $desas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($desa->id); ?>" <?php echo e($user->desa_id == $desa->id ? 'selected' : ''); ?>><?php echo e($desa->nama_desa); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
        </div>
        <div class="mb-4">
            <button type="submit" class="bg-blue-500 hoverbg-blue-700 text-white font-bold py-2 px-4 rounded">Update
                User</button>
        </div>
    </form>

</div>
<script>
    function updateDesa(kecamatanId) {
        if (!kecamatanId) {
            document.getElementById('desa_id').innerHTML = '<option value="">Pilih Desa</option>';
            return;
        }

        fetch(`/get-desa/${kecamatanId}`)
            .then(response => response.json())
            .then(data => {
                let desaSelect = document.getElementById('desa_id');
                desaSelect.innerHTML = '<option value="">Pilih Desa</option>';
                
                data.forEach(desa => {
                    let option = document.createElement('option');
                    option.value = desa.id;
                    option.textContent = desa.nama_desa;
                    desaSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error', error));
    }
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\silapor-mati\resources\views/user/edit.blade.php ENDPATH**/ ?>