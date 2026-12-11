@extends('layouts.admin')
@section('title', 'Uploads')
@section('page_title', 'File Uploads')
@section('page_subtitle', 'Upload images, PDFs, Excel and Word documents')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="font-semibold text-slate-900 mb-3">Upload a File</h3>
        <form method="POST" action="{{ route('admin.uploads.store') }}" enctype="multipart/form-data">@csrf<div class="space-y-3"><div><label class="block text-sm font-medium text-slate-700 mb-1">File</label><input type="file" name="file" required class="text-sm w-full"><p class="text-xs text-slate-500 mt-1">Allowed: jpg, png, pdf, doc, docx, xls, xlsx, csv, zip - max 12MB</p></div><button type="submit" class="w-full px-4 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold"><i class="fa-solid fa-upload mr-1"></i> Upload</button></div></form>
    </div>
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200"><h3 class="font-semibold text-slate-900">Uploaded Files ({{ $files->count() }})</h3></div>
        <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">@forelse($files as $f)<div class="px-5 py-3 flex items-center gap-3"><div class="h-10 w-10 rounded-lg bg-slate-100 grid place-items-center text-slate-500">@if(str_starts_with($f->type, 'image/'))<i class="fa-solid fa-image"></i>@elseif($f->type === 'application/pdf')<i class="fa-solid fa-file-pdf"></i>@else<i class="fa-solid fa-file"></i>@endif</div><div class="flex-1 min-w-0"><div class="font-medium text-slate-900 text-sm truncate">{{ $f->name }}</div><div class="text-xs text-slate-500">{{ $f->size }} - {{ $f->modified }}</div></div><a href="{{ $f->url }}" target="_blank" class="h-8 w-8 rounded-md bg-slate-100 text-slate-600 hover:bg-slate-200 grid place-items-center"><i class="fa-solid fa-eye text-xs"></i></a></div>@empty<div class="p-8 text-center text-slate-400 text-sm">No files uploaded yet.</div>@endforelse</div>
    </div>
</div>
@endsection
