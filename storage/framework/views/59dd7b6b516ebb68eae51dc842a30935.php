
<?php $__env->startSection('title', 'Customer Login — BuildHome BD'); ?>
<?php $__env->startSection('content'); ?>
<section class="min-h-[calc(100vh-200px)] flex items-center justify-center bg-gradient-to-br from-brand-50 via-white to-amber-50 py-12">
    <div class="w-full max-w-md px-4">
        <div class="text-center mb-6">
            <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-2"><?php if(!empty($settings->logo)): ?><img src="<?php echo e($settings->logo); ?>" alt="logo" class="h-10 w-10 object-contain"><?php else: ?><div class="h-10 w-10 rounded-lg bg-brand-500 text-white grid place-items-center font-bold text-xl">B</div><?php endif; ?><span class="text-xl font-bold text-slate-900"><?php echo e($settings->site_name ?? 'BuildHome BD'); ?></span></a>
        </div>
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 md:p-8">
            <h1 class="text-2xl font-bold text-slate-900 text-center">Welcome Back</h1>
            <p class="text-slate-500 text-center text-sm mt-1">Sign in to your customer / client account</p>
            <form method="POST" action="<?php echo e(route('login.post')); ?>" class="mt-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-400" placeholder="you@example.com"></div>
                <div><label class="block text-sm font-medium text-slate-700 mb-1">Password</label><input type="password" name="password" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-400" placeholder="••••••••"></div>
                <div class="flex items-center justify-between text-sm"><label class="flex items-center gap-2 text-slate-600"><input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-500 focus:ring-brand-400"> Remember me</label><a href="#" class="text-brand-600 hover:text-brand-700 font-medium">Forgot password?</a></div>
                <button type="submit" class="w-full py-2.5 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-semibold transition shadow">Sign In <i class="fa-solid fa-arrow-right-to-bracket ml-1"></i></button>
            </form>
            <p class="text-center text-sm text-slate-600 mt-6">Don't have an account? <a href="<?php echo e(route('register')); ?>" class="text-brand-600 hover:text-brand-700 font-semibold">Create one</a></p>
        </div>
        <div class="mt-4 bg-amber-50 border border-amber-200 rounded-lg p-3 text-xs text-amber-800">
            <div class="font-semibold mb-1"><i class="fa-solid fa-circle-info mr-1"></i>Demo Accounts</div>
            <div>Customer: <span class="font-mono">customer@buildhomebd.com</span> / <span class="font-mono">123456</span></div>
            <div>Client: <span class="font-mono">client@buildhomebd.com</span> / <span class="font-mono">123456</span></div>
            <div class="mt-1 text-amber-600">Staff -> <a href="<?php echo e(route('staff.login')); ?>" class="underline">Staff Portal</a> · Admin -> <a href="<?php echo e(route('admin.login')); ?>" class="underline">Admin Portal</a></div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\civilBD\resources\views\auth\login.blade.php ENDPATH**/ ?>