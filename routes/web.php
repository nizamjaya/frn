<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankLoanController;
use App\Http\Controllers\CashBookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerCreditController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataManagementController;
use App\Http\Controllers\DebtReceivableReportController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PriceListController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockBalanceController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionReportController;
use App\Http\Controllers\UserAccessController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeighTicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'home')->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

use App\Http\Controllers\RolePermissionController;

// User Access Management (Admin only)
Route::get('/user-access', [UserAccessController::class, 'index'])->middleware('auth')->name('user-access.index');
Route::post('/user-access', [UserAccessController::class, 'update'])->middleware('auth')->name('user-access.update');
Route::get('/role-permissions', [RolePermissionController::class, 'index'])->middleware('auth')->name('role-permissions.index');
Route::post('/role-permissions', [RolePermissionController::class, 'update'])->middleware('auth')->name('role-permissions.update');
Route::get('/role-permissions/create', [RolePermissionController::class, 'create'])->middleware('auth')->name('role-permissions.create');
Route::post('/role-permissions/store', [RolePermissionController::class, 'store'])->middleware('auth')->name('role-permissions.store');
Route::get('/role-permissions/{id}/edit', [RolePermissionController::class, 'edit'])->middleware('auth')->name('role-permissions.edit');
Route::put('/role-permissions/{id}', [RolePermissionController::class, 'updateRole'])->middleware('auth')->name('role-permissions.updateRole');
Route::delete('/role-permissions/{id}', [RolePermissionController::class, 'destroy'])->middleware('auth')->name('role-permissions.destroy');

use App\Http\Controllers\PermissionController;

// Permissions Management (Admin only)
Route::get('/permissions', [PermissionController::class, 'index'])->middleware('auth')->name('permissions.index');
Route::get('/permissions/create', [PermissionController::class, 'create'])->middleware('auth')->name('permissions.create');
Route::post('/permissions', [PermissionController::class, 'store'])->middleware('auth')->name('permissions.store');
Route::get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->middleware('auth')->name('permissions.edit');
Route::put('/permissions/{id}', [PermissionController::class, 'update'])->middleware('auth')->name('permissions.update');
Route::delete('/permissions/{id}', [PermissionController::class, 'destroy'])->middleware('auth')->name('permissions.destroy');

