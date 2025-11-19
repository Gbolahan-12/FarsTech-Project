<?php

use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseContentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\InstructorQuizController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;


Route::get('/',[DashboardController::class, 'welcomeCourseView'])->name('welcome');



Auth::routes();

// Authentication
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/profile/edit',[ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile',    [ProfileController::class, 'update'])->name('profile.update');
});


Route::middleware(['auth', 'role:student'])->prefix('student')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('student.dashboard');
    Route::post('/payment', [PaymentController::class, 'makePayment'])->name('make.payment');
    Route::get('change/password', [ChangePasswordController::class, 'changePasswordView'])->name('student.change.password');
    Route::post('change/password',[ChangePasswordController::class,'changePassword'])->name('student.submit.password');
    Route::get('/course/content', [CourseContentController::class, 'showUserContent'])->name('course.content');
    Route::get('/quiz', [InstructorQuizController::class, 'studentQuestionView'])->name('student.quiz.view');
    Route::post('/quiz/submission',[InstructorQuizController::class, 'studentQuizSubmission'])->name('submit.quiz');
    Route::get('/result',[InstructorQuizController::class, 'studentResultView'])->name('quiz.result');
});

Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'instructor'])->name('instructor.dashboard');
    Route::get('/dashboard/courses', [CourseContentController::class, 'instructorCourses'])->name('instructor.dashboard.courses');
    Route::get('/users',[CourseContentController::class,'instructorUserView'])->name('instructor.users');
    Route::get('/dashboard/create/course-content', [CourseContentController::class, 'createCourseContentView'])->name('instructor.course.create');
    Route::post('/dashboard/create/content-save', [CourseContentController::class, 'createCourseContentStore'])->name('instructor.course.store');
    Route::get('/course/contents',[CourseContentController::class,'showAllContent'])->name('content.lists');
    Route::get('/course/contents/edit/{id}', [CourseContentController::class, 'editContent'])->name('content.edit');
    Route::post('/course/contents/update/{id}', [CourseContentController::class, 'updateContent'])->name('content.update');
    Route::get('/course/contents/delete/{id}', [CourseContentController::class, 'deleteContent'])->name('content.delete');
    Route::get('/create/quiz', [InstructorQuizController::class,'createQuizView'])->name('instructor.create.quiz');
    Route::post('/create/quiz/store', [InstructorQuizController::class,'createQuizStore'])->name('instructor.quizzes.store');
    Route::get('/quizzes/view',[InstructorQuizController::class,'allQuizzes'])->name('all.quiz');
    Route::get('/quizzes/edit/{id}', [InstructorQuizController::class, 'editQuiz'])->name('instructor.quiz.edit');
    Route::post('/quizzes/update/{id}', [InstructorQuizController::class, 'updateQuiz'])->name('instructor.quiz.update');
    Route::get('/quizzes/delete/{id}', [InstructorQuizController::class, 'deleteQuiz'])->name('instructor.quiz.delete');
    Route::get('/quizzes/add/question',[InstructorQuizController::class, 'addQuestionView'])->name('instructor.quiz.add.question');
    Route::get('/quizzes/edit/question/{id}', [InstructorQuizController::class, 'editQuestion'])->name('instructor.quiz.edit.question');
    Route::post('/quizzes/update/question/{id}', [InstructorQuizController::class, 'updateQuestion'])->name('instructor.quiz.update.question');
    Route::get('/quizzes/delete/question/{id}', [InstructorQuizController::class, 'deleteQuestion'])->name('instructor.quiz.delete.question');
    Route::post('/quizzes/add/question/store',[InstructorQuizController::class, 'addQuestionStore'])->name('instructor.quiz.add.question.store');
    Route::get('quizzes/questions/{id}', [InstructorQuizController::class, 'quizQuestions'])->name('instructor.quiz.questions');
    Route::get('change/password', function(){
        return view('dashboards.instructors.password.change-password');
    })->name('instructor.change.password');
    Route::post('change/password',[ChangePasswordController::class,'changePassword'])->name('instructor.submit.password');

});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard/students', [DashboardController::class, 'userList'])->name('admin.dashboard.student');
    Route::get('/dashboard/instructors', [DashboardController::class, 'instructorList'])->name('admin.dashboard.instructor');
    Route::get('/dashboard/admin', [DashboardController::class, 'adminList'])->name('admin.dashboard.admin');
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('suspend/{id}', [UserController::class, 'suspendUser'])->name('users.suspend');
    Route::get('activate/{id}', [UserController::class, 'activateUser'])->name('users.activate');
    Route::get('/dashboard/create/admin/view',[DashboardController::class,'createAdminView'])->name('admin.dashboard.create.view');
    Route::post('/dashboard/create/admin',[DashboardController::class, 'createAdmin'])->name('admin.dashboard.create');
    Route::get('/dashboard/categories',[CategoryController::class,'coursesCategory'])->name('admin.dashboard.categories');
    Route::post('/dashboard/categories/create', [CategoryController::class, 'createCategory'])->name('admin.categories.store');
    Route::get('/dashboard/courses', [CourseController::class, 'courselist'])->name('admin.dashboard.course');
    Route::get('/user/payments', [PaymentController::class, 'showPayments'])->name('admin.user.payments');
    // To show exact course to edit
    Route::get('/dashboard/courses/edit/{id}', [CourseController::class, 'editCourse'])->name('admin.dashboard.course.edit');
    // To update exact course
    Route::post('/dashboard/courses/update/{id}', [CourseController::class, 'updateCourse'])->name('admin.dashboard.course.update');
    // To delete exact course
    Route::get('/dashboard/courses/delete/{id}', [CourseController::class, 'destroy'])->name('admin.dashboard.course.delete');
    Route::get('change/password', function(){
        return view('dashboards.admin.password.change-password');
    })->name('change.password');
    Route::post('change/password',[ChangePasswordController::class,'changePassword'])->name('admin.submit.password');
    Route::controller(CourseController::class)->prefix('dashboard/courses')->group(function ()          {
        Route::get('create',  'createCourseView')->name('admin.dashboard.course.create');
        Route::post('creating',  'createCourse')->name('admin.dashboard.course.create.submit');
    });
});




Route::fallback( [DashboardController::class, 'fallback'])->name('not-found');
