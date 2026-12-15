<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Studies;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

Route::get('/', function (Request $request) {
    $q    = $request->string('q')->trim()->toString();
    $sort = $request->string('sort')->toString();
    $dir  = $request->query('dir') === 'desc' ? 'desc' : 'asc';
    $like = '%' . $q . '%';

    // Sort pill => database column
    $sortColumns = [
        'latest'    => 'last_updated',
        'features'  => 'columns',
        'records'   => 'rows',
        'downloads' => 'downloads', // no such column yet; ignored until you add one
    ];
    $column = $sortColumns[$sort] ?? null;

    $studies = Studies::query()
        ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
            ->where('study_title', 'like', $like)
            ->orWhere('study_short_desc', 'like', $like)))
        ->when(
            $column && Schema::hasColumn('studies', $column),
            fn ($query) => $query->orderBy($column, $dir),
            // "Relevance" / no sort: title matches first when searching
            fn ($query) => $q !== ''
                ? $query->orderByRaw('CASE WHEN study_title LIKE ? THEN 0 ELSE 1 END', [$like])
                : $query
        )
        // TODO: municipality / DOT accredited / business permit filters
        // (the studies table has no columns for these yet)
        ->get();

    return Inertia::render('Home', [
        'message' => 'Datasets',
        'studies' => $studies,
        'filters' => [
            'q'              => $q,
            'sort'           => $sort,
            'dir'            => $dir,
            'municipalities' => array_values((array) $request->query('municipalities', [])),
            'dot'            => $request->boolean('dot'),
            'permit'         => $request->boolean('permit'),
        ],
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