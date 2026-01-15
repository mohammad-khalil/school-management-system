<?php

use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Classroom\ClassroomController;
use App\Http\Controllers\Exam\ExamController;
use App\Http\Controllers\Quizze\QuizzeController;
use App\Http\Controllers\Question\QuestionController;
use App\Http\Controllers\Fee\FeeController;
use App\Http\Controllers\Fee\FeeInvoiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Stage\StageController;
use App\Http\Controllers\Student\GraduatedController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Student\PromotionController;
use App\Http\Controllers\Student\StudentReceiptController;
use App\Http\Controllers\Students\PromotionController as StudentsPromotionController;
use App\Http\Controllers\Teacher\TeacherController;
use App\Http\Controllers\Subject\SubjectController;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ], function(){ 

      Route::get('/teacher/dashboard',[TeacherController::class,'dashboardData'])->name('teacher.dashboard');
      Route::get('studentsbyteacher/{id}',[TeacherController::class,'studentsbyteacher'])->name('studentsbyteacher');
      Route::get('subjectsbyteacher/{id}',[TeacherController::class,'subjectsbyteacher'])->name('subjectsbyteacher');
      Route::get('classroomsbyteacher/{id}',[TeacherController::class,'classroomsbyteacher'])->name('classroomsbyteacher');

      Route::get('classroomsbyteacher2/{id}',[TeacherController::class,'classroomsbyteacher2'])->name('classroomsbyteacher2');
      Route::get('teacherAttendence',[TeacherController::class,'teacherAttendence'])->name('teacherAttendence');
    });  
