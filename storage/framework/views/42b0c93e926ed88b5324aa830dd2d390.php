<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', $settings->site_name ?? 'BuildHome BD'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', $settings->tagline ?? 'Real Estate & Construction Platform'); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" href="<?php echo e(img_src($settings->logo, asset('logo.svg'))); ?>">
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: { 50:'#fff8eb',100:'#ffedc6',200:#ffd989',300:#ffbf4a',400:#ffa91f',500:#f97e07',600:#e56102',700:#bd4305',800:#96340b',900:#7a2c0c', civil: { 50:'#eff6ff',100:#dbe8f3',200:#bfdbfe',300:#93c5fd',400:#60a5fa',500:#3b82f6',600:#2563eb',700:#1d4ed8',800:#1e40af',900:#1e3a8a' } } } } };
    </script>
    <style>[x-cloak]{display:none} ::-webkit-scrollbar{width:8px;height:8px} ::-webkit-scrollbar-track{background:#f1f5f9} ::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px}</style>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-800 antialiased">
    <?php
        $navLinks = [
            ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Shop', 'route' => 'shop', 'active' => request()->routeIs('shop*')],
            ['label' => 'Projects', 'route' => 'projects', 'active' => request()->routeIs('projects*')],
            ['label' => 'Services', 'route' => 'services', 'active' => request()->routeIs('services')],
            ['label' => 'Estimator', 'route' => 'estimator', 'active' => request()->routeIs('estimator')],
            ['label' => 'Get Quote', 'route' => 'quote', 'active' => request()->routeIs('quote*')],
            ['label' => 'Contact', 'route' => 'contact', 'active' => request()->routeIs('contact*')],
        ];
        $cartCount = array_sum(session()->get('cart', []));
    ?>

    <div class="bg-slate-900 text-slate-200 text-xs hidden md:block">
        <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <?php if(!empty($settings->phone)): ?><a href="tel:<?php echo e($settings->phone); ?>" class="flex items-center gap-1.5 hover:text-brand-300"><i class="fa-solid fa-phone text-brand-400"></i><?php echo e($settings->phone); ?></a><?php endif; ?>
                <?php if(!empty($settings->email)): ?><a href="mailto:<?php echo e($settings->email); ?>" class="flex items-center gap-1.5 hover:text-brand-300"><i class="fa-solid fa-envelope text-brand-400"></i><?php echo e($settings->email); ?></a><?php endif; ?>
            </div>
            <div class="flex items-center gap-4">
                <a href="<?php echo e(route('admin.login')); ?>" class="hover:text-brand-300 flex items-center gap-1"><i class="fa-solid fa-shield-halved"></i> Admin Portal</a>
                <a href="<?php echo e(route('staff.login')); ?>" class="hover:text-brand-300 flex items-center gap-1"><i class="fa-solid fa-user-gear"></i> Staff Portal</a>
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-2 shrink-0">
                <?php if(!empty($settings->logo)): ?><img src="<?php echo e(img_src($settings->logo)); ?>" alt="logo" class="h-9 w-9 object-contain"><?php else: ?><div class="h-9 w-9 rounded-lg bg-brand-500 text-white grid place-items-center font-bold text-lg">B</div><?php endif; ?>
                <span class="text-lg font-bold text-slate-900"><?php echo e($settings->site_name ?? 'BuildHome BD'); ?></span>
            </a>
            <ul class="hidden lg:flex items-center gap-1">
                <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e(route($link['route'])); ?>" class="px-3 py-2 rounded-md text-sm font-medium transition <?php echo e($link['active'] ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-100 hover:text-brand-600'); ?>"><?php echo e($link['label']); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('cart')); ?>" class="relative p-2 rounded-md hover:bg-slate-100" aria-label="Cart">
                    <i class="fa-solid fa-cart-shopping text-slate-700"></i>
                    <?php if($cartCount > 0): ?><span class="absolute -top-1 -right-1 bg-brand-500 text-white text-[10px] font-bold rounded-full h-4 min-w-4 px-1 grid place-items-center"><?php echo e($cartCount); ?></span><?php endif; ?>
                </a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(Auth::user()->role === 'admin'): ?><a href="<?php echo e(route('admin.dashboard')); ?>" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><i class="fa-solid fa-gauge"></i> Admin</a>
                    <?php elseif(in_array(Auth::user()->role, ['engineer','dealer'])): ?><a href="<?php echo e(route('staff.dashboard')); ?>" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><i class="fa-solid fa-gauge"></i> Staff</a>
                    <?php else: ?><a href="<?php echo e(route('dashboard')); ?>" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-brand-500 text-white text-sm font-medium hover:bg-brand-600"><i class="fa-solid fa-gauge"></i> Dashboard</a><?php endif; ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline"><?php echo csrf_field(); ?><button type="submit" class="p-2 rounded-md hover:bg-slate-100"><i class="fa-solid fa-right-from-bracket text-slate-700"></i></button></form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="hidden sm:inline-flex px-3 py-1.5 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100"><i class="fa-solid fa-right-to-bracket mr-1.5"></i> Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="inline-flex px-4 py-1.5 rounded-md bg-brand-500 text-white text-sm font-medium hover:bg-brand-600">Register</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <?php if(session('success')): ?><div class="max-w-7xl mx-auto px-4 mt-4"><div class="rounded-md bg-green-50 border border-green-200 text-green-800 px-4 py-3 flex items-center gap-2"><i class="fa-solid fa-circle-check"></i><span><?php echo e(session('success')); ?></span></div></div><?php endif; ?>
    <?php if(session('error')): ?><div class="max-w-7xl mx-auto px-4 mt-4"><div class="rounded-md bg-red-50 border border-red-200 text-red-800 px-4 py-3 flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i><span><?php echo e(session('error')); ?></span></div></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="max-w-7xl mx-auto px-4 mt-4"><div class="rounded-md bg-red-50 border border-red-200 text-red-800 px-4 py-3"><ul class="list-disc list-inside text-sm"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($err); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div></div><?php endif; ?>

    <main class="flex-1"><?php echo $__env->yieldContent('content'); ?></main>

    <footer class="mt-auto bg-slate-900 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div><div class="flex items-center gap-2 mb-4"><?php if(!empty($settings->logo)): ?><img src="<?php echo e(img_src($settings->logo)); ?>" alt="logo" class="h-9 w-9 object-contain"><?php else: ?><div class="h-9 w-9 rounded-lg bg-brand-500 text-white grid place-items-center font-bold text-lg">B</div><?php endif; ?><span class="text-lg font-bold text-white"><?php echo e($settings->site_name ?? 'BuildHome BD'); ?></span></div><p class="text-sm text-slate-400 leading-relaxed"><?php echo e($settings->footer_text ?? ''); ?></p></div>
            <div><h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Quick Links</h3><ul class="space-y-2 text-sm"><?php $__currentLoopData = array_slice($navLinks, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><a href="<?php echo e(route($link['route'])); ?>" class="hover:text-brand-400"><?php echo e($link['label']); ?></a></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
            <div><h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Contact</h3><ul class="space-y-2 text-sm"><?php if(!empty($settings->phone)): ?><li class="flex gap-2"><i class="fa-solid fa-phone text-brand-400 mt-1"></i><span><?php echo e($settings->phone); ?></span></li><?php endif; ?> <?php if(!empty($settings->email)): ?><li class="flex gap-2"><i class="fa-solid fa-envelope text-brand-400 mt-1"></i><span><?php echo e($settings->email); ?></span></li><?php endif; ?> <?php if(!empty($settings->address)): ?><li class="flex gap-2"><i class="fa-solid fa-location-dot text-brand-400 mt-1"></i><span><?php echo e($settings->address); ?></span></li><?php endif; ?></ul></div>
            <div><h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Follow Us</h3><div class="flex flex-wrap gap-3"><?php if(!empty($settings->facebook)): ?><a href="<?php echo e($settings->facebook); ?>" target="_blank" class="h-9 w-9 rounded-full bg-slate-800 hover:bg-brand-500 grid place-items-center"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?> <?php if(!empty($settings->youtube)): ?><a href="<?php echo e($settings->youtube); ?>" target="_blank" class="h-9 w-9 rounded-full bg-slate-800 hover:bg-brand-500 grid place-items-center"><i class="fa-brands fa-youtube"></i></a><?php endif; ?> <?php if(!empty($settings->whatsapp)): ?><a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $settings->whatsapp)); ?>" target="_blank" class="h-9 w-9 rounded-full bg-slate-800 hover:bg-brand-500 grid place-items-center"><i class="fa-brands fa-whatsapp"></i></a><?php endif; ?> <?php if(!empty($settings->instagram)): ?><a href="<?php echo e($settings->instagram); ?>" target="_blank" class="h-9 w-9 rounded-full bg-slate-800 hover:bg-brand-500 grid place-items-center"><i class="fa-brands fa-instagram"></i></a><?php endif; ?> <?php if(!empty($settings->linkedin)): ?><a href="<?php echo e($settings->linkedin); ?>" target="_blank" class="h-9 w-9 rounded-full bg-slate-800 hover:bg-brand-500 grid place-items-center"><i class="fa-brands fa-linkedin-in"></i></a><?php endif; ?></div></div>
            <div><h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Chat</h3><p class="text-sm text-slate-400">Use /project/{id}/chat to connect with civil engineers</p></div>
        </div>
        <div class="border-t border-slate-800"><div class="max-w-7xl mx-auto px-4 py-4 text-center text-xs text-slate-500"><?php echo e($settings->copyright ?? ('© ' . date('Y') . ' BuildHome BD. All rights reserved.')); ?></div></div>
    </footer>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\civilBD\resources\views/layouts/app.blade.php ENDPATH**/ ?>