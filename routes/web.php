<?php

use App\Http\Controllers\DemoLoginController;
use App\Http\Controllers\LocaleController;
use App\Livewire\Accounts\AccountTree;
use App\Livewire\Admin\Branches;
use App\Livewire\Admin\Users;
use App\Livewire\Auth\Login;
use App\Livewire\Cash\CashOverview;
use App\Livewire\Cash\VoucherForm;
use App\Livewire\Dashboard;
use App\Livewire\Invoices\InvoiceForm;
use App\Livewire\Invoices\InvoiceList;
use App\Livewire\Invoices\InvoiceShow;
use App\Livewire\Items\ItemList;
use App\Livewire\Journal\JournalForm;
use App\Livewire\Journal\JournalList;
use App\Livewire\Journal\JournalShow;
use App\Livewire\Partners\PartnerList;
use App\Livewire\Partners\PartnerStatement;
use App\Livewire\Reports\Reports;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('landing');
Route::get('/lang/{locale}', LocaleController::class)->name('lang');
Route::get('/demo/{role?}', DemoLoginController::class)->name('demo.login');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('landing');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/invoices', InvoiceList::class)->name('invoices.index');
    Route::get('/invoices/create', InvoiceForm::class)->name('invoices.create');
    Route::get('/invoices/{invoice}', InvoiceShow::class)->name('invoices.show');
    Route::get('/invoices/{invoice}/edit', InvoiceForm::class)->name('invoices.edit');

    Route::get('/purchases', InvoiceList::class)->name('purchases.index');
    Route::get('/purchases/create', InvoiceForm::class)->name('purchases.create');
    Route::get('/purchases/{invoice}', InvoiceShow::class)->name('purchases.show');
    Route::get('/purchases/{invoice}/edit', InvoiceForm::class)->name('purchases.edit');

    Route::get('/partners', PartnerList::class)->name('partners.index');
    Route::get('/partners/{partner}/statement', PartnerStatement::class)->name('partners.statement');

    Route::get('/items', ItemList::class)->name('items.index');

    Route::get('/cash', CashOverview::class)->name('cash.index');
    Route::get('/cash/voucher/create', VoucherForm::class)->name('cash.voucher.create');
    Route::get('/cash/voucher/{voucher}', VoucherForm::class)->name('cash.voucher.edit');

    Route::get('/journal', JournalList::class)->name('journal.index');
    Route::get('/journal/create', JournalForm::class)->name('journal.create');
    Route::get('/journal/{entry}', JournalShow::class)->name('journal.show');

    Route::get('/accounts', AccountTree::class)->name('accounts.index');

    Route::get('/reports/{type}', Reports::class)->name('reports.show');

    Route::get('/settings/users', Users::class)->name('admin.users');
    Route::get('/settings/branches', Branches::class)->name('admin.branches');
});
