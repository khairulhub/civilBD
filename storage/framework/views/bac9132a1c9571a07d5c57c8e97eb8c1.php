
<?php $__env->startSection('title', 'Shop — Construction Materials'); ?>
<?php $__env->startSection('content'); ?>
<section class="bg-slate-50 border-b border-slate-200 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-slate-900">Construction Materials Shop</h1>
        <p class="text-slate-500 mt-2">Genuine construction materials with delivery across Bangladesh.</p>
        <form method="GET" action="<?php echo e(route('shop')); ?>" class="mt-4 flex gap-2 max-w-md">
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search materials..." class="flex-1 px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-400">
            <button type="submit" class="px-4 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-medium"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>
</section>
<div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
    <aside class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Categories</h3>
            <ul class="space-y-1">
                <li><a href="<?php echo e(route('shop')); ?>" class="block px-3 py-2 rounded-md text-sm <?php echo e(request('category') ? 'text-slate-700 hover:bg-slate-100' : 'bg-brand-50 text-brand-700 font-medium'); ?>">All Products</a></li>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e(route('shop', ['category' => $cat->id])); ?>" class="block px-3 py-2 rounded-md text-sm <?php echo e(request('category') == $cat->id ? 'bg-brand-50 text-brand-700 font-medium' : 'text-slate-700 hover:bg-slate-100'); ?>"><?php echo e($cat->name); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Sort By</h3>
            <select onchange="window.location.href=this.value" class="w-full px-3 py-2 rounded-md border border-slate-300 text-sm">
                <option value="<?php echo e(route('shop', request()->query())); ?>">Default</option>
                <?php $baseQuery = array_filter(request()->query(), fn($v,$k) => $k !== 'sort', ARRAY_FILTER_USE_BOTH); ?>
                <option value="<?php echo e(route('shop', array_merge($baseQuery, ['sort'=>'price_low']))); ?>" <?php echo e(request('sort')==='price_low'?'selected':''); ?>>Price: Low to High</option>
                <option value="<?php echo e(route('shop', array_merge($baseQuery, ['sort'=>'price_high']))); ?>" <?php echo e(request('sort')==='price_high'?'selected':''); ?>>Price: High to Low</option>
                <option value="<?php echo e(route('shop', array_merge($baseQuery, ['sort'=>'name']))); ?>" <?php echo e(request('sort')==='name'?'selected':''); ?>>Name (A-Z)</option>
            </select>
        </div>
    </aside>
    <div>
        <?php if($products->isEmpty()): ?>
            <div class="bg-white rounded-xl border border-slate-200 p-12 text-center"><i class="fa-solid fa-box-open text-4xl text-slate-300 mb-3"></i><h3 class="font-semibold text-slate-900">No products found</h3><p class="text-slate-500 text-sm mt-1">Try adjusting your filters or search keywords.</p></div>
        <?php else: ?>
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $discounted = !empty($product->discount) && $product->discount > 0 ? $product->price * (1 - $product->discount/100) : $product->price; ?>
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition group flex flex-col">
                        <a href="<?php echo e(route('product.detail', $product->slug)); ?>" class="block"><div class="aspect-square bg-slate-100 overflow-hidden relative"><?php if(!empty($product->image)): ?><img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition"><?php else: ?><div class="w-full h-full grid place-items-center text-slate-300"><i class="fa-solid fa-box text-4xl"></i></div><?php endif; ?> <?php if(!empty($product->discount) && $product->discount > 0): ?><span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">-<?php echo e($product->discount); ?>%</span><?php endif; ?> <?php if(($product->stock ?? 0) < 10): ?><span class="absolute top-2 right-2 bg-amber-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">Low Stock</span><?php endif; ?></div></a>
                        <div class="p-3 flex-1 flex flex-col">
                            <a href="<?php echo e(route('product.detail', $product->slug)); ?>" class="text-sm font-medium text-slate-800 hover:text-brand-600 line-clamp-2 min-h-[2.5rem]"><?php echo e($product->name); ?></a>
                            <div class="mt-auto pt-2 flex items-center justify-between"><div><span class="text-brand-600 font-bold">BDT <?php echo e(number_format($discounted, 0)); ?></span><?php if(!empty($product->discount) && $product->discount > 0): ?><span class="block text-[11px] text-slate-400 line-through">BDT <?php echo e(number_format($product->price, 0)); ?></span><?php endif; ?></div><form method="POST" action="<?php echo e(route('cart.add')); ?>"><?php echo csrf_field(); ?><input type="hidden" name="product_id" value="<?php echo e($product->id); ?>"><input type="hidden" name="quantity" value="1"><button class="h-8 w-8 rounded-md bg-brand-50 text-brand-600 hover:bg-brand-500 hover:text-white transition grid place-items-center"><i class="fa-solid fa-cart-plus text-sm"></i></button></form></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-6"><?php echo e($products->withQueryString()->links()); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\civilBD\resources\views\shop\index.blade.php ENDPATH**/ ?>