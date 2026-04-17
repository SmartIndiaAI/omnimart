<?php

use App\Http\Controllers\Auth\User\ForgotController;
use App\Http\Controllers\Auth\User\LoginController;
use App\Http\Controllers\Auth\User\RegisterController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CatalogController;
use App\Http\Controllers\Front\CompareController;
use App\Http\Controllers\Front\FrontendController;
use App\Http\Controllers\User\AccountController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\SocialLoginController;
use App\Http\Controllers\User\TicketController;
use App\Http\Controllers\User\WishlistController;
use Illuminate\Support\Facades\Route;

/*
 * |--------------------------------------------------------------------------
 * | Web Routes
 * |--------------------------------------------------------------------------
 * |
 * | Here is where you can register web routes for your application. These
 * | routes are loaded by the RouteServiceProvider and all of them will
 * | be assigned to the "web" middleware group. Make something great!
 * |
 */

// Admin Panel Routes
Route::group(['middleware' => ['adminlocalize', 'demo']], function () {
    Route::prefix('admin')->group(function () { 
        //------------ AUTH ------------
        Route::get('/login', 'App\Http\Controllers\Auth\Back\LoginController@showForm')->name('back.login');
        Route::post('/login-submit', 'App\Http\Controllers\Auth\Back\LoginController@login')->name('back.login.submit');
        Route::get('/logout', 'App\Http\Controllers\Auth\Back\LoginController@logout')->name('back.logout');

        //------------ FORGOT ------------
        Route::get('/forgot', 'App\Http\Controllers\Auth\Back\ForgotController@showForm')->name('back.forgot');
        Route::post('/forgot-submit', 'App\Http\Controllers\Auth\Back\ForgotController@forgot')->name('back.forgot.submit');
        Route::get('/change-password/{token}', 'App\Http\Controllers\Auth\Back\ForgotController@showChangePassForm')->name('back.change.token');
        Route::post('/change-password-submit', 'App\Http\Controllers\Auth\Back\ForgotController@changepass')->name('back.change.password');

        //------------ DASHBOARD & PROFILE ------------
        Route::get('/', 'App\Http\Controllers\Back\AccountController@index')->name('back.dashboard');
        Route::get('/profile', 'App\Http\Controllers\Back\AccountController@profileForm')->name('back.profile');
        Route::post('/profile/update', 'App\Http\Controllers\Back\AccountController@updateProfile')->name('back.profile.update');
        Route::get('/password', 'App\Http\Controllers\Back\AccountController@passwordResetForm')->name('back.password');
        Route::post('/password/update', 'App\Http\Controllers\Back\AccountController@updatePassword')->name('back.password.update');

        //------------ ORDER ------------
        Route::get('orders', 'App\Http\Controllers\Back\OrderController@index')->name('back.order.index');
        Route::get('/order/status/{id}/{field}/{value}', 'App\Http\Controllers\Back\OrderController@status')->name('back.order.status');
        Route::get('/order/edit/{id}', 'App\Http\Controllers\Back\OrderController@edit')->name('back.order.edit');
        Route::post('/order/update/{id}', 'App\Http\Controllers\Back\OrderController@update')->name('back.order.update');
        Route::get('/order/delete/{id}', 'App\Http\Controllers\Back\OrderController@delete')->name('back.order.delete');
        Route::get('/order/invoice/{id}', 'App\Http\Controllers\Back\OrderController@invoice')->name('back.order.invoice');
        Route::get('/order/print/{id}', 'App\Http\Controllers\Back\OrderController@printOrder')->name('back.order.print');

        //------------ USER ------------
        Route::resource('user', 'App\Http\Controllers\Back\UserController', ['as' => 'back', 'except' => ['create', 'store', 'edit']]);

        //------------ NOTIFICATIONS ------------
        Route::get('/notifications', 'App\Http\Controllers\Back\NotificationController@notifications')->name('back.notifications');
        Route::get('/notifications/view', 'App\Http\Controllers\Back\NotificationController@view_notification')->name('back.view.notification');
        Route::get('/notification/delete/{id}', 'App\Http\Controllers\Back\NotificationController@delete')->name('back.notification.delete');
        Route::get('/notifications/clear', 'App\Http\Controllers\Back\NotificationController@clear_notf')->name('back.notifications.clear');

        //------------ CATEGORY ------------
        Route::get('category/status/{id}/{status}', 'App\Http\Controllers\Back\CategoryController@status')->name('back.category.status');
        Route::get('category/feature/{id}/{status}', 'App\Http\Controllers\Back\CategoryController@feature')->name('back.category.feature');
        Route::resource('category', 'App\Http\Controllers\Back\CategoryController', ['as' => 'back', 'except' => 'show']);

        //------------ SUB CATEGORY ------------
        Route::get('subcategory/status/{id}/{status}', 'App\Http\Controllers\Back\SubCategoryController@status')->name('back.subcategory.status');
        Route::resource('subcategory', 'App\Http\Controllers\Back\SubCategoryController', ['as' => 'back', 'except' => 'show']);

        //------------ CHILD CATEGORY ------------
        Route::get('childcategory/status/{id}/{status}', 'App\Http\Controllers\Back\ChieldCategoryController@status')->name('back.childcategory.status');
        Route::resource('childcategory', 'App\Http\Controllers\Back\ChieldCategoryController', ['as' => 'back', 'except' => 'show']);

        //------------ BRAND ------------
        Route::get('brand/status/{id}/{status}/{type}', 'App\Http\Controllers\Back\BrandController@status')->name('back.brand.status');
        Route::resource('brand', 'App\Http\Controllers\Back\BrandController', ['as' => 'back', 'except' => 'show']);

        //------------ ITEM ------------
        Route::get('item/add', 'App\Http\Controllers\Back\ItemController@add')->name('back.item.add');
        Route::get('item/status/{item}/{status}', 'App\Http\Controllers\Back\ItemController@status')->name('back.item.status');

        Route::get('digital/item/create', 'App\Http\Controllers\Back\ItemController@digitalItemCreate')->name('back.digital.item.create');
        Route::post('digital/item/store', 'App\Http\Controllers\Back\ItemController@digitalItemStore')->name('back.digital.item.store');
        Route::get('digital/item/edit/{id}', 'App\Http\Controllers\Back\ItemController@digitalItemEdit')->name('back.digital.item.edit');
        Route::post('digital/item/update/{id}', 'App\Http\Controllers\Back\ItemController@digitalItemUpdate')->name('back.digital.item.update');

        Route::get('license/item/create', 'App\Http\Controllers\Back\ItemController@licenseItemCreate')->name('back.license.item.create');
        Route::post('license/item/store', 'App\Http\Controllers\Back\ItemController@licenseItemStore')->name('back.license.item.store');
        Route::get('license/item/edit/{id}', 'App\Http\Controllers\Back\ItemController@licenseItemEdit')->name('back.license.item.edit');
        Route::post('license/item/update/{id}', 'App\Http\Controllers\Back\ItemController@licenseItemUpdate')->name('back.license.item.update');

        Route::get('affiliate/item/create', 'App\Http\Controllers\Back\AffiliateController@create')->name('back.affiliate.create');
        Route::post('affiliate/item/store', 'App\Http\Controllers\Back\AffiliateController@store')->name('back.affiliate.store');
        Route::get('affiliate/item/edit/{id}', 'App\Http\Controllers\Back\AffiliateController@edit')->name('back.affiliate.edit');
        Route::post('affiliate/item/update/{id}', 'App\Http\Controllers\Back\AffiliateController@update')->name('back.affiliate.update');

        Route::get('/item/gallery/{item}', 'App\Http\Controllers\Back\ItemController@gallery')->name('back.item.gallery');
        Route::post('/item/gallery/update', 'App\Http\Controllers\Back\ItemController@galleryUpdate')->name('back.item.gallery.update');
        Route::delete('/item/gallery/delete/{id}', 'App\Http\Controllers\Back\ItemController@galleryDelete')->name('back.item.gallery.delete');

        Route::get('get/subcategory', 'App\Http\Controllers\Back\ItemController@getsubCategory')->name('back.get.subcategory');
        Route::get('get/childcategory', 'App\Http\Controllers\Back\ItemController@getChildCategory')->name('back.get.childcategory');

        Route::get('/item/highlight/{item}', 'App\Http\Controllers\Back\ItemController@highlight')->name('back.item.highlight');
        Route::post('/item/highlight/update/{item}', 'App\Http\Controllers\Back\ItemController@highlight_update')->name('back.item.highlight.update');

        Route::resource('attribute', 'App\Http\Controllers\Back\AttributeController', ['as' => 'back', 'except' => 'show']);
        Route::resource('option', 'App\Http\Controllers\Back\AttributeOptionController', ['as' => 'back', 'except' => 'show']);

        Route::get('stock/out/product', 'App\Http\Controllers\Back\ItemController@stockOut')->name('back.item.stock.out');
        Route::resource('item', 'App\Http\Controllers\Back\ItemController', ['as' => 'back', 'except' => 'show']);

        // Bulk product upload
        Route::get('bulk/product/index', 'App\Http\Controllers\Back\CsvProductController@index')->name('back.bulk.product.index');
        Route::get('bulk/product/export', 'App\Http\Controllers\Back\CsvProductController@export')->name('back.csv.export');
        Route::get('bulk/transaction/export', 'App\Http\Controllers\Back\CsvProductController@transactionExport')->name('back.csv.transaction.export');
        Route::get('bulk/order/export', 'App\Http\Controllers\Back\CsvProductController@orderExport')->name('back.csv.order.export');
        Route::post('bulk/product/import', 'App\Http\Controllers\Back\CsvProductController@import')->name('back.csv.import');

        // Campain offer.
        Route::get('campaign/status/{id}/{status}/{type}', 'App\Http\Controllers\Back\CampaignController@status')->name('back.campaign.status');
        Route::resource('campaign', 'App\Http\Controllers\Back\CampaignController', ['as' => 'back', 'except' => 'show']);

        //------------ BULK DELETE ------------
        Route::get('/bulk/delete', 'App\Http\Controllers\Back\BulkDeleteController@delete')->name('back.bulk.delete');

        //------------ REVIEW ----------------//
        Route::get('review/status/{id}/{status}', 'App\Http\Controllers\Back\ReviewController@status')->name('back.review.status');
        Route::resource('review', 'App\Http\Controllers\Back\ReviewController', ['as' => 'back', 'except' => ['create', 'store', 'edit', 'update']]);

        //------------ SUMMERNOTE ------------//
        Route::post('/summernote/image/upload', 'App\Http\Controllers\Back\AccountController@summernoteUpload')->name('back.summernote.image.upload');

        //------------ TRANSACTION ----------------//
        Route::get('/transactions', 'App\Http\Controllers\Back\TranactionController@index')->name('back.transaction.index');
        Route::get('/transaction/delete/{id}', 'App\Http\Controllers\Back\TranactionController@Delete')->name('back.transaction.delete');

        //------------ ECOMMERCE ------------
        Route::get('/promo/status/{id}/{status}', 'App\Http\Controllers\Back\PromoCodeController@status')->name('back.code.status');
        Route::resource('code', 'App\Http\Controllers\Back\PromoCodeController', ['as' => 'back', 'except' => 'show']);
        Route::get('/shipping/status/{id}/{status}', 'App\Http\Controllers\Back\ShippingServiceController@status')->name('back.shipping.status');
        Route::resource('shipping', 'App\Http\Controllers\Back\ShippingServiceController', ['as' => 'back', 'except' => 'show']);
        Route::get('/state/status/{id}/{status}', 'App\Http\Controllers\Back\StateController@status')->name('back.state.status');
        Route::resource('state', 'App\Http\Controllers\Back\StateController', ['as' => 'back', 'except' => 'show']);
        Route::get('/tax/status/{id}/{status}', 'App\Http\Controllers\Back\TaxController@status')->name('back.tax.status');
        Route::resource('tax', 'App\Http\Controllers\Back\TaxController', ['as' => 'back', 'except' => 'show']);
        Route::get('/currency/status/{id}/{status}', 'App\Http\Controllers\Back\CurrencyController@status')->name('back.currency.status');
        Route::resource('currency', 'App\Http\Controllers\Back\CurrencyController', ['as' => 'back', 'except' => 'show']);
        Route::get('/setting/payment', 'App\Http\Controllers\Back\PaymentSettingController@payment')->name('back.setting.payment');
        Route::post('/setting/payment/update', 'App\Http\Controllers\Back\PaymentSettingController@update')->name('back.setting.payment.update');

        //------------ TICKET ------------
        Route::resource('ticket', 'App\Http\Controllers\Back\TicketController', ['as' => 'back', 'except' => 'show']);

        //------------ MANAGE SITE ------------
        Route::get('/setting/system', 'App\Http\Controllers\Back\SettingController@system')->name('back.setting.system');
        Route::post('/setting/update', 'App\Http\Controllers\Back\SettingController@update')->name('back.setting.update');

        Route::get('/menu', 'App\Http\Controllers\Back\MenuController@index')->name('back.menu.index');
        Route::post('/menu/update', 'App\Http\Controllers\Back\MenuController@update')->name('back.menu.update');
        Route::get('home-page', 'App\Http\Controllers\Back\HomePageController@index')->name('back.homePage');
        Route::post('/home-page/hero/banner/update', 'App\Http\Controllers\Back\HomePageController@hero_banner_update')->name('back.hero.banner.update');
        Route::post('/home-page/first/banner/update', 'App\Http\Controllers\Back\HomePageController@first_banner_update')->name('back.first.banner.update');
        Route::post('/home-page/secend/banner/update', 'App\Http\Controllers\Back\HomePageController@secend_banner_update')->name('back.secend.banner.update');
        Route::post('/home-page/third/banner/update', 'App\Http\Controllers\Back\HomePageController@third_banner_update')->name('back.third.banner.update');
        Route::post('/home-page/popular/category/update', 'App\Http\Controllers\Back\HomePageController@popular_category_update')->name('back.popular.category.update');
        Route::post('/home-page/two/column/category/update', 'App\Http\Controllers\Back\HomePageController@two_column_category_update')->name('back.two_column_category.update');
        Route::post('/home-page/tree-column-category-update', 'App\Http\Controllers\Back\HomePageController@tree_column_category_update')->name('back.tree.column.category.update');
        Route::post('/home-page/feature/category/update', 'App\Http\Controllers\Back\HomePageController@feature_category_update')->name('back.feature.category.update');
        Route::post('/home-page/home4/banner/update', 'App\Http\Controllers\Back\HomePageController@homepage4update')->name('back.home_page4.banner.update');
        Route::post('/home-page/home4/popular/category/update', 'App\Http\Controllers\Back\HomePageController@homepage4categoryupdate')->name('back.home4.category.update');
        Route::resource('slider', 'App\Http\Controllers\Back\SliderController', ['as' => 'back', 'except' => 'show']);
        Route::resource('service', 'App\Http\Controllers\Back\ServiceController', ['as' => 'back', 'except' => 'show']);
        Route::get('/setting/section', 'App\Http\Controllers\Back\SettingController@section')->name('back.setting.section');
        Route::post('/setting/section/update', 'App\Http\Controllers\Back\SettingController@visiable')->name('back.setting.visible.update');

        Route::get('/setting/storage', 'App\Http\Controllers\Back\SettingController@storage')->name('back.setting.storage');
        Route::post('/setting/storage/link', 'App\Http\Controllers\Back\SettingController@storageLink')->name('back.setting.storage.link');
        Route::get('/setting/social', 'App\Http\Controllers\Back\SettingController@social')->name('back.setting.social');
        Route::post('/setting/social/update', 'App\Http\Controllers\Back\SettingController@update')->name('back.setting.social.update');

        Route::get('/setting/email', 'App\Http\Controllers\Back\EmailSettingController@email')->name('back.setting.email');
        Route::post('/setting/email/update', 'App\Http\Controllers\Back\EmailSettingController@emailUpdate')->name('back.email.update');
        Route::get('/template/edit/{template}', 'App\Http\Controllers\Back\EmailSettingController@edit')->name('back.template.edit');
        Route::post('/template/update/{template}', 'App\Http\Controllers\Back\EmailSettingController@update')->name('back.template.update');
        Route::get('/setting/configuration/sms', 'App\Http\Controllers\Back\SmsSettingController@sms')->name('back.setting.sms');
        Route::post('/setting/sms/update', 'App\Http\Controllers\Back\SmsSettingController@smsUpdate')->name('back.sms.update');
        Route::get('/announcement', 'App\Http\Controllers\Back\SettingController@announcement')->name('back.subscribers.announcement');
        Route::post('/announcement/update', 'App\Http\Controllers\Back\SettingController@update')->name('back.subscribers.announcement.update');

        Route::get('/cookie/alert', 'App\Http\Controllers\Back\SettingController@cookie')->name('back.cookie.alert');
        Route::post('/cookie/alert/update', 'App\Http\Controllers\Back\SettingController@update')->name('back.cookie.alert.update');
        Route::get('/maintainance', 'App\Http\Controllers\Back\SettingController@maintainance')->name('back.setting.maintainance');
        Route::post('/maintainance/update', 'App\Http\Controllers\Back\SettingController@update')->name('back.setting.maintainance.update');
        Route::get('/sitemap', 'App\Http\Controllers\Back\SitemapController@index')->name('admin.sitemap.index');
        Route::get('/sitemap/add', 'App\Http\Controllers\Back\SitemapController@add')->name('admin.sitemap.add');
        Route::post('/sitemap/store', 'App\Http\Controllers\Back\SitemapController@store')->name('admin.sitemap.store');
        Route::get('/sitemap/download', 'App\Http\Controllers\Back\SitemapController@download')->name('admin.sitemap.download');
        Route::get('/sitemap/delete/{id}', 'App\Http\Controllers\Back\SitemapController@delete')->name('admin.sitemap.delete');

        Route::get('/language/status/{id}/{status}', 'App\Http\Controllers\Back\LanguageController@status')->name('back.language.status');
        Route::resource('language', 'App\Http\Controllers\Back\LanguageController', ['as' => 'back']);

        //------------ FAQS ------------
        Route::get('/faq/status/{id}/{status}', 'App\Http\Controllers\Back\FaqController@status')->name('back.faq.status');
        Route::get('/fcategory/status/{id}/{status}', 'App\Http\Controllers\Back\FcategoryController@status')->name('back.fcategory.status');
        Route::resource('fcategory', 'App\Http\Controllers\Back\FcategoryController', ['as' => 'back', 'except' => 'show']);
        Route::resource('faq', 'App\Http\Controllers\Back\FaqController', ['as' => 'back', 'except' => 'show']);

        //------------ BLOGS ------------
        Route::get('/post/status/{id}/{status}', 'App\Http\Controllers\Back\PostController@status')->name('back.post.status');
        Route::get('/bcategory/status/{id}/{status}', 'App\Http\Controllers\Back\BcategoryController@status')->name('back.bcategory.status');
        Route::resource('bcategory', 'App\Http\Controllers\Back\BcategoryController', ['as' => 'back', 'except' => 'show']);
        Route::resource('post', 'App\Http\Controllers\Back\PostController', ['as' => 'back', 'except' => 'show']);

        //------------ PAGES ------------
        Route::get('/page/pos/{id}/{pos}', 'App\Http\Controllers\Back\PageController@pos')->name('back.page.pos');
        Route::resource('page', 'App\Http\Controllers\Back\PageController', ['as' => 'back', 'except' => 'show']);

        //------------ SUBSCRIBERS ------------
        Route::get('/subscribers', 'App\Http\Controllers\Back\SubscriberController@index')->name('back.subscribers.index');
        Route::get('/subscribers/delete/{id}', 'App\Http\Controllers\Back\SubscriberController@delete')->name('back.subscriber.delete');
        Route::get('/subscribers/mail', 'App\Http\Controllers\Back\SubscriberController@sendMail')->name('back.subscribers.mail');
        Route::post('/subscribers/mail/submit', 'App\Http\Controllers\Back\SubscriberController@sendMailSubmit')->name('back.subscribers.mail.submit');

        //------------ SYSTEM USERS ------------
        Route::resource('role', 'App\Http\Controllers\Back\RoleController', ['as' => 'back', 'except' => 'show']);
        Route::resource('staff', 'App\Http\Controllers\Back\StaffController', ['as' => 'back', 'except' => 'show']);

        //------------ BACKUP ------------
        Route::get('system/backup', 'App\Http\Controllers\Back\BackupController@systemBackup')->name('back.system.backup');
        Route::get('database/backup', 'App\Http\Controllers\Back\BackupController@databaseBackup')->name('back.database.backup');

        //------------ CACHE CLEAR ------------
        Route::get('/cache/clear', function () {
            Illuminate\Support\Facades\Artisan::call('cache:clear');
            return redirect()->back()->withSuccess(__('System Cache Has Been Removed.'));
        })->name('front.cache.clear');
    });
});

