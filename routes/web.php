<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Dashboard\ArchiveController;
use App\Http\Controllers\Dashboard\CustomersReportController;
use App\Http\Controllers\Dashboard\Invoices_ReportController;
use App\Http\Controllers\Dashboard\InvoicesAttachmentsController;
use App\Http\Controllers\Dashboard\InvoicesController;
use App\Http\Controllers\Dashboard\InvoicesDetailsController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\SectionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::resource('invoices', InvoicesController::class);
Route::resource('sections', SectionController::class);
Route::resource('products', ProductController::class);
Route::resource('invoices_attachments', InvoicesAttachmentsController::class);
Route::resource('invoices_archive', ArchiveController::class);
Route::get('print_invoice/{id}', [InvoicesController::class, 'print_invoices'])->name('print_invoice');
Route::get('export_invoices', [InvoicesController::class, 'export'])->name('export_invoices');

Route::get('edit/invoices/{id}', [InvoicesController::class, 'edit'])->name('edit.invoices');
Route::get('status_show/{id}', [InvoicesController::class, 'show'])->name('status_show');
Route::post('status_update/{id}', [InvoicesController::class, 'status_update'])->name('status_update');
Route::get('invoices_paid', [InvoicesController::class, 'invoicesPaid'])->name('invoices_paid');
Route::get('invoices_unpaid', [InvoicesController::class, 'invoicesUnpaid'])->name('invoices_unpaid');
Route::get('invoices_partial', [InvoicesController::class, 'invoicesPartial'])->name('invoices_partial');

Route::get('section/{id}', [InvoicesController::class,'getProduct'])->name('getProduct');
Route::get('invoices/details/{id}', [InvoicesDetailsController::class,'edit'])->name('invoices.Details');

Route::get('download/{invoice_number}/{file_name}', [InvoicesDetailsController::class,'get_file'])->where('file_name', '.*')->name('download');

Route::get('view_file/{invoice_number}/{file_name}', [InvoicesDetailsController::class,'view_file'])->name('view_file');
Route::Delete('invoices/delete/{id}', [InvoicesDetailsController::class,'destroy'])->name('invoices.delete');






Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {

    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);

});

Route::get('invoices_report',[Invoices_ReportController::class,'index'])->name('invoices_report');

Route::post('Search_invoices', [Invoices_ReportController::class,'Search_invoices'])->name('Search_invoices');

Route::get('customers_report',[CustomersReportController::class,'index'])->name("customers_report");

Route::post('Search_customers_report', [CustomersReportController::class,'customers_report'])->name('Search_customers_report');
Route::get('mark_as_read_all',[InvoicesController::class,'mark_as_read_all'])->name('mark_as_read_all');
Route::get('/{page}', [AdminController::class,'index']);
