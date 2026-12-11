<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function index()
    {
        $settings = $this->settings();
        $files = collect();
        if (Storage::disk('public')->exists('uploads')) {
            $files = collect(Storage::disk('public')->files('uploads'))
                ->map(function ($path) {
                    return (object) [
                        'path' => $path, 'name' => basename($path),
                        'url' => Storage::disk('public')->url($path),
                        'size' => Storage::disk('public')->size($path),
                        'type' => Storage::disk('public')->mimeType($path),
                        'modified' => date('Y-m-d H:i:s', Storage::disk('public')->lastModified($path)),
                    ];
                })->sortByDesc('modified')->values();
        }
        return view('admin.uploads', compact('settings', 'files'));
    }

    public function upload(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'max:12288'], 'folder' => ['nullable', 'string', 'max:100']]);
        $file = $request->file('file');
        $folder = $request->input('folder', 'uploads');
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'txt', 'zip'];
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowed, true)) return back()->withErrors(['file' => 'File type "' . $extension . '" is not allowed.']);
        $path = $file->store($folder, 'public');
        $url = Storage::disk('public')->url($path);
        return back()->with('success', 'File uploaded: ' . basename($path))->with('uploaded_url', $url);
    }
}
