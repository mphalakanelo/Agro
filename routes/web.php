<?php


use Illuminate\Support\Facades\Route;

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
Route::get('auto-complete-text','SearchController@searchAutoCompleteData')->name('searchAutoCompleteData');
Route::get('location-auto-complete-text','SearchController@locationAutoCompleteData')->name('locationAutoCompleteData');

Route::post('/subscribe','SubscriptionEmailListController@store')->name('subscribe');
//ToDo review

Route::group(['prefix' => 'enquiries' ,'as' =>  'enquiries.'], function(){
    Route::get('dataTable', 'EnquiriesController@dataTable')->name('dataTable');
    Route::get('/','EnquiriesController@index')->name('index');
    Route::get('view/{id}','EnquiriesController@view')->name('view');
});

Route::post('/enquiry-store','EnquiriesController@enquiryStore')->name('enquiryStore');
Route::get('/refresh-captcha', 'EnquiriesController@refreshCaptcha')->name('refreshCaptcha');

//ToDo review
Route::group(['prefix' => 'subscriptions' ,'as' =>  'subscriptions.'], function(){
    Route::get('/','SubscriptionEmailListController@index')->name('index');
    Route::get('dataTable', 'SubscriptionEmailListController@dataTable')->name('dataTable');
    Route::delete('delete/{id}','SubscriptionEmailListController@destroy')->name('delete');
    Route::post('update-preferences/{email}','SubscriptionEmailListController@updatePreference')->name('updatePreference');

});

/*
Search
*/
Route::get('test-search', 'SearchController@testSearch')->name('testSearch');

Route::group(['prefix' => 'search', 'as' => 'search.'], function(){
    Route::get('/{query?}/{location?}', 'SearchController@index')->name('index');
});

/*Route::get('/{query?}/{location?}', 'SearchController@search')->name('query');*/

Route::get('/','BotswanaServicesController@landingPage')->name('landingPage');
Route::get('terms-of-use','BotswanaServicesController@termsOfUsePage')->name('termsOfUsePage');
Route::get('categories','BotswanaServicesController@categoriesPage')->name('categoriesPage');
Route::get('promotions','BotswanaServicesController@promotionsPage')->name('promotionsPage');
Route::get('ministries','BotswanaServicesController@ministries')->name('ministries');
Route::get('covid-message','BotswanaServicesController@covidmessagePage')->name('covidmessagePage');
Route::get('contact-us','BotswanaServicesController@contactPage')->name('contactPage');
Route::get('practice-guide','BotswanaServicesController@ourpracticeguidePage')->name('ourpracticeguidePage');
Route::get('complience-study','BotswanaServicesController@websitecompliencestudyPage')->name('websitecompliencestudyPage');
Route::get('about-us','BotswanaServicesController@aboutUsPage')->name('aboutUsPage');
Route::get('our-people','BotswanaServicesController@ourTeamPage')->name('ourTeamPage');
Route::get('pricing-plans','BotswanaServicesController@pricingPage')->name('pricingPage');
Route::get('advert-pricing-plans','BotswanaServicesController@advertSpacePage')->name('advertPricingPage');
Route::get('privacy-policy','BotswanaServicesController@privacyPolicyPage')->name('privacyPolicyPage');
Route::get('frequently-asked-questions','BotswanaServicesController@frequentlyAskedQuestionsPage')->name('frequentlyAskedQuestionsPage');
Route::get('view/{uuid}','BotswanaServicesController@showBusinessPage')->name('showBusinessPage');
Route::get('show/{name}','BotswanaServicesController@GooglePlacesViewPlace')->name('GooglePlacesViewPlace');

/* Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth'); */

Auth::routes([
    'logout' =>false,
    'verify' => false,
    'reset' => false,
]);


Route::get('/home', 'HomeController@index')->name('dashboard')->middleware(['auth']);


Route::get('create/sms', 'SmsController@sendSms')->name('sendSmsPage');
Route::post('/sms/send', 'SmsController@postSendSms')->name('sendSms');




/* Route::post('Subsribe', 'SubscriptionEmaillistController@store')->name('Subsribe'); */



