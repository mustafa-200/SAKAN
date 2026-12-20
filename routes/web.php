<?php

use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\DashboardAdvertisementController;
use App\Http\Controllers\DashboardInspectionController;
use App\Http\Controllers\DashboardRevenueController;
use App\Http\Controllers\DashboardServiceProviderController;
use App\Http\Controllers\HomeServiceController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\BookingRequestController;
use App\Http\Controllers\ContentReportController;
use App\Http\Controllers\DashboardReportController;
use App\Http\Controllers\DashboardSettingsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardBookingRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\ManageExtraController;
use App\Http\Controllers\MyPlansController;
use App\Http\Controllers\ParentsController;
use App\Http\Controllers\ShortStayController;
use App\Http\Controllers\VacantBedController;
use App\Http\Controllers\VideoTourController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PropertyReviewController;
use App\Http\Controllers\RoommateController;
use App\Http\Controllers\OwnerPropertyController;
use App\Http\Controllers\OwnerRequestController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::controller(ThemeController::class)->name('theme.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/services', 'services')->name('services');
    Route::get('/service-details/{id}', 'serviceDetails')->name('service-details');
    Route::get('/properties', 'properties')->name('properties');
    Route::get('/Property-details/{id}', 'PropertyDetails')->name('Property-details');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact/store', 'store')->name('contact.store');
});

// سرير فاضي، وهتفضى قريب، وليالي الامتحانات، وصفحة الأهالي من غير حساب
Route::get('/beds', [VacantBedController::class, 'index'])->name('beds.index');
Route::get('/soon-vacant', [HandoverController::class, 'index'])->name('handover.index');
Route::get('/exam-nights', [ShortStayController::class, 'index'])->name('short-stays.index');
Route::get('/properties/{id}/parents', [ParentsController::class, 'show'])->name('parents.show');

// إعلانات وعروض طلبة، وخدمات بعد السكن. الطالب والمالك ببلاش:
// المعلن ومقدم الخدمة هم اللي عليهم حساب، ومن غير دفع إلكتروني
Route::get('/student-offers', [AdvertisementController::class, 'offers'])->name('offers.index');
Route::get('/ads/{advertisement}/click', [AdvertisementController::class, 'click'])->name('ads.click');
Route::get('/home-services', [HomeServiceController::class, 'index'])->name('home-services.index');

// مساعد سكني: بحث بالكلام للزائر والطالب، بحد معقول ضد الإغراق
Route::middleware('throttle:30,1')->group(function () {
    Route::post('/assistant/message', [AssistantController::class, 'message'])->name('assistant.message');
    Route::delete('/assistant/conversation', [AssistantController::class, 'clear'])->name('assistant.clear');
});

