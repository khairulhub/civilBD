<?php
// routes/web.php — All web routes for BuildHome BD
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SiteVisitController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ChatController;

// ===== Public Pages (no auth) =====
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/product/{slug}', [HomeController::class, 'productDetail'])->name('product.detail');
Route::get('/projects', [HomeController::class, 'projects'])->name('projects');
Route::get('/project/{id}', [HomeController::class, 'projectDetail'])->name('project.detail');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/estimator', [HomeController::class, 'estimator'])->name('estimator');
Route::get('/quote', [HomeController::class, 'quoteForm'])->name('quote');
Route::post('/quote', [QuoteController::class, 'store'])->name('quote.store');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSend'])->name('contact.send');

// Cart
Route::get('/cart', [HomeController::class, 'cart'])->name('cart');
Route::post('/cart/add', [OrderController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/checkout', [OrderController::class, 'checkout'])->name('cart.checkout');

// Reviews
Route::post('/product/{slug}/review', [ProductController::class, 'addReview'])->name('product.review');

// ===== Auth Routes =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Portal (separate login)
Route::get('/admin-login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin-login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// Staff Portal (separate login)
Route::get('/staff-login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
Route::post('/staff-login', [AuthController::class, 'staffLogin'])->name('staff.login.post');

// ===== User Dashboard (customer/client) =====
Route::middleware(['auth', 'role:customer,client'])->prefix('dashboard')->group(function () {
    Route::get('/', [HomeController::class, 'userDashboard'])->name('dashboard');
    Route::get('/orders', [OrderController::class, 'myOrders'])->name('dashboard.orders');
    Route::get('/orders/{id}', [OrderController::class, 'orderDetail'])->name('dashboard.order.detail');
    Route::get('/projects', [ProjectController::class, 'myProjects'])->name('dashboard.projects');
    Route::get('/project/{id}', [ProjectController::class, 'projectDetail'])->name('dashboard.project.detail');
    Route::get('/payments', [PaymentController::class, 'myPayments'])->name('dashboard.payments');
    Route::get('/profile', [AuthController::class, 'profile'])->name('dashboard.profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('dashboard.profile.update');
});

// ===== Admin Panel =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class)->except(['create', 'store']);
    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('quotes', QuoteController::class);
    Route::resource('site-visits', SiteVisitController::class);
    Route::resource('users', AuthController::class)->except(['create', 'store']);
    Route::post('users', [AuthController::class, 'adminCreateUser'])->name('users.store');
    Route::resource('payments', PaymentController::class)->except(['show']);
    Route::get('finance', [AdminController::class, 'finance'])->name('finance');
    Route::get('reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('roles', [AdminController::class, 'roles'])->name('roles');
    Route::post('roles/{id}/permissions', [AuthController::class, 'updatePermissions'])->name('roles.permissions');
    Route::get('dealers', [DealerController::class, 'index'])->name('dealers');
    Route::post('dealers/assign', [DealerController::class, 'assignProduct'])->name('dealers.assign');
    Route::get('uploads', [UploadController::class, 'index'])->name('uploads');
    Route::post('uploads', [UploadController::class, 'upload'])->name('uploads.store');
    Route::get('settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');

    // Backup system
    Route::get('backup', [BackupController::class, 'index'])->name('backup');
    Route::post('backup/create', [BackupController::class, 'create'])->name('backup.create');
    Route::get('backup/download/{filename}', [BackupController::class, 'download'])->name('backup.download');
    Route::post('backup/restore', [BackupController::class, 'restore'])->name('backup.restore');
    Route::delete('backup/{filename}', [BackupController::class, 'delete'])->name('backup.delete');
});

// ===== Staff Dashboard (engineer/dealer) =====
Route::middleware(['auth', 'role:engineer,dealer'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [HomeController::class, 'staffDashboard'])->name('dashboard');
    Route::get('/tasks', [ProjectController::class, 'myTasks'])->name('tasks');
    Route::post('/tasks/{stageId}/update', [ProjectController::class, 'updateStage'])->name('tasks.update');
    Route::get('/visits', [SiteVisitController::class, 'myVisits'])->name('visits');
    Route::post('/visits/{id}/complete', [SiteVisitController::class, 'complete'])->name('visits.complete');
    Route::get('/reports', [HomeController::class, 'staffReports'])->name('reports');
    Route::get('/uploads', [UploadController::class, 'index'])->name('uploads');
    Route::post('/uploads', [UploadController::class, 'upload'])->name('uploads.store');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Dealer sales
Route::middleware(['auth', 'role:dealer'])->prefix('dealer')->name('dealer.')->group(function () {
    Route::get('/', [DealerController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [DealerController::class, 'products'])->name('products');
    Route::get('/sales', [DealerController::class, 'sales'])->name('sales');
    Route::post('/sales', [DealerController::class, 'createSale'])->name('sales.store');
});

// File uploads (general)
Route::post('/upload', [UploadController::class, 'upload'])->name('upload');

// PDF reports
Route::get('/pdf/site-visit/{id}', [SiteVisitController::class, 'pdfReport'])->name('pdf.site-visit');
Route::get('/pdf/invoice/{id}', [OrderController::class, 'pdfInvoice'])->name('pdf.invoice');
Route::get('/pdf/estimate/{id}', [ProjectController::class, 'pdfEstimate'])->name('pdf.estimate');

// ===== Chat Routes =====
Route::middleware(['auth'])->prefix('project')->group(function () {
    Route::get('/{projectId}/chat', [ChatController::class, 'index'])->name('project.chat');
    Route::post('/{projectId}/chat/send', [ChatController::class, 'send'])->name('project.chat.send');
    Route::get('/{projectId}/chat/messages', [ChatController::class, 'getMessages'])->name('project.chat.messages');
    Route::post('/{projectId}/chat/assign-rep', [ChatController::class, 'assignCivilRep'])->name('project.chat.assign-rep');
});
/*
|--------------------------------------------------------------------------
| Storage fallback route
|--------------------------------------------------------------------------
| Serves uploaded files from storage/app/public even when the public/storage
| symlink is missing (common on Windows/Laragon where `php artisan
| storage:link` was skipped or the symlink was created as a real folder).
*/
Route::get('/storage/{path}', function ($path) {
    $absolute = storage_path('app/public/' . $path);
    if (!file_exists($absolute)) {
        abort(404);
    }
    return response()->file($absolute, [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('storage.fallback');
