<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DealerController extends Controller
{
    public function index() {
        $settings = $this->settings();
        $dealers = DB::table('users')->where('role', 'dealer')->latest()->get();
        $assignments = \Schema::hasTable('dealer_products') ? DB::table('dealer_products')->get()->groupBy('dealer_id') : collect();
        return view('admin.dealers', compact('settings', 'dealers', 'assignments'));
    }
    public function dashboard() {
        $settings = $this->settings(); $user = Auth::user();
        $sales = \Schema::hasTable('dealer_sales') ? DB::table('dealer_sales')->where('dealer_id', $user->id)->latest()->limit(10)->get() : collect();
        $totalSales = $sales->sum('total'); $commission = $sales->sum('commission');
        $assignedProducts = \Schema::hasTable('dealer_products') ? DB::table('dealer_products')->where('dealer_id', $user->id)->pluck('product_id') : collect();
        $products = $assignedProducts->isNotEmpty() ? DB::table('products')->whereIn('id', $assignedProducts)->get() : collect();
        $stats = (object) ['total_sales' => $totalSales, 'commission' => $commission, 'products_assigned' => $assignedProducts->count(), 'orders_count' => $sales->count()];
        return view('dashboard.dealer', compact('settings', 'stats', 'products', 'sales'));
    }
    public function products() {
        $settings = $this->settings(); $user = Auth::user();
        $assignedIds = \Schema::hasTable('dealer_products') ? DB::table('dealer_products')->where('dealer_id', $user->id)->pluck('product_id') : collect();
        $products = $assignedIds->isNotEmpty() ? DB::table('products')->whereIn('id', $assignedIds)->paginate(12) : collect();
        return view('dashboard.dealer-products', compact('settings', 'products'));
    }
    public function sales() {
        $settings = $this->settings(); $user = Auth::user();
        $sales = \Schema::hasTable('dealer_sales') ? DB::table('dealer_sales')->where('dealer_id', $user->id)->latest()->paginate(15) : collect();
        return view('dashboard.dealer-sales', compact('settings', 'sales'));
    }
    public function createSale(Request $request) {
        $user = Auth::user();
        $data = $request->validate(['product_id' => ['required', 'integer', 'exists:products,id'], 'quantity' => ['required', 'integer', 'min:1'], 'customer_name' => ['nullable', 'string', 'max:120'], 'customer_phone' => ['nullable', 'string', 'max:30'], 'notes' => ['nullable', 'string']]);
        $product = DB::table('products')->where('id', $data['product_id'])->first();
        $total = $product->price * $data['quantity'];
        $commissionRate = (float) ($product->commission_rate ?? 5);
        $commission = ($total * $commissionRate) / 100;
        if (\Schema::hasTable('dealer_sales')) { DB::table('dealer_sales')->insert(['dealer_id' => $user->id, 'product_id' => $product->id, 'quantity' => $data['quantity'], 'total' => $total, 'commission' => $commission, 'customer_name' => $data['customer_name'] ?? null, 'customer_phone' => $data['customer_phone'] ?? null, 'notes' => $data['notes'] ?? null, 'created_at' => now(), 'updated_at' => now()]); }
        DB::table('products')->where('id', $product->id)->decrement('stock', $data['quantity']);
        return back()->with('success', 'Sale recorded. Commission earned: BDT ' . number_format($commission, 2));
    }
    public function assignProduct(Request $request) {
        $data = $request->validate(['dealer_id' => ['required', 'integer', 'exists:users,id'], 'product_id' => ['required', 'integer', 'exists:products,id'], 'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100']]);
        if (\Schema::hasTable('dealer_products')) { $exists = DB::table('dealer_products')->where('dealer_id', $data['dealer_id'])->where('product_id', $data['product_id'])->exists(); if (!$exists) { DB::table('dealer_products')->insert(['dealer_id' => $data['dealer_id'], 'product_id' => $data['product_id'], 'commission_rate' => $data['commission_rate'] ?? 5, 'created_at' => now(), 'updated_at' => now()]); } }
        return back()->with('success', 'Product assigned to dealer.');
    }
}
