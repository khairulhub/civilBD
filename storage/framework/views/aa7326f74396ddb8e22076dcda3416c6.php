
<?php $__env->startSection('title', 'Reports'); ?>
<?php $__env->startSection('page_title', 'Reports'); ?>
<?php $__env->startSection('page_subtitle', 'Generate and export business reports'); ?>
<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php $__currentLoopData = $reportTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col">
            <div class="h-12 w-12 rounded-lg bg-brand-50 text-brand-600 grid place-items-center mb-3"><i class="fa-solid fa-file-lines text-xl"></i></div>
            <h3 class="font-semibold text-slate-900"><?php echo e($rt->name); ?></h3>
            <p class="text-sm text-slate-500 mt-1 flex-1"><?php echo e($rt->description); ?></p>
            <div class="mt-4 flex gap-2">
                <button onclick="alert('Generating PDF for <?php echo e($rt->name); ?>...')" class="flex-1 px-3 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold"><i class="fa-solid fa-file-pdf mr-1"></i> PDF</button>
                <button onclick="alert('Generating Excel for <?php echo e($rt->name); ?>...')" class="flex-1 px-3 py-2 rounded-lg bg-green-500 hover:bg-green-600 text-white text-xs font-semibold"><i class="fa-solid fa-file-excel mr-1"></i> Excel</button>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\civilBD\resources\views\admin\reports.blade.php ENDPATH**/ ?>