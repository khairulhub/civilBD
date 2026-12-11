<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin · ' . ($settings->site_name ?? 'BuildHome BD'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{brand:{50:'#fff8eb',100:'#ffedc6',200:'#ffd989',300:'#ffbf4a',400:'#ffa91f',500:'#f97e07',600:'#e56102',700:'#bd4305',800:'#96340b',900:'#7a2c0c'}}}}};</script>
    <style>::-webkit-scrollbar{width:8px;height:8px}::-webkit-scrollbar-track{background:#1e293b}::-webkit-scrollbar-thumb{background:#475569;border-radius:4px}</style>
    @stack('head')
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
@php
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
@endphp
<div class="flex min-h-screen">
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col shrink-0 hidden md:flex">
        <div class="h-16 px-5 flex items-center gap-2 border-b border-slate-800">
            @if(!empty($settings->logo))<img src="{{ $settings->logo }}" alt="logo" class="h-8 w-8 object-contain">@else<div class="h-8 w-8 rounded-lg bg-brand-500 text-white grid place-items-center font-bold">B</div>@endif
            <div class="leading-tight"><div class="text-white font-bold text-sm">{{ $settings->site_name ?? 'BuildHome BD' }}</div><div class="text-[10px] text-slate-500 uppercase">Admin Panel</div></div>
        </div>
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5 max-h-[calc(100vh-8rem)]">
            @foreach($menu as $item)
                @php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('index','*',$item['route'])); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition {{ $active ? 'bg-brand-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"><i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i><span>{{ $item['label'] }}</span></a>
            @endforeach
        </nav>
        <div class="border-t border-slate-800 p-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm text-slate-300 hover:bg-slate-800 hover:text-white"><i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i><span>View Site</span></a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-md text-sm text-slate-300 hover:bg-slate-800 hover:text-white"><i class="fa-solid fa-right-from-bracket w-5 text-center"></i><span>Logout</span></button></form>
        </div>
    </aside>
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">
            <div><h1 class="text-lg font-semibold text-slate-900">@yield('page_title', 'Dashboard')</h1><p class="text-xs text-slate-500">@yield('page_subtitle', 'Welcome back')</p></div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">@php $avatar = Auth::user()->avatar ?? null; @endphp@if($avatar)<img src="{{ asset('storage/' . $avatar) }}" alt="avatar" class="h-9 w-9 rounded-full object-cover">@else<div class="h-9 w-9 rounded-full bg-brand-500 text-white grid place-items-center font-semibold">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>@endif<div class="hidden sm:block leading-tight"><div class="text-sm font-medium text-slate-900">{{ Auth::user()->name ?? 'Admin' }}</div><div class="text-[10px] text-slate-500 uppercase">{{ Auth::user()->role ?? '' }}</div></div></div>
            </div>
        </header>
        @if(session('success'))<div class="px-6 pt-4"><div class="rounded-md bg-green-50 border border-green-200 text-green-800 px-4 py-3 flex items-center gap-2"><i class="fa-solid fa-circle-check"></i><span>{{ session('success') }}</span></div></div>@endif
        @if(session('error'))<div class="px-6 pt-4"><div class="rounded-md bg-red-50 border border-red-200 text-red-800 px-4 py-3 flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i><span>{{ session('error') }}</span></div></div>@endif
        @if($errors->any())<div class="px-6 pt-4"><div class="rounded-md bg-red-50 border border-red-200 text-red-800 px-4 py-3"><ul class="list-disc list-inside text-sm">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div></div>@endif
        <main class="flex-1 p-6 overflow-y-auto">@yield('content')</main>
    </div>
</div>
@stack('scripts')
</body>
</html>
