<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProvidersController;
use App\Http\Controllers\Admin\ProviderController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingsController;
use App\Http\Controllers\Provider\ProviderGalleryController;
use App\Http\Controllers\Provider\ProviderProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ProviderRegisterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CustomerController;
use App\Models\Page;
// Customer (default)
Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/search/suggestions', [ServiceController::class, 'suggestions']);
Route::get('/payment/{user}', [PaymentController::class, 'index'])->name('payment.page');

Route::post('/create-checkout-session', [PaymentController::class, 'createSession'])->name('stripe.session');

Route::post('/stripe/webhook', [PaymentController::class, 'webhook'])->name('stripe.webhook');
Route::get('/success', function () {
    return view('payment.success');
});

Route::get('/cancel', function () {
    return view('payment.cancel');
});



Route::get('/provider/register', [ProviderRegisterController::class, 'showStep1'])->name('provider.register');
Route::post('/provider/register', [ProviderRegisterController::class, 'registerStep1'])->name('provider.register.step1');



Route::post('/provider/setup', [ProviderRegisterController::class, 'saveStep2'])->middleware('auth')->name('provider.step2.save');



Route::get('/page/{slug}', [HomeController::class, 'page'])->name('page.show');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// USER ROUTES
Route::get('/services/search', [ServiceController::class, 'search'])->name('services.search');
Route::get('/services/{slug}', [ServiceController::class,'category'])
    ->name('services.category');
Route::post('/enquiry/{provider}', [ServiceController::class, 'send'])->name('enquiry.send');


Route::get('/providers/{id}', [ProvidersController::class,'show'])
    ->name('providers.show');   

// Route::get('/booking/{id}', [BookingController::class, 'create'])->name('booking.create');

Route::middleware(['auth'])->group(function () {

    Route::post('/book/{provider}', [BookingsController::class, 'store'])->name('bookings.store');

    Route::get('/my-bookings', [BookingsController::class, 'index'])->name('bookings.index');
});
Route::post('/contact-send', [HomeController::class, 'contactSend'])->name('contact.send');
// Route::get('/providers', [ProviderController::class, 'index'])->name('providers.all');
// Route::get('/provider/{id}', [ProvidersController::class, 'show'])->name('provider.profile');


Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
Route::post('/job/{id}/complete', [CustomerController::class, 'markComplete'])->name('job.complete');

Route::get('/verify-otp', [ProvidersController::class, 'showOtpForm'])->name('provider.verify.otp');
Route::post('/verify-otp', [ProvidersController::class, 'verifyOtp'])->name('provider.verify.otp.post');

/*
| Authenticated & Verified Users
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs/store', [JobController::class, 'store'])->name('jobs.store');

});


/*
| Authenticated & Verified Users
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin:provider'])->group(function () {

Route::get('/provider/setup', [ProviderRegisterController::class, 'showStep2'])->name('provider.register.step2');


    // Provider Dashboard
    Route::get('/provider/dashboard', function () {
        return view('provider.dashboard');
    })->name('provider.dashboard');

    Route::get('/provider/profile', [ProviderProfileController::class, 'edit'])
    ->name('provider.profile.edit');

    Route::patch('/provider/profile', [ProviderProfileController::class, 'update'])
            ->name('provider.profile.update');

            Route::get('/provider/jobs', [ProviderProfileController::class, 'joblist'])
            ->name('provider.jobs');

        Route::get('/provider/gallery', [ProviderGalleryController::class, 'index'])
            ->name('provider.gallery.index');

        Route::post('/provider/gallery', [ProviderGalleryController::class, 'store'])
            ->name('provider.gallery.store');

        Route::delete('/provider/gallery/{id}', [ProviderGalleryController::class, 'destroy'])
            ->name('provider.gallery.destroy');
          
        Route::get('/provider/documents', [ProviderGalleryController::class, 'documents'])
            ->name('provider.documents');   

        Route::post('/provider/documents', [ProviderGalleryController::class, 'documentsstore'])
         ->name('provider.documentsstore');    

          Route::get('/provider/bookings', [BookingsController::class, 'providerBookings'])->name('provider.bookings');
          Route::post('/booking/{id}/accept', [BookingsController::class, 'accept'])->name('booking.accept');
Route::post('/booking/{id}/reject', [BookingsController::class, 'reject'])->name('booking.reject');
Route::post('/booking/{id}/complete', [BookingsController::class, 'complete'])->name('booking.complete');

    // Profile (default Breeze profile edit)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Route::get('/dashboard', function () {
        //     return view('admin.dashboard');
        // })->name('dashboard');

Route::get('/dashboard', [SettingController::class, 'dashboard'])->name('dashboard');


       Route::resource('providers', ProviderController::class)
    ->only(['index', 'show', 'edit', 'update','destroy']);

Route::resource('services', ServicesController::class);

Route::resource('categories', CategoryController::class);


Route::get('category-pricing', [CategoryController::class, 'pricing'])->name('category.pricing');

Route::post('category-pricing', [CategoryController::class, 'updatePricing'])->name('category.pricing.update');


Route::resource('bookings', BookingController::class)
    ->only(['index', 'show', 'destroy']);

    Route::get('/documents', [DocumentController::class,'index'])
            ->name('documents.index');
   
 Route::get('providers/{id}/approve',[ProviderController::class,'approve'])
->name('providers.approve');

Route::get('providers/{id}/reject',[ProviderController::class,'reject'])
->name('providers.reject');

Route::get('providers/{id}/suspend',[ProviderController::class,'suspend'])
->name('providers.suspend');           

Route::get('/settings', [SettingController::class, 'index'])->name('settings');
Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
   Route::resource('pages', PageController::class);
// Admin
Route::get('/blogs', [BlogController::class, 'adminIndex'])->name('blogs');
Route::get('/blog/create', [BlogController::class, 'create'])->name('blog.create');
Route::post('/blog/store', [BlogController::class, 'store'])->name('blog.store');

Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
Route::post('/blog/update/{id}', [BlogController::class, 'update'])->name('blog.update');
Route::delete('/blog/delete/{id}', [BlogController::class, 'destroy'])->name('blog.delete');
});

require __DIR__.'/auth.php';