Route::get('/', [FrontendController::class, 'index'])->name('front.index');
Route::get('/catalog', [CatalogController::class, 'index'])->name('front.catalog');
Route::get('/search/suggest', [CatalogController::class, 'suggestSearch'])->name('front.search.suggest');
Route::get('/page/{slug}', [FrontendController::class, 'page'])->name('front.page');
Route::get('/campaign', [FrontendController::class, 'compaignProduct'])->name('front.campaign');
Route::get('/brand', [FrontendController::class, 'brands'])->name('front.brand');
Route::get('/product/{slug}', [FrontendController::class, 'product'])->name('front.product');
Route::get('/get-product/{type}', [FrontendController::class, 'getProduct'])->name('front.get.product');
Route::get('/popular-category/{slug}/{type}/{mode}', [FrontendController::class, 'popularCategory'])->name('front.popular.category');
Route::get('/blog', [FrontendController::class, 'blog'])->name('front.blog');
Route::get('/blog/{slug}', [FrontendController::class, 'blogDetails'])->name('front.blog.details');
Route::get('/faq', [FrontendController::class, 'faq'])->name('front.faq');
Route::get('/contact', [FrontendController::class, 'contact'])->name('front.contact');
Route::post('/contact', [FrontendController::class, 'contactEmail'])->name('front.contact.email');
Route::post('/subscriber/submit', [FrontendController::class, 'subscribeSubmit'])->name('front.subscriber.submit');
Route::get('/order/track', [FrontendController::class, 'trackOrder'])->name('front.order.track');

