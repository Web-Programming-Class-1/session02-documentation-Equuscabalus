<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('test');
});

Route::get('/test-submit', function () {
    return view('test-submit');
});

Route::put('/update', function () {
    return 'Profile UPDATED';
});
Route::delete('/remove', function () {
    return 'Profil REMOVED';
});

Route::post('/submit', function () {
    return 'Post';
});

//route group

Route::prefix('admin')->group(function () {
    Route::get('/student', function () {
        return view('admin.student');
    });

    Route::get('/employee', function () {
        return view('admin.employee');
    });

    Route::get('/lecture', function () {
        return view('admin.lecture');
    });
});

//route match
Route::match(['get', 'post', 'delete'], '/feedback', function (\Illuminate\Http\Request $request) {
    if ($request->isMethod('post')) {
        return 'Form submitted';
    }else if ($request->isMethod('delete')) {
        return 'Form deleted';
    }
    return view('feedback');
});

//passing data from view to route
Route::get('/contact', function () {
    return view('contact');
});

Route::post('/submit-contact', function (Request $request) {
    $name = $request->input('name');
    return "Received name: $name";
});

//passing data from route to view
Route::get('/about', function () {
    return view('about', ['name' => 'Anderies', "age" => 20]);
});

//route parameter
Route::get('/profile/{username}', function ($username) {
    return view('profile', ['username' => $username]);
});

// route fallback
Route::fallback(function () {
    return response()->view('welcome', [], 404);
});