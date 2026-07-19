<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\AdminUsersController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\UserDashboardController;

use App\Http\Controllers\Admin\FinancialController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now reate something great!
|
*/

 
Route::get('/', [AuthenticationController::class, 'showLoginForm'])->name('show.login-form');
Route::get('/login', [AuthenticationController::class, 'showLoginForm'])->name('login');
Route::get('/register', [AuthenticationController::class, 'showRegisterForm'])->name('show.register-form');
Route::post('/register/member', [AuthenticationController::class, 'registerMember'])->name('register-member');
Route::post('/register/login', [AuthenticationController::class, 'loginMember'])->name('login-member');
Route::get('/panel', [AuthenticationController::class, 'showAdminSigninForm'])->name('index');
Route::post('/admin/signin', [AuthenticationController::class, 'adminSignin'])->name('admin.signin');
Route::get('/refresh_captcha', [AuthenticationController::class, 'refreshCaptcha'])->name('refresh.captcha');

Route::get('/forget/password', [AuthenticationController::class, 'showForgetPassword'])->name('forget-password');
Route::post('/reset/forget-password', [AuthenticationController::class, 'resetForgetPassword'])->name('reset.forget-password');


// Route::get('/', [HomeController::class, 'showHomePage'])->name('frontend.home');



Route::middleware(['user'])->group(function () {

    Route::get('/index', [UserDashboardController::class, 'index'])->name('user.index');
    Route::get('/topup', [UserDashboardController::class, 'showTopup'])->name('user.topup');
    
    Route::get('/credit/score', [UserDashboardController::class, 'showCreditScore'])->name('user.credit-score');
    
    Route::get('/task', [UserDashboardController::class, 'showTask'])->name('user.task');
    Route::post('/order/add', [UserDashboardController::class, 'orderAdd'])->name('user.order-add');
    Route::get('/product-detail', [UserDashboardController::class, 'showProductDetails'])->name('user.product-detail');
    Route::get('/records', [UserDashboardController::class, 'showRecords'])->name('user.records');
    Route::post('/order/submit', [UserDashboardController::class, 'orderSubmit'])->name('user.order-submit');


    Route::get('/event', [UserDashboardController::class, 'showEvent'])->name('user.event');
    Route::get('/stats', [UserDashboardController::class, 'stats'])->name('user.stats');
    Route::get('/profile', [UserDashboardController::class, 'showProfile'])->name('user.profile');
    
    Route::get('/recharge', [UserDashboardController::class, 'showRecharge'])->name('user.recharge');
    Route::post('/recharge/add', [UserDashboardController::class, 'rechargeAdd'])->name('user.recharge-add');

    Route::get('/recharge-rewards', [UserDashboardController::class, 'showRechargeRewards'])->name('user.recharge-rewards');


    Route::get('/withdraw', [UserDashboardController::class, 'showWithdraw'])->name('user.withdraw');
    Route::post('/withdraw/add', [UserDashboardController::class, 'withdrawAdd'])->name('user.withdraw-add');
    Route::get('/account', [UserDashboardController::class, 'showAccount'])->name('user.account');
    
    Route::get('/select-usdt', [UserDashboardController::class, 'showSelectUsdt'])->name('user.select-usdt');
    Route::get('/bind/acc', [UserDashboardController::class, 'showBindAcc'])->name('user.show.bind-acc');
    Route::post('/bind-acc', [UserDashboardController::class, 'bindAccount'])->name('user.bind-acc');

    Route::get('/bank-acc/{detail}', [UserDashboardController::class, 'showBankAcc'])->name('user.show.bank-acc');


    Route::get('/customer-service', [UserDashboardController::class, 'showCustomerService'])->name('user.customer-service');
    Route::get('/help-manual', [UserDashboardController::class, 'showHelpManual'])->name('user.help-manual');
    Route::get('/help-detail/{detail}', [UserDashboardController::class, 'showHelpDetail'])->name('user.help-detail');

    Route::get('/membership-list', [UserDashboardController::class, 'showMemebershipList'])->name('user.membership-list');
    Route::get('/about-us', [UserDashboardController::class, 'showAboutus'])->name('user.about-us');
    Route::get('/invitation-code', [UserDashboardController::class, 'invitationCode'])->name('user.invitation-code');
    Route::get('/signin', [UserDashboardController::class, 'showSignin'])->name('user.signin');
    Route::post('/signin/bonus', [UserDashboardController::class, 'signinBonus'])->name('user.signin-bonus');
    Route::get('/about-us/{detail}', [UserDashboardController::class, 'showAboutusDetail'])->name('user.aboutus-detail');
    Route::get('/change-password', [UserDashboardController::class, 'changePassword'])->name('user.change-password');
    Route::post('/change-password/update', [UserDashboardController::class, 'changePasswordUpdate'])->name('user.changepassword-update');
    
    Route::get('/withdraw/password', [UserDashboardController::class, 'withdrawalPassword'])->name('user.withdrawal-password');
    Route::post('/withdraw/password/add', [UserDashboardController::class, 'addWithdrawPassword'])->name('user.withdraw.password-add');
    Route::post('/member-logout', [AuthenticationController::class, 'memberLogout'])->name('user.member-logout');
    
});


Route::get('/2fa/verify', [AuthenticationController::class, 'showVerifyForm'])->name('2fa.verify.show');
Route::post('/store/verify', [AuthenticationController::class, 'storeVerify'])->name('2fa.verify.store');
    