Route::get('/currency/{id}', [FrontendController::class, 'currency'])->name('front.currency.setup');
Route::get('/cart', [CartController::class, 'index'])->name('front.cart');
Route::get('/header-cart', [CartController::class, 'headerCartLoad'])->name('front.header.cart');

// Wishlist routes
Route::get('/wishlist/add/{id}', [WishlistController::class, 'store'])->name('user.wishlist.store');
Route::get('/wishlist', [WishlistController::class, 'index'])->name('user.wishlist.index');
Route::get('/wishlist/{id}', [WishlistController::class, 'delete'])->name('user.wishlist.delete');
Route::get('/wishlist-all', [WishlistController::class, 'alldelete'])->name('user.wishlist.delete.all');

// Compare routes
Route::get('/compare/product/{id}', [CompareController::class, 'compare'])->name('front.compare.product');
Route::get('/compare', [CompareController::class, 'compare_product'])->name('front.compare.index');
Route::delete('/compare/{itemId}', [CompareController::class, 'compareRemove'])->name('front.compare.remove');

// User Authentication Routes
Route::get('/login', [LoginController::class, 'showForm'])->name('user.login');
Route::post('/login', [LoginController::class, 'login'])->name('user.login.submit');
Route::get('/verify', [LoginController::class, 'showVerifyForm'])->name('user.verify');
Route::post('/verify', [LoginController::class, 'verifySubmit'])->name('user.verify.submit');
Route::get('/logout', [LoginController::class, 'logout'])->name('user.logout');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showForm'])->name('user.register');
Route::post('/register', [RegisterController::class, 'register'])->name('user.register.submit');
Route::get('/register/verify/{token}', [RegisterController::class, 'verify'])->name('user.register.verify');

