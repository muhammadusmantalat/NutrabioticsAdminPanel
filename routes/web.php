<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\PolicyController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\AboutusController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PharmacyController;
use App\Http\Controllers\Admin\SubAdminController;
use App\Http\Controllers\Admin\CommissionController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ProductPhotoController;
use App\Http\Controllers\Admin\TermConditionController;
use App\Http\Controllers\Admin\PharmacyProductController;
use App\Http\Controllers\Admin\WithdrawalRequestController;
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

Route::get('/cache_clear', function () {
    Artisan::call('config:cache');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('optimize:clear');
    return 'Application cache cleared!';
});
Route::get('/schedule', function () {
    $exitCode = Artisan::call('schedule:work');
    $output = Artisan::output();
    return "<pre>$output</pre>";
});

Route::get('howorder-show', [OrderController::class, 'OrderPageShow'])->name('howOrder.show');
Route::get('get-privacy-policy', [PolicyController::class, 'getPrivacyPolicy'])->name('get-privacy-policy');
Route::get('get-term-conditions', [TermConditionController::class, 'getTermCondition'])->name('get-term-conditions');
Route::get('get-about-us', [AboutusController::class, 'getAboutus'])->name('get-about-us');

/*
Admin routes
 * */
Route::get('/admin-login', [AuthController::class, 'getLoginPage']);
Route::post('admin/login', [AuthController::class, 'Login']);
Route::get('/admin-forgot-password', [AdminController::class, 'forgetPassword']);
Route::post('/admin-reset-password-link', [AdminController::class, 'adminResetPasswordLink']);
Route::get('/change_password/{id}', [AdminController::class, 'change_password']);
Route::post('/admin-reset-password', [AdminController::class, 'ResetPassword']);

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('dashboard', [AdminController::class, 'getdashboard']);
    Route::get('profile', [AdminController::class, 'getProfile']);
    Route::post('update-profile', [AdminController::class, 'update_profile']);
    Route::post('update-password', [AdminController::class, 'profile_change_password'])->name('profile.change-password');
    Route::get('logout', [AdminController::class, 'logout']);
    /**officer */
    Route::get('user/status/{id}', [UserController::class, 'status'])->name('officer.status');
    /**company */
    Route::get('pharmacy/status/{id}', [PharmacyController::class, 'status'])->name('pharmacy.status');
    // ############## SubAdmin ############
    Route::get('/subadmin', [SubAdminController::class, 'subadminIndex'])->name('subadmin.index')->middleware('permission:Subadmin');
    Route::post('/subadmin-create', [SubAdminController::class, 'subadminCreate'])->name('subadmin.create')->middleware('permission:Subadmin');
    Route::get('/subadminData', [SubAdminController::class, 'subadminData'])->name('subadmin.get')->middleware('permission:Subadmin');
    Route::get('/subadmin/{id}', [SubadminController::class, 'showSubAdmin'])->name('subadmin.show')->middleware('permission:Subadmin');
    Route::post('/subadminUpdate/{id}', [SubadminController::class, 'updateAdmin'])->name('subadmin.update')->middleware('permission:Subadmin');
    Route::get('/subadmin/delete/{id}', [SubadminController::class, 'deleteSubadmin'])->name('subadmin.delete')->middleware('permission:Subadmin');
    Route::get('/get-permissions/{user}', [SubadminController::class, 'fetchUserPermissions'])->name('get.permissions')->middleware('permission:Subadmin');
    Route::post('/update-permissions/{user}', [SubadminController::class, 'updatePermissions'])->name('update.user.permissions')->middleware('permission:Subadmin');
    /** resource controller */

    Route::resource('user', UserController::class)->middleware('permission:Users');
    Route::resource('pharmacy', PharmacyController::class)->middleware('permission:Pharmacies');
    Route::resource('country', CountryController::class)->middleware('permission:Country');

    // Route::post('get-states-by-country', [PharmacyController::class, 'getState']);
    // Route::post('get-cities-by-state', [PharmacyController::class, 'getCity']);
    Route::get('view-account-detail', [PharmacyController::class, 'accountDetail'])->name('accountDetail.index');
    // Pharmacy Product
    Route::get('pharmacyProduct/{id}', [PharmacyProductController::class, 'index'])->name('pharmacyProduct.index')->middleware('permission:PharmacyProduct');
    Route::get('pharmacyProduct-create/{id}', [PharmacyProductController::class, 'create'])->name('pharmacyProduct.create')->middleware('permission:PharmacyProduct');
    Route::post('pharmacyProduct-store/{id}', [PharmacyProductController::class, 'store'])->name('pharmacyProduct.store')->middleware('permission:PharmacyProduct');
    Route::post('get-subcategory-by-categories', [PharmacyProductController::class, 'getSubCategory'])->middleware('permission:PharmacyProduct');
    Route::post('get-product-by-subcategory', [PharmacyProductController::class, 'getProduct'])->middleware('permission:PharmacyProduct');
    Route::get('pharmacyProduct-delete/{id}', [PharmacyProductController::class, 'destroy'])->name('pharmacyProduct.destroy')->middleware('permission:PharmacyProduct');
    Route::get('pharmacyProduct-edit/{id}', [PharmacyProductController::class, 'edit'])->name('pharmacyProduct.edit')->middleware('permission:PharmacyProduct');
    Route::post('pharmacyProduct-update/{id}', [PharmacyProductController::class, 'update'])->name('pharmacyProduct.update')->middleware('permission:PharmacyProduct');

    Route::get('pharmacy_productPhoto/{id}/{product_id}', [PharmacyProductController::class, 'productPhoto_index'])->name('pharmacy_productPhoto.index');

    // withdrawal Request
    Route::get('withDrawalRequest-index', [WithdrawalRequestController::class, 'index'])->name('withDrawalRequest.index')->middleware('permission:WithdrawalRequests');
    Route::post('withDrawalRequest/status/{id}', [WithdrawalRequestController::class, 'status'])->name('withDrawalRequest.status');
    Route::get('withdrawal-account-detail', [WithdrawalRequestController::class, 'accountDetail'])->name('withdrawalAccountDetail.index');
    // Route::get('notification', [WithdrawalRequestController::class, 'notification'])->name('notification');
    Route::get('notification-create', [NotificationController::class, 'create'])->name('notification.create')->middleware('permission:Notification');
    Route::post('notification-store', [NotificationController::class, 'store'])->name('notification.store')->middleware('permission:Notification');
    Route::get('notification', [NotificationController::class, 'getnotification'])->name('getnotification')->middleware('permission:Notification');
    Route::get('url-notification', [NotificationController::class, 'urlNotification'])->name('urlNotification')->middleware('permission:Notification');
    Route::post('markAllRead', [NotificationController::class, 'markAllRead'])->name('markAllRead')->middleware('permission:Notification');


    Route::resource('category', CategoryController::class)->middleware('permission:Categories');
    Route::resource('subcategory', SubCategoryController::class)->middleware('permission:SubCategorie');

    Route::get('order', [OrderController::class, 'index'])->name('order.index')->middleware('permission:Orders');
    Route::get('view-order-detail', [OrderController::class, 'orderDetail'])->middleware('permission:Orders');
    Route::post('order-status/{id}', [OrderController::class, 'status'])->name('order.status')->middleware('permission:Orders');
    Route::get('howOrder-page', [OrderController::class, 'OrderPageIndex'])->name('orderPage.index')->middleware('permission:Orders');
    Route::get('howOrder-page-edit/{id}', [OrderController::class, 'OrderPageEdit'])->name('orderPage.edit')->middleware('permission:Orders');
    Route::post('howOorder-page-update/{id}', [OrderController::class, 'OrderPageUpdate'])->name('orderPage.update')->middleware('permission:Orders');




    //report
    Route::get('report/index', [ReportController::class, 'index'])->name('report.index')->middleware('permission:Report');
    Route::post('checkReport', [ReportController::class, 'checkReport'])->name('report.check')->middleware('permission:Report');

    Route::resource('product', ProductController::class)->middleware('permission:Product');
    Route::get('product/status/{id}', [ProductController::class, 'status'])->name('product.status')->middleware('permission:Product');
    Route::get('view-discount/{id}', [ProductController::class, 'discount'])->middleware('permission:Product');
    Route::post('update-discount/{id}', [ProductController::class, 'updateDiscount'])->name('update-discount')->middleware('permission:Product');
    Route::get('add/stock/{id}', [ProductController::class, 'getStock'])->name('stock.add');
    Route::post('update/stock/{id}', [ProductController::class, 'updateStock'])->name('stock.update');

    Route::post('get-subcategory-by-category', [ProductController::class, 'getSubCategory']);
    Route::get('product-photo/{id}', [ProductPhotoController::class, 'index'])->name('product-photo.index')->middleware('permission:Product');
    Route::get('product-photo-create/{id}', [ProductPhotoController::class, 'create'])->name('product-photo.create')->middleware('permission:Product');
    Route::post('product-photo-store/{id}', [ProductPhotoController::class, 'store'])->name('product-photo.store')->middleware('permission:Product');
    Route::get('product-photo-edit/{id}', [ProductPhotoController::class, 'edit'])->name('product-photo.edit')->middleware('permission:Product');
    Route::post('product-photo-update/{id}', [ProductPhotoController::class, 'update'])->name('product-photo.update')->middleware('permission:Product');
    Route::delete('product-photo-destroy/{id}', [ProductPhotoController::class, 'destroy'])->name('product-photo.destroy')->middleware('permission:Product');
    Route::post('/order/{product}', [ProductController::class, 'orderStock'])->name('order.stock')->middleware('permission:Product');

    //Commission
    Route::get('commission', [CommissionController::class, 'index'])->name('commission.index')->middleware('permission:Commission');
    Route::get('commission-edit/{id}', [CommissionController::class, 'edit'])->name('commission.edit')->middleware('permission:Commission');
    Route::post('commission-update/{id}', [CommissionController::class, 'update'])->name('commission.update')->middleware('permission:Commission');

    Route::resource('banner', BannerController::class)->middleware('permission:Banners');
    Route::resource('about', AboutusController::class)->middleware('permission:AboutUs');
    Route::resource('policy', PolicyController::class)->middleware('permission:PrivacyPolicy');
    Route::resource('terms', TermConditionController::class)->middleware('permission:Terms&Conditions');
    Route::resource('faq', FaqController::class)->middleware('permission:FAQ');
});

