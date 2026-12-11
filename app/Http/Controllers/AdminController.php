<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard() {
        $settings = $this->settings();
        $monthRevenue = 0; $pendingOrders = 0; $activeProjects = 0; $lowStock = 0;
        $recentTransactions = collect();
        if (\Schema::hasTable('orders')) {
            $monthRevenue = (float) DB::table('orders')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');
            $pendingOrders = DB::table('orders')->where('status', 'pending')->count();
            $recentTransactions = DB::table('orders')->latest()->limit(8)->get();
        }
        if (\Schema::hasTable('projects')) $activeProjects = DB::table('projects')->where('status', '!=', 'completed')->count();
        if (\Schema::hasTable('products')) $lowStock = DB::table('products')->where('stock', '<', 10)->count();
        $chartLabels = []; $chartData = [];
        for ($i = 5; $i >= 0; $i--) { $date = now()->subMonths($i); $chartLabels[] = $date->format('M'); $chartData[] = (float) (\Schema::hasTable('orders') ? DB::table('orders')->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->sum('total') : 0); }
        $stats = (object) ['revenue' => $monthRevenue, 'pending_orders' => $pendingOrders, 'active_projects' => $activeProjects, 'low_stock' => $lowStock];
        return view('admin.dashboard', compact('settings', 'stats', 'recentTransactions', 'chartLabels', 'chartData'));
    }

    public function finance() {
        $settings = $this->settings();
        $earnings = 0; $dues = 0; $expenses = 0; $transactions = collect();
        if (\Schema::hasTable('orders')) $earnings = (float) DB::table('orders')->where('status', 'completed')->sum('total');
        if (\Schema::hasTable('payments')) $dues = (float) DB::table('payments')->where('status', 'pending')->sum('amount');
        if (\Schema::hasTable('expenses')) $expenses = (float) DB::table('expenses')->sum('amount');
        if (\Schema::hasTable('transactions')) $transactions = DB::table('transactions')->latest()->limit(15)->get();
        elseif (\Schema::hasTable('orders')) $transactions = DB::table('orders')->latest()->limit(15)->get();
        $chartLabels = []; $chartEarnings = []; $chartExpenses = [];
        for ($i = 11; $i >= 0; $i--) { $date = now()->subMonths($i); $chartLabels[] = $date->format('M Y'); $chartEarnings[] = (float) (\Schema::hasTable('orders') ? DB::table('orders')->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->sum('total') : 0); $chartExpenses[] = (float) (\Schema::hasTable('expenses') ? DB::table('expenses')->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->sum('amount') : 0); }
        $summary = (object) ['earnings' => $earnings, 'dues' => $dues, 'expenses' => $expenses, 'net' => ($earnings - $expenses)];
        return view('admin.finance', compact('settings', 'summary', 'transactions', 'chartLabels', 'chartEarnings', 'chartExpenses'));
    }

    public function reports() {
        $settings = $this->settings();
        $reportTypes = [
            (object) ['id' => 'sales', 'name' => 'Sales Report', 'description' => 'Orders, revenue and top products'],
            (object) ['id' => 'projects', 'name' => 'Projects Report', 'description' => 'Project progress and status'],
            (object) ['id' => 'inventory', 'name' => 'Inventory Report', 'description' => 'Stock levels and valuation'],
            (object) ['id' => 'finance', 'name' => 'Finance Report', 'description' => 'Earnings, dues, expenses'],
            (object) ['id' => 'clients', 'name' => 'Clients Report', 'description' => 'Customer & client accounts'],
            (object) ['id' => 'site-visits', 'name' => 'Site Visit Report', 'description' => 'Completed & pending visits'],
        ];
        return view('admin.reports', compact('settings', 'reportTypes'));
    }

    public function roles() {
        $settings = $this->settings();
        $roles = ['admin', 'manager', 'customer', 'client', 'engineer', 'dealer'];
        $modules = ['dashboard', 'products', 'orders', 'projects', 'quotes', 'site_visits', 'payments', 'finance', 'reports', 'roles', 'dealers', 'uploads', 'settings', 'backup'];
        $matrix = config('roles.matrix', $this->defaultPermissionMatrix());
        $users = \Schema::hasTable('users') ? DB::table('users')->whereIn('role', $roles)->get() : collect();
        return view('admin.roles', compact('settings', 'roles', 'modules', 'matrix', 'users'));
    }

    private function defaultPermissionMatrix(): array {
        return [
            'admin' => array_fill_keys(['dashboard', 'products', 'orders', 'projects', 'quotes', 'site_visits', 'payments', 'finance', 'reports', 'roles', 'dealers', 'uploads', 'settings', 'backup'], true),
            'manager' => array_fill_keys(['dashboard', 'products', 'orders', 'projects', 'quotes', 'reports', 'uploads'], true),
            'customer' => array_fill_keys(['dashboard', 'orders'], true),
            'client' => array_fill_keys(['dashboard', 'orders', 'projects', 'payments'], true),
            'engineer' => array_fill_keys(['dashboard', 'site_visits', 'projects', 'uploads'], true),
            'dealer' => array_fill_keys(['dashboard', 'products', 'orders'], true),
        ];
    }
}
