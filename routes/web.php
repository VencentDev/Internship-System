<?php
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\UniversityController;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\User;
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

Route::get('/', function () {
    return view('auth.login');
});

/*
<<--------------------------Coordinator----------------------------------->>

*/
Route::post('/project/{project}/removeTrainee', [App\Http\Controllers\ProjectController::class, 'removeTrainee'])->name('project.removeTrainee')->middleware('iscoordinator');
Route::get('coordinator/assignments/{assignment}', 'App\Http\Controllers\AssignmentController@showForCoordinator')->name('coordinator.assignments.show')->middleware('iscoordinator');
Route::delete('coordinator/assignments/{assignment}', 'App\Http\Controllers\AssignmentController@destroy')->name('assignments.destroy')->middleware('iscoordinator');
Route::put('coordinator/assignments/{assignment}', 'App\Http\Controllers\AssignmentController@update')->name('assignments.update')->middleware('iscoordinator');
Route::get('coordinator/assignments/{assignment}/edit', 'App\Http\Controllers\AssignmentController@edit')->name('assignments.edit')->middleware('iscoordinator');
Route::post('/projects/{project}/addTrainee', 'App\Http\Controllers\ProjectController@addTrainee')->name('projects.addTrainee')->middleware('iscoordinator');
Route::post('coordinator/assignments', 'App\Http\Controllers\AssignmentController@store')->name('assignments.store')->middleware('iscoordinator');
Route::put('/projects/{project}', 'App\Http\Controllers\ProjectController@update')->name('projects.update')->middleware('iscoordinator');
Route::get('coordinator/coordinatorDash', 'App\Http\Controllers\HomeController@coordinatorDash')->name('coordinator.coordinatorDash')->middleware('iscoordinator');
Route::get('coordinator/coordinatorDash', 'App\Http\Controllers\ProjectController@index')->name('coordinator.coordinatorDash')->middleware('iscoordinator');
Route::post('coordinator/projects', 'App\Http\Controllers\ProjectController@store')->name('projects.store')->middleware('iscoordinator');
Route::delete('coordinator/projects/{project}', 'App\Http\Controllers\ProjectController@destroy')->middleware('iscoordinator')->name('projects.destroy');
Route::get('coordinator/projects/{project}', 'App\Http\Controllers\ProjectController@show')->middleware('iscoordinator')->name('projects.show');
Route::get('/projects/{project}/edit', 'App\Http\Controllers\ProjectController@edit')->name('projects.edit')->middleware('iscoordinator');
/*
<<--------------------------Admin----------------------------------->>

*/
// Route::put('users/{user}', 'App\Http\Controllers\UserController@update')->name('users.update')->middleware('role');

Route::get('admin/home', [App\Http\Controllers\HomeController::class, 'adminHome'])->name('admin.adminDash')->middleware('role');
Route::get('admin/trainees', function () {return view('admin.studentsTable');})->middleware('role');
Route::resource('users', 'App\Http\Controllers\UserController');
Route::delete('users/{user}', 'App\Http\Controllers\UserController@destroy')->name('users.destroy');
Route::get('admin/coordinators', 'App\Http\Controllers\UserController@showCoordinators')->middleware('role');
Route::get('admin/trainees', 'App\Http\Controllers\UserController@showTrainees')->middleware('role');
Route::get('admin/admins', 'App\Http\Controllers\UserController@showAdmins')->middleware('role');
/*
<<--------------------------Trainee----------------------------------->>

*/
Route::put('submittedTasks/{submittedTask}', 'App\Http\Controllers\SubmittedTaskController@update')->name('submittedTasks.update')->middleware('isTrainee');
Route::get('submitted_tasks/{submitted_task}/edit', 'App\Http\Controllers\SubmittedTaskController@edit')->name('submittedTasks.edit')->middleware('isTrainee');
Route::post('assignments/{assignment}/submit', 'App\Http\Controllers\SubmittedTaskController@store')->name('assignments.submit')->middleware('isTrainee');
Route::get('trainee/assignments/{assignment}', 'App\Http\Controllers\AssignmentController@show')->middleware('isTrainee')->name('trainee.assignments.show');
Route::get('trainee/traineeDash', 'App\Http\Controllers\HomeController@traineeDash')->name('trainee.traineeDash')->middleware('isTrainee');
Route::get('trainee/projects/{project}', 'App\Http\Controllers\ProjectController@showForTrainee')->middleware('isTrainee')->name('trainee.projects.show');
Route::delete('submittedTasks/{submittedTask}', 'App\Http\Controllers\SubmittedTaskController@destroy')->name('submittedTasks.destroy')->middleware('isTrainee');
/*
<<--------------------------authentication----------------------------------->>

*/
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Auth::routes();

Route::get('/sortData', function (Request $request) {
    $sortType = $request->input('sort');
    if($sortType == "id") {
        $data = User::orderBy('id')->get();
    } else if($sortType == "name") {
        $data = User::orderBy('name')->get();
    }
    return $data;
});
