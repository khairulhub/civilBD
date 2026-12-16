@extends('layouts.app')
@section('title', ($settings->site_name ?? 'BuildHome BD') . ' — Real Estate & Construction')
@section('content')

@php
    $heroImage = img_src($settings->hero_image ?? null, asset('hero-house.svg'));
    $heroTitle = $settings->hero_title ?? 'Build Your Dream Home with BuildHome BD';
    $heroSubtitle = $settings->hero_subtitle ?? 'Premium construction materials, expert engineering, and end-to-end project management across Bangladesh.';
@endphp

<section class="relative overflow-hidden bg-slate-900 text-white">
    <div class="absolute inset-0">
        <img src="{{ $heroImage }}" alt="Modern house" onerror="this.onerror=null;this.src='{{ asset('hero-house.svg') }}';" class="w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/80 to-transparent"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 py-24 lg:py-32">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/20 border border-brand-500/40 text-brand-300 text-xs font-semibold uppercase tracking-wider mb-4">
                <i class="fa-solid fa-house-chimney"></i> Trusted Since 2015
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">{{ $heroTitle }}</h1>
            <p class="text-lg text-slate-300 mb-8 leading-relaxed">{{ $heroSubtitle }}</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-semibold transition shadow-lg">
                    <i class="fa-solid fa-building"></i> View Projects
                </a>
                <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold transition backdrop-blur">
                    <i class="fa-solid fa-file-invoice"></i> Get a Quote
                </a>
            </div>
        </div>
    </div>
</section>

<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-2 md:grid-cols-4 gap-6">
        @php $stats = [['fa-building','250+','Projects Completed'],['fa-users','1,800+','Happy Clients'],['fa-truck-fast','12,000+','Products Sold'],['fa-award','10','Years Experience']]; @endphp
        @foreach($stats as $stat)
            <div class="text-center">
                <div class="h-12 w-12 mx-auto rounded-xl bg-brand-50 text-brand-600 grid place-items-center mb-3"><i class="fa-solid {{ $stat[0] }} text-xl"></i></div>
                <div class="text-3xl font-extrabold text-slate-900">{{ $stat[1] }}</div>
                <div class="text-sm text-slate-500 mt-1">{{ $stat[2] }}</div>
            </div>
        @endforeach
    </div>
</section>