Route::get('/transaction-reports', [TransactionReportController::class, 'index'])->middleware('auth')->name('transaction-reports.index');
Route::get('categories/export-pdf', [CategoryController::class, 'exportPdf'])->middleware('auth')->name('categories.export-pdf');
Route::get('categories/export-excel', [CategoryController::class, 'exportExcel'])->middleware('auth')->name('categories.export-excel');
Route::resource('categories', CategoryController::class)->middleware('auth');
Route::get('materials/export-pdf', [MaterialController::class, 'exportPdf'])->middleware('auth')->name('materials.export-pdf');
Route::get('materials/export-excel', [MaterialController::class, 'exportExcel'])->middleware('auth')->name('materials.export-excel');
Route::resource('materials', MaterialController::class)->middleware('auth');
Route::resource('suppliers', SupplierController::class)->middleware('auth');
Route::resource('customers', CustomerController::class)->middleware('auth');
Route::resource('purchases', PurchaseController::class)->middleware('auth');
Route::get('purchases/{purchase}/invoice', [PurchaseController::class, 'invoice'])->middleware('auth')->name('purchases.invoice');
Route::get('sales/customer-balance/{id}', [SaleController::class, 'getCustomerBalance'])->middleware('auth')->name('sales.customer-balance');
Route::resource('sales', SaleController::class)->middleware('auth');
Route::get('sales/{sale}/invoice', [SaleController::class, 'invoice'])->middleware('auth')->name('sales.invoice');
Route::get('sales/{sale}/payment', [SaleController::class, 'paymentForm'])->middleware('auth')->name('sales.payment.form');
Route::post('sales/{sale}/payment', [SaleController::class, 'pay'])->middleware('auth')->name('sales.payment');
Route::get('weigh-tickets/export-pdf', [WeighTicketController::class, 'exportPdf'])->middleware('auth')->name('weigh-tickets.export-pdf');
Route::get('weigh-tickets/export-savings-report', [WeighTicketController::class, 'exportSavingsReport'])->middleware('auth')->name('weigh-tickets.export-savings-report');
Route::post('weigh-tickets/withdraw', [WeighTicketController::class, 'withdraw'])->middleware('auth')->name('weigh-tickets.withdraw');
Route::get('weigh-tickets/{weigh_ticket}/print', [WeighTicketController::class, 'print'])->middleware('auth')->name('weigh-tickets.print');
Route::resource('weigh-tickets', WeighTicketController::class)->middleware('auth');
Route::get('price-lists/export-pdf', [PriceListController::class, 'exportPdf'])->middleware('auth')->name('price-lists.export-pdf');
Route::get('price-lists/export-excel', [PriceListController::class, 'exportExcel'])->middleware('auth')->name('price-lists.export-excel');
Route::resource('price-lists', PriceListController::class)->middleware('auth');
Route::get('inventory/export-pdf', [InventoryController::class, 'exportPdf'])->middleware('auth')->name('inventory.export-pdf');
Route::get('inventory/export-excel', [InventoryController::class, 'exportExcel'])->middleware('auth')->name('inventory.export-excel');
Route::resource('inventory', InventoryController::class)->middleware('auth');
Route::get('stock-balances/export-pdf', [StockBalanceController::class, 'exportPdf'])->middleware('auth')->name('stock-balances.export-pdf');
Route::get('stock-balances/export-excel', [StockBalanceController::class, 'exportExcel'])->middleware('auth')->name('stock-balances.export-excel');
Route::get('stock-balances', [StockBalanceController::class, 'index'])->middleware('auth')->name('stock-balances.index');
Route::get('cash-books/export-pdf', [CashBookController::class, 'exportPdf'])->middleware('auth')->name('cash-books.export-pdf');
Route::get('cash-books/export-excel', [CashBookController::class, 'exportExcel'])->middleware('auth')->name('cash-books.export-excel');
Route::resource('cash-books', CashBookController::class)->middleware('auth');
Route::get('expenses/export-pdf', [ExpenseController::class, 'exportPdf'])->middleware('auth')->name('expenses.export-pdf');
Route::resource('expenses', ExpenseController::class)->middleware('auth');
Route::resource('journals', JournalController::class)->middleware('auth');
Route::resource('accounts', ChartOfAccountController::class)->middleware('auth');
Route::resource('bank-loans', BankLoanController::class)->middleware('auth');
Route::get('bank-loans/{bank_loan}/print', [BankLoanController::class, 'print'])->middleware('auth')->name('bank-loans.print');
Route::get('bank-loans/{bank_loan}/pdf', [BankLoanController::class, 'downloadPdf'])->middleware('auth')->name('bank-loans.pdf');
Route::post('bank-loans/{bank_loan}/transactions', [BankLoanController::class, 'storeTransaction'])->middleware('auth')->name('bank-loans.transactions.store');
Route::delete('bank-loans/{bank_loan}/transactions/{transaction}', [BankLoanController::class, 'destroyTransaction'])->middleware('auth')->name('bank-loans.transactions.destroy');
Route::resource('customer-credits', CustomerCreditController::class)->middleware('auth');
Route::get('customer-credits/{customer_credit}/apply', [CustomerCreditController::class, 'applyForm'])->middleware('auth')->name('customer-credits.apply.form');
Route::post('customer-credits/{customer_credit}/apply', [CustomerCreditController::class, 'apply'])->middleware('auth')->name('customer-credits.apply');
Route::get('purchases/{purchase}/payment', [PurchaseController::class, 'paymentForm'])->middleware('auth')->name('purchases.payment.form');
Route::post('purchases/{purchase}/payment', [PurchaseController::class, 'pay'])->middleware('auth')->name('purchases.payment');

Route::prefix('reports')->middleware('auth')->name('reports.')->group(function () {
    Route::get('profit-loss', [ReportController::class, 'profitAndLoss'])->name('profit-loss');
    Route::get('balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance-sheet');
    Route::get('debt-receivable', [DebtReceivableReportController::class, 'index'])->name('debt-receivable');
    Route::get('debt-receivable/export-excel', [DebtReceivableReportController::class, 'exportExcel'])->name('debt-receivable.export-excel');
});

// Data Management (Import/Export) - Admin Only
Route::prefix('data-management')->middleware('auth')->name('data-management.')->group(function () {
    Route::get('/', [DataManagementController::class, 'index'])->name('index');
    Route::get('/export', [DataManagementController::class, 'export'])->name('export');
    Route::post('/import', [DataManagementController::class, 'import'])->name('import');
});
