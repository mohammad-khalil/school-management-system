<?php

use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Classroom\ClassroomController;
use App\Http\Controllers\Exam\ExamController;
use App\Http\Controllers\Quizze\QuizzeController;
use App\Http\Controllers\Question\QuestionController;
use App\Http\Controllers\Fee\FeeController;
use App\Http\Controllers\Fee\FeeInvoiceController;
use App\Http\Controllers\Library\LibraryController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Stage\StageController;
use App\Http\Controllers\Student\GraduatedController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Student\PromotionController;
use App\Http\Controllers\Student\StudentReceiptController;
use App\Http\Controllers\Students\PromotionController as StudentsPromotionController;
use App\Http\Controllers\Teacher\TeacherController;
use App\Http\Controllers\Subject\SubjectController;
use App\Http\Controllers\UserController;
use App\Http\Livewire\Calendar;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/* Route::get('/', function () {
    return view('welcome');
}); */


//require __DIR__.'/auth.php';


/* Route::group(
    [
        'middleware' => ['guest']
    ], function(){ 
        Route::get('/', function () {
            //return view('auth.login');
            return view('auth.selection');
        });
    }); */

 /*    Route::get('logout', function () {
        //return view('empty');
        return view('auth.selection');
    })->name('logout');
 */

 Livewire::component('calendar', Calendar::class);
Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath'/* ,'auth' */ ]
    ], function(){ 
        Route::get('/', function () {
            //return view('empty');
            return view('auth.selection');
        })->name('selection');              //->name('dashboard');

        //Route::group(['namespace' => 'Auth'],function(){ 
        Route::get('login/{type}',[AuthenticatedSessionController::class,'loginForm'])->name('login.show');
     /* here */    Route::post('login',[AuthenticatedSessionController::class,'store'])->name('login');
        Route::get('logout/{type}',[AuthenticatedSessionController::class,'destroy'])->name('logout');
        Route::get('dashboard', function () {
                //return view('empty');
                return view('dashboard');
            })->name('dashboard');

        Route::get('registeruser',[AuthenticatedSessionController::class,'registeruser'])->name('registeruser');
        Route::post('register',[AuthenticatedSessionController::class,'register'])->name('register');
        // Stage //
        Route::group(['namespace' => 'Stage'],function(){ 
            Route::get('stages',[StageController::class,'index'])->name('stages');
        });

        Route::group(['namespace' => 'Stage'],function(){ 
            Route::post('/stages/store',[StageController::class,'store'])->name('stages.store');
        });
        
        Route::group(['namespace' => 'Stage'],function(){ 
            Route::put('/stages/update',[StageController::class,'update'])->name('stages.update');
        }); 
        
        Route::group(['namespace' => 'Stage'],function(){ 
            Route::delete('/stages/destroy',[StageController::class,'destroy'])->name('stages.destroy');
        });

        // Classroom //
        Route::group(['namespace' => 'Classroom'],function(){ 
            Route::get('classrooms',[ClassroomController::class,'index'])->name('classrooms');
        });

        Route::group(['namespace' => 'Classroom'],function(){ 
            Route::post('/classrooms/store',[ClassroomController::class,'store'])->name('classrooms.store');
        });
        
        Route::group(['namespace' => 'Classroom'],function(){ 
            Route::put('/classrooms/update',[ClassroomController::class,'update'])->name('classrooms.update');
        }); 
        
        Route::group(['namespace' => 'Classroom'],function(){ 
            Route::delete('/classrooms/destroy',[ClassroomController::class,'destroy'])->name('classrooms.destroy');
        });  
        Route::group(['namespace' => 'Classroom'],function(){ 
            Route::delete('/classrooms/destroyall',[ClassroomController::class,'destroyall'])->name('classrooms.destroyall');
        });  

        Route::group(['namespace' => 'Classroom'],function(){ 
            Route::post('/classrooms/filter',[ClassroomController::class,'classroomsFilter'])->name('classrooms.filter');
        }); 

        // Parent
        Route::view('add_parent','livewire.show_Form');

        //Teacher
        Route::group(['namespace' => 'Teacher'],function(){ 
            Route::get('teachers',[TeacherController::class,'index'])->name('teachers');
            Route::delete('/teachers/destroy',[TeacherController::class,'destroy'])->name('teachers.destroy');
            Route::put('/teachers/update',[TeacherController::class,'update'])->name('teachers.update');
            Route::get('/teachers/create',[TeacherController::class,'create'])->name('teachers.create');
            Route::post('/teachers/store',[TeacherController::class,'store'])->name('teachers.store');
            Route::get('/teachers/edit/{id}',[TeacherController::class,'edit'])->name('teachers.edit');

        });

  


        // Students
        Route::group(['namespace' => 'Student'],function(){ 
        Route::get('students',[StudentController::class,'index'])->name('students');
        Route::post('/students/store',[StudentController::class,'store'])->name('students.store');
        Route::get('/students/create',[StudentController::class,'create'])->name('students.create');
        Route::get('/students/edit/{id}',[StudentController::class,'edit'])->name('students.edit');
        Route::put('/students/update',[StudentController::class,'update'])->name('students.update');
        Route::delete('/students/destroy',[StudentController::class,'destroy'])->name('students.destroy');
        Route::get('/students/show/{id}',[StudentController::class,'show'])->name('students.show');
        
        Route::get('/Get_classrooms/{id}',[StudentController::class,'Get_classrooms']);
        Route::get('/Get_Students_By_Classroom',[StudentController::class,'Get_Students_By_Classroom']);

        Route::post('Upload_attachment', [StudentController::class,'Upload_attachment'])->name('Upload_attachment');
        Route::get('Download_attachment/{studentsname}/{filename}', [StudentController::class,'Download_attachment'])->name('Download_attachment');
        Route::post('Delete_attachment', [StudentController::class,'Delete_attachment'])->name('Delete_attachment');

        Route::get('promotions', [PromotionController::class,'index'])->name('promotions');
        Route::post('/promotion/store', [PromotionController::class,'store'])->name('promotion.store');
        Route::get('/promotions_management', [PromotionController::class,'create'])->name('promotions_management');
        Route::delete('/promotion/destroy', [PromotionController::class,'destroy'])->name('promotion.destroy');
       /*  Route::get('/students/edit', [PromotionController::class,'edit'])->name('students.edit');
        Route::get('/students/show', [PromotionController::class,'show'])->name('students.show'); */
        
        Route::get('/graduations', [GraduatedController::class,'index'])->name('graduations');
        Route::get('/graduations/create', [GraduatedController::class,'create'])->name('graduations.create');
        Route::post('/graduations/store', [GraduatedController::class,'store'])->name('graduations.store');
        Route::put('/graduations/update', [GraduatedController::class,'update'])->name('graduations.update');
        Route::delete('/graduations/destroy', [GraduatedController::class,'destroy'])->name('graduations.destroy');

        Route::get('student_receipt/show/{id}', [StudentReceiptController::class,'show'])->name('student_receipt.show');
        Route::post('student_receipt/store', [StudentReceiptController::class,'store'])->name('student_receipt.store');
        Route::get('/student_receipt', [StudentReceiptController::class,'index'])->name('student_receipt');
        Route::get('/student_receipt/edit/{id}', [StudentReceiptController::class,'edit'])->name('student_receipt.edit');
        Route::put('/student_receipt/update', [StudentReceiptController::class,'update'])->name('student_receipt.update');
        Route::delete('/student_receipt/destroy', [StudentReceiptController::class,'destroy'])->name('student_receipt.destroy');
        // Route::get('/Get_FeeAmount/{id}',[FeeController::class,'Get_FeeAmount']);
        
        }); 


        Route::group(['namespace' => 'Fee'],function(){
        Route::get('/fees', [FeeController::class,'index'])->name('fees');
        Route::get('/fees/create', [FeeController::class,'create'])->name('fees.create');
        Route::get('/fees/edit/{id}', [FeeController::class,'edit'])->name('fees.edit');
        Route::post('/fees/store', [FeeController::class,'store'])->name('fees.store');
        Route::put('/fees/update', [FeeController::class,'update'])->name('fees.update');
        Route::delete('/fees/destroy', [FeeController::class,'destroy'])->name('fees.destroy');
        Route::delete('/fees/destroyall', [FeeController::class,'destroyall'])->name('fees.destroyall');

        Route::get('/fee_invoices/create', [FeeInvoiceController::class,'create'])->name('fee_invoices.create');
        Route::get('fee_invoices/show/{id}', [FeeInvoiceController::class,'show'])->name('fee_invoices.show');
        Route::post('fee_invoices/store', [FeeInvoiceController::class,'store'])->name('fee_invoices.store');
        Route::get('/fee_invoices', [FeeInvoiceController::class,'index'])->name('fee_invoices');
        //Route::get('/addInvoice', [FeeInvoiceController::class,'addInvoice'])->name('addInvoice');
        Route::get('/students_fees', [FeeInvoiceController::class,'students_fees'])->name('students_fees');
        
        Route::get('/fee_invoices/edit/{id}', [FeeInvoiceController::class,'edit'])->name('fee_invoices.edit');
        Route::put('/fee_invoices/update', [FeeInvoiceController::class,'update'])->name('fee_invoices.update');
        Route::delete('/fee_invoices/destroy', [FeeInvoiceController::class,'destroy'])->name('fee_invoices.destroy');
        });

       
     

        Route::group(['namespace' => 'Attendance'],function(){
        Route::get('attendances/show/{id}', [AttendanceController::class,'show'])->name('attendances.show');
        Route::post('attendences/store', [AttendanceController::class,'store'])->name('attendances.store');
        //Route::get('/attendences', [AttendanceController::class,'index'])->name('attendances');
        Route::get('/stages_attendances', [AttendanceController::class,'index'])->name('stages_attendances');
        Route::get('/attendances/edit/{id}', [AttendanceController::class,'edit'])->name('attendances.edit');
        Route::put('/attendances/update', [AttendanceController::class,'update'])->name('attendances.update');
        Route::delete('/attendances/destroy', [AttendanceController::class,'destroy'])->name('attendances.destroy');
        });



        Route::group(['namespace' => 'Subject'],function(){
        Route::get('subjects/show/{id}', [SubjectController::class,'show'])->name('subjects.show');
        Route::post('subjects/store', [SubjectController::class,'store'])->name('subjects.store');
        Route::get('/subjects/create', [SubjectController::class,'create'])->name('subjects.create');
        Route::get('/subjects', [SubjectController::class,'index'])->name('subjects');
        Route::get('/subjects/edit/{id}', [SubjectController::class,'edit'])->name('subjects.edit');
        Route::put('/subjects/update', [SubjectController::class,'update'])->name('subjects.update');
        Route::delete('/subjects/destroy', [SubjectController::class,'destroy'])->name('subjects.destroy');


        Route::get('/Get_subjects_by_classroom/{id}',[SubjectController::class,'Get_subjects_by_classroom']);
        Route::get('/Get_teachers_by_subject/{id}',[SubjectController::class,'Get_teachers_by_subject']);
        });

        Route::group(['namespace' => 'Exam'],function(){
        Route::get('exams/show/{id}', [ExamController::class,'show'])->name('exams.show');
        Route::post('exams/store', [ExamController::class,'store'])->name('exams.store');
        Route::get('/exams/create', [ExamController::class,'create'])->name('exams.create');
        Route::get('/exams', [ExamController::class,'index'])->name('exams');
        Route::get('/exams/edit/{id}', [ExamController::class,'edit'])->name('exams.edit');
        Route::put('/exams/update', [ExamController::class,'update'])->name('exams.update');
        Route::delete('/exams/destroy', [ExamController::class,'destroy'])->name('exams.destroy');
        });


        Route::group(['namespace' => 'Quizze'],function(){
        Route::get('quizzes/show/{id}', [QuizzeController::class,'show'])->name('quizzes.show');
        Route::post('quizzes/store', [QuizzeController::class,'store'])->name('quizzes.store');
        Route::get('/quizzes/create', [QuizzeController::class,'create'])->name('quizzes.create');
        Route::get('/quizzes', [QuizzeController::class,'index'])->name('quizzes');
        Route::get('/quizzes/edit/{id}', [QuizzeController::class,'edit'])->name('quizzes.edit');
        Route::put('/quizzes/update', [QuizzeController::class,'update'])->name('quizzes.update');
        Route::delete('/quizzes/destroy', [QuizzeController::class,'destroy'])->name('quizzes.destroy');
        });

        Route::group(['namespace' => 'Question'],function(){
        Route::get('questions/show/{id}', [QuestionController::class,'show'])->name('questions.show');
        Route::post('questions/store', [QuestionController::class,'store'])->name('questions.store');
        Route::get('/questions/create/{id}', [QuestionController::class,'create'])->name('questions.create');
        Route::get('/questions/{id}', [QuestionController::class,'index'])->name('questions');
        Route::get('/questions/edit/{id}', [QuestionController::class,'edit'])->name('questions.edit');
        Route::put('/questions/update', [QuestionController::class,'update'])->name('questions.update');
        Route::delete('/questions/destroy', [QuestionController::class,'destroy'])->name('questions.destroy');
        });

        Route::group(['namespace' => 'Library'],function(){
        Route::get('library/show/{id}', [LibraryController::class,'show'])->name('library.show');
        Route::post('library/store', [LibraryController::class,'store'])->name('library.store');
        Route::get('/library/create', [LibraryController::class,'create'])->name('library.create');
        Route::get('/library', [LibraryController::class,'index'])->name('library');
        Route::get('/library/edit/{id}', [LibraryController::class,'edit'])->name('library.edit');
        Route::put('/library/update', [LibraryController::class,'update'])->name('library.update');
        Route::delete('/library/destroy', [LibraryController::class,'destroy'])->name('library.destroy');
        Route::get('download_file/{filename}', [LibraryController::class,'downloadAttachment'])->name('downloadAttachment');
        Route::get('delete_book/{id}', [LibraryController::class,'destroy'])->name('delete_book');
        });

        
        Route::get('roles',[RoleController::class,'index'])->name('roles');
        Route::delete('/roles/destroy',[RoleController::class,'destroy'])->name('roles.destroy');
        Route::put('/roles/update',[RoleController::class,'update'])->name('roles.update');
        Route::get('/roles/create',[RoleController::class,'create'])->name('roles.create');
        Route::post('/roles/store',[RoleController::class,'store'])->name('roles.store');
        Route::get('/roles/edit/{id}',[RoleController::class,'edit'])->name('roles.edit');

        
        Route::resource('/users',UserController::class);      
        Route::get('/users/destroy',[UserController::class,'destroy'])->name('users.destroy');


        Route::get('settings', [SettingController::class,'index'])->name('settings');
        Route::put('/settings/update', [SettingController::class,'update'])->name('settings.update');

    });