@if(!empty($featuredProjects) && count($featuredProjects))
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-8">
            <div><span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Work</span><h2 class="text-3xl font-bold text-slate-900 mt-1">Featured Projects</h2></div>
            <a href="{{ route('projects') }}" class="hidden sm:inline-flex items-center gap-1 text-brand-600 hover:text-brand-700 font-medium">View all <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProjects as $project)
                <a href="{{ route('project.detail', $project->id) }}" class="group bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg transition">
                    <div class="h-52 overflow-hidden bg-slate-200">@if(!empty($project->image))<img src="{{ img_src($project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">@else<div class="w-full h-full grid place-items-center text-slate-400"><i class="fa-solid fa-image text-4xl"></i></div>@endif</div>
                    <div class="p-5">
                        <div class="flex items-center gap-2 mb-2"><span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase {{ $project->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{ $project->status ?? 'active' }}</span><span class="text-xs text-slate-500">{{ $project->location ?? '' }}</span></div>
                        <h3 class="font-semibold text-slate-900 group-hover:text-brand-600 transition">{{ $project->title }}</h3>
                        <div class="mt-3 flex items-center justify-between text-sm"><span class="text-slate-600"><i class="fa-solid fa-ruler-combined mr-1"></i>{{ number_format($project->area_sqft ?? 0) }} sqft</span><span class="font-semibold text-brand-600">BDT {{ number_format(($project->cost ?? 0) / 1000) }}K</span></div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(!empty($featuredProducts) && count($featuredProducts))
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-8"><div><span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Shop</span><h2 class="text-3xl font-bold text-slate-900 mt-1">Featured Materials</h2></div><a href="{{ route('shop') }}" class="hidden sm:inline-flex items-center gap-1 text-brand-600 hover:text-brand-700 font-medium">Browse shop <i class="fa-solid fa-arrow-right"></i></a></div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($featuredProducts as $product)
                @php $discounted = isset($product->discount) && $product->discount > 0 ? $product->price * (1 - $product->discount/100) : $product->price; @endphp
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition group">
                    <a href="{{ route('product.detail', $product->slug) }}" class="block"><div class="aspect-square bg-slate-100 overflow-hidden relative">@if(!empty($product->image))<img src="{{ img_src($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition">@else<div class="w-full h-full grid place-items-center text-slate-300"><i class="fa-solid fa-box text-4xl"></i></div>@endif @if(!empty($product->discount) && $product->discount > 0)<span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">-{{ $product->discount }}%</span>@endif</div></a>
                    <div class="p-3">
                        <a href="{{ route('product.detail', $product->slug) }}" class="block text-sm font-medium text-slate-800 hover:text-brand-600 line-clamp-2 min-h-[2.5rem]">{{ $product->name }}</a>
                        <div class="mt-2 flex items-center justify-between"><div><span class="text-brand-600 font-bold">BDT {{ number_format($discounted, 0) }}</span>@if(!empty($product->discount) && $product->discount > 0)<span class="block text-[11px] text-slate-400 line-through">BDT {{ number_format($product->price, 0) }}</span>@endif</div><form method="POST" action="{{ route('cart.add') }}">@csrf<input type="hidden" name="product_id" value="{{ $product->id }}"><input type="hidden" name="quantity" value="1"><button class="h-8 w-8 rounded-md bg-brand-50 text-brand-600 hover:bg-brand-500 hover:text-white transition grid place-items-center"><i class="fa-solid fa-cart-plus text-sm"></i></button></form></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="py-16 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12"><span class="text-brand-400 font-semibold text-sm uppercase tracking-wider">Why BuildHome BD</span><h2 class="text-3xl font-bold mt-2">Built on Trust, Driven by Quality</h2></div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php $features = [['fa-medal','Premium Quality','Every material we supply meets international quality standards and is backed by warranty.'],['fa-people-group','Expert Team','Certified engineers, architects and project managers with decades of combined experience.'],['fa-clock','On-Time Delivery','We honour our timelines. Every project milestone is tracked and communicated transparently.']]; @endphp
            @foreach($features as $f)
                <div class="text-center"><div class="h-14 w-14 mx-auto rounded-2xl bg-brand-500/20 border border-brand-500/40 grid place-items-center mb-4"><i class="fa-solid {{ $f[0] }} text-2xl text-brand-400"></i></div><h3 class="text-lg font-semibold mb-2">{{ $f[1] }}</h3><p class="text-sm text-slate-400 leading-relaxed">{{ $f[2] }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12"><span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Testimonials</span><h2 class="text-3xl font-bold text-slate-900 mt-2">What Our Clients Say</h2></div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php $testimonials = [['Rahim Uddin','Homeowner, Dhaka','BuildHome BD constructed our 4-storey home with exceptional quality. The team was professional and delivered ahead of schedule.'],['Sadia Karim','Business Owner','I sourced all the construction materials from their shop. Genuine products, fair prices, and quick delivery. Highly recommended!'],['Tanvir Ahmed','Real Estate Developer','We have completed 12 projects with BuildHome BD. Their end-to-end service from design to handover is simply outstanding.']]; @endphp
            @foreach($testimonials as $t)
                <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm"><div class="flex gap-1 text-brand-400 mb-3">@for($i=0;$i<5;$i++)<i class="fa-solid fa-star"></i>@endfor</div><p class="text-slate-600 text-sm leading-relaxed mb-4">"{{ $t[2] }}"</p><div class="flex items-center gap-3"><div class="h-10 w-10 rounded-full bg-brand-100 text-brand-700 grid place-items-center font-semibold">{{ strtoupper(substr($t[0],0,1)) }}</div><div><div class="font-semibold text-slate-900 text-sm">{{ $t[0] }}</div><div class="text-xs text-slate-500">{{ $t[1] }}</div></div></div></div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-10"><span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">FAQ</span><h2 class="text-3xl font-bold text-slate-900 mt-2">Frequently Asked Questions</h2></div>
        <div class="space-y-3">
            @php $faqs = [['How long does a typical construction project take?','A standard 3-storey residential building takes 8-12 months depending on design complexity, weather, and material availability.'],['Do you provide construction materials only?','Yes. Our shop stocks bricks, cement, steel rods, sand, tiles, and finishing materials.'],['Can I get a cost estimate before committing?','Use our cost estimator or submit a quote request and our team will provide a detailed estimate within 24 hours.'],['Do you offer installment payment plans?','Yes, project payments are split into milestone-based installments.'],['Which areas do you serve?','We operate across Bangladesh with main offices in Dhaka, Chattogram, and Sylhet.']]; @endphp
            @foreach($faqs as $faq)
                <details class="group rounded-lg border border-slate-200 bg-slate-50 hover:border-brand-300 transition overflow-hidden"><summary class="flex items-center justify-between px-5 py-4 cursor-pointer list-none"><span class="font-medium text-slate-900">{{ $faq[0] }}</span><i class="fa-solid fa-chevron-down text-brand-500 transition-transform group-open:rotate-180"></i></summary><div class="px-5 pb-4 text-sm text-slate-600 leading-relaxed">{{ $faq[1] }}</div></details>
            @endforeach
        </div>
    </div>
</section>

<section class="py-12 bg-brand-500 text-white">
    <div class="max-w-5xl mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl font-bold mb-3">Ready to Build Your Dream Project?</h2>
        <p class="text-brand-50 mb-6">Get a free consultation and detailed quote from our construction experts today.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white text-brand-600 font-semibold hover:bg-slate-100 transition"><i class="fa-solid fa-file-invoice"></i> Request a Quote</a>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-semibold border border-brand-400 transition"><i class="fa-solid fa-phone"></i> Contact Us</a>
        </div>
    </div>
</section>

@endsection
