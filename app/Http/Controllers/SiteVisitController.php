<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SiteVisitController extends Controller
{
    public function index() { $settings = $this->settings(); $visits = DB::table('site_visits')->latest()->paginate(15); return view('admin.site-visits', compact('settings', 'visits')); }
    public function create() { $settings = $this->settings(); $engineers = DB::table('users')->where('role', 'engineer')->get(); return view('admin.site-visit-form', compact('settings', 'engineers')); }
    public function store(Request $request) {
        $data = $request->validate(['client_name' => ['required', 'string'], 'client_phone' => ['required', 'string'], 'client_email' => ['nullable', 'email'], 'location' => ['required', 'string'], 'plot_size' => ['nullable', 'string'], 'building_type' => ['nullable', 'string'], 'scheduled_date' => ['required', 'date'], 'engineer_id' => ['nullable', 'integer'], 'vehicle_type' => ['nullable', 'string'], 'vehicle_fare' => ['nullable', 'numeric'], 'fare_paid_by' => ['nullable', 'string']]);
        DB::table('site_visits')->insert(array_merge($data, ['visit_code' => 'VISIT-' . time(), 'status' => 'SCHEDULED', 'created_by' => Auth::id(), 'created_at' => now(), 'updated_at' => now()]));
        return redirect()->route('admin.site-visits.index')->with('success', 'Site visit scheduled.');
    }
    public function show($id) { $settings = $this->settings(); $visit = DB::table('site_visits')->where('id', $id)->first(); if (!$visit) abort(404); return view('admin.site-visit-detail', compact('settings', 'visit')); }
    public function edit($id) { $settings = $this->settings(); $visit = DB::table('site_visits')->where('id', $id)->first(); if (!$visit) abort(404); $engineers = DB::table('users')->where('role', 'engineer')->get(); return view('admin.site-visit-form', compact('settings', 'visit', 'engineers')); }
    public function update(Request $request, $id) { $visit = DB::table('site_visits')->where('id', $id)->first(); if (!$visit) abort(404); $data = $request->validate(['client_name' => ['nullable', 'string'], 'location' => ['nullable', 'string'], 'scheduled_date' => ['nullable', 'date'], 'engineer_id' => ['nullable', 'integer'], 'vehicle_type' => ['nullable', 'string'], 'vehicle_fare' => ['nullable', 'numeric'], 'status' => ['nullable', 'string']]); DB::table('site_visits')->where('id', $id)->update(array_merge($data, ['updated_at' => now()])); return redirect()->route('admin.site-visits.index')->with('success', 'Site visit updated.'); }
    public function destroy($id) { DB::table('site_visits')->where('id', $id)->delete(); return redirect()->route('admin.site-visits.index')->with('success', 'Site visit deleted.'); }
    public function myVisits() { $settings = $this->settings(); $user = Auth::user(); $visits = DB::table('site_visits')->where('engineer_id', $user->id)->latest()->get(); return view('dashboard.visits', compact('settings', 'visits')); }
    public function complete(Request $request, $id) { $visit = DB::table('site_visits')->where('id', $id)->first(); if (!$visit) abort(404); $data = $request->validate(['checklist' => ['nullable', 'array'], 'measurements' => ['nullable', 'string'], 'soil_condition' => ['nullable', 'string'], 'road_access' => ['nullable', 'string'], 'utilities' => ['nullable', 'string'], 'boundary_notes' => ['nullable', 'string'], 'report' => ['nullable', 'string']]); DB::table('site_visits')->where('id', $id)->update(array_merge($data, ['status' => 'COMPLETED', 'completed_at' => now(), 'updated_at' => now()])); return back()->with('success', 'Visit completed.'); }
    public function pdfReport($id) { $visit = DB::table('site_visits')->where('id', $id)->first(); if (!$visit) abort(404); $settings = $this->settings(); $pdf = \PDF::loadView('pdf.site-visit', compact('visit', 'settings')); return $pdf->download('site-visit-' . $visit->visit_code . '.pdf'); }
}
