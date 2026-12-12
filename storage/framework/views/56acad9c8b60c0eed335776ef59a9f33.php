<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin · ' . ($settings->site_name ?? 'BuildHome BD')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{brand:{50:'#fff8eb',100:'#ffedc6',200:'#ffd989',300:'#ffbf4a',400:'#ffa91f',500:'#f97e07',600:'#e56102',700:'#bd4305',800:'#96340b',900:'#7a2c0c'}}}}};</script>
    <style>::-webkit-scrollbar{width:8px;height:8px}::-webkit-scrollbar-track{background:#1e293b}::-webkit-scrollbar-thumb{background:#475569;border-radius:4px}</style>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<?php
    $menu = [
        ['route'=>'admin.dashboard','icon'=>'fa-gauge','label'=>'Dashboard'],
        ['route'=>'admin.products.index','icon'=>'fa-box','label'=>'Products'],
        ['route'=>'admin.orders.index','icon'=>'fa-cart-shopping','label'=>'Orders'],
        ['route'=>'admin.projects.index','icon'=>'fa-building','label'=>'Projects'],
        ['route'=>'admin.quotes.index','icon'=>'fa-file-invoice','label'=>'Quotes'],
        ['route'=>'admin.site-visits.index','icon'=>'fa-clipboard-check','label'=>'Site Visits'],
        ['route'=>'admin.payments.index','icon'=>'fa-money-bill-wave','label'=>'Payments'],
        ['route'=>'admin.finance','icon'=>'fa-chart-line','label'=>'Finance'],
        ['route'=>'admin.reports','icon'=>'fa-file-lines','label'=>'Reports'],
        ['route'=>'admin.roles','icon'=>'fa-user-shield','label'=>'Roles'],
        ['route'=>'admin.dealers','icon'=>'fa-handshake','label'=>'Dealers'],
        ['route'=>'admin.uploads','icon'=>'fa-upload','label'=>'Uploads'],
        ['route'=>'admin.settings','icon'=>'fa-gear','label'=>'Settings'],
        ['route'=>'admin.backup','icon'=>'fa-database','label'=>'Backup'],
    ];
?>
<div class="flex min-h-screen">
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col shrink-0 hidden md:flex">
        <div class="h-16 px-5 flex items-center gap-2 border-b border-slate-800">
            <?php if(!empty($settings->logo)): ?><img src="<?php echo e($settings->logo); ?>" alt="logo" class="h-8 w-8 object-contain"><?php else: ?><div class="h-8 w-8 rounded-lg bg-brand-500 text-white grid place-items-center font-bold">B</div><?php endif; ?>
            <div class="leading-tight"><div class="text-white font-bold text-sm"><?php echo e($settings->site_name ?? 'BuildHome BD'); ?></div><div class="text-[10px] text-slate-500 uppercase">Admin Panel</div></div>
        </div>
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5 max-h-[calc(100vh-8rem)]">
            <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('index','*',$item['route'])); ?>
                <a href="<?php echo e(route($item['route'])); ?>" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition <?php echo e($active ? 'bg-brand-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>"><i class="fa-solid <?php echo e($item['icon']); ?> w-5 text-center"></i><span><?php echo e($item['label']); ?></span></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
        <div class="border-t border-slate-800 p-3">
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm text-slate-300 hover:bg-slate-800 hover:text-white"><i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i><span>View Site</span></a>
            <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-md text-sm text-slate-300 hover:bg-slate-800 hover:text-white"><i class="fa-solid fa-right-from-bracket w-5 text-center"></i><span>Logout</span></button></form>
        </div>
    </aside>
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">
            <div><h1 class="text-lg font-semibold text-slate-900"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1><p class="text-xs text-slate-500"><?php echo $__env->yieldContent('page_subtitle', 'Welcome back'); ?></p></div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2"><?php $avatar = Auth::user()->avatar ?? null; ?><?php if($avatar): ?><img src="<?php echo e(asset('storage/' . $avatar)); ?>" alt="avatar" class="h-9 w-9 rounded-full object-cover"><?php else: ?><div class="h-9 w-9 rounded-full bg-brand-500 text-white grid place-items-center font-semibold"><?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?></div><?php endif; ?><div class="hidden sm:block leading-tight"><div class="text-sm font-medium text-slate-900"><?php echo e(Auth::user()->name ?? 'Admin'); ?></div><div class="text-[10px] text-slate-500 uppercase"><?php echo e(Auth::user()->role ?? ''); ?></div></div></div>
            </div>
        </header>
        <?php if(session('success')): ?><div class="px-6 pt-4"><div class="rounded-md bg-green-50 border border-green-200 text-green-800 px-4 py-3 flex items-center gap-2"><i class="fa-solid fa-circle-check"></i><span><?php echo e(session('success')); ?></span></div></div><?php endif; ?>
        <?php if(session('error')): ?><div class="px-6 pt-4"><div class="rounded-md bg-red-50 border border-red-200 text-red-800 px-4 py-3 flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i><span><?php echo e(session('error')); ?></span></div></div><?php endif; ?>
        <?php if($errors->any()): ?><div class="px-6 pt-4"><div class="rounded-md bg-red-50 border border-red-200 text-red-800 px-4 py-3"><ul class="list-disc list-inside text-sm"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($err); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div></div><?php endif; ?>
        <main class="flex-1 p-6 overflow-y-auto"><?php echo $__env->yieldContent('content'); ?></main>
    </div>
</div>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\civilBD\resources\views/layouts/admin.blade.php ENDPATH**/ ?>