// Forgot Password Routes
Route::get('/forgot-password', [ForgotController::class, 'showForm'])->name('user.forgot');
Route::post('/forgot-password', [ForgotController::class, 'forgot'])->name('user.forgot.submit');
Route::get('/change-password/{token}', [ForgotController::class, 'showChangePassForm'])->name('user.change.password');
Route::post('/change-password', [ForgotController::class, 'changepass'])->name('user.change.password.submit');

// Cart routes
Route::get('/product/add/cart', [CartController::class, 'addToCart'])->name('front.cart.add');
Route::get('/cart/store', [CartController::class, 'store'])->name('front.cart.store');
Route::get('/cart/destroy/{id}', [CartController::class, 'destroy'])->name('front.cart.destroy');
Route::post('/promo/store', [CartController::class, 'promoStore'])->name('front.promo.store');
Route::post('/shipping/store', [CartController::class, 'shippingStore'])->name('front.shipping.store');
Route::get('/cart/update/{id}', [CartController::class, 'update'])->name('front.cart.update');
Route::get('/shipping/charge', [CartController::class, 'shippingCharge'])->name('front.shipping.charge');
Route::get('/cart-load', [CartController::class, 'CartLoad'])->name('front.cart.load');
Route::get('/cart/clear', [CartController::class, 'cartClear'])->name('front.cart.clear');
Route::get('/promo/delete', [CartController::class, 'promoDelete'])->name('front.promo.delete');