Route::group(['namespace' => 'Admin','prefix' => 'admin' ,'as' =>  'admin.','middleware' =>['auth']], function () {

    Route::get('resetDefultPassword', 'AdminController@resetDefultPassword');
    Route::get('dropApplicationLogs','AdminController@dropApplicationLogs');
    Route::get('testMailServices','AdminController@testMailServices');
    Route::get('testSmsMessage','AdminController@testSmsMessage')->name('testSmsMessage');
    Route::get('list-of-businesses','AdminController@allBusinesses')->name('allBusinesses');
    Route::get('business-datatable','AdminController@businessDataTable')->name('businessDataTable');

    Route::group(['prefix' => 'logs', 'as' => 'logs.' ], function () {
        Route::get('/','ApplicationLogsController@index' )->name('index');
        Route::get('dataTables', 'ApplicationLogsController@dataTables')->name('dataTables');
        Route::get('email-log','ApplicationLogsController@emailLogs')->name('emailLogs');
        Route::get('email-log-datatable','ApplicationLogsController@emailLogDataTables')->name('emailLogDataTables');
    });

    Route::group(['prefix' => 'sms-logs' ,'as' =>  'smslogs.','middleware' =>['auth']], function(){
        Route::get('/','SmsLogsController@index')->name('index');
        Route::get('dataTable', 'SmsLogsController@dataTable')->name('dataTable');
    });

    Route::group(['prefix' => 'login-logs' ,'as' =>  'login_logs.','middleware' =>['auth']], function(){
        Route::get('/','LoginLogsController@index')->name('index');
        Route::get('dataTable', 'LoginLogsController@dataTable')->name('dataTable');
    });

    Route::group(['prefix' => 'government-services' ,'as' =>  'government_services.'], function(){
        Route::get('/','GovernmentServicesController@index')->name('index');
        Route::get('dataTable', 'GovernmentServicesController@dataTable')->name('dataTable');
        Route::get('create', 'GovernmentServicesController@create')->name('create');
        Route::get('edit/{id}', 'GovernmentServicesController@edit')->name('edit');
        Route::get('add-details', 'GovernmentServicesController@addDetails')->name('addDetails');
        Route::get('view-service/{id}', 'GovernmentServicesController@viewService')->name('viewService');
        Route::post('update-details/{id}', 'GovernmentServicesController@updateDetails')->name('updateDetails');
        Route::post('update-address/{id}', 'GovernmentServicesController@updateAddress')->name('updateAddress');
        Route::post('update-operating-hours/{id}', 'GovernmentServicesController@updateOperatingHours')->name('updateOperatingHours');
        Route::post('update-contact-information/{id}', 'GovernmentServicesController@updateContactInformation')->name('updateContactInfor');
        Route::post('update-category/{id}', 'GovernmentServicesController@updateCategory')->name('updateCategory');
        Route::get('get-category-subcategory','GovernmentServicesController@getCategorySubCategory')->name('getCategorySubCategory');
        Route::post('/store','GovernmentServicesController@store')->name('store');
        Route::post('/update/{id}','GovernmentServicesController@update')->name('update');
        Route::post('add-service', 'GovernmentServicesController@addService')->name('addService');
        Route::post('add-contact-details', 'GovernmentServicesController@addContactDetails')->name('addContactDetails');
        Route::delete('delete/{id}','GovernmentServicesController@destroy')->name('delete');
        Route::post('check-ministry-name','MinistriesController@checkMinistryNameExist')->name('checkMinistryNameExist');
    });

    Route::group(['prefix' => 'category' ,'as' =>  'category.'], function(){
        Route::get('/','CategoryController@index')->name('index');
        Route::get('dataTable', 'CategoryController@dataTable')->name('dataTable');
        Route::get('create', 'CategoryController@create')->name('create');
        Route::get('edit/{id}', 'CategoryController@edit')->name('edit');
        Route::get('get-category-subcategory','CategoryController@getCategorySubCategory')->name('getCategorySubCategory');
        Route::post('/store','CategoryController@store')->name('store');
        Route::put('/update/{id}','CategoryController@update')->name('update');
        Route::delete('delete/{id}','CategoryController@destroy')->name('delete');

    });

    //Route::resource('category', 'CategoryController');

    Route::group(['prefix' => 'location' ,'as' =>  'location.'], function(){
        Route::get('/','LocationController@index')->name('index');
        Route::get('datatable', 'LocationController@dataTable')->name('dataTable');
        Route::get('create', 'LocationController@create')->name('create');
        Route::get('edit/{id}', 'LocationController@edit')->name('edit');
        Route::post('/store','LocationController@store')->name('store');
        Route::post('/update/{id}','LocationController@update')->name('update');
        Route::delete('delete/{id}','LocationController@destroy')->name('delete');

    });

    //Route::resource('location', 'LocationController');


    Route::group(['prefix' => 'users' ,'as' =>  'users.'], function(){
        Route::get('/','UsersController@index')->name('index');
        Route::get('dataTable', 'UsersController@dataTable')->name('dataTable');
        Route::get('create', 'UsersController@create')->name('create');
        Route::get('edit/{id}', 'UsersController@edit')->name('edit');
        Route::post('verify-account/{id}','UsersController@verifyAccount')->name('verifyAccount');
        Route::post('suspend-account/{id}','UsersController@suspendUser')->name('suspendAccount');
        Route::post('unsuspend-account/{id}','UsersController@unsuspendUser')->name('unsuspendAccount');
        Route::get('show/{id}', 'UsersController@show')->name('show');
        Route::post('/store','UsersController@store')->name('store');
        Route::put('update/{id}','UsersController@update')->name('update');
        Route::delete('delete/{id}','UsersController@destroy')->name('delete');


    });

    //Route::resource('enquirytype', 'EnquiryTypeController');


    Route::group(['prefix' => 'enquiry-type' ,'as' =>  'enquirytype.'], function(){
        Route::get('/','EnquiryTypeController@index')->name('index');
        Route::get('dataTable', 'EnquiryTypeController@dataTable')->name('dataTable');
        Route::get('create', 'EnquiryTypeController@create')->name('create');
        Route::get('edit/{id}', 'EnquiryTypeController@edit')->name('edit');
        Route::get('show/{id}', 'EnquiryTypeController@show')->name('show');
        Route::post('/store','EnquiryTypeController@store')->name('store');
        Route::put('update/{id}','EnquiryTypeController@update')->name('update');
        Route::delete('delete/{id}','EnquiryTypeController@destroy')->name('delete');

  });

   // Route::resource('users', 'UsersController');

    Route::group(['prefix' => 'role' ,'as' =>  'role.'], function(){
        Route::get('/','RoleController@index')->name('index');
        Route::get('dataTable', 'RoleController@dataTable')->name('dataTable');
        Route::get('create', 'RoleController@create')->name('create');
        Route::get('edit/{id}', 'RoleController@create')->name('edit');
        Route::post('/store','RoleController@store')->name('store');
        Route::put('/update/{id}','RoleController@update')->name('update');
        Route::delete('delete/{id}','RoleController@destroy')->name('delete');

    });
   // Route::resource('role', 'RoleController');

    Route::group(['prefix' => 'permission' ,'as' =>  'permission.'], function(){
        Route::get('/','PermissionController@index')->name('index');
        Route::get('dataTable', 'PermissionController@dataTable')->name('dataTable' );
        Route::get('create', 'PermissionController@create')->name('create');
        Route::get('edit/{id}', 'PermissionController@create')->name('edit');
        Route::get('assign-permission-to-role/{id}','PermissionController@assignPermissionToRole')->name('assignPermissionToRole');
        Route::post('/store','PermissionController@store')->name('store');
        Route::put('/update/{id}','PermissionController@update')->name('update');
        Route::post('permission-assigned-to-role/{id}','PermissionController@permissionAssignedToRole')->name('permissionAssignedToRole');
        Route::delete('delete/{id}','PermissionController@destroy')->name('delete');

    });
  //  Route::resource('permission', 'PermissionController');

    Route::group(['prefix' => 'advert-type' ,'as' =>  'advertype.'], function(){
        Route::get('/','AdvertypeController@index')->name('index');
        Route::get('dataTable', 'AdvertypeController@dataTable')->name('dataTable');
        Route::get('create', 'AdvertypeController@create')->name('create');
        Route::get('edit/{id}', 'AdvertypeController@create')->name('edit');
        Route::post('/store','AdvertypeController@store')->name('store');
        Route::put('/update/{id}','AdvertypeController@update')->name('update');
        Route::delete('delete/{id}','AdvertypeController@destroy')->name('delete');

    });
    //Route::resource('advertype', 'AdvertypeController');


    Route::group(['prefix' => 'subscription-packages' ,'as' =>  'subscriptionpackages.'], function(){
        Route::get('/','SubscriptionPackagesControllerr@index')->name('index');
        Route::get('dataTable', 'SubscriptionPackagesController@dataTable')->name('dataTable');
        Route::get('create', 'SubscriptionPackagesController@create')->name('create');
        Route::get('edit/{id}', 'SubscriptionPackagesController@create')->name('edit');
        Route::post('/store','SubscriptionPackagesController@store')->name('store');
        Route::put('/update/{id}','SubscriptionPackagesController@update')->name('update');
        Route::delete('delete/{id}','SubscriptionPackagesController@destroy')->name('delete');

    });
    //Route::resource('subscriptionpackages', 'SubscriptionPackagesController');

    Route::group(['prefix' => 'subcategory' ,'as' =>  'subcategory.'], function(){
        Route::get('/','SubCategoryController@index')->name('index');
        Route::get('dataTable', 'SubCategoryController@dataTable')->name('dataTable');
        Route::get('create-subcategory/{id}', 'SubCategoryController@createsubcategory')->name('createsubcategory');
        Route::get('create-newsubcategory', 'SubCategoryController@createnewsubcategory')->name('createnewsubcategory');
        Route::get('edit/{id}', 'SubCategoryController@edit')->name('edit');
        Route::post('/store-subcategory/{id}','SubCategoryController@storesubcategory')->name('storesubcategory');
        Route::post('/store','SubCategoryController@store')->name('store');
        Route::put('/update/{id}','SubCategoryController@update')->name('update');
        Route::delete('delete/{id}','SubCategoryController@destroy')->name('delete');

    });

    Route::group(['prefix' => 'government-category' ,'as' =>  'governmentcategory.'], function(){
        Route::get('/','GovernmentCategoryController@index')->name('index');
        Route::get('dataTable', 'GovernmentCategoryController@dataTable')->name('dataTable');
        Route::get('create', 'GovernmentCategoryController@create')->name('create');
        Route::get('edit/{id}', 'GovernmentCategoryController@edit')->name('edit');
        Route::post('/store','GovernmentCategoryController@store')->name('store');
        Route::put('/update/{id}','GovernmentCategoryController@update')->name('update');
        Route::delete('delete/{id}','GovernmentCategoryController@destroy')->name('delete');
    });

    Route::group(['prefix' => 'support' ,'as' =>  'support.'], function(){

        Route::group(['prefix' => 'case-color' ,'as' =>  'case-color.'], function(){
            Route::get('/','Support\CaseColorController@index')->name('index');
            Route::get('data-table', 'Support\CaseColorController@dataTable')->name('dataTable');
            Route::get('create', 'Support\CaseColorController@create')->name('create');
            Route::get('edit/{id}', 'Support\CaseColorController@edit')->name('edit');
            Route::post('store','Support\CaseColorController@store')->name('store');
            Route::put('update/{id}','Support\CaseColorController@update')->name('update');
            Route::delete('delete/{id}','Support\CaseColorController@destroy')->name('delete');
        });

        Route::group(['prefix' => 'case-priority' ,'as' =>  'case-priority.'], function(){
            Route::get('/','Support\CasePriorityController@index')->name('index');
            Route::get('data-table', 'Support\CasePriorityController@dataTable')->name('dataTable');
            Route::get('create', 'Support\CasePriorityController@create')->name('create');
            Route::get('edit/{id}', 'Support\CasePriorityController@edit')->name('edit');
            Route::post('store','Support\CasePriorityController@store')->name('store');
            Route::put('update/{id}','Support\CasePriorityController@update')->name('update');
            Route::delete('delete/{id}','Support\CasePriorityController@destroy')->name('delete');
        });

         //Case status
        Route::group(['prefix' => 'case-status' ,'as' =>  'case-status.'], function(){
            Route::get('/','Support\CaseStatusController@index')->name('index');
            Route::get('data-table', 'Support\CaseStatusController@dataTable')->name('dataTable');
            Route::get('create', 'Support\CaseStatusController@create')->name('create');
            Route::get('edit/{id}', 'Support\CaseStatusController@edit')->name('edit');
            Route::post('store','Support\CaseStatusController@store')->name('store');
            Route::put('update/{id}','Support\CaseStatusController@update')->name('update');
            Route::delete('delete/{id}','Support\CaseStatusController@destroy')->name('delete');
        });

         //Support Case
         Route::group(['prefix' => 'support-case' ,'as' =>  'support-case.'], function(){
            Route::get('index','Support\AdminSupport\AdminSupportController@index')->name('index');
            Route::get('data-table', 'Support\AdminSupport\AdminSupportController@dataTable')->name('dataTable');
            Route::get('show/{id}', 'Support\AdminSupport\AdminSupportController@show')->name('show');
            Route::get('edit/{id}', 'Support\AdminSupport\AdminSupportController@edit')->name('edit');
            Route::get('update/{id}','Support\AdminSupport\AdminSupportController@update')->name('update');
        });


        Route::group(['prefix' => 'case-type' ,'as' =>  'case-type.'], function(){
            Route::get('index','Support\CaseTypeController@index')->name('index');
            Route::get('data-table', 'Support\CaseTypeController@dataTable')->name('dataTable');
            Route::get('create', 'Support\CaseTypeController@create')->name('create');
            Route::get('edit/{id}', 'Support\CaseTypeController@edit')->name('edit');
            Route::post('store','Support\CaseTypeController@store')->name('store');
            Route::put('update/{id}','Support\CaseTypeController@update')->name('update');
            Route::delete('delete/{id}','Support\CaseTypeController@destroy')->name('delete');
        });

         //Case List Agent
         Route::group(['prefix' => 'agent' ,'as' =>  'agent.'], function(){
            Route::get('/','Support\Agent\AgentSupportController@index')->name('index');
            Route::get('data-table', 'Support\Agent\AgentSupportController@dataTable')->name('dataTable');
            Route::get('show/{id}','Support\Agent\AgentSupportController@show')->name('show');
            Route::post('message/{id}','Support\Agent\AgentSupportController@sendMessage')->name('sendMessage');
            Route::get('get-messages/{id}','Support\Agent\AgentSupportController@getMessages')->name('get-messages');

         });

    });

    Route::group(['prefix' => 'notifications' ,'as' =>  'notifications.'], function(){
        Route::get('/','AdminNotificationsController@index')->name('index');
        Route::get('dataTable', 'AdminNotificationsController@dataTable')->name('dataTable');
        Route::get('create', 'AdminNotificationsController@createView')->name('create');
        Route::get('edit-view/{id}', 'AdminNotificationsController@editView')->name('edit');
        Route::post('/store','AdminNotificationsController@store')->name('store');
        Route::post('/update/{id}','AdminNotificationsController@update')->name('update');
        Route::delete('delete/{id}','AdminNotificationsController@delete')->name('delete');
    });

    Route::group(['prefix' => 'client-kyc', 'as' => 'client_kyc.', 'middleware' =>['auth']], function () {
        Route::get('/','LeadsController@index')->name('index');
        Route::get('dataTable', 'LeadsController@dataTable')->name('dataTable');
        Route::get('create', 'LeadsController@create')->name('create');
        Route::get('show/{id}', 'LeadsController@show')->name('show');
    });
});

