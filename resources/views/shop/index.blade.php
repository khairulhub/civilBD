@extends('layouts.app')
@section('title', 'Shop — Construction Materials')
@section('content')
<section class="bg-slate-50 border-b border-slate-200 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-slate-900">Construction Materials Shop</h1>
        <p class="text-slate-500 mt-2">Genuine construction materials with delivery across Bangladesh.</p>
        <form method="GET" action="{{ route('shop') }}" class="mt-4 flex gap-2 max-w-md">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search materials..." class="flex-1 px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-400">
            <button type="submit" class="px-4 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-medium"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>
</section>
<div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
    <aside class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Categories</h3>
            <ul class="space-y-1">
                <li><a href="{{ route('shop') }}" class="block px-3 py-2 rounded-md text-sm {{ request('category') ? 'text-slate-700 hover:bg-slate-100' : 'bg-brand-50 text-brand-700 font-medium' }}">All Products</a></li>
                @foreach($categories as $cat)
                    <li><a href="{{ route('shop', ['category' => $cat->id]) }}" class="block px-3 py-2 rounded-md text-sm {{ request('category') == $cat->id ? 'bg-brand-50 text-brand-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">{{ $cat->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Sort By</h3>
            <select onchange="window.location.href=this.value" class="w-full px-3 py-2 rounded-md border border-slate-300 text-sm">
                <option value="{{ route('shop', request()->query()) }}">Default</option>
                @php $baseQuery = array_filter(request()->query(), fn($v,$k) => $k !== 'sort', ARRAY_FILTER_USE_BOTH); @endphp
                <option value="{{ route('shop', array_merge($baseQuery, ['sort'=>'price_low'])) }}" {{ request('sort')==='price_low'?'selected':'' }}>Price: Low to High</option>
                <option value="{{ route('shop', array_merge($baseQuery, ['sort'=>'price_high'])) }}" {{ request('sort')==='price_high'?'selected':'' }}>Price: High to Low</option>
                <option value="{{ route('shop', array_merge($baseQuery, ['sort'=>'name'])) }}" {{ request('sort')==='name'?'selected':'' }}>Name (A-Z)</option>
            </select>
        </div>
    </aside>
    <div>
        @if($products->isEmpty())
            <div class="bg-white rounded-xl border border-slate-200 p-12 text-center"><i class="fa-solid fa-box-open text-4xl text-slate-300 mb-3"></i><h3 class="font-semibold text-slate-900">No products found</h3><p class="text-slate-500 text-sm mt-1">Try adjusting your filters or search keywords.</p></div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($products as $product)
                    @php $discounted = !empty($product->discount) && $product->discount > 0 ? $product->price * (1 - $product->discount/100) : $product->price; @endphp
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition group flex flex-col">
                        <a href="{{ route('product.detail', $product->slug) }}" class="block"><div class="aspect-square bg-slate-100 overflow-hidden relative">@if(!empty($product->image))<img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition">@else<div class="w-full h-full grid place-items-center text-slate-300"><i class="fa-solid fa-box text-4xl"></i></div>@endif @if(!empty($product->discount) && $product->discount > 0)<span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">-{{ $product->discount }}%</span>@endif @if(($product->stock ?? 0) < 10)<span class="absolute top-2 right-2 bg-amber-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">Low Stock</span>@endif</div></a>
                        <div class="p-3 flex-1 flex flex-col">
                            <a href="{{ route('product.detail', $product->slug) }}" class="text-sm font-medium text-slate-800 hover:text-brand-600 line-clamp-2 min-h-[2.5rem]">{{ $product->name }}</a>
                            <div class="mt-auto pt-2 flex items-center justify-between"><div><span class="text-brand-600 font-bold">BDT {{ number_format($discounted, 0) }}</span>@if(!empty($product->discount) && $product->discount > 0)<span class="block text-[11px] text-slate-400 line-through">BDT {{ number_format($product->price, 0) }}</span>@endif</div><form method="POST" action="{{ route('cart.add') }}">@csrf<input type="hidden" name="product_id" value="{{ $product->id }}"><input type="hidden" name="quantity" value="1"><button class="h-8 w-8 rounded-md bg-brand-50 text-brand-600 hover:bg-brand-500 hover:text-white transition grid place-items-center"><i class="fa-solid fa-cart-plus text-sm"></i></button></form></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $products->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection
