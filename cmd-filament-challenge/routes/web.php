<?php

// routes/web.php
use App\Livewire\QuoteRequestForm;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/quote-request');
});

Route::get('/quote-request', QuoteRequestForm::class)->name('quote.request');