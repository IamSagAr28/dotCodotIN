<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\StudentController;

Route::get('/enroll/{course}', [EnrollmentController::class, 'show'])->name('enroll');
Route::post('/enroll', [EnrollmentController::class, 'submit'])->name('enroll.submit');

Route::get('/data-science', function () {
    return view('data-science');
});

Route::get('/digital-marketing', function () {
    return view('digital-marketing');
});

Route::get('/ceh-cyber-security', function () {
    return view('ceh-cyber-security');
});

Route::get('/product-based-companies', function () {
    return view('product-based-companies');
});

Route::get('/service-based-companies', function () {
    return view('service-based-companies');
});

Route::get('/mean-fullstack', function () {
    return view('mean-fullstack');
});

Route::get('/ds-algorithms', function () {
    return view('ds-algorithms');
});

Route::get('/cyber-security', function () {
    return view('cyber-security');
});

Route::get('/', function () {
    return view('index');
});

Route::get('/embedded-systems', function () {
    return view('embedded-systems');
});

Route::get('/fullstack-java', function () {
    return view('fullstack-java');
});

Route::get('/agentic-ai', function () {
    return view('agentic-ai');
});

Route::get('/python-fullstack', function () {
    return view('python-fullstack');
});

Route::get('/mern-fullstack', function () {
    return view('mern-fullstack');
});

Route::get('/vlsi-internship', function () {
    return view('vlsi-internship');
});

Route::get('/data-analytics', function () {
    return view('data-analytics');
});

Route::get('/core-java', function () {
    return view('core-java');
});

Route::get('/cissp-cyber-security', function () {
    return view('cissp-cyber-security');
});

Route::get('/machine-learning', function () {
    return view('machine-learning');
});

Route::get('/iot-internship', function () {
    return view('iot-internship');
});

Route::get('/aws-training', function () {
    return view('aws-training');
});

Route::get('/gcp-training', function () {
    return view('gcp-training');
});

Route::get('/azure-training', function () {
    return view('azure-training');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/summer-training-in-hyderabad', function () {
    return view('summer-training-in-hyderabad');
});

Route::get('/summer-training-in-bangalore', function () {
    return view('summer-training-in-bangalore');
});

Route::get('/winter-summer-training-kolkata', function () {
    return view('winter-summer-training-kolkata');
});

Route::get('/cse-summer-training',function(){
return view('cse-summer-training');
});

Route::get('/ece-summer-training',function(){
return view('ece-summer-training');
});


// Route::get('/students', [EnrollmentController::class, 'students'])
//     ->name('students.list');

// Route::patch('/students/{id}/status', [EnrollmentController::class, 'updateStatus'])
//     ->name('students.updateStatus');