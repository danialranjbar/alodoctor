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

//Route::get('/', function () {
//    return view('welcome');
//});
Route::get('migrate', static function (){
    \Illuminate\Support\Facades\Artisan::call('migrate:refresh --seed');
});
Route::namespace('\App\Http\Controllers')->group(function (){
    Route::get('/')
        ->uses('HomeController@index')
        ->name('home')
    ;
    Route::get('/category')->uses('CategoryController@index');
    Route::get('/category/{category_id}')
        ->uses('CategoryController@show')
        ->name('category.show')
    ;

    Route::get('/question/create')
        ->middleware(['auth'])
        ->uses('QuestionController@create')
        ->name('question.create');
    Route::post('/question/create')
        ->middleware(['auth'])
        ->uses('QuestionController@store')
        ->name('question.create.store');
    Route::post('/question/image')
        ->uses('QuestionController@image')
        ->name('question.image.store');

    Route::get('/question')->
        uses('QuestionController@all')
        ->name('question.list.all');


    Route::get('/question/list')->
        uses('QuestionController@list')
        ->name('question.list.filter');


    Route::get('/question/{question_id}')->uses('QuestionController@show');
    Route::post('/question/{question_id}')->uses('QuestionController@reply');
    Route::post('/question/{question_id}/')->uses('QuestionController@reply');

    Route::get('/doctor')
        ->uses('DoctorController@index')
        ->name('doctor.list');
    Route::get('/doctor/{doctor_id}')
        ->uses( 'DoctorController@show')
        ->name('doctor.show')
    ;

    Route::get('/search/')
        ->uses('SearchController@index')
        ->name('search');

    Route::namespace('Blog')->prefix('blog')->name('blog.')->group(function (){
        Route::get('/')
            ->uses('HomeController@index')
            ->name('index');


        Route::get('/list')
            ->uses('PostController@list')
            ->name('post.list.filter');

        Route::get('/search')
            ->uses('SearchController@search')
            ->name('post.search');

        Route::get('/{id}')
            ->uses('PostController@show')
            ->name('post.show');


        Route::post('/{id}/comment/otp')
            ->uses('CommentController@otp')
            ->name('comment.otp');

        Route::post('/{id}/comment')
            ->uses('CommentController@store')
            ->name('comment.store');


        Route::post('/{id}/comment/login')
            ->uses('CommentController@storeUserLogin')
            ->name('comment.send.login');










        Route::get('category/{id}')
            ->uses('CategoryController@show')
            ->name('category.show');


    });

    Route::get('/test')->uses('test@index');
    Route::get('q/{code}')
        ->uses('QuestionController@show')
        ->name('question.show');
    Route::get('q/{code}/like')
        ->middleware(['auth'])
        ->uses('QuestionController@like')
        ->name('question.like');
    Route::get('q/{code}/dislike')
        ->middleware(['auth'])
        ->uses('QuestionController@dislike')
        ->name('question.dislike');




    Route::get('auth')
        ->uses('AuthController@index')
        ->name('login');
    Route::get('logout')
        ->uses('AuthController@logout')
        ->name('logout');

    Route::post('auth/check-mobile')
        ->uses('AuthController@check')
        ->name('auth.check');
    Route::post('auth/register')
        ->uses('AuthController@register')
        ->name('auth.register');
    Route::post('auth/login')
        ->uses('AuthController@login')
        ->name('auth.login');

    Route::middleware('auth')
        ->namespace('Dashboard')
        ->prefix('dashboard')
        ->name('dashboard.')
        ->group(function (){
            Route::get('')
                ->uses('DashboardController@index')
                ->name('index');
            Route::post('')
                ->uses('DashboardController@store')
                ->name('profile.store');

            Route::get('question')
                ->uses('DashboardController@question')
                ->name('question');

            Route::prefix('ticket')
                ->name('ticket.')
                ->group(function (){
                    Route::get('')
                        ->uses('TicketController@index')
                        ->name('index');

                    Route::get('create')
                        ->uses('TicketController@create')
                        ->name('create');

                    Route::post('create')
                        ->uses('TicketController@store')
                        ->name('store');



                    Route::get('{ticket_id}')
                        ->uses('TicketController@show')
                        ->name('show');

                    Route::post('{ticket_id}')
                        ->uses('TicketController@answer')
                        ->name('answer');





                });




            Route::middleware('is_admin')
                ->namespace('Admin')
                ->prefix('admin')
                ->name('admin.')
                ->group(function (){
                    Route::namespace('Blog')
                        ->prefix('blog')
                        ->name('blog.')
                        ->group(function (){
                            Route::resource('post', \App\Http\Controllers\Dashboard\Admin\Blog\PostController::class);
                        });
                    Route::resource('doctor', \App\Http\Controllers\Dashboard\Admin\DoctorController::class);
                    Route::get('doctor/{doctor_id}/active')
                        ->uses('DoctorController@active')
                        ->name('doctor.active');
                    Route::get('doctor/{doctor_id}/inactive')
                        ->uses('DoctorController@inactive')
                        ->name('doctor.inactive');

                    Route::resource('admin', \App\Http\Controllers\Dashboard\Admin\AdminController::class);
                    Route::get('admin/{admin_id}/active')
                        ->uses('AdminController@active')
                        ->name('admin.active');
                    Route::get('admin/{admin_id}/inactive')
                        ->uses('AdminController@inactive')
                        ->name('admin.inactive');





                    Route::resource('question', \App\Http\Controllers\Dashboard\Admin\QuestionController::class);
                    Route::get('question/{question_id}/active')
                        ->uses('QuestionController@active')
                        ->name('question.active');
                    Route::get('question/{question_id}/reject')
                        ->uses('QuestionController@reject')
                        ->name('question.reject');


                    Route::resource('comment', \App\Http\Controllers\Dashboard\Admin\CommentController::class);
                    Route::get('comment/{comment_id}/active')
                        ->uses('CommentController@active')
                        ->name('comment.active');
                    Route::get('comment/{comment_id}/reject')
                        ->uses('CommentController@reject')
                        ->name('comment.reject');

                    Route::get('settings')
                        ->uses('SettingController@index')
                        ->name('settings.index');
                    Route::post('settings')
                        ->uses('SettingController@store')
                        ->name('settings.store');








                });

            Route::middleware('is_doctor')
                ->namespace('Doctor')
                ->prefix('doctor')
                ->name('doctor.')
                ->group(function (){
                    Route::get('question/{code}/answer')
                        ->uses('QuestionController@answer')
                        ->name('question.answer');

                    Route::post('question/{code}/answer')
                        ->uses('QuestionController@store')
                        ->name('question.answer.store');

                });

        });

//    Route::get('login')->uses('AuthController@index');


    Route::get('question/image/{key}')
        ->uses('UrlController@image')
        ->name('file.show');

    Route::get('{url}')->uses('UrlController@index');

});
