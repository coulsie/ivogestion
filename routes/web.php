<?php

use App\Http\Controllers\Billing\ClientController;
use App\Http\Controllers\Billing\ExpenseController;
use App\Http\Controllers\Billing\InvoiceController;
use App\Http\Controllers\Core\CompanySettingsController;
use App\Http\Controllers\Core\CompanyUserController;
use App\Http\Controllers\Core\SuperAdminController;
use App\Http\Controllers\Payroll\PayrollController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tenders\TenderController;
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

    // Gestion des utilisateurs de l'entreprise
    Route::get('/parametres/utilisateurs', [CompanyUserController::class, 'index'])->name('settings.users.index');
    Route::post('/parametres/utilisateurs', [CompanyUserController::class, 'store'])->name('settings.users.store');
    Route::put('/parametres/utilisateurs/{user}', [CompanyUserController::class, 'update'])->name('settings.users.update');

    // Module 1 : Clients, Facturation FNE, Encaissement Mobile Money & Dépenses TVA
    Route::resource('clients', ClientController::class)->only(['index', 'store', 'destroy']);
    Route::resource('invoices', InvoiceController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/invoices/{invoice}/certify', [InvoiceController::class, 'certify'])->name('invoices.certify');
    Route::post('/invoices/{invoice}/pay-momo', [InvoiceController::class, 'payMobileMoney'])->name('invoices.pay-momo');
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    Route::get('/depenses-tva', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/depenses-tva', [ExpenseController::class, 'store'])->name('expenses.store');

    // Module 2 : Paie & CNPS / ITS
    Route::get('/paie', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/paie/employes', [PayrollController::class, 'storeEmployee'])->name('payroll.employees.store');
    Route::post('/paie/generer/{employee}', [PayrollController::class, 'generatePayslip'])->name('payroll.generate');
    Route::get('/paie/bulletin/{payslip}/pdf', [PayrollController::class, 'pdf'])->name('payroll.pdf');

    // Module 3 : Marchés Publics SIGOMAP
    Route::get('/marches-sigomap', [TenderController::class, 'index'])->name('tenders.index');
    Route::post('/marches-sigomap/appels-offres', [TenderController::class, 'storeTender'])->name('tenders.store');
    Route::post('/marches-sigomap/documents', [TenderController::class, 'storeDocument'])->name('tenders.documents.store');

    // Espace Super-Admin Éditeur (WILENI & CO TECHNOLOGIE)
    Route::get('/superadmin/entreprises', [SuperAdminController::class, 'index'])->name('superadmin.companies.index');
    Route::post('/superadmin/entreprises', [SuperAdminController::class, 'store'])->name('superadmin.companies.store');
    Route::put('/superadmin/entreprises/{company}', [SuperAdminController::class, 'update'])->name('superadmin.companies.update');
    Route::patch('/superadmin/entreprises/{company}/toggle', [SuperAdminController::class, 'toggleStatus'])->name('superadmin.companies.toggle');
});

// Webhook externe CinetPay (doit rester hors auth)
Route::post('/webhooks/cinetpay', [InvoiceController::class, 'cinetpayNotify'])->name('payments.cinetpay.notify');

require __DIR__.'/auth.php';
