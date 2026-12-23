<?php

use App\Http\Controllers\Filament\CredentialGeneratorControler;
use App\Http\Controllers\Filament\VerifyMemberController;
use Illuminate\Support\Facades\Route;


Route::get("/generar-credencial/{uuid}/{format}", [CredentialGeneratorControler::class, 'generate'])
->name("n-credential-generator");

Route::get("/verificar/{uuid}",[VerifyMemberController::class, 'verify'])->name('n-verificar-miembro');

