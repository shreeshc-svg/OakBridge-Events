<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ScategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\SummerNoteController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\VidhiSammanController;
use App\Http\Controllers\HeroBannerController;
use App\Http\Controllers\MarketingStripController;
use App\Http\Controllers\PromoBannerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TicketingController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PageContentController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ScheduleController;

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

// Route::get('/', function () {
//     return view('welcome');
// });


// public sign-up is off; /register is the event registration page below
Auth::routes(['register' => false]);


Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
    Route::get('settings', [SettingController::class, 'index'])->name('setting');
    Route::post('settings', [SettingController::class, 'update'])->name('setting.update');
    // homepage hero banner
    Route::get('hero-banner', [HeroBannerController::class, 'edit'])->name('hero.edit');
    Route::post('hero-banner', [HeroBannerController::class, 'update'])->name('hero.update');
    // scrolling marketing strip under the hero banner
    Route::get('marketing-strip', [MarketingStripController::class, 'edit'])->name('strip.edit');
    Route::post('marketing-strip', [MarketingStripController::class, 'update'])->name('strip.update');
    // marketing popup over the home page
    Route::get('marketing-popup', [PromoBannerController::class, 'edit'])->name('promo.edit');
    Route::post('marketing-popup', [PromoBannerController::class, 'update'])->name('promo.update');
    // open / close event registration
    Route::get('registration', [RegistrationController::class, 'edit'])->name('registration.edit');
    Route::post('registration', [RegistrationController::class, 'update'])->name('registration.update');

    // website content
    Route::get('page-content', [PageContentController::class, 'index'])->name('page-content.index');
    // must sit above page-content/{key} so "order" is not read as a section key
    Route::post('home-section-order', [PageContentController::class, 'order'])->name('page-content.order');
    Route::get('page-content/{key}', [PageContentController::class, 'edit'])->name('page-content.edit');
    Route::post('page-content/{key}', [PageContentController::class, 'update'])->name('page-content.update');
    Route::post('page-content/{key}/reset', [PageContentController::class, 'reset'])->name('page-content.reset');
    Route::post('page-content/{key}/visibility', [PageContentController::class, 'visibility'])->name('page-content.visibility');

    Route::get('sponsors', [SponsorController::class, 'index'])->name('sponsors.index');
    Route::post('sponsors/groups', [SponsorController::class, 'storeGroup'])->name('sponsors.groups.store');
    Route::post('sponsors/groups/{group}', [SponsorController::class, 'updateGroup'])->name('sponsors.groups.update');
    Route::delete('sponsors/groups/{group}', [SponsorController::class, 'destroyGroup'])->name('sponsors.groups.destroy');
    Route::post('sponsors/reorder', [SponsorController::class, 'reorder'])->name('sponsors.reorder');
    Route::post('sponsors/bulk', [SponsorController::class, 'bulk'])->name('sponsors.bulk');

    // Years: speakers, sponsors, gallery, videos and schedules are grouped by year
    Route::resource('editions', \App\Http\Controllers\EditionController::class);
    Route::post('editions/{edition}/toggle', [\App\Http\Controllers\EditionController::class, 'toggle'])->name('editions.toggle');
    Route::post('team-bulk', [TeamController::class, 'bulk'])->name('team.bulk');
    Route::post('team-reorder', [TeamController::class, 'reorder'])->name('team.reorder');
    Route::post('video-bulk', [VideoController::class, 'bulk'])->name('video.bulk');
    Route::post('sponsors/logos', [SponsorController::class, 'storeSponsor'])->name('sponsors.logos.store');
    Route::post('sponsors/logos/{sponsor}', [SponsorController::class, 'updateSponsor'])->name('sponsors.logos.update');
    Route::delete('sponsors/logos/{sponsor}', [SponsorController::class, 'destroySponsor'])->name('sponsors.logos.destroy');

    Route::resource('competitions', CompetitionController::class)->except('show');

    Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
    Route::post('seo', [SeoController::class, 'update'])->name('seo.update');

    Route::get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('event-reports', [\App\Http\Controllers\EventReportController::class, 'index'])->name('event-reports.index');
    Route::post('event-reports/{service}', [\App\Http\Controllers\EventReportController::class, 'update'])->name('event-reports.update');
    Route::delete('event-reports/{service}/file', [\App\Http\Controllers\EventReportController::class, 'removeFile'])->name('event-reports.remove-file');
    Route::get('schedules/{service}', [ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::post('schedules/{service}', [ScheduleController::class, 'update'])->name('schedules.update');

    Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
    Route::post('menus', [MenuController::class, 'store'])->name('menus.store');
    Route::post('menus/{item}', [MenuController::class, 'update'])->name('menus.update');
    Route::delete('menus/{item}', [MenuController::class, 'destroy'])->name('menus.destroy');
    Route::post('menus/{item}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');

    // ticket prices, bulk discounts and orders
    Route::get('ticketing', [TicketingController::class, 'index'])->name('ticketing.index');
    Route::post('ticketing/passes', [TicketingController::class, 'storePass'])->name('ticketing.pass.store');
    Route::post('ticketing/passes/{pass}', [TicketingController::class, 'updatePass'])->name('ticketing.pass.update');
    Route::delete('ticketing/passes/{pass}', [TicketingController::class, 'destroyPass'])->name('ticketing.pass.destroy');
    Route::post('ticketing/passes/{pass}/bundles', [TicketingController::class, 'updateBundles'])->name('ticketing.pass.bundles');
    Route::post('ticketing/tiers', [TicketingController::class, 'storeTier'])->name('ticketing.tier.store');
    Route::post('ticketing/tiers/{tier}', [TicketingController::class, 'updateTier'])->name('ticketing.tier.update');
    Route::delete('ticketing/tiers/{tier}', [TicketingController::class, 'destroyTier'])->name('ticketing.tier.destroy');
    Route::post('ticketing/settings', [TicketingController::class, 'updateSettings'])->name('ticketing.settings');
    // complimentary passes for special guests (emailed)
    // coupon codes (Ticketing > Coupons)
    Route::post('coupons', [\App\Http\Controllers\CouponController::class, 'store'])->name('coupons.store');
    Route::get('coupons/{coupon}', [\App\Http\Controllers\CouponController::class, 'show'])->name('coupons.show');
    Route::post('coupons/{coupon}', [\App\Http\Controllers\CouponController::class, 'update'])->name('coupons.update');
    Route::delete('coupons/{coupon}', [\App\Http\Controllers\CouponController::class, 'destroy'])->name('coupons.destroy');
    Route::post('coupons/{coupon}/shared', [\App\Http\Controllers\CouponController::class, 'addShared'])->name('coupons.shared');
    Route::post('coupons/{coupon}/generate', [\App\Http\Controllers\CouponController::class, 'generate'])->name('coupons.generate');
    Route::get('coupons/{coupon}/export', [\App\Http\Controllers\CouponController::class, 'export'])->name('coupons.export');
    Route::post('coupons/{coupon}/codes/{code}/toggle', [\App\Http\Controllers\CouponController::class, 'toggle'])->name('coupons.toggle');
    Route::delete('coupons/{coupon}/codes/{code}', [\App\Http\Controllers\CouponController::class, 'destroyCode'])->name('coupons.code.destroy');
    // special-price offers for a list of people (personal links, sent from the bulk mail tool)
    Route::post('offers', [\App\Http\Controllers\SpecialOfferController::class, 'store'])->name('offers.store');
    Route::get('offers/{offer}', [\App\Http\Controllers\SpecialOfferController::class, 'show'])->name('offers.show');
    Route::post('offers/{offer}', [\App\Http\Controllers\SpecialOfferController::class, 'update'])->name('offers.update');
    Route::delete('offers/{offer}', [\App\Http\Controllers\SpecialOfferController::class, 'destroy'])->name('offers.destroy');
    Route::post('offers/{offer}/people', [\App\Http\Controllers\SpecialOfferController::class, 'upload'])->name('offers.upload');
    Route::delete('offers/{offer}/people/{invite}', [\App\Http\Controllers\SpecialOfferController::class, 'remove'])->name('offers.remove');
    Route::get('offers/{offer}/export', [\App\Http\Controllers\SpecialOfferController::class, 'export'])->name('offers.export');
    Route::post('offers/{offer}/test', [\App\Http\Controllers\SpecialOfferController::class, 'test'])->name('offers.test');
    Route::get('offers/{offer}/preview', [\App\Http\Controllers\SpecialOfferController::class, 'preview'])->name('offers.preview');
    Route::post('ticketing/complimentary', [\App\Http\Controllers\ComplimentaryPassController::class, 'store'])->name('ticketing.comp.store');
    Route::post('ticketing/complimentary/test', [\App\Http\Controllers\ComplimentaryPassController::class, 'test'])->name('ticketing.comp.test');
    Route::post('ticketing/complimentary/{booking}/resend', [\App\Http\Controllers\ComplimentaryPassController::class, 'resend'])->name('ticketing.comp.resend');
    Route::delete('ticketing/complimentary/{booking}', [\App\Http\Controllers\ComplimentaryPassController::class, 'destroy'])->name('ticketing.comp.destroy');
    Route::delete('ticketing/complimentary/{booking}/group', [\App\Http\Controllers\ComplimentaryPassController::class, 'destroyGroup'])->name('ticketing.comp.destroy-group');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/export', [OrderController::class, 'export'])->name('orders.export');
    // a registration entered by an admin, at the normal or a special price
    Route::get('orders/new', [OrderController::class, 'create'])->name('orders.create');
    Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::post('orders-bulk-delete', [OrderController::class, 'bulkDestroy'])->name('orders.bulk-delete');
    // chase an unpaid order
    Route::post('orders/{order}/remind', [OrderController::class, 'remind'])->name('orders.remind');
    Route::post('orders-bulk-remind', [OrderController::class, 'bulkRemind'])->name('orders.bulk-remind');
    Route::post('orders-bulk-resend-pass', [OrderController::class, 'bulkResendPass'])->name('orders.bulk-resend-pass');
    Route::post('orders/{order}/resend-pass', [OrderController::class, 'resendPass'])->name('orders.resend-pass');
    // GST tax invoices
    Route::get('invoice-settings', [InvoiceController::class, 'settings'])->name('invoices.settings');
    Route::post('invoice-settings', [InvoiceController::class, 'saveSettings'])->name('invoices.settings.save');
    Route::get('invoice-settings/preview', [InvoiceController::class, 'preview'])->name('invoices.preview');
    Route::post('orders/{order}/invoice', [InvoiceController::class, 'issue'])->name('orders.invoice.issue');
    Route::get('orders/{order}/invoice', [InvoiceController::class, 'download'])->name('orders.invoice.download');
    Route::post('orders/{order}/invoice/send', [InvoiceController::class, 'send'])->name('orders.invoice.send');
    Route::post('orders/{order}/billing', [InvoiceController::class, 'billing'])->name('orders.billing');
    Route::post('orders-bulk-invoice', [InvoiceController::class, 'bulkSend'])->name('orders.bulk-invoice');
    Route::post('booking-bulk-delete', [\App\Http\Controllers\BookingController::class, 'bulkDestroy'])->name('booking.bulk-delete');
    // profile
    Route::get('profile', [ProfileController::class, 'profile'])->name('profile');
    //password update
    Route::post('password-update', [ProfileController::class, 'password_update'])->name('password.update');
    Route::post('/update-profile', [ProfileController::class, 'profile_update'])->name('profile.update');
    //posts
    Route::resource('post', PostController::class);

    Route::get('post-trash', [PostController::class, 'trashView'])->name('post.trash');
    // restore
    Route::get('post-restore/{id}', [PostController::class, 'restore'])->name('post.restore');
    //deleted permanently
    Route::delete('post-delete/{id}', [PostController::class, 'force_delete'])->name('post.force.delete');


    // Services
    Route::resource('service', ServiceController::class);
    // Route::get('service-trash', [ServiceController::class, 'trashView'])->name('service.trash');
    // Route::get('service-restore/{id}', [ServiceController::class, 'restore'])->name('service.restore');
    // //deleted permanently
    // Route::delete('service-delete/{id}', [ServiceController::class, 'force_delete'])->name('service.force.delete');

    // upload image via ckeditor
    Route::post('/upload', [PostController::class, 'ckeditor'])->name('ckeditor.upload');

    // Post Category
    Route::resource('category', CategoryController::class);

    // serviceCategorty
    Route::resource('scategory', ScategoryController::class);

    // Post Tags
    Route::resource('tag', TagController::class);

    //testimonials
    Route::resource('testimonial', TestimonialController::class);

    //gallery
    Route::get('gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::post('gallery/bulk', [GalleryController::class, 'bulk'])->name('gallery.bulk');
    Route::post('gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::get('gallery-edit', [GalleryController::class, 'legacy'])->name('gallery.edit');

    // faq
    Route::resource('faq', FaqController::class);

    Route::resource('team', TeamController::class);
    Route::resource('video', VideoController::class);
    // every email the website sends, searchable
    Route::get('emails', [\App\Http\Controllers\EmailLogController::class, 'index'])->name('emails.index');
    Route::get('emails/suggest', [\App\Http\Controllers\EmailLogController::class, 'suggest'])->name('emails.suggest');
    Route::get('emails/{email}', [\App\Http\Controllers\EmailLogController::class, 'show'])->whereNumber('email')->name('emails.show');
    Route::get('emails/{email}/body', [\App\Http\Controllers\EmailLogController::class, 'body'])->whereNumber('email')->name('emails.body');
    Route::get('cancelled-passes', [\App\Http\Controllers\CancelledPassController::class, 'index'])->name('cancelled-passes.index');
    Route::get('cancelled-passes/export', [\App\Http\Controllers\CancelledPassController::class, 'export'])->name('cancelled-passes.export');
    Route::resource('booking', BookingController::class);
    // Route::resource('vidhi', VidhiSammanController::class);
    Route::get('vidhi', [VidhiSammanController::class,'index'])->name('vidhi.index');
    Route::post('vidhi', [VidhiSammanController::class,'store'])->name('vidhi.store');
    Route::get('vidhi/edit/{id}', [VidhiSammanController::class,'edit'])->name('vidhi.edit');
    Route::post('vidhi/edit/{id}', [VidhiSammanController::class,'update'])->name('vidhi.update');
    Route::delete('vidhi/destroy/{id}', [VidhiSammanController::class,'destroy'])->name('vidhi.destroy');


    //summernote image
    Route::post('summernote',[SummerNoteController::class,'summerUpload'])->name('summer.upload.image');
    Route::post('summernote/delete',[SummerNoteController::class,'summerDelete'])->name('summer.delete.image');
});






// Frontend

// Send Email
Route::post('contact-send', [FrontController::class, 'contactMail'])->name('contact.send');
// Route::post('service-booking', [FrontController::class, 'serviceBooking'])->name('service.booking'); // disabled: serviceBooking() does not exist
Route::post('newsletter', [FrontController::class, 'newsLetter'])->name('newsletter');
// disclaimer
// Route::get('disclaimer', [FrontController::class, 'disclaimer'])->name('disclaimer'); // disabled: view frontend.disclaimer does not exist
//return policy
// Route::get('return-policy',[FrontController::class,'returnPolicy'])->name('return.policy');
//privacy policy
Route::get('privacy-policy', [FrontController::class, 'privacyPolicy'])->name('privacy.policy');
// cookies
// Route::get('cookies', [FrontController::class, 'cookies'])->name('cookies'); // disabled: view frontend.cookies does not exist
// term & conditino
// Route::get('terms-conditions', [FrontController::class, 'termCondition'])->name('term.condition'); // disabled: view frontend.term-condition does not exist

// Route::get('/', [FrontController::class, 'ticket'])->name('home');
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/about', [FrontController::class, 'about'])->name('about');

// Route::get('/products/{category?}', [FrontController::class, 'service'])->name('service'); // disabled: service() does not exist
Route::get('/event/{slug}', [FrontController::class, 'serviceDetail'])->name('service.detail');
// view-only event report (Admin > Events > Reports)
Route::get('/event/{slug}/report', [\App\Http\Controllers\ReportViewController::class, 'show'])->name('event.report');
Route::get('/event/{slug}/report/data', [\App\Http\Controllers\ReportViewController::class, 'data'])
    ->middleware(['signed:relative', 'throttle:30,1'])->name('event.report.data');
Route::get('/blog', [FrontController::class, 'blog'])->name('blog');

Route::get('/post/{slug}', [FrontController::class, 'blogDetail'])->name('blog.detail');

Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::get('/events/{date?}', [FrontController::class, 'events'])->name('events');


Route::get('/testimonials',[FrontController::class, 'testimonial'])->name('testimonial');
Route::get('/faq', [FrontController::class, 'faq'])->name('faq');
Route::get('/image-gallery', [FrontController::class, 'gallery'])->name('image.gallery');
Route::get('/videos/{year?}', [FrontController::class, 'videos'])->where('year', '\d{4}')->name('videos');
// Route::get('/vidhi-samman', [FrontController::class, 'vidhiSamman'])->name('vidhi.samman');


Route::get('/thanks', [FrontController::class, 'thanks'])->name('thanks');

// online payment (Razorpay)
Route::middleware('throttle:20,1')->group(function () {
    Route::get('/pay/{orderNo}', [PaymentController::class, 'pay'])->name('order.pay');
    Route::post('/pay/{orderNo}/verify', [PaymentController::class, 'verify'])->name('order.verify');
    Route::get('/pay/{orderNo}/cancelled', [PaymentController::class, 'cancelled'])->name('order.cancelled');
    Route::get('/pay/{orderNo}/done', [PaymentController::class, 'done'])->name('order.done');
});
// the coupon box on the registration form: check a code (never uses it); slowed down against guessing
Route::post('/coupon/check', \App\Http\Controllers\CouponCheckController::class)->middleware('throttle:20,1')->name('coupon.check');

// personal special-price links (Ticketing > Special price offers)
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/offer/o/{code}', [\App\Http\Controllers\OfferController::class, 'shared'])->where('code', '[A-Za-z0-9]{6,16}')->name('offer.shared');
    Route::post('/offer/o/{code}', [\App\Http\Controllers\OfferController::class, 'sharedBook'])->where('code', '[A-Za-z0-9]{6,16}')->name('offer.shared.book');
    Route::get('/offer/{token}', [\App\Http\Controllers\OfferController::class, 'show'])->where('token', '[A-Za-z0-9]{32}')->name('offer.show');
    Route::post('/offer/{token}', [\App\Http\Controllers\OfferController::class, 'book'])->where('token', '[A-Za-z0-9]{32}')->name('offer.book');
});
Route::post('/webhooks/razorpay', [PaymentController::class, 'webhook'])->name('razorpay.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
Route::get('/thank-you', [FrontController::class, 'contactThanks'])->name('contact.thanks');
// Route::get('/benefits',[FrontController::class,'benefits'])->name('benefits');
// Route::get('/subscription',[FrontController::class,'subscription'])->name('subscription');
// stand-alone registration page (same form as the pop-up); /register?event=<event slug> picks the event
Route::get('/register', [FrontController::class, 'registerPage'])->name('register.page');
Route::permanentRedirect('/ticket', '/register')->name('ticket');
Route::get('/advisors',[FrontController::class,'advisors'])->name('advisors');
Route::get('/speakers/{year?}',[FrontController::class, 'speakers'])->where('year', '\d{4}')->name('speakers');
Route::get('/speaker/{id}',[FrontController::class, 'speakerDetail'])->name('speaker.detail');
Route::get('/gallery/{year?}', [FrontController::class, 'gallery'])->where('year', '\d{4}')->name('gallery');
// year-wise: sponsors and exhibitors on one page, and each year's event schedule
Route::get('/sponsors/{year?}', [FrontController::class, 'sponsors'])->where('year', '\d{4}')->name('sponsors');
Route::get('/schedule/{year?}', [FrontController::class, 'schedule'])->where('year', '\d{4}')->name('schedule');

// disabled: grievence(), grievenceForm() and jobNotification() do not exist in FrontController
// Route::get('/grievence', [FrontController::class, 'grievence'])->name('grievence');
// Route::post('/grievence', [FrontController::class, 'grievenceForm'])->name('grievence.form');
// Route::post('/job-notification', [FrontController::class, 'jobNotification'])->name('job.notification');

Route::post('book-ticket', [FrontController::class, 'bookTicket'])->middleware('throttle:10,1')->name('book.ticket');
Route::get('legathon',[FrontController::class,'legathan'])->name('legathan');



// Route::get('/generate-sitemap', function() {
//     $exitCode = Artisan::call('sitemap:generate');
//     return "sitemap generated";
// });
