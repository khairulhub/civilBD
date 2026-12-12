
<?php $__env->startSection('title', 'Uploads'); ?>
<?php $__env->startSection('page_title', 'File Uploads'); ?>
<?php $__env->startSection('page_subtitle', 'Upload images, PDFs, Excel and Word documents'); ?>
<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="font-semibold text-slate-900 mb-3">Upload a File</h3>
        <form method="POST" action="<?php echo e(route('admin.uploads.store')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?><div class="space-y-3"><div><label class="block text-sm font-medium text-slate-700 mb-1">File</label><input type="file" name="file" required class="text-sm w-full"><p class="text-xs text-slate-500 mt-1">Allowed: jpg, png, pdf, doc, docx, xls, xlsx, csv, zip - max 12MB</p></div><button type="submit" class="w-full px-4 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold"><i class="fa-solid fa-upload mr-1"></i> Upload</button></div></form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200"><h3 class="font-semibold text-slate-900">Uploaded Files (<?php echo e($files->count()); ?>)</h3></div>
        <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto"><?php $__empty_1 = true; $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="px-5 py-3 flex items-center gap-3"><div class="h-10 w-10 rounded-lg bg-slate-100 grid place-items-center text-slate-500"><?php if(str_starts_with($f->type, 'image/')): ?><i class="fa-solid fa-image"></i><?php elseif($f->type === 'application/pdf'): ?><i class="fa-solid fa-file-pdf"></i><?php else: ?><i class="fa-solid fa-file"></i><?php endif; ?></div><div class="flex-1 min-w-0"><div class="font-medium text-slate-900 text-sm truncate"><?php echo e($f->name); ?></div><div class="text-xs text-slate-500"><?php echo e($f->size); ?> - <?php echo e($f->modified); ?></div></div><a href="<?php echo e($f->url); ?>" target="_blank" class="h-8 w-8 rounded-md bg-slate-100 text-slate-600 hover:bg-slate-200 grid place-items-center"><i class="fa-solid fa-eye text-xs"></i></a></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="p-8 text-center text-slate-400 text-sm">No files uploaded yet.</div><?php endif; ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\civilBD\resources\views\admin\uploads.blade.php ENDPATH**/ ?>