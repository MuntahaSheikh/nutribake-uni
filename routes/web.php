<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\SensoryTrialController;
use App\Http\Controllers\Admin\FormulationMonographController;
use App\Http\Controllers\Admin\ProductionBatchController;
use App\Http\Controllers\Admin\WebsiteContentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\Product;
use App\Models\WebsiteContent;

// ================= PUBLIC WEBSITE ROUTES =================
Route::get('/', function () {
    $cms = WebsiteContent::getMasterSettings();
    $products = Product::latest()->take(3)->get();
    return view('welcome', compact('cms', 'products'));
});

Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/nutrition', [ProductController::class, 'nutrition'])->name('nutrition');
// Recommendations Route (Fetches Products from Database)
Route::get('/recommendations', function () {
    $products = \App\Models\Product::where('status', 'Approved')
        ->orWhereNull('status')
        ->get();

    // Fallback if none approved yet
    if ($products->isEmpty()) {
        $products = \App\Models\Product::all();
    }

    return view('pages.recommendations', compact('products'));
})->name('recommendations');
// Public Recommendation Submission API Route
Route::post('/api/recommendations/save', [OrderController::class, 'store'])->name('recommendations.save');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');



// ✅ Fallback for Laravel's default auth redirection (Opens Auth Modal on Home)
Route::get('/login', function () {
    $intended = session()->pull('url.intended');
    if ($intended && str_contains($intended, '/checkout')) {
        return redirect('/?auth=signin&redirect=checkout');
    }

    return redirect('/?auth=signin');
})->name('login');


// ================= 1. USER PORTAL (PROTECTED: ONLY LOGGED IN USERS) =================
Route::middleware(['auth'])->group(function () {
    Route::get('/userportal', function () {
        return view('pages.userportal');
    })->name('userportal');

    Route::post('/api/user/target', [AuthController::class, 'updateTarget'])->name('user.target');

    // Saved Treats API
    Route::get('/api/saved-treats', [ProductController::class, 'savedTreats'])->name('saved-treats.index');
    Route::post('/api/saved-treats/toggle/{id}', [ProductController::class, 'toggleSave'])->name('saved-treats.toggle');

    // Checkout Routes
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [OrderController::class, 'processCheckout'])->name('checkout.process');
});


// ================= 2. ADMIN PORTAL (PROTECTED: STRICTLY ADMIN ROLE ONLY) =================
Route::prefix('admin')->middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');

    // Products Management
    Route::resource('products', ProductController::class)->names('admin.products');

    // Users Management
    Route::post('/users/{id}/toggle-role', [AdminController::class, 'toggleUserRole'])->name('admin.users.toggleRole');

    // Orders Management
    Route::match(['post', 'patch'], '/orders/{id}/status', [OrderController::class, 'adminUpdateStatus'])->name('admin.orders.status');
    Route::match(['post', 'patch'], '/orders/{id}/notes', [OrderController::class, 'adminUpdateNotes'])->name('admin.orders.notes');

    // Team Management
    Route::post('/team/reorder', [TeamMemberController::class, 'reorder'])->name('admin.team.reorder');
    Route::resource('team', TeamMemberController::class)->names('admin.team');

    // Sensory Lab
    Route::resource('sensory', SensoryTrialController::class)->names('admin.sensory');

    // Monographs Engine
    Route::resource('monographs', FormulationMonographController::class)->names('admin.monographs');

    // Website CMS
    Route::post('/website-content/restore', [WebsiteContentController::class, 'restoreDefaults'])->name('admin.website-content.restore');
    Route::resource('website-content', WebsiteContentController::class)->names('admin.website-content');

    // Contact Inquiries Management
    Route::get('/inquiries', [ContactController::class, 'adminIndex'])->name('admin.inquiries.index');
    Route::patch('/inquiries/{id}/status', [ContactController::class, 'updateStatus'])->name('admin.inquiries.status');
    Route::delete('/inquiries/{id}', [ContactController::class, 'destroy'])->name('admin.inquiries.destroy');

    // Production, Costing & Wastage Lab
    Route::post('/production-batches', [ProductionBatchController::class, 'store'])->name('admin.production.store');
    Route::delete('/production-batches/{id}', [ProductionBatchController::class, 'destroy'])->name('admin.production.destroy');
});


// ================= AUTHENTICATION API ROUTES =================
Route::post('/api/auth/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/api/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