Route::group(['middleware' => ['auth','admin']], function() {
    Route::get('/gcode', [AuthenticationController::class, 'getgCode'])->name('show-gcode');
});

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    //products
    Route::get('/products', [ProductsController::class, 'index'])->name('admin.product-show');
    Route::get('/product/create', [ProductsController::class, 'create'])->name('admin.product-create');
    Route::post('/product/add', [ProductsController::class, 'addProduct'])->name('admin.product-add');
    Route::get('/product/delete/{id}', [ProductsController::class, 'deleteProduct'])->name('admin.product-delete');


    Route::get('/product/edit/{id}', [ProductsController::class, 'edit'])->name('admin.product-edit');
    Route::post('/product/update/{id}', [ProductsController::class, 'updateProduct'])->name('admin.product-update');
    Route::post('/product/comisson-add', [ProductsController::class, 'comissionAdd'])->name('admin.product.comission-add');
    Route::post('/product/search', [ProductsController::class, 'searchProduct'])->name('admin.product.search');
     
     
    Route::post('/product/price-add', [ProductsController::class, 'productPriceAdd'])->name('admin.productPrice-add');
    Route::post('/product/price-searech', [ProductsController::class, 'productPriceSearch'])->name('admin.product.price-search');
     
    //bank card
    
    Route::get('/bankcard/show', [UsersController::class, 'bankcardShow'])->name('admin.bankcard-show');
    Route::post('/bankcard/update', [UsersController::class, 'bankcardUpdate'])->name('admin.bankcard-update');
    Route::post('/bankcard/search', [UsersController::class, 'bankcardSearch'])->name('admin.bankcard-search');
    
    //users
    Route::get('/users', [UsersController::class, 'index'])->name('admin.user-show');
    Route::get('/users/create', [UsersController::class, 'create'])->name('admin.user-create');
    Route::get('/user/delete/{id}', [UsersController::class, 'deleteUser'])->name('admin.user-delete');
    Route::post('/users/add', [UsersController::class, 'store'])->name('admin.user-store');
    Route::post('/take/order', [UsersController::class, 'allowTakeOrder'])->name('admin.take-order');
    Route::post('/memberlevel/add', [UsersController::class, 'memberLevelAdd'])->name('admin.memberlevel-add');
    Route::post('/modify-singular/add', [UsersController::class, 'modifySingularAdd'])->name('admin.modifysingular-add');
    // change pass
    Route::post('/user/passchange', [UsersController::class, 'userPasschange'])->name('admin.user-passchange');
    
    Route::post('/reset/order', [UsersController::class, 'orderReset'])->name('admin.order-reset');
    Route::post('/credit/score', [UsersController::class, 'creditScore'])->name('admin.credit-score');
    Route::post('/bonus/add', [UsersController::class, 'bonusAdd'])->name('admin.bonus-add');
    Route::post('/member-search', [UsersController::class, 'memberSearch'])->name('admin.member-search');
    Route::post('/amount/add', [UsersController::class, 'amountAdd'])->name('admin.amount-add');
    Route::post('/recharge/amount/show', [UsersController::class, 'showRechargeAmount'])->name('admin.show-rechargeAmount');
    Route::post('/froze/unfrozen', [UsersController::class, 'changeFrozeUnfrozen'])->name('admin.froze-unfrozen');
    Route::get('/uninon/setting/{id}', [UsersController::class, 'showUninonSettig'])->name('admin.uninon-setting');
    
    Route::get('/uninon/delete/{id}', [UsersController::class, 'deleteUninon'])->name('admin.uninon-delete');
     
    Route::post('/add/order-comission', [UsersController::class, 'addOrderComission'])->name('admin.add.order-comission');
    Route::post('/short/negative', [UsersController::class, 'shortNegative'])->name('admin.short-negative');
    Route::post('/withdraw/cancel', [FinancialController::class, 'withdrawCancel'])->name('admin.withdraw-cancel');
    
    
    Route::prefix('admin-users')->group(function () {
        Route::get('/', [AdminUsersController::class, 'index'])->name('admin.users-show');
        Route::get('/create', [AdminUsersController::class, 'create'])->name('admin.usercreate');
        Route::post('/store', [AdminUsersController::class, 'store'])->name('admin.userstore');
        Route::post('/search', [AdminUsersController::class, 'searchUser'])->name('admin.user-search');
        Route::post('/update', [AdminUsersController::class, 'userUpdate'])->name('admin.user-update');
        Route::post('/reset', [AdminUsersController::class, 'resetAll'])->name('admin.user-reset');
        
    });
    
    //withdraws
    Route::get('/withdraws', [FinancialController::class, 'index'])->name('admin.withdraw-show');
    Route::post('/remark/review', [FinancialController::class, 'remarkReview'])->name('admin.remark-review');
    Route::post('/withdraw/search', [FinancialController::class, 'withdrawSearch'])->name('admin.withdraw-search');
     
    Route::post('/remark/review-rechargereview', [FinancialController::class, 'rechargeRemarkReview'])->name('admin.remark-rechargereview');
    Route::post('/recharge/search', [FinancialController::class, 'rechargeSearch'])->name('admin.recharge-search');
    
    
    Route::post('/withdraw/update', [FinancialController::class, 'withdrawUpdate'])->name('admin.withdraw-update');
    
    
    Route::get('/reharges', [FinancialController::class, 'showRecharge'])->name('admin.recharge-show');
    Route::get('/customer/order', [FinancialController::class, 'showCustomerOrder'])->name('admin.customerorder-show');
    Route::get('/setting', [AdminDashboardController::class, 'showSetting'])->name('admin.setting');
    Route::post('/setting/store', [AdminDashboardController::class, 'settingStore'])->name('admin.setting.store');
    Route::post('/admin-logout', [AuthenticationController::class, 'adminLogout'])->name('admin.logout');
});