// أي مستخدم داخل بحسابه: ملفه الشخصي ومفضلته وطلباته
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // صورة صاحب الحساب نفسه بس، من غير رقم مستخدم في الرابط
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');

    Route::get('/my/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/properties/{property}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    Route::get('/my/requests', [BookingRequestController::class, 'index'])->name('booking-requests.index');
    Route::post('/properties/{property}/booking-requests', [BookingRequestController::class, 'store'])->name('booking-requests.store');

    Route::get('/my/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/my/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/my/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::post('/properties/{property}/reviews', [PropertyReviewController::class, 'store'])->name('reviews.store');

    // بلاغ عن شقة أو سرير أو تقييم، للمسجلين بس وبحد معقول ضد الإغراق
    Route::middleware('throttle:10,1')
        ->post('/reports/{type}/{id}', [ContentReportController::class, 'store'])
        ->whereIn('type', ['property', 'bed', 'review'])->whereNumber('id')
        ->name('reports.store');
    Route::delete('/reviews/{review}', [PropertyReviewController::class, 'destroy'])->name('reviews.destroy');

    // شريك السكن للمسجلين بس، وملفات الطلبة ما تظهرش للزائر
    Route::get('/roommates', [RoommateController::class, 'index'])->name('roommates.index');
    Route::post('/roommates/profile', [RoommateController::class, 'store'])->name('roommates.store');
    Route::delete('/roommates/profile', [RoommateController::class, 'destroy'])->name('roommates.destroy');

    Route::post('/beds', [VacantBedController::class, 'store'])->name('beds.store');
    Route::post('/beds/{bed}/interest', [VacantBedController::class, 'interest'])->name('beds.interest');
    Route::post('/properties/{property}/handover-interest', [HandoverController::class, 'interest'])->name('handover.interest');
    Route::post('/properties/{property}/vacant-from', [HandoverController::class, 'announce'])->name('handover.announce');
    Route::get('/properties/{property}/video-tour', [VideoTourController::class, 'create'])->name('video-tours.create');
    Route::post('/properties/{property}/video-tour', [VideoTourController::class, 'store'])->name('video-tours.store');
    Route::post('/properties/{property}/short-stays', [ShortStayController::class, 'store'])->name('short-stays.store');

    Route::post('/home-services/{provider}/requests', [HomeServiceController::class, 'store'])->name('home-services.store');
    Route::get('/properties/{property}/inspection', [InspectionController::class, 'create'])->name('inspections.create');
    Route::post('/properties/{property}/inspection', [InspectionController::class, 'store'])->name('inspections.store');
    Route::get('/my/inspections', [InspectionController::class, 'index'])->name('inspections.index');
    Route::get('/my/inspections/{inspection}', [InspectionController::class, 'show'])->name('inspections.show');
    Route::get('/my/inspections/{inspection}/images/{index}', [InspectionController::class, 'image'])->name('inspections.image')->whereNumber('index');

    Route::get('/my/plans', [MyPlansController::class, 'index'])->name('plans.index');
    Route::get('/manage/extra-requests', [ManageExtraController::class, 'index'])->name('manage.extra.index');
    Route::patch('/manage/extra-requests/{type}/{id}', [ManageExtraController::class, 'update'])->name('manage.extra.update');
});