Route::group(['prefix' => 'user-support' ,'as' =>  'user-support.'], function(){
    Route::get('index','Admin\Support\User\UserSupportController@index')->name('index');
    Route::get('data-table', 'Admin\Support\User\UserSupportController@dataTable')->name('dataTable');
    Route::get('create', 'Admin\Support\User\UserSupportController@create')->name('create');
    Route::post('store','Admin\Support\User\UserSupportController@store')->name('store');
    Route::get('details/{id}','Admin\Support\User\UserSupportController@details')->name('details');
    Route::post('send-message/{id}','Admin\Support\User\UserSupportController@sendMessage')->name('send-message');
    Route::get('get-messages/{id}','Admin\Support\User\UserSupportController@getMessages')->name('get-messages');
    Route::post('resolve/{id}','Admin\Support\User\UserSupportController@resolve')->name('resolve');
    Route::get('status/{id}','Admin\Support\User\UserSupportController@status')->name('status');
});

Route::group(['prefix' => 'user', 'as' => 'user.','middleware' =>['auth'] ], function () {
    Route::get('check-cellphone-exits','UserController@checkIfCellphoneExits')->name('checkIfCellphoneExits');
    Route::post('/store-password', 'UserController@storePassword')->name('storePassword');
    Route::post('update-profile-picture','FileController@updateProfilePicture')->name('updateProfilePicture');
    Route::delete('clear-profile-picture','FileController@clearProfilePicture')->name('clearProfilePicture');
    Route::post('destroy-account','UserController@deleteAccount')->name('deleteAccount');

});