// Checkout routes
Route::get('/checkout/billing/address', 'App\Http\Controllers\Front\CheckoutController@ship_address')->name('front.checkout.billing');
Route::post('/checkout/billing/store', 'App\Http\Controllers\Front\CheckoutController@billingStore')->name('front.checkout.billing.store');
Route::post('/checkout/store', 'App\Http\Controllers\Front\CheckoutController@billingStore')->name('front.checkout.store');
Route::get('/checkout/shipping/address', 'App\Http\Controllers\Front\CheckoutController@shipping')->name('front.checkout.shipping');
Route::post('/checkout/shipping/store', 'App\Http\Controllers\Front\CheckoutController@shippingStore')->name('front.checkout.shipping.store');
Route::get('/checkout/payment', 'App\Http\Controllers\Front\CheckoutController@payment')->name('front.checkout.payment');
Route::post('/checkout/submit', 'App\Http\Controllers\Front\CheckoutController@checkout')->name('front.checkout.submit');
Route::get('/checkout/success', 'App\Http\Controllers\Front\CheckoutController@paymentSuccess')->name('front.checkout.success');
Route::get('/checkout/cancle', 'App\Http\Controllers\Front\CheckoutController@paymentCancle')->name('front.checkout.cancle');
Route::get('/checkout/state/setup', 'App\Http\Controllers\Front\CheckoutController@stateSetUp')->name('front.state.setup');
Route::get('/checkout/shipping/setup', 'App\Http\Controllers\Front\CheckoutController@shippingSetUp')->name('front.shipping.setup');
Route::get('/checkout', 'App\Http\Controllers\Front\CheckoutController@checkoutPage')->name('front.checkout');

