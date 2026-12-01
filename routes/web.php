<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', function () {
    return view('coming-soon');
})->name('home');

Route::view('/platform', 'denlie')->name('denlie.platform');
Route::redirect('/preview/denlie-7f3b9c', '/platform', 301)->name('denlie.preview');

Route::view('/testimonials', 'testimonials')->name('testimonials');
Route::redirect('/custom-websites', '/testimonials', 301)->name('custom-websites');
Route::view('/portfolio/denlie', 'class-match-journey')->name('portfolio.denlie');
Route::redirect('/portfolio/class-match', '/portfolio/denlie', 301)->name('portfolio.class-match');

Route::redirect('/mt', '/platform', 301);

if (app()->environment(['local', 'testing'])) {
    Route::view('/style-guide', 'style-guide')->name('style-guide');
}

Route::post('mt/interest', function () {
    $data = request()->validate([
        'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n\x00]/'],
        'email' => ['required', 'string', 'email:rfc', 'max:160', 'not_regex:/[\r\n\x00]/'],
        'phone' => ['nullable', 'string', 'max:40'],
        'studio' => ['nullable', 'string', 'max:160'],
        'location' => ['nullable', 'string', 'max:160'],
        'timeline' => ['nullable', 'string', 'in:As soon as possible,1-3 months,3-6 months,Just exploring'],
        'message' => ['nullable', 'string', 'max:2000'],
    ]);

    $body = collect([
        'Name' => $data['name'],
        'Email' => $data['email'],
        'Phone' => $data['phone'] ?? 'Not provided',
        'Studio' => $data['studio'] ?? 'Not provided',
        'Location' => $data['location'] ?? 'Not provided',
        'Timeline' => $data['timeline'] ?? 'Not provided',
        'Message' => $data['message'] ?? 'Not provided',
    ])->map(fn ($value, $label) => "{$label}: {$value}")->implode("\n\n");

    Mail::raw($body, function ($message) use ($data) {
        $message->to('customdenlie@gmail.com')
            ->replyTo($data['email'], $data['name'])
            ->subject('New Denlie studio website interest form');
    });

    if (request()->expectsJson()) {
        return response()->json([
            'message' => 'Thanks! Your message was sent. I will be in touch soon.',
            'guard' => \App\Support\FormSecurity::issue(),
        ]);
    }

    return back()->with('studio_interest_success', 'Thanks! Your message was sent. I will be in touch soon.');
})->middleware(['throttle:studio-interest', \App\Http\Middleware\ProtectStudioInterest::class])->name('mt.interest');

Route::get('academy', function () {
    return view('academy');
});

// Keep former public service URLs useful for visitors with older links.
foreach ([
    'denlie-bundle', 'custom-denlie', 'dance-studio-software',
    'dance-web-design', 'dance-studio-website-design', 'licensed-design', 'custom-design',
    'licensed-refresh', 'custom-refresh', 'online-sales', 'custom-solutions',
    'sitemaster-cms', 'animation', 'password-page', 'additional-page',
    'additional-form', 'additional-hour', 'promo-feed', 'blog',
    'newsletter', 'recital-hub', 'engageplus', 'family-flex-scheduler',
    'ascension-level-placement', 'hosting-and-maintenance', 'seo', 'blog-writing',
    'email-marketing-suite', 'email-marketing-optimization', 'chat', 'additional-professional-email',
    'ppc', 'social-media', 'start-your-journey', 'subscriptions',
] as $formerPage) {
    Route::redirect('/' . $formerPage, '/platform', 301);
}

//Route::get('/success', [PurchaseController::class, 'index'])->middleware('auth');
Route::get('/dashboard', [PurchaseController::class, 'index'])->middleware('auth');

//Route::get('start-your-journey', function () {
//    $user = Auth::user(); // Retrieve the authenticated user
//    return view('start-your-journey', ['user' => $user]);
//})->middleware(['auth', 'verified'])->name('start-your-journey');
//
//Route::get('subscriptions', function () {
//    $user = Auth::user(); // Retrieve the authenticated user
//    return view('subscriptions', ['user' => $user]);
//})->middleware(['auth', 'verified'])->name('subscriptions');

//Route::get('/dashboard', function () {
//    $user = Auth::user(); // Retrieve the authenticated user
//    return view('/dashboard', ['user' => $user]);
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/create-checkout-session', 'App\Http\Controllers\PurchaseController@createCheckoutSession');
Route::post('/create-plan-session', 'App\Http\Controllers\PlanController@createPlanSession');

Route::get('/cart', 'App\Http\Controllers\CartController@showCart')->name('cart.show');
Route::post('/cart/add', [CartController::class, 'addItem'])->name('cart.add');



require __DIR__.'/auth.php';
