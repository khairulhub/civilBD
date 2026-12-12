<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function home() {
        $settings = $this->settings();
        $featuredProducts = \Schema::hasTable('products') ? DB::table('products')->where('is_featured', 1)->orWhere('is_featured', true)->limit(8)->get() : collect();
        $featuredProjects = \Schema::hasTable('projects') ? DB::table('projects')->where('is_featured', 1)->orWhere('is_featured', true)->limit(6)->get() : collect();
        $categories = \Schema::hasTable('categories') ? DB::table('categories')->limit(8)->get() : collect();
        return view('home.index', compact('settings', 'featuredProducts', 'featuredProjects', 'categories'));
    }
    public function shop(Request $request) {
        $settings = $this->settings();
        $categories = \Schema::hasTable('categories') ? DB::table('categories')->get() : collect();
        $query = DB::table('products');
        if ($category = $request->query('category')) $query->where('category_id', $category);
        if ($search = $request->query('q')) $query->where(function ($q) use ($search) { $q->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%"); });
        if ($sort = $request->query('sort')) { match ($sort) { 'price_low' => $query->orderBy('price', 'asc'), 'price_high' => $query->orderBy('price', 'desc'), 'name' => $query->orderBy('name', 'asc'), default => $query->latest() }; } else { $query->latest(); }
        $products = $query->paginate(12)->withQueryString();
        return view('shop.index', compact('settings', 'products', 'categories'));
    }
    public function productDetail($slug) {
        $settings = $this->settings();
        $product = DB::table('products')->where('slug', $slug)->first();
        if (!$product) abort(404, 'Product not found.');
        $reviews = \Schema::hasTable('reviews') ? DB::table('reviews')->where('product_id', $product->id)->latest()->get() : collect();
        $related = DB::table('products')->where('category_id', $product->category_id)->where('id', '!=', $product->id)->limit(4)->get();
        return view('shop.product-detail', compact('settings', 'product', 'reviews', 'related'));
    }
    public function projects(Request $request) {
        $settings = $this->settings();
        $query = DB::table('projects');
        if ($status = $request->query('status')) $query->where('status', $status);
        if ($type = $request->query('type')) $query->where('type', $type);
        $projects = $query->latest()->paginate(9)->withQueryString();
        return view('projects.index', compact('settings', 'projects'));
    }
    public function projectDetail($id) {
        $settings = $this->settings();
        $project = DB::table('projects')->where('id', $id)->first();
        if (!$project) abort(404, 'Project not found.');
        $stages = \Schema::hasTable('project_stages') ? DB::table('project_stages')->where('project_id', $id)->orderBy('order')->get() : collect();
        $materials = \Schema::hasTable('project_materials') ? DB::table('project_materials')->where('project_id', $id)->get() : collect();
        $reviews = \Schema::hasTable('reviews') ? DB::table('reviews')->where('project_id', $id)->latest()->get() : collect();
        $payments = \Schema::hasTable('payments') ? DB::table('payments')->where('project_id', $id)->orderBy('due_date')->get() : collect();
        return view('projects.detail', compact('settings', 'project', 'stages', 'materials', 'reviews', 'payments'));
    }
    public function services() { $settings = $this->settings(); return view('services.index', compact('settings')); }
    public function estimator() { $settings = $this->settings(); return view('estimator.index', compact('settings')); }
    public function quoteForm() { $settings = $this->settings(); return view('quote.index', compact('settings')); }
    public function contact() { $settings = $this->settings(); return view('contact.index', compact('settings')); }
    public function contactSend(Request $request) {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:150'], 'phone' => ['nullable', 'string', 'max:30'], 'subject' => ['required', 'string', 'max:200'], 'message' => ['required', 'string', 'max:5000']]);
        if (\Schema::hasTable('contact_messages')) { DB::table('contact_messages')->insert(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null, 'subject' => $data['subject'], 'message' => $data['message'], 'created_at' => now(), 'updated_at' => now()]); }
        return back()->with('success', 'Thank you for contacting us. We will reply within 24 hours.');
    }
    public function cart() {
        $settings = $this->settings();
        $cart = session()->get('cart', []);
        $cartItems = []; $total = 0;
        foreach ($cart as $productId => $qty) { $product = DB::table('products')->where('id', $productId)->first(); if ($product) { $cartItems[] = (object) ['product' => $product, 'quantity' => $qty, 'subtotal' => $product->price * $qty]; $total += $product->price * $qty; } }
        return view('cart.index', compact('settings', 'cartItems', 'total'));
    }
    public function userDashboard() {
        $settings = $this->settings(); $user = Auth::user();
        $orders = \Schema::hasTable('orders') ? DB::table('orders')->where('user_id', $user->id)->latest()->limit(5)->get() : collect();
        $projects = \Schema::hasTable('projects') ? DB::table('projects')->where('client_id', $user->id)->latest()->limit(5)->get() : collect();
        $payments = \Schema::hasTable('payments') ? DB::table('payments')->where('user_id', $user->id)->latest()->limit(5)->get() : collect();
        $stats = (object) ['total_orders' => $orders->count(), 'total_projects' => $projects->count(), 'total_spent' => $orders->sum('total'), 'pending_dues' => $payments->where('status', 'pending')->sum('amount')];
        return view('dashboard.index', compact('settings', 'orders', 'projects', 'payments', 'stats'));
    }
    public function staffDashboard() {
        $settings = $this->settings(); $user = Auth::user();
        $tasks = \Schema::hasTable('project_stages') ? DB::table('project_stages')->where('assigned_engineer_id', $user->id)->where('status', '!=', 'completed')->latest()->limit(10)->get() : collect();
        $visits = \Schema::hasTable('site_visits') ? DB::table('site_visits')->where('engineer_id', $user->id)->where('status', '!=', 'completed')->latest()->limit(10)->get() : collect();
        $projects = \Schema::hasTable('projects') ? DB::table('projects')->where('engineer_id', $user->id)->latest()->limit(5)->get() : collect();
        return view('dashboard.staff', compact('settings', 'tasks', 'visits', 'projects'));
    }
    public function staffReports() {
        $settings = $this->settings();

        return view('dashboard.staff-reports', [
            'settings' => $settings,
            'user' => Auth::user(),
        ]);
    }
}
