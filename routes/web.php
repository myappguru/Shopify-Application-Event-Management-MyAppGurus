<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventManagementController;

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
// 	return view('welcome');
// })->middleware(['verify.shopify'])->name('home');

Route::middleware(['verify.shopify','guard'])->group(function(){
	Route::get('/', [EventManagementController::class,'apiSetup'])->name('home');
	Route::get('/customizeEmail', [EventManagementController::class, 'customizeEmail']);
	Route::post('/saveEmailCustomizations', [EventManagementController::class, 'saveEmailCustomizations']);
	Route::view('/addEvent', 'addEvent')->name('addEvent');
	Route::get('/dashboard', [EventManagementController::class,'dashboard']);
	Route::get('/allEvents', [EventManagementController::class,'allEvents'])->name('allEvents');
	Route::get('/createCategory', [EventManagementController::class,'createCategory']);
	Route::get('/allCategory', [EventManagementController::class,'allCategory']);
	Route::get('/approvedEvent', [EventManagementController::class,'approvedEvent']);
	Route::get('/pendingEvent', [EventManagementController::class,'pendingEvent']);
	Route::get('/manageTickets', [EventManagementController::class,'manageAllTickets']);
	Route::view('/guide', 'guide');
	Route::post('/addEventData', [EventManagementController::class,'addEventData']);
	Route::get('/editEvent/{id}', [EventManagementController::class,'editEvent']);
	Route::post('/addCategoryData', [EventManagementController::class,'addCategoryData']);
	Route::post('/removeCat', [EventManagementController::class,'removeCat']);
	Route::post('/editCategoryValue', [EventManagementController::class,'editCategoryValue']);
	Route::post('/approveEventForListing', [EventManagementController::class,'approveEventForListing']);
	Route::post('/rejectEventForListing', [EventManagementController::class,'rejectEventForListing']);
	Route::post('/viewEvent', [EventManagementController::class,'viewEvent']);
	Route::post('/manageEventTicket', [EventManagementController::class,'manageEventTicket']);
	Route::post('/createEventTicket', [EventManagementController::class,'createEventTicket']);
	Route::post('/deleteProduct', [EventManagementController::class,'deleteProduct']);
	Route::post('/disableProduct', [EventManagementController::class,'disableProduct']);
	Route::post('/emailRequired', [EventManagementController::class,'emailRequired']);
	Route::post('/phoneRequired', [EventManagementController::class,'phoneRequired']);
	Route::post('/hostRequired', [EventManagementController::class,'hostRequired']);
	Route::post('/categoryRequired', [EventManagementController::class,'categoryRequired']);
	Route::post('/locationRequired', [EventManagementController::class,'locationRequired']);
	Route::post('/stateRequired', [EventManagementController::class,'stateRequired']);
	Route::post('/websiteRequired', [EventManagementController::class,'websiteRequired']);
	Route::post('/imageRequired', [EventManagementController::class,'imageRequired']);
	Route::post('/videoRequired', [EventManagementController::class,'videoRequired']);
	Route::post('/descRequired', [EventManagementController::class,'descRequired']);
	Route::get('/guide-visited',[EventManagementController::class,'guideUpdate']);
	Route::get('/Integration',[EventManagementController::class,'integration_klaviyo']);
	Route::post('/klaviyo_add_api',[EventManagementController::class,'saveSettings']);	
});

Route::view('/introduction', 'guide_test');
/* Storefront Routes */
Route::get('/authuntication',[EventManagementController::class,'authuntication']);
Route::get('/deletePage',[EventManagementController::class,'deletePage']);
Route::get('/getAllEventsDataCalender/{shopiId}', [EventManagementController::class,'getAllEventsDataCalender']);
Route::get('/viewEventForFrontend/{e_id}', [EventManagementController::class,'viewEventForFrontend']);
Route::get('/allEventsForFrontend/{shopiId}', [EventManagementController::class,'allEventsForFrontend']);
Route::get('/pastEventsForFrontend/{shopiId}', [EventManagementController::class,'pastEventsForFrontend']);
Route::get('/eventIn30DaysForFrontend/{shopiId}', [EventManagementController::class,'eventIn30DaysForFrontend']);
Route::get('/upcommingEventsForFrontend/{shopiId}', [EventManagementController::class,'upcommingEventsForFrontend']);
Route::post('/addEventToSubmit/', [EventManagementController::class,'addEventToSubmit']);
Route::get('/getAllCategory/{shopId}', [EventManagementController::class,'getAllCategory']);
Route::get('/getRequiredData/{shopId}', [EventManagementController::class,'getRequiredData']);
Route::post('/search/{shopId}', [EventManagementController::class,'search']);

