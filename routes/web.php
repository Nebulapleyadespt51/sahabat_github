<?php

use Illuminate\Support\Facades\Route;
use App\Services\ScannerService;

Route::get('/', function () {
    return view('welcome');
});

// UMPAN TESTING GITLEAKS
$fakeAwsKey = "AKIAIOSFODNN7EXAMPLE";