<?php

use App\Http\Controllers\Backend\ActivitiesAttributesController;
use App\Http\Controllers\Backend\ActivitiesAttributesTermController;
use App\Http\Controllers\Backend\ActivitiesController;
use App\Http\Controllers\Backend\ActivitiesFacilitiesController;
use App\Http\Controllers\Backend\ActivitiesTransportsController;
use App\Http\Controllers\Backend\AdvertisementController;
use App\Http\Controllers\Backend\AgentController;
use App\Http\Controllers\Backend\BlogCategoryController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\BranchController;
use App\Http\Controllers\Backend\CityController;
use App\Http\Controllers\Backend\CountryController;
use App\Http\Controllers\Backend\currencyController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\DestinationController;
use App\Http\Controllers\Backend\HotelAttributesController;
use App\Http\Controllers\Backend\HotelAttributesTermsController;
use App\Http\Controllers\Backend\HotelController;
use App\Http\Controllers\Backend\StaffController;
use App\Http\Controllers\Backend\StateController;
use App\Http\Controllers\Backend\TourAttributesController;
use App\Http\Controllers\Backend\TourAttributesTermsController;
use App\Http\Controllers\Backend\TourCategoryController;
use App\Http\Controllers\Backend\TourController;
use App\Http\Controllers\Backend\TransportAttributsController;
use App\Http\Controllers\Backend\TransportAttributsTermsController;
use App\Http\Controllers\Backend\TransportController;
use App\Http\Controllers\Backend\VisaCategoryController;
use App\Http\Controllers\Backend\VisaController;
use App\Models\ActivitiesFacilities;
use App\Models\HotelAttributes;
use App\Models\TourCategory;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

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

Route::get('clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('optimize');
    Artisan::call('route:cache');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('config:cache');

    return '<!DOCTYPE html>
<html>
<head>
    <title>Cache Cleared</title>
    <meta http-equiv="refresh" content="2;url=/">
</head>
<body style="font-family: Arial; text-align: center; padding: 50px;">
    <h1 style="color: #4CAF50;">✓ Cache cleared successfully!</h1>
    <p>Redirecting to homepage...</p>
</body>
</html>';
});


Route::middleware(['auth:web'])->group(function () {


    Route::get('/', [\App\Http\Controllers\Backend\DashboardController::class, 'index']);
    Route::get('login', [\App\Http\Controllers\Backend\DashboardController::class, 'login'])->name('login');
});

