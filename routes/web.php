<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [WebsiteController::class, 'home'])->name('home');
Route::get('/withdrawFunds', [PaymentController::class, 'withdrawFunds'])->name('withdrawFunds');
Route::get('/about-us', [WebsiteController::class, 'about'])->name('about');
Route::get('/on-going-games', [WebsiteController::class, 'on_going_games'])->name('on.going.games');
Route::get('/blog', [WebsiteController::class, 'blog'])->name('blog');
Route::get('/contact-us', [WebsiteController::class, 'contact'])->name('contact');
Route::get('/how-to-play', [WebsiteController::class, 'howToPlay'])->name('howTo.Play');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login-data', [AuthController::class, 'authentication'])->name('login.data');
Route::get('/signup', [AuthController::class, 'signup'])->name('signup');
Route::post('/signup-data', [AuthController::class, 'signup_authentication'])->name('signup.data');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/user-verified/{id?}', [AuthController::class, 'user_verified'])->name('user_verified');

Route::get('/forgot-password', [AuthController::class, 'forgotpass'])->name('forgotpass');
Route::post('/forgot-password/post', [AuthController::class, 'sendResetLink'])->name('sendResetLink');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');


// admin
Route::middleware(['admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin-dashboard',  'index')->name('admin');
        Route::get('/admin-profile',  'profile')->name('admin.profile');
        Route::post('/admin-profile/update',  'updateProfile')->name('admin.profile.update');
        Route::get('/admin-website-config',  'config')->name('admin.config');
        Route::get('/admin-match-room',  'matchroom')->name('admin.matchrooms');
        Route::post('/config-data',  'config_data')->name('config.data');

        // saad's work start
        // faq work start
        Route::get('/admin-faq-list',  'faqIndex')->name('admin.faq.list');
        Route::get('/admin-faq-create',  'faqCreate')->name('admin.faq.create');
        Route::post('/admin-faq-storeUpdate/{faqId?}',  'faqStoreUpdate')->name('admin.faq.storeUpdate');
        Route::get('/admin-faq-edit/{faqId}',  'faqEdit')->name('admin.faq.edit');
        Route::get('/admin-faq-delete/{faqId}',  'faqDelete')->name('admin.faq.delete');
        // faq work end

        // inquries work start
        Route::get('/admin-inquries-list',  'inquriesIndex')->name('admin.inquries.list');
        // inquries work end

        // users work start
        Route::get('/admin-users-list',  'usersIndex')->name('admin.users.list');
        // users work end

        // subscriptions work start
        Route::get('/admin-subscriptions-list',  'subscriptionsIndex')->name('admin.subscriptions.list');
        // subscriptions work end

        // matchRoomIndex work start
        Route::get('/admin-matchRoomIndex-list',  'matchRoomIndex')->name('admin.matchRoomIndex.list');
        // matchRoomIndex work end

        // saad's work end
        
        Route::get('/withdrawal-request', [AdminController::class, 'getWithdrawalRequests'])->name('admin.withdrawalRequests');
        Route::post('/withdrawal-request/update/{id}', [AdminController::class, 'getWithdrawalRequestUpdate'])->name('admin.withdrawalRequestUpdate');
        Route::post('/withdrawal-request/delete/{id}', [AdminController::class, 'getWithdrawalRequestDelete'])->name('admin.withdrawalRequestDelete');

    });
});

// Game routes
Route::middleware(['auth'])->group(function () {
    Route::get('/subscription', [SubscriptionController::class, 'view_subscription'])->name('view.subscription');
    Route::post('/buy-subscription', [SubscriptionController::class, 'buy_subscription'])->name('buy.subscription');
    // Add these routes to your `web.php`
// Route::get('/paypal/subscription/create', [SubscriptionController::class, 'buy_subscription'])->name('paypal.subscription.create');
Route::get('/subscription/success', [SubscriptionController::class, 'handlePayPalSubscriptionSuccess'])->name('paypal.subscription.success');
Route::get('/subscription/cancel', function () {
    return redirect()->route('home')->with('error', 'Subscription was cancelled.');
})->name('paypal.subscription.cancel');

Route::get('/paypal/subscription/create/{plan_id}', [SubscriptionController::class, 'createSubscription'])->name('paypal.subscription.create');


    Route::group(['middleware' => ['MembershipMiddleware']], function () {
        Route::get('/play-game', [WebsiteController::class, 'playGame'])->name('play.Game');
        Route::get('/game/{id?}', [GameController::class, 'gamePage'])->name('game.Page');
        Route::get('spectating/{id?}', [GameController::class, 'addSpectators'])->name('add.Spectators');
        Route::post('/new-game', [GameController::class, 'newGame'])->name('new.Game')->middleware('ingame');
        Route::post('/enter-game', [GameController::class, 'enterGame'])->name('enter.Game')->middleware('ingame');
        Route::get('/leave-game/{id?}', [GameController::class, 'leaveGame'])->name('leave.Game');
        Route::get('/payment-authorization', [PaymentController::class, 'payment_authorization'])->name('payment.authorization');
        Route::post('/payment-deposit', [PaymentController::class, 'payment_deposit'])->name('payment.deposit');
        
        Route::get('/paypal/deposit/success', [PaymentController::class, 'handlePayPalDepositSuccess'])->name('paypal.deposit.success');
Route::get('/paypal/deposit/cancel', function() {
    return redirect()->route('home')->with('error', 'Payment was cancelled.');
})->name('paypal.deposit.cancel');

        Route::get('/withdrawal-request-page', [PaymentController::class, 'withdrawalRequest'])->name('user.withdrawalRequest');
        Route::post('/withdrawal-request', [PaymentController::class, 'withdrawalRequestPost'])->name('user.withdrawalRequestPost');
    });

    Route::get('/user-dashbaord', [UserController::class, 'userDashboard'])->name('user.dashbaord');
    Route::get('/user-active-games', [UserController::class, 'user_active_games'])->name('user.active.games');
    Route::get('/user-account-balance', [UserController::class, 'user_account_balance'])->name('user.account.balance');
    Route::get('/user-personal-winning', [UserController::class, 'user_personal_winning'])->name('user.personal.winning');
    Route::get('/user-details-edit', [UserController::class, 'user_details_edit'])->name('user.details.edit');
    Route::post('/user-details-update', [UserController::class, 'user_details_update'])->name('user.details.update');
    Route::get('/user-cancleSubscribtion-list', [UserController::class, 'cancleSubscribtionList'])->name('user.cancleSubscribtion.list');
    Route::get('/user-cancleSubscribtion', [UserController::class, 'cancleSubscribtion'])->name('user.cancleSubscribtion');
});
