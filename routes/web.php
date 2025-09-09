<?php

use Illuminate\Support\Facades\Route;

Route::get('/',App\Livewire\Public\Home ::class)->name('home');