// Payment Routes
Route::post('/authorize/submit', 'App\Http\Controllers\Payment\AuthorizeController@store')->name('front.authorize.submit');
Route::post('/razorpay/submit', 'App\Http\Controllers\Payment\RazorpayController@store')->name('front.razorpay.submit');
Route::post('/razorpay/notify', 'App\Http\Controllers\Payment\RazorpayController@notify')->name('front.razorpay.notify');
Route::post('/flutterwave/submit', 'App\Http\Controllers\Payment\FlutterwaveController@store')->name('front.flutterwave.submit');
Route::post('/flutterwave/notify', 'App\Http\Controllers\Payment\FlutterwaveController@notify')->name('front.flutterwave.notify');
Route::post('/paytm/submit', 'App\Http\Controllers\Payment\PaytmController@store')->name('front.paytm.submit');
Route::post('/paytm/notify', 'App\Http\Controllers\Payment\PaytmController@notify')->name('front.paytm.notify');
Route::post('/sslcommerz/submit', 'App\Http\Controllers\Payment\SslCommerzController@store')->name('front.sslcommerz.submit');
Route::post('/sslcommerz/notify', 'App\Http\Controllers\Payment\SslCommerzController@notify')->name('front.sslcommerz.notify');
Route::post('/mercadopago/submit', 'App\Http\Controllers\Payment\MercadopagoController@store')->name('front.mercadopago.submit');
Route::post('/paytab/submit', 'App\Http\Controllers\Payment\PaytabsCheckout@store')->name('front.paytab.submit');
Route::get('/paytab/callback', 'App\Http\Controllers\Payment\PaytabsCheckout@paytabCallback')->name('paytab.callback');
Route::get('/checkout/redirect', 'App\Http\Controllers\Front\CheckoutController@checkoutPage')->name('front.checkout.redirect');

