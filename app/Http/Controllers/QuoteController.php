<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuoteController extends Controller
{
    public function index() { $settings = $this->settings(); $quotes = DB::table('quotes')->latest()->paginate(15); return view('admin.quotes', compact('settings', 'quotes')); }
    public function create() { $settings = $this->settings(); $clients = \Schema::hasTable('users') ? DB::table('users')->whereIn('role', ['client', 'customer'])->get() : collect(); return view('admin.quote-form', compact('settings', 'clients')); }
    public function store(Request $request) {
        $data = $request->validate(['name' => ['nullable', 'string', 'max:120'], 'email' => ['required', 'email', 'max:150'], 'phone' => ['required', 'string', 'max:30'], 'project_type' => ['nullable', 'string', 'max:100'], 'area_sqft' => ['nullable', 'numeric'], 'floors' => ['nullable', 'integer'], 'budget' => ['nullable', 'numeric'], 'location' => ['nullable', 'string', 'max:200'], 'message' => ['required', 'string', 'max:5000'], 'client_id' => ['nullable', 'integer']]);
        if (empty($data['client_id']) && Auth::check()) $data['client_id'] = Auth::id();
        DB::table('quotes')->insertGetId(['name' => $data['name'] ?? (Auth::user()?->name ?? null), 'email' => $data['email'], 'phone' => $data['phone'], 'project_type' => $data['project_type'] ?? null, 'area_sqft' => $data['area_sqft'] ?? null, 'floors' => $data['floors'] ?? null, 'budget' => $data['budget'] ?? null, 'location' => $data['location'] ?? null, 'message' => $data['message'], 'client_id' => $data['client_id'] ?? null, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()]);
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';
        if ($isAdmin) return redirect()->route('admin.quotes.index')->with('success', 'Quote created for client.');
        return back()->with('success', 'Your quote request has been submitted. We will contact you within 24 hours.');
    }
    public function show($id) { $settings = $this->settings(); $quote = DB::table('quotes')->where('id', $id)->first(); if (!$quote) abort(404); return view('admin.quote-detail', compact('settings', 'quote')); }
    public function edit($id) { $settings = $this->settings(); $quote = DB::table('quotes')->where('id', $id)->first(); if (!$quote) abort(404); return view('admin.quote-form', compact('settings', 'quote')); }
    public function update(Request $request, $id) { $quote = DB::table('quotes')->where('id', $id)->first(); if (!$quote) abort(404); $data = $request->validate(['status' => ['required', 'string'], 'estimated_cost' => ['nullable', 'numeric'], 'admin_notes' => ['nullable', 'string', 'max:2000']]); DB::table('quotes')->where('id', $id)->update(['status' => $data['status'], 'estimated_cost' => $data['estimated_cost'] ?? null, 'admin_notes' => $data['admin_notes'] ?? null, 'updated_at' => now()]); return redirect()->route('admin.quotes.index')->with('success', 'Quote updated.'); }
    public function destroy($id) { DB::table('quotes')->where('id', $id)->delete(); return redirect()->route('admin.quotes.index')->with('success', 'Quote deleted.'); }
}
