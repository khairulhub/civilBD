<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal · <?php echo e($settings->site_name ?? 'BuildHome BD'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-900 text-slate-200 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex h-16 w-16 rounded-2xl bg-amber-500 text-white items-center justify-center mb-4 shadow-lg shadow-amber-500/20"><i class="fa-solid fa-shield-halved text-3xl"></i></div>
            <h1 class="text-2xl font-bold text-white">Admin Portal</h1>
            <p class="text-slate-400 text-sm mt-1"><?php echo e($settings->site_name ?? 'BuildHome BD'); ?> · Restricted Access</p>
        </div>
        <div class="bg-slate-800/60 backdrop-blur border border-slate-700 rounded-2xl p-6 md:p-8 shadow-2xl">
            <?php if(session('success')): ?><div class="mb-4 text-sm rounded-md bg-green-500/20 border border-green-500/40 text-green-300 px-3 py-2"><i class="fa-solid fa-circle-check mr-1"></i><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if(session('error')): ?><div class="mb-4 text-sm rounded-md bg-red-500/20 border border-red-500/40 text-red-300 px-3 py-2"><i class="fa-solid fa-circle-exclamation mr-1"></i><?php echo e(session('error')); ?></div><?php endif; ?>
            <?php if($errors->any()): ?><div class="mb-4 text-sm rounded-md bg-red-500/20 border border-red-500/40 text-red-300 px-3 py-2"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($err); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
            <form method="POST" action="<?php echo e(route('admin.login.post')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div><label class="block text-xs font-medium text-slate-400 mb-1 uppercase tracking-wider">Admin Email</label><div class="relative"><i class="fa-solid fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-500"></i><input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="admin@buildhomebd.com"></div></div>
                <div><label class="block text-xs font-medium text-slate-400 mb-1 uppercase tracking-wider">Password</label><div class="relative"><i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-500"></i><input type="password" name="password" required class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="••••••••"></div></div>
                <button type="submit" class="w-full py-2.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-semibold transition shadow-lg shadow-amber-500/20"><i class="fa-solid fa-shield-halved mr-2"></i> Enter Admin Portal</button>
            </form>
        </div>
        <div class="mt-4 text-center text-xs text-slate-500">Demo: <span class="font-mono text-slate-400">admin@buildhomebd.com</span> / <span class="font-mono text-slate-400">123456</span></div>
        <div class="mt-2 text-center"><a href="<?php echo e(route('home')); ?>" class="text-xs text-slate-500 hover:text-amber-400 transition"><i class="fa-solid fa-arrow-left mr-1"></i> Back to website</a></div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\civilBD\resources\views/auth/admin-login.blade.php ENDPATH**/ ?>