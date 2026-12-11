<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index() { $settings = $this->settings(); $products = DB::table('products')->latest()->paginate(15); return view('admin.products', compact('settings', 'products')); }
    public function create() { $settings = $this->settings(); $categories = DB::table('categories')->get(); return view('admin.product-form', compact('settings', 'categories')); }
    public function store(Request $request) {
        $data = $request->validate(['name' => ['required', 'string', 'max:200'], 'category_id' => ['required', 'integer'], 'brand' => ['nullable', 'string'], 'grade' => ['nullable', 'string'], 'unit' => ['required', 'string'], 'price' => ['required', 'numeric', 'min:0'], 'old_price' => ['nullable', 'numeric'], 'stock' => ['nullable', 'integer', 'min:0'], 'description' => ['nullable', 'string'], 'image' => ['nullable', 'image', 'max:4096']]);
        $imagePath = null; if ($request->hasFile('image')) $imagePath = $request->file('image')->store('products', 'public');
        DB::table('products')->insert(['name' => $data['name'], 'slug' => Str::slug($data['name']) . '-' . time(), 'category_id' => $data['category_id'], 'brand' => $data['brand'] ?? null, 'grade' => $data['grade'] ?? null, 'unit' => $data['unit'], 'price' => $data['price'], 'old_price' => $data['old_price'] ?? null, 'stock' => $data['stock'] ?? 0, 'description' => $data['description'] ?? null, 'image' => $imagePath, 'active' => true, 'created_at' => now(), 'updated_at' => now()]);
        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }
    public function show($id) { return response()->json(DB::table('products')->where('id', $id)->first()); }
    public function edit($id) { $settings = $this->settings(); $product = DB::table('products')->where('id', $id)->first(); if (!$product) abort(404); $categories = DB::table('categories')->get(); return view('admin.product-form', compact('settings', 'product', 'categories')); }
    public function update(Request $request, $id) {
        $data = $request->validate(['name' => ['required', 'string'], 'category_id' => ['required', 'integer'], 'brand' => ['nullable', 'string'], 'grade' => ['nullable', 'string'], 'unit' => ['required', 'string'], 'price' => ['required', 'numeric'], 'old_price' => ['nullable', 'numeric'], 'stock' => ['nullable', 'integer'], 'description' => ['nullable', 'string'], 'image' => ['nullable', 'image']]);
        $update = ['name' => $data['name'], 'category_id' => $data['category_id'], 'brand' => $data['brand'] ?? null, 'grade' => $data['grade'] ?? null, 'unit' => $data['unit'], 'price' => $data['price'], 'old_price' => $data['old_price'] ?? null, 'stock' => $data['stock'] ?? 0, 'description' => $data['description'] ?? null, 'updated_at' => now()];
        if ($request->hasFile('image')) $update['image'] = $request->file('image')->store('products', 'public');
        DB::table('products')->where('id', $id)->update($update);
        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }
    public function destroy($id) { DB::table('products')->where('id', $id)->update(['active' => false]); return redirect()->route('admin.products.index')->with('success', 'Product deactivated.'); }
    public function addReview(Request $request, $slug) {
        $product = DB::table('products')->where('slug', $slug)->first(); if (!$product) abort(404);
        $data = $request->validate(['rating' => ['required', 'integer', 'min:1', 'max:5'], 'comment' => ['nullable', 'string', 'max:2000']]);
        DB::table('reviews')->insert(['product_id' => $product->id, 'user_id' => auth()->id(), 'rating' => $data['rating'], 'comment' => $data['comment'] ?? null, 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Review added.');
    }
}
