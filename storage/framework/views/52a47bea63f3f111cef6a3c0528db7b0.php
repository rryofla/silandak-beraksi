<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Laporan Kematian</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .active-menu { background-color: #eff6ff; color: #2563eb; font-weight: 600; }
    </style>
</head>

<body class="bg-gray-50">

    <nav class="bg-gradient-to-r from-blue-700 to-blue-600 border-b border-blue-800 px-4 py-3 sm:hidden fixed top-0 w-full z-50 shadow-md">
        <div class="flex justify-between items-center">
            <div class="flex items-center justify-start gap-3">
                <button data-drawer-target="sidebar-multi-level-sidebar" data-drawer-toggle="sidebar-multi-level-sidebar" aria-controls="sidebar-multi-level-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-white rounded-lg hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    <span class="sr-only">Buka sidebar</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
                    </svg>
                </button>
                <span class="self-center text-lg font-bold whitespace-nowrap text-white tracking-wide">SILANDAK BerAksi</span>
            </div>
            
            <div class="w-8 h-8 rounded-full bg-white text-blue-700 flex items-center justify-center font-bold text-xs shadow">
                <?php echo e(substr(Auth::user()->nama, 0, 1)); ?>

            </div>
        </div>
    </nav>

    <aside id="sidebar-multi-level-sidebar"
        class="fixed top-0 left-0 z-40 w-72 h-screen transition-transform -translate-x-full sm:translate-x-0 bg-white border-r border-blue-100 shadow-xl shadow-blue-100/50"
        aria-label="Sidebar">
        
        <div class="h-24 flex items-center justify-center bg-gradient-to-r from-blue-700 to-blue-600 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 bg-white opacity-10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            
            <div class="text-center relative z-10 flex items-center gap-3 px-4">
                <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <div class="text-left">
                    <span class="block font-bold text-white text-lg tracking-wide">SILANDAK BerAksi</span>
                    <span class="block text-blue-100 text-[10px] uppercase tracking-wider">Laporan Kematian</span>
                </div>
            </div>
        </div>

        <div class="h-[calc(100vh-10rem)] px-4 py-6 overflow-y-auto sidebar-scroll bg-white">
            <ul class="space-y-2 font-medium">
                
                <li>
                    <a href="<?php echo e(route('dashboard')); ?>"
                        class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200 <?php echo e(request()->routeIs('dashboard') ? 'active-menu' : ''); ?>">
                        <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600 <?php echo e(request()->routeIs('dashboard') ? 'text-blue-600' : ''); ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                        <span class="ms-3 text-sm">Dashboard</span>
                    </a>
                </li>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->level == 'desa'): ?>
                    <div class="pt-4 pb-2">
                        <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Menu Operator</p>
                    </div>

                    <li>
                        <a href="<?php echo e(route('kematian.create')); ?>"
                            class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200 <?php echo e(request()->routeIs('kematian.create') ? 'active-menu' : ''); ?>">
                            <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="flex-1 ms-3 whitespace-nowrap text-sm">Input Laporan</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo e(route('kematian.index')); ?>"
                            class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200 <?php echo e(request()->routeIs('kematian.index') ? 'active-menu' : ''); ?>">
                            <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <span class="flex-1 ms-3 whitespace-nowrap text-sm">Riwayat Laporan</span>
                        </a>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(auth()->user()->level, ['kecamatan', 'admin'])): ?>
                    <div class="pt-4 pb-2">
                        <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Menu Admin</p>
                    </div>

                    <li>
                        <a href="<?php echo e(route('kematian.verifikasi_page')); ?>"
                            class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200 <?php echo e(request()->routeIs('kematian.verifikasi_page') ? 'active-menu' : ''); ?>">
                            <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600 <?php echo e(request()->routeIs('kematian.verifikasi_page') ? 'text-blue-600' : ''); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="flex-1 ms-3 whitespace-nowrap text-sm">Verifikasi Masuk</span>
                            
                            <?php 
                                $count = \App\Models\LaporanKematian::where('status', 'pending')->count(); 
                            ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($count > 0): ?>
                                <span class="inline-flex items-center justify-center px-2 py-0.5 ms-3 text-xs font-bold text-white bg-red-500 rounded-full shadow-sm shadow-red-200 animate-pulse">
                                    <?php echo e($count); ?>

                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo e(route('kematian.index')); ?>"
                            class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all duration-200 <?php echo e(request()->routeIs('kematian.index') ? 'active-menu' : ''); ?>">
                            <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                            <span class="flex-1 ms-3 whitespace-nowrap text-sm">Data Arsip</span>
                        </a>
                    </li>

                    <?php if(auth()->user()->level == 'admin'): ?>
                    <li>
                        <a href="<?php echo e(route('user.index')); ?>"
                            class="flex items-center p-3 text-gray-600 rounded-xl hover:bg-purple-50 hover:text-purple-600 group transition-all duration-200 <?php echo e(request()->routeIs('user.index') ? 'active-menu' : ''); ?>">
                            <svg class="w-5 h-5 text-gray-400 transition duration-75 group-hover:text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            <span class="flex-1 ms-3 whitespace-nowrap text-sm">Manajemen User</span>
                        </a>
                    </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
        </div>

        <div class="absolute bottom-0 w-full p-4 bg-white border-t border-gray-100">
            <div class="flex items-center gap-3 p-2 rounded-xl bg-gray-50 border border-gray-100">
                <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm shadow-md shadow-blue-200">
                    <?php echo e(substr(Auth::user()->nama, 0, 1)); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-900 truncate">
                        <?php echo e(Auth::user()->nama); ?>

                    </p>
                    <p class="text-[10px] text-gray-500 truncate uppercase">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->level == 'kecamatan'): ?> Admin Kecamatan
                        <?php elseif(Auth::user()->level == 'admin'): ?> Super Admin
                        <?php else: ?> Operator Desa
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
                <a href="<?php echo e(route('user.logout')); ?>" class="text-gray-400 hover:text-red-500 transition-colors p-1 hover:bg-red-50 rounded-lg" title="Logout">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </a>
            </div>
        </div>
    </aside>

    <div class="p-4 sm:ml-72 min-h-screen mt-14 sm:mt-0">
        <div class="mt-4">
             <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\silapor-mati\resources\views/layouts/app.blade.php ENDPATH**/ ?>