Route::group(['prefix' => 'support-center' ,'as' =>  'support.'], function(){
    Route::get('/my-cases','Admin\Support\User\UserSupportController@index')->name('index');
    Route::get('data-table', 'Admin\Support\User\UserSupportController@dataTable')->name('dataTable');
    Route::get('create', 'Admin\Support\User\UserSupportController@create')->name('create');
    Route::post('store','Admin\Support\User\UserSupportController@store')->name('store');
    Route::get('details/{id}','Admin\Support\User\UserSupportController@details')->name('details');
    Route::post('send-message/{id}','Admin\Support\User\UserSupportController@sendMessage')->name('send-message');
    Route::get('get-messages/{id}','Admin\Support\User\UserSupportController@getMessages')->name('get-messages');
    Route::post('resolve/{id}','Admin\Support\User\UserSupportController@resolve')->name('resolve');
    Route::get('status/{id}','Admin\Support\User\UserSupportController@status')->name('status');
});

Route::group(['prefix' => 'business', 'as' => 'business.','middleware' =>['auth']], function () {
    Route::get('my-registered-businesses', 'BusinessController@registeredBusinesses')->name('registeredBusinesses');
    Route::get('dataTable','BusinessController@DataTable')->name('DataTable');
    Route::get('profile/{id}','BusinessController@businessProfile')->name('profile');
    Route::get('edit-working-hours/{id}','BusinessController@editWorkingHours')->name('editWorkingHours');
    Route::get('display-selected-categories/{id}','BusinessController@displaySelectedCategories')->name('displaySelectedCategories');
    Route::get('my-business-list','BusinessController@getUsersRegisteredBusinesses')->name('getUsersRegisteredBusinesses');
    Route::post('check-business-name','BusinessController@checkBusinessNameExist')->name('checkBusinessNameExist');
    Route::post('upload-logo/{id}','FileController@uploadLogo')->name('uploadLogo');
    Route::post('store','BusinessController@store')->name('store');
    Route::post('update-basic-information/{id}','BusinessController@updateBasicInformation')->name('updateBasicInformation');
    Route::post('update-box-name/{id}','BusinessController@updateBoxName')->name('updateBoxName');
    Route::post('update-contact-information/{id}','BusinessController@updateContactInformation')->name('updateContactInformation');
    Route::post('update-social-media-information/{id}', 'BusinessController@updateSocialMediaInformation')->name('updateSocialMediaInformation');
    Route::post('store-business-category/{id}','BusinessController@storeBusinessCategory')->name('storeBusinessCategory');
    Route::post('store-working-hours/{id}','BusinessController@storeWorkingHours')->name('storeWorkingHours');
    Route::post('update-working-hours/{id}','BusinessController@updateWorkingHours')->name('updateWorkingHours');
    Route::get('googleSheets','BusinessController@googleSheets')->name('googleSheets');


    Route::get('delete-business-category/{id}','BusinessController@deleteBusinessCategory')->name('deleteBusinessCategory');
    Route::delete('delete-business/{id}','BusinessController@deleteBusiness')->name('deleteBusiness');
    Route::delete('clear-logo/{id}','FileController@clearLogo')->name('clearLogo');


    //branch routes
    Route::get('edit-branch/{id}','BusinessController@editBranch')->name('branch.edit');
    Route::post('update-branch/{id}','BusinessController@updateBranch')->name('branch.update');
    Route::post('store-branch/{id}','BusinessController@storeBranch')->name('branch.store');
    Route::delete('delete-branch/{id}','BusinessController@deleteBranch')->name('branch.delete');

});

