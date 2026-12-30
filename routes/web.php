<?php

use App\Http\Controllers\Billing\ClientController;
use App\Http\Controllers\Billing\InvoiceController;
use App\Http\Controllers\Core\CompanySettingsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Paramètres fiscaux, sociaux et API FNE de l'entreprise
    Route::get('/parametres/entreprise', [CompanySettingsController::class, 'edit'])->name('settings.company.edit');
    Route::put('/parametres/entreprise', [CompanySettingsController::class, 'update'])->name('settings.company.update');
    Route::post('/parametres/entreprise/test-fne', [CompanySettingsController::class, 'testFne'])->name('settings.company.test-fne');

    // Gestion des clients (B2B, B2C, B2G, B2F)
    Route::resource('clients', ClientController::class)->only(['index', 'store', 'destroy']);

    // Facturation & Certification FNE (DGI)
    Route::resource('invoices', InvoiceController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/invoices/{invoice}/certify', [InvoiceController::class, 'certify'])->name('invoices.certify');
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
});

require __DIR__.'/auth.php';
