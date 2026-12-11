<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login', ['settings' => $this->settings()]); }
    public function login(Request $request) {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $user = \DB::table('users')->where('email', $credentials['email'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password)) return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->withInput($request->only('email'));
        if (!in_array($user->role, ['customer', 'client'], true)) return back()->withErrors(['email' => 'This account is not a customer or client account. Please use the appropriate portal.'])->withInput($request->only('email'));
        Auth::loginUsingId($user->id, $request->boolean('remember'));
        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
    }
    public function showAdminLogin() { return view('auth.admin-login', ['settings' => $this->settings()]); }
    public function adminLogin(Request $request) {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $user = \DB::table('users')->where('email', $credentials['email'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password)) return back()->withErrors(['email' => 'Invalid administrator credentials.'])->withInput($request->only('email'));
        if ($user->role !== 'admin') return back()->withErrors(['email' => 'This account does not have admin privileges.'])->withInput($request->only('email'));
        Auth::loginUsingId($user->id, $request->boolean('remember'));
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard')->with('success', 'Welcome to the admin portal.');
    }
    public function showStaffLogin() { return view('auth.staff-login', ['settings' => $this->settings()]); }
    public function staffLogin(Request $request) {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $user = \DB::table('users')->where('email', $credentials['email'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password)) return back()->withErrors(['email' => 'Invalid staff credentials.'])->withInput($request->only('email'));
        if (!in_array($user->role, ['engineer', 'dealer', 'admin'], true)) return back()->withErrors(['email' => 'This account is not a staff account.'])->withInput($request->only('email'));
        Auth::loginUsingId($user->id, $request->boolean('remember'));
        $request->session()->regenerate();
        if ($user->role === 'dealer') return redirect()->route('dealer.dashboard');
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        return redirect()->route('staff.dashboard');
    }
    public function showRegister() { return view('auth.register', ['settings' => $this->settings()]); }
    public function register(Request $request) {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:150', 'unique:users,email'], 'password' => ['required', 'string', 'min:6', 'confirmed'], 'phone' => ['nullable', 'string', 'max:30'], 'address' => ['nullable', 'string', 'max:255'], 'role' => ['required', 'string', Rule::in(['customer', 'client'])]]);
        $id = \DB::table('users')->insertGetId(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']), 'phone' => $data['phone'] ?? null, 'address' => $data['address'] ?? null, 'role' => $data['role'], 'avatar' => null, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()]);
        Auth::loginUsingId($id);
        return redirect()->route('dashboard')->with('success', 'Your ' . ucfirst($data['role']) . ' account has been created. Welcome aboard!');
    }
    public function logout(Request $request) {
        $name = Auth::user()?->name;
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', $name ? 'Goodbye, ' . $name . '!' : 'You have been logged out.');
    }
    public function profile() { return view('dashboard.profile', ['user' => Auth::user(), 'settings' => $this->settings()]); }
    public function updateProfile(Request $request) {
        $user = Auth::user();
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'phone' => ['nullable', 'string', 'max:30'], 'address' => ['nullable', 'string', 'max:255'], 'avatar' => ['nullable', 'image', 'max:2048']]);
        $avatarPath = $user->avatar;
        if ($request->hasFile('avatar')) $avatarPath = $request->file('avatar')->store('avatars', 'public');
        \DB::table('users')->where('id', $user->id)->update(['name' => $data['name'], 'phone' => $data['phone'] ?? null, 'address' => $data['address'] ?? null, 'avatar' => $avatarPath, 'updated_at' => now()]);
        return back()->with('success', 'Profile updated successfully.');
    }
    public function adminCreateUser(Request $request) {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:150', 'unique:users,email'], 'password' => ['required', 'string', 'min:6'], 'phone' => ['nullable', 'string', 'max:30'], 'address' => ['nullable', 'string', 'max:255'], 'role' => ['required', 'string', Rule::in(['admin', 'manager', 'customer', 'client', 'engineer', 'dealer'])], 'status' => ['nullable', 'string', Rule::in(['active', 'inactive'])]]);
        \DB::table('users')->insert(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']), 'phone' => $data['phone'] ?? null, 'address' => $data['address'] ?? null, 'role' => $data['role'], 'avatar' => null, 'status' => $data['status'] ?? 'active', 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'User created successfully.');
    }
    public function updatePermissions(Request $request, $id) {
        $target = \DB::table('users')->where('id', $id)->first();
        if (!$target) return back()->withErrors(['user' => 'User not found.']);
        $data = $request->validate(['role' => ['required', 'string', Rule::in(['admin', 'manager', 'customer', 'client', 'engineer', 'dealer'])], 'status' => ['nullable', 'string', Rule::in(['active', 'inactive'])]]);
        \DB::table('users')->where('id', $id)->update(['role' => $data['role'], 'status' => $data['status'] ?? $target->status ?? 'active', 'updated_at' => now()]);
        return back()->with('success', 'Permissions updated for ' . $target->name . '.');
    }
}
