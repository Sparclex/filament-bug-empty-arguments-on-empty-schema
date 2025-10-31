<?php

use App\Livewire\Bug;
use Illuminate\Support\Facades\Route;

Route::get('/', Bug::class)->name('home');
