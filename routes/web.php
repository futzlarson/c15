<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Url;

Route::get('/', function () {
    return view('url-shortener');
});

Route::post('/', function(Request $req) {
    $original = $req->original_url;
    $code = strtolower(Str::random(8));

    $url = Url::create([
        'original' => $original,
        'code' => $code,
        'count' => 0
    ]);

    return view('url-shortener')->with('url', $url);
});

Route::get('/{code}', function($code) {
    $url = Url::where('code', $code)->firstOrFail();
    $url->increment('count');
    $url->last_updated = now();

    return redirect($url->original);
});