Route::group(['namespace' => 'App\Http\Controllers\Pharmacy'], function () {
    Route::get('/', function () {
        return redirect('login');
    });
    Route::view('login', 'pharmacy.auth.login')->name('View_login');
    Route::get('registerIndex', 'AuthController@registerIndex')->name('registerIndex');
    Route::view('forget-password', 'pharmacy.auth.forgetPassword')->name('forgot_password');
    Route::get('change_password/{id}', 'AuthController@change_password');
    Route::post('register', 'AuthController@register')->name('pharmacy.register');
    Route::post('login', 'AuthController@login')->name('login');
    Route::post('reset-password', 'AuthController@resetPassword')->name('reset_password');
    Route::post('change-password', 'AuthController@changePassword')->name('change_password');
});

Route::group(['prefix' => 'pharmacy', 'namespace' => 'App\Http\Controllers\Pharmacy', 'middleware' => 'pharmacy', 'as' => 'pharmacy.'], function () {
    Route::get('dashboard', 'PharmacyController@index')->name('dashboard');
    Route::get('profile', 'PharmacyController@getProfile')->name('profile');
    Route::post('update-profile/{id}', 'PharmacyController@updateProfile')->name('updateProfile');
    Route::post('update-password', 'PharmacyController@profile_change_password')->name('change-password');
    // Route::post('get-states-by-country', 'PharmacyController@getState');
    // Route::post('get-cities-by-state', 'PharmacyController@getCity');
    Route::get('logout', 'PharmacyController@logout')->name('logout');

    //Product
    Route::resource('product', 'ProductController');
    Route::post('get-subcategory-by-categories', 'ProductController@getSubCategory');
    Route::post('get-product-by-subcategory', 'ProductController@getProduct');
    Route::get('view-discount', 'ProductController@discount');
    //product Photo
    Route::get('productPhoto/{id}/{product_id}', 'ProductController@productPhoto_index')->name('productPhoto.index');

    //Account
    // Route::put('update/{id}', 'BankDetailController@update')->name('bank_detail.update');
    Route::get('withDrawal', 'WithDrawalController@index')->name('withDrawal.index');
    Route::post('withDrawal-store', 'WithDrawalController@store')->name('withdrawal.store');
    // Order
    Route::get('order', 'OrderController@index')->name('order.index');
    Route::post('order/status/{id}', 'OrderController@status')->name('order.status');
    Route::get('view-order-detail', 'OrderController@orderDetail');
    Route::get('get-request-form', 'OrderController@getRequestForm')->name('get_request_form');
    Route::post('request-form', 'OrderController@requestForm')->name('request_form');
    Route::post('changeeStatus/{id}', 'OrderController@changeStatus')->name('pharmacy.orderstatus');

    Route::get('notification', 'NotificationController@getnotification')->name('notification');
    Route::get('url-notification', 'NotificationController@urlNotification')->name('urlNotification');
    Route::post('markAllRead', 'NotificationController@markAllRead')->name('markAllRead');


    Route::resource('bank_detail', 'BankDetailController');

    Route::get('report/index', 'ReportController@index')->name('report.index');
    Route::post('checkReport', 'ReportController@checkReport')->name('report.check');



    Route::get('about', 'SecurityController@aboutUs')->name('about.index');
    Route::get('policy', 'SecurityController@privacyPolicy')->name('policy.index');
    Route::get('terms', 'SecurityController@termCondition')->name('terms.index');
    Route::get('faq', 'SecurityController@faq')->name('faq.index');
});
