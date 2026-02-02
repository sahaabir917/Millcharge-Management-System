<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post("/userhostel","generalsettingscontroller@userhostel");


Route::group(['middleware' =>'api'],function($routes){
     Route::post('signup', 'AuthController@signup');
    Route::post('login', 'AuthController@login');    
});



// Route::group([
//     'prefix' => 'auth'
// ], function () {
//     Route::post('login', 'AuthController@login');
//     Route::post('signup', 'AuthController@signup');

//     Route::group([
//       'middleware' => 'auth:api'
//     ], function() {
//         Route::get('logout', 'AuthController@logout');
//         Route::get('user', 'AuthController@user');
//             Route::post('/addcredit','CreditController@store');
//     Route::post('/getcredit','CreditController@getCredit');
//     Route::post('/getcreditsum',"CreditController@getCreditSum");
//     Route::post('/getcreditwithmonth','CreditController@getCreditWithMonth');
    
    
    
//     Route::post("/deleteCredit","CreditController@deleteCredit");
//     Route::post("/deleteDebit","DebitController@deleteDebit");
//     Route::post("/deleteNote","noticeController@deleteNote");
//     Route::post("/deleteMill","MillController@deleteMill");
    
    
//     Route::post("/hostelrequest","CreditController@hostelrequest");
//     Route::post("/hostelmembers","CreditController@hostelmembers");
//     Route::post("/confirmhostelrequest","CreditController@confirmhostelrequest");
    
    
//     Route::post('/addDebit',"DebitController@store");
//     Route::post('/getdebit','DebitController@getDebit');
//     Route::post('/getdebitsum',"DebitController@getDebitSum"); 
//     Route::post('/getdebitwithmonth','DebitController@getDebitWithMonth');
//     Route::post('/getmillsum',"DebitController@getMillSum");
//     Route::post("getallmills","DebitController@getallmills");
//     Route::post('/generalinfo',"generalsettingscontroller@allgeneral");
    
    
//     //mills
//     Route::post('/addmill',"MillController@addmill");
//     Route::post("/millchargesall","allmillchargescontroller@millWiseCategory");
    
    
//     Route::post('/addnotice',"noticeController@addnotice");

//     Route::post('/getnotice','noticeController@getnotice');
    
//     Route::post("/createnewhostel",'CreditController@createnewhostel');
    
//     Route::post("/addtoUserHostel","CreditController@addtoUserHostel");
    
//     Route::post("/searchuserhostel","CreditController@searchHostel");
    
//     Route::post("/deleteuserhostelrequest","CreditController@deleteuserhostelrequest");
//     });
    
//     Route::get('/home', 'HomeController@index')->name('home');
    
    
 

    
    
// });