// المالك المربوط بحساب: شققه هو وطلباتها بس
Route::middleware(['auth', 'is_owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/properties', [OwnerPropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/create', [OwnerPropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [OwnerPropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{id}/edit', [OwnerPropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{id}', [OwnerPropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{id}', [OwnerPropertyController::class, 'destroy'])->name('properties.destroy');

    Route::get('/requests', [OwnerRequestController::class, 'index'])->name('requests.index');
    Route::patch('/requests/{id}', [OwnerRequestController::class, 'update'])->name('requests.update');
});

Route::middleware(['auth', 'verified', 'is_admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/properties', [DashboardController::class, 'properties'])->name('properties');
    Route::get('/dashboard/properties/create', [DashboardController::class, 'createProperty'])->name('dashboard.properties.create');
    Route::post('/dashboard/properties', [DashboardController::class, 'storeProperty'])->name('dashboard.properties.store');
    Route::get('/dashboard/properties/{id}/edit', [DashboardController::class, 'editProperty'])->name('dashboard.properties.edit');
    Route::put('/dashboard/properties/{id}', [DashboardController::class, 'updateProperty'])->name('dashboard.properties.update');
    Route::delete('/dashboard/properties/{id}', [DashboardController::class, 'destroyProperty'])->name('dashboard.properties.destroy');
    Route::delete('/dashboard/property/image/{id}', [DashboardController::class, 'deleteImage'])->name('dashboard.property.image.delete');

    Route::get('/dashboard/booking-requests', [DashboardBookingRequestController::class, 'index'])->name('dashboard.booking-requests.index');
    Route::patch('/dashboard/booking-requests/{id}', [DashboardBookingRequestController::class, 'update'])->name('dashboard.booking-requests.update');

    Route::resource('/dashboard/services', ServiceController::class)->names('services');
    Route::resource('/dashboard/places', PlaceController::class)->names('places');
    Route::resource('/dashboard/owners', OwnerController::class)->names('owners');

    // مصادر الدخل: إعلانات، ومقدمو خدمة وعمولاتهم، ومعاينات موثقة
    Route::get('/dashboard/revenue', [DashboardRevenueController::class, 'index'])->name('dashboard.revenue');
    Route::get('/dashboard/ads', [DashboardAdvertisementController::class, 'index'])->name('dashboard.ads.index');
    Route::get('/dashboard/ads/create', [DashboardAdvertisementController::class, 'create'])->name('dashboard.ads.create');
    Route::post('/dashboard/ads', [DashboardAdvertisementController::class, 'store'])->name('dashboard.ads.store');
    Route::get('/dashboard/ads/{ad}/edit', [DashboardAdvertisementController::class, 'edit'])->name('dashboard.ads.edit');
    Route::put('/dashboard/ads/{ad}', [DashboardAdvertisementController::class, 'update'])->name('dashboard.ads.update');
    Route::delete('/dashboard/ads/{ad}', [DashboardAdvertisementController::class, 'destroy'])->name('dashboard.ads.destroy');

    Route::get('/dashboard/providers', [DashboardServiceProviderController::class, 'index'])->name('dashboard.providers.index');
    Route::get('/dashboard/providers/create', [DashboardServiceProviderController::class, 'create'])->name('dashboard.providers.create');
    Route::post('/dashboard/providers', [DashboardServiceProviderController::class, 'store'])->name('dashboard.providers.store');
    Route::get('/dashboard/providers/{provider}/edit', [DashboardServiceProviderController::class, 'edit'])->name('dashboard.providers.edit');
    Route::put('/dashboard/providers/{provider}', [DashboardServiceProviderController::class, 'update'])->name('dashboard.providers.update');
    Route::delete('/dashboard/providers/{provider}', [DashboardServiceProviderController::class, 'destroy'])->name('dashboard.providers.destroy');
    Route::get('/dashboard/service-requests', [DashboardServiceProviderController::class, 'requests'])->name('dashboard.service-requests.index');
    Route::patch('/dashboard/service-requests/{serviceRequest}', [DashboardServiceProviderController::class, 'updateRequest'])->name('dashboard.service-requests.update');

    Route::get('/dashboard/inspections', [DashboardInspectionController::class, 'index'])->name('dashboard.inspections.index');
    Route::get('/dashboard/inspections/{inspection}/edit', [DashboardInspectionController::class, 'edit'])->name('dashboard.inspections.edit');
    Route::put('/dashboard/inspections/{inspection}', [DashboardInspectionController::class, 'update'])->name('dashboard.inspections.update');

    // البلاغات والمراجعة اللاحقة، وإعدادات الموقع
    Route::get('/dashboard/reports', [DashboardReportController::class, 'index'])->name('dashboard.reports.index');
    Route::patch('/dashboard/reports/{report}', [DashboardReportController::class, 'update'])->name('dashboard.reports.update');
    Route::patch('/dashboard/moderation/{type}/{id}', [DashboardReportController::class, 'moderate'])
        ->whereIn('type', ['property', 'bed', 'review'])->whereNumber('id')
        ->name('dashboard.moderation.update');

    Route::get('/dashboard/settings', [DashboardSettingsController::class, 'edit'])->name('dashboard.settings.edit');
    Route::put('/dashboard/settings', [DashboardSettingsController::class, 'update'])->name('dashboard.settings.update');

    Route::get('/dashboard/contact', [ContactController::class, 'index'])->name('contact');
    Route::patch('/dashboard/contact/{id}', [ContactController::class, 'updateStatus'])->name('contact.update');
    Route::delete('/dashboard/contact/{id}', [ContactController::class, 'destroy'])->name('contact.delete');

    // الاسم القديم user.create هو المستخدم في الصفحات، وقبل الـ resource
    // عشان كلمة create ما تتمسكش على إنها رقم مستخدم
    Route::get('/dashboard/users/create', [UserController::class, 'create'])->name('user.create');
    Route::resource('/dashboard/users', UserController::class)->except('create');
});

require __DIR__ . '/auth.php';