Route::group(['prefix' => 'agents' ,'as' =>  'agents.','middleware' =>['auth']], function(){
    Route::get('leads-businesses','AgentController@index')->name('index');
    Route::get('create-business','AgentController@createBusiness')->name('createBusiness');
    Route::get('edit-business/{id}','AgentController@edit')->name('edit');
    Route::get('leads-dataTable','AgentController@agentsLeadsDataTable')->name('agentsLeadsDataTable');
    Route::get('business-dataTable','AgentController@agentsBusinessDataTables')->name('agentsBusinessDataTables');
    Route::post('store-business','AgentController@storeBusiness')->name('storeBusiness');
    Route::post('check-exiting-account','AgentController@checkExistingAccount')->name('checkExistingAccount');
    Route::post('update-info/{id}','AgentController@updateInfo')->name('updateInfo');
    Route::post('update-category/{id}','AgentController@updateCategory')->name('updateCategory');
    Route::post('update-branch/{id}','AgentController@updateBranch')->name('updateBranch');
    Route::post('update-hours/{id}','AgentController@updateWorkingHours')->name('updateWorkingHours');
    Route::post('update-social-media/{id}','AgentController@updateSocialMediaInformation')->name('updateSocialMediaInformation');
    Route::post('update-boxname/{id}','AgentController@updateBoxName')->name('updateBoxName');
    Route::post('update-contactinfo/{id}','AgentController@updateContactInformation')->name('updateContactInformation');
    Route::post('update-account/{id}','AgentController@updateAccount')->name('updateAccount');


    Route::group(['prefix'=> 'lead','as' => 'lead.'], function() {

        Route::get('/','LeadsController@index')->name('index');
        Route::get('dataTable', 'LeadsController@dataTable')->name('dataTable');
        Route::get('create', 'LeadsController@create')->name('create');
        Route::get('show/{id}', 'LeadsController@show')->name('show');
        Route::post('/update/{id}','LeadsController@update')->name('update');
        Route::post('store','LeadsController@store')->name('store');
        Route::delete('delete/{id}','LeadsController@destroy')->name('delete');

    });
});