// Review & Subscription
Route::post('/review/submit', [FrontendController::class, 'reviewSubmit'])->name('front.review.submit');
Route::post('/track/order/submit', [FrontendController::class, 'track'])->name('front.track.order.submit');

// Social Login Routes
Route::get('/auth/{provider}', [SocialLoginController::class, 'redirectToProvider'])->name('social.provider');
Route::get('/auth/{provider}/callback', [SocialLoginController::class, 'handleProviderCallback'])->name('social.callback');

// User Dashboard Routes (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AccountController::class, 'index'])->name('user.dashboard');
    Route::get('/profile', [AccountController::class, 'profile'])->name('user.profile');
    Route::post('/profile/update', [AccountController::class, 'profileUpdate'])->name('user.profile.update');
    Route::get('/addresses', [AccountController::class, 'addresses'])->name('user.address');
    Route::post('/billing', [AccountController::class, 'billingSubmit'])->name('user.billing.submit');
    Route::post('/shipping', [AccountController::class, 'shippingSubmit'])->name('user.shipping.submit');
    Route::get('/remove-account', [AccountController::class, 'removeAccount'])->name('user.account.remove');

    // Order routes
    Route::get('/orders', [OrderController::class, 'index'])->name('user.order.index');
    Route::get('/order/invoice/{id}', [OrderController::class, 'details'])->name('user.order.invoice');
    Route::get('/order/print/{id}', [OrderController::class, 'printOrder'])->name('user.order.print');

    // Ticket routes
    Route::get('/tickets', [TicketController::class, 'ticket'])->name('user.ticket');
    Route::get('/ticket/new', [TicketController::class, 'ticketNew'])->name('user.ticket.create');
    Route::get('/ticket/view/{id}', [TicketController::class, 'ticketView'])->name('user.ticket.view');
    Route::post('/ticket/store', [TicketController::class, 'ticketStore'])->name('user.ticket.store');
    Route::post('/ticket/reply', [TicketController::class, 'ticketReply'])->name('user.ticket.reply');
    Route::get('/ticket/delete/{id}', [TicketController::class, 'ticketDelete'])->name('user.ticket.delete');
});
