<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Studies;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home', [
        'message' => 'Datasets',
        'studies' => Studies::all()
    ]);
});

Route::get('/datasets', function (Request $request) {
    $q = $request->query('q');

    return Inertia::render('Datasets/Index', [
        'q' => $q,
    ]);
});

Route::get('/studies/{id}', function ($id) {
    $study = [
        'id' => $id,
        'title' => 'Title1',
        'description' => 'lorem ipsum',
    ];

    return Inertia::render('ShowStudy', [
        'study' => $study
    ]);
});