Route::group(['prefix' => 'uploads', 'as' => 'uploads.', 'middleware' =>['auth']], function () {
    Route::get('/','UploadsController@index')->name('index');
    Route::get('dataTable', 'UploadsController@dataTable')->name('dataTable');
    Route::get('edit/{id}', 'UploadsController@edit')->name('edit');
    Route::post('/upload', 'UploadsController@postUpload')->name('uploadfile');
    Route::post('/upload', 'UploadsController@postUploadprofile')->name('uploadfile_profile');
    Route::delete('delete/{id}','UploadsController@destroy')->name('delete');

});

Route::group(['prefix' => 'profile', 'as' => 'userprofile.', 'middleware' =>['auth']], function () {
    Route::get('/','UserProfileController@profile')->name('profile');
    Route::post('/update/{id}','UserProfileController@update')->name('update');
    Route::post('/upload', 'ImageController@postUpload')->name('uploadfile');
    Route::post('/update-subcriction-status/{id}', 'UserProfileController@subcriptionStore')->name('subscription');
    Route::delete('delete/{id}','UserProfileController@destroy')->name('delete');
});

//Promotions
 Route::group(['prefix' => 'promotions', 'as' => 'promotions.', 'middleware' =>['auth']], function () {
     Route::get('index','PromotionsController@index')->name('index');
     Route::get('dataTable', 'PromotionsController@dataTable')->name('dataTable');
     Route::post('store','PromotionsController@store')->name('store');
     Route::get('create', 'PromotionsController@create')->name('create');
     Route::get('edit/{id}', 'PromotionsController@edit')->name('edit');
     Route::delete('delete/{id}','PromotionsController@destroy')->name('delete');
     Route::put('/update/{id}','PromotionsController@update')->name('update');
 });

