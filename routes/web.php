<?php

use App\Models\ShortLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{code}', function (Request $request, string $code) {
    $link = ShortLink::where('code', $code)->firstOrFail();

    // Only real visits count. GET routes also answer HEAD, which link-preview
    // bots and uptime monitors send — recording those would inflate the stats.
    if ($request->isMethod('GET')) {
        // ponytail: ->ip() is the real client on Herd; behind a proxy/LB add
        // ->trustProxies() in bootstrap/app.php so X-Forwarded-For is honored.
        $link->clicks()->create(['ip_address' => $request->ip()]);
    }

    return redirect()->away($link->destination_url);
})->where('code', '[A-Za-z0-9]{7}')->name('short-link.redirect');