Route::get('/language/{lang}', function ($lang) {
    session(['lang' => $lang]);

    return redirect()->back();
})->name('change.language');
Route::get('assign-branch', [\App\Http\Controllers\Backend\DashboardController::class, 'assign_branch'])->name('admin.branch.assign');
Route::post('assign_branch', [\App\Http\Controllers\Backend\DashboardController::class, 'update_branch'])->name('admin.branch.assign.update');
Route::prefix('admin')->group(function () {

    Route::get('login', [\App\Http\Controllers\Backend\DashboardController::class, 'login'])->name('admin.login');
    Route::post('login', [\App\Http\Controllers\Backend\DashboardController::class, 'doLogin']);

    Route::middleware(['auth:web'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Backend\DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('logout', [\App\Http\Controllers\Backend\DashboardController::class, 'logout'])->name('admin.logout');
        //users
        Route::prefix('employee')->group(function () {
            Route::get('/', [\App\Http\Controllers\Backend\UserController::class, 'index'])->name('admin.user');
            Route::get('data', [\App\Http\Controllers\Backend\UserController::class, 'getData'])->name('admin.user.data');
            Route::get('create', [\App\Http\Controllers\Backend\UserController::class, 'create'])->name('admin.user.create');
            Route::post('create', [\App\Http\Controllers\Backend\UserController::class, 'store']);
            Route::get('edit/{id}', [\App\Http\Controllers\Backend\UserController::class, 'edit'])->name('admin.user.edit');
            Route::post('edit/{id}', [\App\Http\Controllers\Backend\UserController::class, 'update']);
            Route::post('delete', [\App\Http\Controllers\Backend\UserController::class, 'delete'])->name('admin.user.delete');

            Route::get('profile', [\App\Http\Controllers\Backend\UserController::class, 'profile'])->name('admin.user.profile');
            Route::post('profile/{id}', [\App\Http\Controllers\Backend\UserController::class, 'profileUpdate'])->name('profile.update');
        });
        Route::post('/user/toggle-status', [\App\Http\Controllers\Backend\UserController::class, 'toggleStatus'])->name('user.toggleStatus');
        Route::get('profile-edit/{id}', [\App\Http\Controllers\Backend\UserController::class, 'Profile_edit'])->name('admin.user.profile.edit');
        Route::get('get-designation/{id}', [\App\Http\Controllers\Backend\UserController::class, 'getDesignation']);

        //Roles
        Route::prefix('roles')->group(function () {
            Route::get('/', [\App\Http\Controllers\Backend\RoleController::class, 'index'])->name('admin.role');
            Route::get('data', [\App\Http\Controllers\Backend\RoleController::class, 'getData'])->name('admin.role.data');
            Route::get('create', [\App\Http\Controllers\Backend\RoleController::class, 'create'])->name('admin.role.create');
            Route::post('create', [\App\Http\Controllers\Backend\RoleController::class, 'store']);
            Route::get('edit/{id}', [\App\Http\Controllers\Backend\RoleController::class, 'edit'])->name('admin.role.edit');
            Route::post('edit/{id}', [\App\Http\Controllers\Backend\RoleController::class, 'update']);
            Route::get('delete/{id}', [\App\Http\Controllers\Backend\RoleController::class, 'delete'])->name('admin.role.delete');
            Route::get('permissions', [\App\Http\Controllers\Backend\RoleController::class, 'permissions'])->name('admin.role.permissions');
        });



        Route::get('branch', [BranchController::class, 'index'])->name('branch.index');
        Route::get('branch/getdata', [BranchController::class, 'getdata'])->name('branch.getdata');
        Route::get('branch/create', [BranchController::class, 'create'])->name('branch.create');
        Route::post('branch/store', [BranchController::class, 'store'])->name('branch.store');
        Route::delete('branch/distroy/{id}', [BranchController::class, 'distroy'])->name('branch.distroy');
        Route::get('branch/edit/{id}', [BranchController::class, 'edit'])->name('branch.edit');
        Route::put('branch/update/{id}', [BranchController::class, 'update'])->name('branch.update');
        Route::post('/branch/toggle-status', [BranchController::class, 'toggleStatus'])->name('branch.toggleStatus');


        Route::get('destination', [DestinationController::class, 'index'])->name('destination.index');
        Route::get('destination/getdata', [DestinationController::class, 'getdata'])->name('destination.getdata');
        Route::get('destination/create', [DestinationController::class, 'create'])->name('destination.create');
        Route::post('destination/store', [DestinationController::class, 'store'])->name('destination.store');
        Route::delete('destination/distroy/{id}', [DestinationController::class, 'distroy'])->name('destination.distroy');
        Route::get('destination/edit/{id}', [DestinationController::class, 'edit'])->name('destination.edit');
        Route::put('destination/update/{id}', [DestinationController::class, 'update'])->name('destination.update');
        Route::post('/destination/toggle-status', [DestinationController::class, 'toggleStatus'])->name('destination.toggleStatus');
        Route::post('/destination/image/delete', [DestinationController::class, 'deleteImage'])
            ->name('destination.image.delete');

        Route::get('hotel', [HotelController::class, 'index'])->name('hotel.index');
        Route::get('hotel/getdata', [HotelController::class, 'getdata'])->name('hotel.getdata');
        Route::get('hotel/create', [HotelController::class, 'create'])->name('hotel.create');
        Route::post('hotel/store', [HotelController::class, 'store'])->name('hotel.store');
        Route::delete('hotel/distroy/{id}', [HotelController::class, 'distroy'])->name('hotel.distroy');
        Route::get('hotel/edit/{id}', [HotelController::class, 'edit'])->name('hotel.edit');
        Route::put('hotel/update/{id}', [HotelController::class, 'update'])->name('hotel.update');
        Route::post('/hotel/toggle-status', [HotelController::class, 'toggleStatus'])->name('hotel.toggleStatus');
        Route::post('/hotel/image/delete', [HotelController::class, 'deleteImage'])
            ->name('hotel.image.delete');


        Route::get('activities', [ActivitiesController::class, 'index'])->name('activities.index');
        Route::get('activities/getdata', [ActivitiesController::class, 'getdata'])->name('activities.getdata');
        Route::get('activities/create', [ActivitiesController::class, 'create'])->name('activities.create');
        Route::post('activities/store', [ActivitiesController::class, 'store'])->name('activities.store');
        Route::delete('activities/distroy/{id}', [ActivitiesController::class, 'distroy'])->name('activities.distroy');
        Route::get('activities/edit/{id}', [ActivitiesController::class, 'edit'])->name('activities.edit');
        Route::put('activities/update/{id}', [ActivitiesController::class, 'update'])->name('activities.update');
        Route::post('/activities/toggle-status', [ActivitiesController::class, 'toggleStatus'])->name('activities.toggleStatus');
        Route::post('/activities/image/delete', [ActivitiesController::class, 'deleteImage'])
            ->name('activities.image.delete');

        Route::get('activities-attributes', [ActivitiesAttributesController::class, 'index'])->name('activities-attributes.index');
        Route::get('activities-attributes/getdata', [ActivitiesAttributesController::class, 'getdata'])->name('activities-attributes.getdata');
        Route::get('activities-attributes/create', [ActivitiesAttributesController::class, 'create'])->name('activities-attributes.create');
        Route::post('activities-attributes/store', [ActivitiesAttributesController::class, 'store'])->name('activities-attributes.store');
        Route::delete('activities-attributes/distroy/{id}', [ActivitiesAttributesController::class, 'distroy'])->name('activities-attributes.distroy');
        Route::get('activities-attributes/edit/{id}', [ActivitiesAttributesController::class, 'edit'])->name('activities-attributes.edit');
        Route::put('activities-attributes/update/{id}', [ActivitiesAttributesController::class, 'update'])->name('activities-attributes.update');
        Route::post('/activities-attributes/toggle-status', [ActivitiesAttributesController::class, 'toggleStatus'])->name('activities-attributes.toggleStatus');

        Route::get('activities-facilities', [ActivitiesFacilitiesController::class, 'index'])->name('activities-facilities.index');
        Route::get('activities-facilities/getdata', [ActivitiesFacilitiesController::class, 'getdata'])->name('activities-facilities.getdata');
        Route::get('activities-facilities/create', [ActivitiesFacilitiesController::class, 'create'])->name('activities-facilities.create');
        Route::post('activities-facilities/store', [ActivitiesFacilitiesController::class, 'store'])->name('activities-facilities.store');
        Route::delete('activities-facilities/distroy/{id}', [ActivitiesFacilitiesController::class, 'distroy'])->name('activities-facilities.distroy');
        Route::get('activities-facilities/edit/{id}', [ActivitiesFacilitiesController::class, 'edit'])->name('activities-facilities.edit');
        Route::put('activities-facilities/update/{id}', [ActivitiesFacilitiesController::class, 'update'])->name('activities-facilities.update');
        Route::post('/activities-facilities/toggle-status', [ActivitiesFacilitiesController::class, 'toggleStatus'])->name('activities-facilities.toggleStatus');

        Route::get('activities-transports', [ActivitiesTransportsController::class, 'index'])->name('activities-transports.index');
        Route::get('activities-transports/getdata', [ActivitiesTransportsController::class, 'getdata'])->name('activities-transports.getdata');
        Route::get('activities-transports/create', [ActivitiesTransportsController::class, 'create'])->name('activities-transports.create');
        Route::post('activities-transports/store', [ActivitiesTransportsController::class, 'store'])->name('activities-transports.store');
        Route::delete('activities-transports/distroy/{id}', [ActivitiesTransportsController::class, 'distroy'])->name('activities-transports.distroy');
        Route::get('activities-transports/edit/{id}', [ActivitiesTransportsController::class, 'edit'])->name('activities-transports.edit');
        Route::put('activities-transports/update/{id}', [ActivitiesTransportsController::class, 'update'])->name('activities-transports.update');
        Route::post('/activities-transports/toggle-status', [ActivitiesTransportsController::class, 'toggleStatus'])->name('activities-transports.toggleStatus');

        Route::get('activities-attributes/{id}/terms', [ActivitiesAttributesTermController::class, 'index'])->name('activities-attributes-terms.index');
        Route::get('activities-attributes-terms/getdata/{id}', [ActivitiesAttributesTermController::class, 'getdata'])->name('activities-attributes-terms.getdata');
        Route::get('activities-attributes-terms/create', [ActivitiesAttributesTermController::class, 'create'])->name('activities-attributes-terms.create');
        Route::post('activities-attributes-terms/store', [ActivitiesAttributesTermController::class, 'store'])->name('activities-attributes-terms.store');
        Route::delete('activities-attributes-terms/distroy/{id}/{attributesId}', [ActivitiesAttributesTermController::class, 'distroy'])->name('activities-attributes-terms.distroy');
        Route::get('activities-attributes-terms/edit/{id}', [ActivitiesAttributesTermController::class, 'edit'])->name('activities-attributes-terms.edit');
        Route::put('activities-attributes-terms/update/{id}', [ActivitiesAttributesTermController::class, 'update'])->name('activities-attributes-terms.update');
        Route::post('/activities-attributes-terms/toggle-status', [ActivitiesAttributesTermController::class, 'toggleStatus'])->name('activities-attributes-terms.toggleStatus');

        Route::get('visa', [VisaController::class, 'index'])->name('visa.index');
        Route::get('visa/getdata', [VisaController::class, 'getdata'])->name('visa.getdata');
        Route::get('visa/create', [VisaController::class, 'create'])->name('visa.create');
        Route::post('visa/store', [VisaController::class, 'store'])->name('visa.store');
        Route::delete('visa/distroy/{id}', [VisaController::class, 'distroy'])->name('visa.distroy');
        Route::get('visa/edit/{id}', [VisaController::class, 'edit'])->name('visa.edit');
        Route::put('visa/update/{id}', [VisaController::class, 'update'])->name('visa.update');
        Route::post('/visa/toggle-status', [VisaController::class, 'toggleStatus'])->name('visa.toggleStatus');
        Route::post('/visa/image/delete', [VisaController::class, 'deleteImage'])
            ->name('visa.image.delete');

        Route::get('advertisement', [AdvertisementController::class, 'index'])->name('advertisement.index');
        Route::get('advertisement/getdata', [AdvertisementController::class, 'getdata'])->name('advertisement.getdata');
        Route::get('advertisement/create', [AdvertisementController::class, 'create'])->name('advertisement.create');
        Route::post('advertisement/store', [AdvertisementController::class, 'store'])->name('advertisement.store');
        Route::delete('advertisement/distroy/{id}', [AdvertisementController::class, 'distroy'])->name('advertisement.distroy');
        Route::get('advertisement/edit/{id}', [AdvertisementController::class, 'edit'])->name('advertisement.edit');
        Route::put('advertisement/update/{id}', [AdvertisementController::class, 'update'])->name('advertisement.update');
        Route::post('/advertisement/toggle-status', [AdvertisementController::class, 'toggleStatus'])->name('advertisement.toggleStatus');

        Route::get('visa-category', [VisaCategoryController::class, 'index'])->name('visa-category.index');
        Route::get('visa-category/getdata', [VisaCategoryController::class, 'getdata'])->name('visa-category.getdata');
        Route::get('visa-category/create', [VisaCategoryController::class, 'create'])->name('visa-category.create');
        Route::post('visa-category/store', [VisaCategoryController::class, 'store'])->name('visa-category.store');
        Route::delete('visa-category/distroy/{id}', [VisaCategoryController::class, 'distroy'])->name('visa-category.distroy');
        Route::get('visa-category/edit/{id}', [VisaCategoryController::class, 'edit'])->name('visa-category.edit');
        Route::put('visa-category/update/{id}', [VisaCategoryController::class, 'update'])->name('visa-category.update');
        Route::post('/visa-category/toggle-status', [VisaCategoryController::class, 'toggleStatus'])->name('visa-category.toggleStatus');

        Route::get('tour', [TourController::class, 'index'])->name('tour.index');
        Route::get('tour/getdata', [TourController::class, 'getdata'])->name('tour.getdata');
        Route::get('tour/create', [TourController::class, 'create'])->name('tour.create');
        Route::post('tour/store', [TourController::class, 'store'])->name('tour.store');
        Route::delete('tour/distroy/{id}', [TourController::class, 'distroy'])->name('tour.distroy');
        Route::get('tour/edit/{id}', [TourController::class, 'edit'])->name('tour.edit');
        Route::put('tour/update/{id}', [TourController::class, 'update'])->name('tour.update');
        Route::post('/tour/toggle-status', [TourController::class, 'toggleStatus'])->name('tour.toggleStatus');
        Route::post('/tour/image/delete', [TourController::class, 'deleteImage'])
            ->name('tour.image.delete');




        Route::get('tour-category', [TourCategoryController::class, 'index'])->name('tour-category.index');
        Route::get('tour-category/getdata', [TourCategoryController::class, 'getdata'])->name('tour-category.getdata');
        Route::get('tour-category/create', [TourCategoryController::class, 'create'])->name('tour-category.create');
        Route::post('tour-category/store', [TourCategoryController::class, 'store'])->name('tour-category.store');
        Route::delete('tour-category/distroy/{id}', [TourCategoryController::class, 'distroy'])->name('tour-category.distroy');
        Route::get('tour-category/edit/{id}', [TourCategoryController::class, 'edit'])->name('tour-category.edit');
        Route::put('tour-category/update/{id}', [TourCategoryController::class, 'update'])->name('tour-category.update');
        Route::post('/tour-category/toggle-status', [TourCategoryController::class, 'toggleStatus'])->name('tour-category.toggleStatus');

        Route::get('tour-attributes', [TourAttributesController::class, 'index'])->name('tour-attributes.index');
        Route::get('tour-attributes/getdata', [TourAttributesController::class, 'getdata'])->name('tour-attributes.getdata');
        Route::get('tour-attributes/create', [TourAttributesController::class, 'create'])->name('tour-attributes.create');
        Route::post('tour-attributes/store', [TourAttributesController::class, 'store'])->name('tour-attributes.store');
        Route::delete('tour-attributes/distroy/{id}', [TourAttributesController::class, 'distroy'])->name('tour-attributes.distroy');
        Route::get('tour-attributes/edit/{id}', [TourAttributesController::class, 'edit'])->name('tour-attributes.edit');
        Route::put('tour-attributes/update/{id}', [TourAttributesController::class, 'update'])->name('tour-attributes.update');
        Route::post('/tour-attributes/toggle-status', [TourAttributesController::class, 'toggleStatus'])->name('tour-attributes.toggleStatus');

        Route::get('tour-attributes/{id}/terms', [TourAttributesTermsController::class, 'index'])->name('tour-attributes-terms.index');
        Route::get('tour-attributes-terms/getdata/{id}', [TourAttributesTermsController::class, 'getdata'])->name('tour-attributes-terms.getdata');
        Route::get('tour-attributes-terms/create', [TourAttributesTermsController::class, 'create'])->name('tour-attributes-terms.create');
        Route::post('tour-attributes-terms/store', [TourAttributesTermsController::class, 'store'])->name('tour-attributes-terms.store');
        Route::delete('tour-attributes-terms/distroy/{id}/{attributesId}', [TourAttributesTermsController::class, 'distroy'])->name('tour-attributes-terms.distroy');
        Route::get('tour-attributes-terms/edit/{id}', [TourAttributesTermsController::class, 'edit'])->name('tour-attributes-terms.edit');
        Route::put('tour-attributes-terms/update/{id}', [TourAttributesTermsController::class, 'update'])->name('tour-attributes-terms.update');
        Route::post('/tour-attributes-terms/toggle-status', [TourAttributesTermsController::class, 'toggleStatus'])->name('tour-attributes-terms.toggleStatus');


        Route::get('transport-attributes', [TransportAttributsController::class, 'index'])->name('transport-attributes.index');
        Route::get('transport-attributes/getdata', [TransportAttributsController::class, 'getdata'])->name('transport-attributes.getdata');
        Route::get('transport-attributes/create', [TransportAttributsController::class, 'create'])->name('transport-attributes.create');
        Route::post('transport-attributes/store', [TransportAttributsController::class, 'store'])->name('transport-attributes.store');
        Route::delete('transport-attributes/distroy/{id}', [TransportAttributsController::class, 'distroy'])->name('transport-attributes.distroy');
        Route::get('transport-attributes/edit/{id}', [TransportAttributsController::class, 'edit'])->name('transport-attributes.edit');
        Route::put('transport-attributes/update/{id}', [TransportAttributsController::class, 'update'])->name('transport-attributes.update');
        Route::post('/transport-attributes/toggle-status', [TransportAttributsController::class, 'toggleStatus'])->name('transport-attributes.toggleStatus');

        Route::get('transport-attributes/{id}/terms', [TransportAttributsTermsController::class, 'index'])->name('transport-attributes-terms.index');
        Route::get('transport-attributes-terms/getdata/{id}', [TransportAttributsTermsController::class, 'getdata'])->name('transport-attributes-terms.getdata');
        Route::get('transport-attributes-terms/create', [TransportAttributsTermsController::class, 'create'])->name('transport-attributes-terms.create');
        Route::post('transport-attributes-terms/store', [TransportAttributsTermsController::class, 'store'])->name('transport-attributes-terms.store');
        Route::delete('transport-attributes-terms/distroy/{id}/{attributesId}', [TransportAttributsTermsController::class, 'distroy'])->name('transport-attributes-terms.distroy');
        Route::get('transport-attributes-terms/edit/{id}', [TransportAttributsTermsController::class, 'edit'])->name('transport-attributes-terms.edit');
        Route::put('transport-attributes-terms/update/{id}', [TransportAttributsTermsController::class, 'update'])->name('transport-attributes-terms.update');
        Route::post('/transport-attributes-terms/toggle-status', [TransportAttributsTermsController::class, 'toggleStatus'])->name('transport-attributes-terms.toggleStatus');

        Route::get('transport', [TransportController::class, 'index'])->name('transport.index');
        Route::get('transport/getdata', [TransportController::class, 'getdata'])->name('transport.getdata');
        Route::get('transport/create', [TransportController::class, 'create'])->name('transport.create');
        Route::post('transport/store', [TransportController::class, 'store'])->name('transport.store');
        Route::delete('transport/distroy/{id}', [TransportController::class, 'distroy'])->name('transport.distroy');
        Route::get('transport/edit/{id}', [TransportController::class, 'edit'])->name('transport.edit');
        Route::put('transport/update/{id}', [TransportController::class, 'update'])->name('transport.update');
        Route::post('/transport/toggle-status', [TransportController::class, 'toggleStatus'])->name('transport.toggleStatus');
        Route::post('/transport/image/delete', [TransportController::class, 'deleteImage'])
            ->name('transport.image.delete');

        Route::get('country', [CountryController::class, 'index'])->name('country.index');
        Route::get('country/getdata', [CountryController::class, 'getdata'])->name('country.getdata');
        Route::get('country/create', [CountryController::class, 'create'])->name('country.create');
        Route::post('country/store', [CountryController::class, 'store'])->name('country.store');
        Route::delete('country/distroy/{id}', [CountryController::class, 'distroy'])->name('country.distroy');
        Route::get('country/edit/{id}', [CountryController::class, 'edit'])->name('country.edit');
        Route::put('country/update/{id}', [CountryController::class, 'update'])->name('country.update');
        Route::post('/country/toggle-status', [CountryController::class, 'toggleStatus'])->name('country.toggleStatus');

        Route::get('city', [CityController::class, 'index'])->name('city.index');
        Route::get('city/getdata', [CityController::class, 'getdata'])->name('city.getdata');
        Route::get('city/create', [CityController::class, 'create'])->name('city.create');
        Route::post('city/store', [CityController::class, 'store'])->name('city.store');
        Route::delete('city/distroy/{id}', [CityController::class, 'distroy'])->name('city.distroy');
        Route::get('city/edit/{id}', [CityController::class, 'edit'])->name('city.edit');
        Route::put('city/update/{id}', [CityController::class, 'update'])->name('city.update');
        Route::post('/city/toggle-status', [CityController::class, 'toggleStatus'])->name('city.toggleStatus');


        Route::get('state', [StateController::class, 'index'])->name('state.index');
        Route::get('state/getdata', [StateController::class, 'getdata'])->name('state.getdata');
        Route::get('state/create', [StateController::class, 'create'])->name('state.create');
        Route::post('state/store', [StateController::class, 'store'])->name('state.store');
        Route::delete('state/distroy/{id}', [StateController::class, 'distroy'])->name('state.distroy');
        Route::get('state/edit/{id}', [StateController::class, 'edit'])->name('state.edit');
        Route::put('state/update/{id}', [StateController::class, 'update'])->name('state.update');
        Route::post('/state/toggle-status', [StateController::class, 'toggleStatus'])->name('state.toggleStatus');
        Route::get('get-state/{id}', [StateController::class, 'getStatesByCountryId']);


        Route::get('hotels-attributes', [HotelAttributesController::class, 'index'])->name('hotels-attributes.index');
        Route::get('hotels-attributes/getdata', [HotelAttributesController::class, 'getdata'])->name('hotels-attributes.getdata');
        Route::get('hotels-attributes/create', [HotelAttributesController::class, 'create'])->name('hotels-attributes.create');
        Route::post('hotels-attributes/store', [HotelAttributesController::class, 'store'])->name('hotels-attributes.store');
        Route::delete('hotels-attributes/distroy/{id}', [HotelAttributesController::class, 'distroy'])->name('hotels-attributes.distroy');
        Route::get('hotels-attributes/edit/{id}', [HotelAttributesController::class, 'edit'])->name('hotels-attributes.edit');
        Route::put('hotels-attributes/update/{id}', [HotelAttributesController::class, 'update'])->name('hotels-attributes.update');
        Route::post('/hotels-attributes/toggle-status', [HotelAttributesController::class, 'toggleStatus'])->name('hotels-attributes.toggleStatus');

        Route::get('hotels-attributes/{id}/terms', [HotelAttributesTermsController::class, 'index'])->name('hotels-attributes-terms.index');
        Route::get('hotels-attributes-terms/getdata/{id}', [HotelAttributesTermsController::class, 'getdata'])->name('hotels-attributes-terms.getdata');
        Route::get('hotels-attributes-terms/create', [HotelAttributesTermsController::class, 'create'])->name('hotels-attributes-terms.create');
        Route::post('hotels-attributes-terms/store', [HotelAttributesTermsController::class, 'store'])->name('hotels-attributes-terms.store');
        Route::delete('hotels-attributes-terms/distroy/{id}/{attributesId}', [HotelAttributesTermsController::class, 'distroy'])->name('hotels-attributes-terms.distroy');
        Route::get('hotels-attributes-terms/edit/{id}', [HotelAttributesTermsController::class, 'edit'])->name('hotels-attributes-terms.edit');
        Route::put('hotels-attributes-terms/update/{id}', [HotelAttributesTermsController::class, 'update'])->name('hotels-attributes-terms.update');
        Route::post('/hotels-attributes-terms/toggle-status', [HotelAttributesTermsController::class, 'toggleStatus'])->name('hotels-attributes-terms.toggleStatus');

        Route::get('blog-category', [BlogCategoryController::class, 'index'])->name('blog-category.index');
        Route::get('blog-category/getdata', [BlogCategoryController::class, 'getdata'])->name('blog-category.getdata');
        Route::get('blog-category/create', [BlogCategoryController::class, 'create'])->name('blog-category.create');
        Route::post('blog-category/store', [BlogCategoryController::class, 'store'])->name('blog-category.store');
        Route::delete('blog-category/distroy/{id}', [BlogCategoryController::class, 'distroy'])->name('blog-category.distroy');
        Route::get('blog-category/edit/{id}', [BlogCategoryController::class, 'edit'])->name('blog-category.edit');
        Route::put('blog-category/update/{id}', [BlogCategoryController::class, 'update'])->name('blog-category.update');
        Route::post('/blog-category/toggle-status', [BlogCategoryController::class, 'toggleStatus'])->name('blog-category.toggleStatus');

        Route::get('customer', [CustomerController::class, 'index'])->name('customer.index');
        Route::get('customer/getdata', [CustomerController::class, 'getdata'])->name('customer.getdata');
        Route::get('customer/create', [CustomerController::class, 'create'])->name('customer.create');
        Route::post('customer/store', [CustomerController::class, 'store'])->name('customer.store');
        Route::delete('customer/distroy/{id}', [CustomerController::class, 'distroy'])->name('customer.distroy');
        Route::get('customer/edit/{id}', [CustomerController::class, 'edit'])->name('customer.edit');
        Route::put('customer/update/{id}', [CustomerController::class, 'update'])->name('customer.update');
        Route::post('/customer/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customer.toggleStatus');
        Route::get('/get-city-by-country/{id}', [CustomerController::class, 'getCityByCountry']);
        Route::get('/get-city-by-state/{country_id}/{state_id}', [CustomerController::class, 'getCityByState']);
        Route::get('customer/show/{id}', [CustomerController::class, 'show'])->name('customer.show');


        Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
        Route::get('staff/getdata', [StaffController::class, 'getdata'])->name('staff.getdata');
        Route::get('staff/create', [StaffController::class, 'create'])->name('staff.create');
        Route::post('staff/store', [StaffController::class, 'store'])->name('staff.store');
        Route::delete('staff/distroy/{id}', [StaffController::class, 'distroy'])->name('staff.distroy');
        Route::get('staff/edit/{id}', [StaffController::class, 'edit'])->name('staff.edit');
        Route::put('staff/update/{id}', [StaffController::class, 'update'])->name('staff.update');
        Route::post('/staff/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggleStatus');
        Route::get('staff/show/{id}', [StaffController::class, 'show'])->name('staff.show');

        Route::get('agent', [AgentController::class, 'index'])->name('agent.index');
        Route::get('agent/getdata', [AgentController::class, 'getdata'])->name('agent.getdata');
        Route::get('agent/create', [AgentController::class, 'create'])->name('agent.create');
        Route::post('agent/store', [AgentController::class, 'store'])->name('agent.store');
        Route::delete('agent/distroy/{id}', [AgentController::class, 'distroy'])->name('agent.distroy');
        Route::get('agent/edit/{id}', [AgentController::class, 'edit'])->name('agent.edit');
        Route::put('agent/update/{id}', [AgentController::class, 'update'])->name('agent.update');
        Route::post('/agent/toggle-status', [AgentController::class, 'toggleStatus'])->name('agent.toggleStatus');
        Route::get('agent/show/{id}', [AgentController::class, 'show'])->name('agent.show');

        Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('blog/getdata', [BlogController::class, 'getdata'])->name('blog.getdata');
        Route::get('blog/create', [BlogController::class, 'create'])->name('blog.create');
        Route::post('blog/store', [BlogController::class, 'store'])->name('blog.store');
        Route::delete('blog/distroy/{id}', [BlogController::class, 'distroy'])->name('blog.distroy');
        Route::get('blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
        Route::put('blog/update/{id}', [BlogController::class, 'update'])->name('blog.update');
        Route::post('/blog/toggle-status', [BlogController::class, 'toggleStatus'])->name('blog.toggleStatus');

        Route::get('currency', [currencyController::class, 'index'])->name('currency.index');
        Route::get('currency/getdata', [currencyController::class, 'getdata'])->name('currency.getdata');
        Route::get('currency/create', [currencyController::class, 'create'])->name('currency.create');
        Route::post('currency/store', [currencyController::class, 'store'])->name('currency.store');
        Route::delete('currency/distroy/{id}', [currencyController::class, 'distroy'])->name('currency.distroy');
        Route::get('currency/edit/{id}', [currencyController::class, 'edit'])->name('currency.edit');
        Route::put('currency/update/{id}', [currencyController::class, 'update'])->name('currency.update');
        Route::post('/currency/toggle-status', [currencyController::class, 'toggleStatus'])->name('currency.toggleStatus');

        //settings
        Route::prefix('settings')->group(function () {
            Route::get('general', [\App\Http\Controllers\Backend\SettingController::class, 'generalSetting'])->name('admin.setting.general');
            Route::post('general', [\App\Http\Controllers\Backend\SettingController::class, 'generalSettingUpdate']);
            Route::get('slider', [\App\Http\Controllers\Backend\SettingController::class, 'slider'])->name('admin.setting.slider');
            Route::post('slider', [\App\Http\Controllers\Backend\SettingController::class, 'sliderUpdate']);
        });
    });
});