Route::group(['prefix' => 'kyc', 'as' => 'kyc.', 'middleware' =>['auth']], function () {
    Route::post('upload-omang','FileController@uploadOmang')->name('uploadOmang');
    Route::post('upload-passport','FileController@uploadPassport')->name('uploadPassport');
});

Route::get('forgot-password-form', 'Auth\PasswordResetController@forgotPasswordForm')->name('forgotPassword');
Route::get('verify-otp/{otpId}/{userId}', 'Auth\PasswordResetController@otpVerificationForm')->name('verifyOTP');
Route::post('confirm-account', 'Auth\PasswordResetController@confirmUserAccount')->name('confirmUserAccount');
Route::post('verify_otp/{id}/{userId}/{openTime}', 'Auth\PasswordResetController@submitOTPCode')->name('submitOTPCode');
Route::get('password-reset-form/{id}/{userId}', 'Auth\PasswordResetController@showPasswordResetForm')->name('showPasswordResetForm');
Route::post('confirm-reset-password/{id}/{user_id}', 'Auth\PasswordResetController@ConfirmResetPassword')->name('ConfirmResetPassword');
Route::post('resend-otp-code','OTPController@resendOTPCode')->name('resendOTPCode');

Route::get('forgot-password-form-otp', 'Auth\forgotPasswordController@emailCellphoneForm')->name('emailCellphoneForm');


