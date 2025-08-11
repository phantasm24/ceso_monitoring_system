<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogController;
use App\Http\Controllers\FormsController;
use App\Http\Controllers\FacultyController;
use App\Http\Middleware\PreventBackHistory;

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

Route::get('/', [LogController::class, 'landing'])->name('login_landing');
Route::post('/login', [LogController::class, 'login'])->name('login');
Route::get('/logout', [LogController::class, 'logout'])->name('logout');

Route::middleware(['check.session', 'prevent-back-history'])->group(function () {
    Route::get('admin/dashboard', [FormsController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('admin/faculty', [FacultyController::class, 'faculty'])->name('admin.faculty');
    Route::get('/admin/services', [FormsController::class, 'adminReports'])->name('admin.reports');
    Route::get('/coordinator/dashboard', [FormsController::class, 'coordsDashboard'])->name('coords.dashboard');
    Route::get('/coordinator/services', [FormsController::class, 'coordsReports'])->name('coords.reports');
    Route::get('/faculty/dashboard', [FacultyController::class, 'facultyDashboard'])->name('faculty.dashboard');
});

Route::get('/faculty/forms', [LogController::class, 'forms'])->name('faculty.forms');

Route::post('/terms/store', [FormsController::class, 'createTerm'])->name('terms.store');
Route::get('/admin/faculty/filter', [FacultyController::class, 'filterFaculty'])->name('admin.faculty.filter');
Route::post('/admin/faculty/store', [FacultyController::class, 'createFaculty'])->name('admin.faculty.store');
Route::get('/admin/faculty/{id}/fetch', [FacultyController::class, 'fetchFaculty']);
Route::post('/admin/faculty/update', [FacultyController::class, 'updateFaculty'])->name('faculty.update');
Route::post('/admin/faculty/reset-password', [FacultyController::class, 'resetPassword']);
Route::post('/admin/faculty/delete', [FacultyController::class, 'deleteFaculty']);
Route::get('/faculty/forms', [FormsController::class, 'forms'])->name('faculty.forms');
Route::post('/faculty/forms/store', [FormsController::class, 'store'])->name('documents.store');
Route::post('/admin/services/filter', [FormsController::class, 'filterReports'])->name('admin.services.filter');
Route::post('/admin/services/faculty-documents', [FormsController::class, 'getFacultyDocuments'])->name('admin.services.faculty.documents');
Route::post('/admin/services/faculty-documents/files', [FormsController::class, 'getSectionFiles'])->name('admin.services.section.files');

Route::get('/coordinator/forms', [FormsController::class, 'coordsForms'])->name('coords.forms');
Route::post('/documents/action', [FormsController::class, 'action'])->name('documents.action');
Route::get('/coordinator/forms/{documentId}', [FormsController::class, 'getDocumentFiles']);
Route::put('/coordinator/documents/update/{id}', [FormsController::class, 'updateDocument'])->name('documents.update');
Route::get('/coordinator/faculty-list', [FormsController::class, 'getFacultyList'])->name('coordinator.faculty.list');
Route::post('/coordinator/services/faculty-documents', [FormsController::class, 'coordsGetFacultyDocuments'])->name('coordinator.services.faculty.documents');
Route::post('/coordinator/services/faculty-documents/files', [FormsController::class, 'coordsGetSectionFiles'])->name('coordinator.services.section.files');

Route::post('/faculty/login', [FacultyController::class, 'facultyLogin'])->name('faculty.login');
Route::middleware(['auth'])->get('/faculty/profile', [FacultyController::class, 'getProfile'])->name('faculty.profile');
Route::post('/faculty/first-login/change-password', [FacultyController::class, 'changePassword'])->name('faculty.first-login.change-password');
Route::post('/faculty/update', [FacultyController::class, 'updateProfile'])->name('faculty.update');
Route::post('/faculty/update-account', [FacultyController::class, 'updateAccount'])->name('faculty.update.account');
Route::post('/faculty/documents/store', [FormsController::class, 'store'])->name('faculty.documents.store');
Route::get('/faculty/search', [FacultyController::class, 'search']);
Route::get('/faculty/department-members', [FacultyController::class, 'getDepartmentFaculty']);
Route::get('/get-files/{id}', function ($id) {
    $document = Document::find($id);

    if (!$document) {
        return response()->json(['files' => []]);
    }

    return response()->json(['files' => json_decode($document->files) ?? []]);
});
Route::post('/documents/{id}/resubmit', [FormsController::class, 'resubmit']);
Route::post('/upload-files', [FormsController::class, 'uploadFiles']);
Route::delete('/file/delete', [FormsController::class, 'deleteFile'])->name('file.delete');
Route::get('/check-active-term', [FormsController::class, 'checkActiveTerm']);