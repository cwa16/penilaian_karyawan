<?php

use App\Http\Controllers\AssessmentMonitoringController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDetailsController;
use App\Http\Controllers\EvaluatorSettingController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\KpiKualitatifController;
use App\Http\Controllers\ManagerAssessmentController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\PerformanceCriteriaController;
use App\Http\Controllers\PerformancePeriodController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SummaryController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'check.token'])->get('/doc-app', function (Request $request) {
    $token = $request->query('token');
    $appId = $request->query('app_id');

    $response = Http::withToken($token)->get("http://192.168.99.202/bskp-gate/public/api/profile?app_id={$appId}");

    if (! $response->ok()) {
        abort(401);
    }

    $data = $response->json();

    $user = User::firstWhere('email', $data['email']);

    if ($user) {
        Auth::guard('web')->login($user);

        return redirect('/dashboard');
    } else {
        abort(403, 'User tidak ditemukan di aplikasi ini');
    }
});

#KPI_Kualitatif
Route::get('/kpi-kualitatif', [KpiKualitatifController::class, 'periods'])
    ->name('kpi-kualitatif.periods');

Route::get('/kpi-kualitatif/{period}', [KpiKualitatifController::class, 'index'])
    ->name('kpi-kualitatif.index');

Route::post('/kpi-kualitatif/import/{period}', [KpiKualitatifController::class, 'import'])
    ->name('kpi-kualitatif.import');

Route::get('/criteria/export/pdf',
    [PerformanceCriteriaController::class, 'exportPdf']
)->name('criteria.export.pdf');
#monitoring
Route::get('/assessment-monitoring',
    [AssessmentMonitoringController::class, 'index']
)->name('assessment.monitoring');

#PDF form criteria
Route::get('/criteria/export/pdf',
    [PerformanceCriteriaController::class, 'exportPdf']
)->name('criteria.export');

#Import Excel criteria
Route::post('/criteria/import',
    [PerformanceCriteriaController::class, 'import']
)->name('criteria.import');

#PDF form detail summary
Route::get('/summary/{nik}/export-pdf', [SummaryController::class, 'exportPdfByNik'])
    ->name('summary.export.pdf');

#monitoring
Route::get('/assessment-monitoring',
    [AssessmentMonitoringController::class, 'index']
)->name('assessment.monitoring');

#creteria
Route::resource('criteria', PerformanceCriteriaController::class);

#KPI
Route::get('/kpi', [KpiController::class, 'index'])->name('kpi.index');
Route::post('/kpi/import', [KpiController::class, 'import'])->name('kpi.import');
Route::get('/kpi/{id}', [KpiController::class, 'show'])->name('kpi.show');
#creteria
Route::resource('criteria', PerformanceCriteriaController::class)
    ->parameters([
        'criteria' => 'criteria',
    ]);
Route::get('/upload', function () {return view('upload');});
Route::post('/import-csv', [ImportController::class, 'import']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/import', function () {
    return view('import');
});

Route::post('/import-csv', [EmployeeController::class, 'import'])->name('import.csv');

// redirect awal ke login
Route::get('/', function () {
    return redirect('/login');
});

// dashboard (WAJIB LOGIN)

// profile (WAJIB LOGIN)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/settings/manager-assessment', [ManagerAssessmentController::class, 'index'])->name('settings.manager-assessment');

Route::post('/settings/manager-assessment', [ManagerAssessmentController::class, 'store'])->name('settings.manager-assessment.store');

Route::get('/summary/{id}', [SummaryController::class, 'index'])->name('summary');

Route::get('/summary/{id}/export-excel', [SummaryController::class, 'exportExcel'])
    ->name('summary.export.excel');

Route::get(
    '/summary/{assessment}/detail',
    [\App\Http\Controllers\SummaryController::class, 'detail']
)->name('summary.detail');

Route::middleware(['auth', 'role:HRD'])->group(function () {
    Route::get('/evaluator-settings', [EvaluatorSettingController::class, 'index'])->name('evaluator-settings.index');
    Route::post('/evaluator-settings', [EvaluatorSettingController::class, 'store'])->name('evaluator-settings.store');
    Route::prefix('admin/performance')->name('admin.performance.')->group(function () {
        Route::resource('periods', PerformancePeriodController::class);
    });

    Route::get('/performance/input/{periodId}/{nik}', [PerformanceController::class, 'form'])->name('performance.input');
    Route::post('/performance/input/save', [PerformanceController::class, 'save']);

    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    #Employee-details
    Route::prefix('admin/employee-details')->group(function () {
        Route::get('/', [EmployeeDetailsController::class, 'index'])->name('employee-details.index');
        Route::get('/{id}', [EmployeeDetailsController::class, 'detail'])->name('employee-details.detail');
    });
});

Route::middleware(['auth', 'role:administrator'])->group(function () {

    Route::get('/user-roles', [UserRoleController::class, 'index'])->name('user-roles.index');
    Route::post('/user-roles', [UserRoleController::class, 'sync'])->name('user-roles.sync');

    Route::prefix('admin/performance')->name('admin.performance.')->group(function () {
        Route::resource('periods', PerformancePeriodController::class);
    });

    Route::get('/performance/input/{periodId}/{nik}', [PerformanceController::class, 'form'])->name('performance.input');
    Route::post('/performance/input/save', [PerformanceController::class, 'save']);
});

Route::middleware(['auth', 'role:inputer'])->group(function () {
    Route::get('/performance/{period}/employees', [PerformanceController::class, 'employeesByPeriod'])->name('performance.employees');

    Route::get('/performance/periods', [PerformancePeriodController::class, 'index'])->name('performance.periods');
    Route::get('/performance/input/{periodId}/{nik}', [PerformanceController::class, 'form'])->name('performance.input');
    Route::post('/performance/input/save', [PerformanceController::class, 'save']);
});

// ROUTE LOGIN BAWAAN BREEZE
require __DIR__ . '/auth.php';