Route::group(['prefix' => 'verify', 'as' => 'verify.', 'middleware' =>['auth']], function () {
    Route::get('/','Auth\UserVerificationController@index')->name('index');
    Route::get('account/{token}','Auth\UserVerificationController@showRequestOTPPage')->name('showRequestOTPPage');
    Route::get('pin-authentication/{user_id}/{otp_id}','Auth\UserVerificationController@verifyPin')->name('pin');
    Route::post('request-otp','Auth\UserVerificationController@requestOTPCode')->name('requestOTPCode');
    Route::post('activate-account/{user_id}/{otp_id}/{openTime}','Auth\UserVerificationController@activateAccount')->name('activate');
});


Route::get('logout', 'Auth\LogoutController@logout')->name('logout');

Route::post('/business-rating', 'BusinessRatingController@store')->name('businessRating');

// security upload compliance documents
Route::group(['prefix' => 'business-compliance', 'as' => 'business_compliance.', 'middleware' =>['auth']], function () {
    Route::post('/uploadAffidavit/{id}', 'BusinessComplianceController@uploadAffidavit')->name('uploadAffidavit');
    Route::get('/index', 'BusinessComplianceController@index')->name('index');
    Route::get('/view/{id}', 'BusinessComplianceController@view')->name('view');
    Route::get('/dataTable', 'BusinessComplianceController@dataTable')->name('dataTable');
    Route::post('/uploadCipaDocument/{id}', 'BusinessComplianceController@uploadCipaDocument')->name('uploadCipaDocument');
    Route::post('/verifyComplianceDocument/{id}', 'BusinessComplianceController@verifyComplianceDocument')->name('verifyComplianceDocument');
});

//User kyc
Route::group(['prefix' => 'user-kyc', 'as' => 'user-kyc.', 'middleware' =>['auth']], function () {
    Route::get('/documents', 'KYCController@documents')->name('documents');
    Route::get('/view{id}', 'KYCController@view')->name('view');
    Route::get('/dataTable', 'KYCController@dataTable')->name('dataTable');



});

Route::get('display-reviews','BusinessRatingController@displayBusinessReviews')->name('displayBusinessReviews');
Route::post('saveFromGoogleSheets','LeadsController@saveFromGoogleSheets')->name('saveFromGoogleSheets');
