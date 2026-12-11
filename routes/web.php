<?php

use Illuminate\Support\Facades\Route;

// ==== Controllers ====
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SopController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PasswordController;

use App\Http\Controllers\Project\ProjectController;
use App\Http\Controllers\HRD\EmployeeController;
use App\Http\Controllers\HRD\ContractController;
use App\Http\Controllers\HRD\ContractNoteController;
use App\Http\Controllers\Employee\ContractController as EmployeeContractController;

Route::get('verify/{token}', [ContractController::class, 'verify'])
    ->name('contracts.verify');


/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'loginPage'])->name('login');
       Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // ---- Dashboard ----
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

      Route::get('/profile/password', [PasswordController::class, 'edit'])->name('password.own.edit');
    Route::put('/profile/password', [PasswordController::class, 'update'])->name('password.own.update');


    /*
    |----------------------------------------------------------------------
    | Employee — My Contracts
    |----------------------------------------------------------------------
    */
    Route::prefix('my-contracts')->name('employee.contracts.')->group(function () {
        Route::get('/',              [EmployeeContractController::class, 'index'])->name('index');
        Route::get('/{contract}',    [EmployeeContractController::class, 'show'])->name('show');
        Route::post('/{contract}/sign', [EmployeeContractController::class, 'sign'])->name('sign');
    });


    /*
    |----------------------------------------------------------------------
    | Master Data
    |----------------------------------------------------------------------
    */
    Route::resource('projects',  ProjectController::class);
    Route::resource('employees', EmployeeController::class);


    /*
    |----------------------------------------------------------------------
    | HRD — Contracts
    |----------------------------------------------------------------------
    | NOTE: Route custom (send, approve, bulk-*) HARUS dideklarasikan
    |       SEBELUM Route::resource agar tidak dianggap sebagai {contract}.
    */
    Route::prefix('contracts')->name('contracts.')->group(function () {
            Route::get('export', [ContractController::class, 'export'])->name('export');
            

        // -- Custom actions --
        Route::post('{contract}/send',         [ContractController::class, 'send'])->name('send');
        Route::get('{contract}/pdf-harian',    [ContractController::class, 'downloadPdfHarian'])->name('pdf-harian');
        Route::get('{contract}/pdf', [ContractController::class, 'download'])->name('pdf');
        Route::post('{contract}/approve-hrd',  [ContractController::class, 'approveHRD'])->name('approve.hrd');
        Route::post('{contract}/approve-head', [ContractController::class, 'approveHead'])->name('approve.head');
        Route::put('{contract}/stop', [ContractController::class, 'stop'])->name('stop');
        Route::get('create-new-from-existing/{id}', [ContractController::class, 'createNewFromExisting'])->name('create-new-from-existing');

        // -- Bulk actions --
        Route::delete('bulk-delete',      [ContractController::class, 'bulkDelete'])->name('bulk-delete');
        Route::delete('bulk-stop',      [ContractController::class, 'bulkDelete'])->name('bulk-stop');
        Route::post('bulk-send',          [ContractController::class, 'bulkSend'])->name('bulk-send');
        Route::post('bulk-approve-hrd',   [ContractController::class, 'bulkApproveHRD'])->name('bulk-approve-hrd');
        Route::post('bulk-approve-head',  [ContractController::class, 'bulkApproveHead'])->name('bulk-approve-head');

         Route::get('{contract}/notes',   [ContractNoteController::class, 'index'])->name('notes.index');
Route::post('{contract}/notes',  [ContractNoteController::class, 'store'])->name('notes.store');
Route::delete('notes/{note}',    [ContractNoteController::class, 'destroy'])->name('notes.destroy');
    });

    // -- Resource (index, create, store, show, edit, update, destroy) --
    Route::get('contracts/allowance-fields',
    [ContractController::class, 'allowanceFields']
)->name('contracts.allowance-fields');
    Route::resource('contracts', ContractController::class);


    /*
    |----------------------------------------------------------------------
    | User, SOP, Role
    |----------------------------------------------------------------------
    */
    Route::resource('user', UserController::class);
    Route::get('/users/{id}/contracts', [UserController::class, 'getUserContracts'])->name('user.contracts');
    Route::get('/users/{id}/contracts/profile', [UserController::class, 'getUserContractsProfile'])->name('user.contracts.profile');
    Route::resource('sop',  SopController::class);
    Route::resource('role', RoleController::class);

    Route::prefix('role')->name('role.')->group(function () {
        Route::post('updatePermissions',       [RoleController::class, 'updatePermissions'])->name('updatePermissions');
        Route::post('deletePermissions',       [RoleController::class, 'deletePermissions'])->name('deletePermissions');
        Route::post('updateSinglePermissions', [RoleController::class, 'updateSinglePermissions'])->name('updateSinglePermissions');
    });

    Route::get('/alat-kesehatan/{id}/pdf', [SopController::class, 'viewPdf'])->name('alat-kesehatan.pdf');


    /*
    |----------------------------------------------------------------------
    | Logout
    |----------------------------------------------------------------------
    */
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});