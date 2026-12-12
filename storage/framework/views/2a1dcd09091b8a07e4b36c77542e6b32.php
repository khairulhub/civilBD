
<?php $__env->startSection('title', 'Staff Portal — BuildHome BD'); ?>
<?php $__env->startSection('content'); ?>
<section class="min-h-[calc(100vh-200px)] flex items-center justify-center bg-gradient-to-br from-slate-100 via-white to-brand-50 py-12">
    <div class="w-full max-w-md px-4">
        <div class="text-center mb-6"><div class="inline-flex h-14 w-14 rounded-2xl bg-slate-900 text-brand-400 items-center justify-center mb-3 shadow-lg"><i class="fa-solid fa-user-gear text-2xl"></i></div><h1 class="text-2xl font-bold text-slate-900">Staff Portal</h1><p class="text-slate-500 text-sm mt-1">For Engineers & Dealers</p></div>
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 md:p-8">
            <?php if(session('error')): ?><div class="mb-4 text-sm rounded-md bg-red-50 border border-red-200 text-red-700 px-3 py-2"><i class="fa-solid fa-circle-exclamation mr-1"></i><?php echo e(session('error')); ?></div><?php endif; ?>
            <?php if($errors->any()): ?><div class="mb-4 text-sm rounded-md bg-red-50 border border-red-200 text-red-700 px-3 py-2"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($err); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
            <form method="POST" action="<?php echo e(route('staff.login.post')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Staff Email</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-400" placeholder="engineer@buildhomebd.com"></div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Password</label><input type="password" name="password" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-400" placeholder="••••••••"></div>
                <button type="submit" class="w-full py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold transition shadow"><i class="fa-solid fa-right-to-bracket mr-1"></i> Sign In to Staff Portal</button>
            </form>
            <div class="mt-5 pt-5 border-t border-slate-100 text-center text-xs text-slate-500"><div class="font-medium text-slate-600 mb-1">Demo accounts:</div><div>Engineer: <span class="font-mono">engineer@buildhomebd.com</span> / <span class="font-mono">123456</span></div><div>Dealer: <span class="font-mono">dealer@buildhomebd.com</span> / <span class="font-mono">123456</span></div></div>
        </div>
        <div class="mt-4 text-center"><a href="<?php echo e(route('home')); ?>" class="text-xs text-slate-500 hover:text-brand-600 transition"><i class="fa-solid fa-arrow-left mr-1"></i> Back to website</a></div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\civilBD\resources\views\auth\staff-login.blade.php ENDPATH**/ ?>