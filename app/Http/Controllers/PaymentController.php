<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index() { $settings = $this->settings(); $payments = DB::table('payments')->latest()->paginate(15); return view('admin.payments', compact('settings', 'payments')); }
    public function create() { $settings = $this->settings(); $users = \Schema::hasTable('users') ? DB::table('users')->get() : collect(); $projects = \Schema::hasTable('projects') ? DB::table('projects')->get() : collect(); return view('admin.payment-form', compact('settings', 'users', 'projects')); }
    public function store(Request $request) { $data = $request->validate(['user_id' => ['nullable', 'integer'], 'project_id' => ['nullable', 'integer'], 'order_id' => ['nullable', 'integer'], 'amount' => ['required', 'numeric', 'min:0'], 'method' => ['nullable', 'string', 'max:50'], 'type' => ['nullable', 'string', 'max:50'], 'due_date' => ['nullable', 'date'], 'paid_date' => ['nullable', 'date'], 'status' => ['nullable', 'string'], 'notes' => ['nullable', 'string']]); DB::table('payments')->insert(['user_id' => $data['user_id'] ?? null, 'project_id' => $data['project_id'] ?? null, 'order_id' => $data['order_id'] ?? null, 'amount' => $data['amount'], 'method' => $data['method'] ?? 'cash', 'type' => $data['type'] ?? 'installment', 'due_date' => $data['due_date'] ?? null, 'paid_date' => $data['paid_date'] ?? null, 'status' => $data['status'] ?? 'pending', 'notes' => $data['notes'] ?? null, 'created_at' => now(), 'updated_at' => now()]); return redirect()->route('admin.payments.index')->with('success', 'Payment recorded.'); }
    public function show($id) { $payment = DB::table('payments')->where('id', $id)->first(); if (!$payment) abort(404); return response()->json($payment); }
    public function edit($id) { $settings = $this->settings(); $payment = DB::table('payments')->where('id', $id)->first(); if (!$payment) abort(404); return view('admin.payment-form', compact('settings', 'payment')); }
    public function update(Request $request, $id) { $data = $request->validate(['amount' => ['required', 'numeric', 'min:0'], 'status' => ['required', 'string'], 'method' => ['nullable', 'string'], 'paid_date' => ['nullable', 'date'], 'notes' => ['nullable', 'string']]); DB::table('payments')->where('id', $id)->update(['amount' => $data['amount'], 'status' => $data['status'], 'method' => $data['method'] ?? 'cash', 'paid_date' => $data['paid_date'] ?? null, 'notes' => $data['notes'] ?? null, 'updated_at' => now()]); return redirect()->route('admin.payments.index')->with('success', 'Payment updated.'); }
    public function destroy($id) { DB::table('payments')->where('id', $id)->delete(); return redirect()->route('admin.payments.index')->with('success', 'Payment deleted.'); }
    public function myPayments() { $settings = $this->settings(); $user = Auth::user(); $payments = DB::table('payments')->where('user_id', $user->id)->latest()->paginate(15); $totalPaid = (float) $payments->where('status', 'paid')->sum('amount'); $totalDue = (float) $payments->where('status', 'pending')->sum('amount'); return view('dashboard.payments', compact('settings', 'payments', 'totalPaid', 'totalDue')); }
}
