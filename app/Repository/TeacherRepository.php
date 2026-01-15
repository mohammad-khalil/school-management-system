<?php

namespace App\Repository;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Gender;
use App\Models\Specialization;
use App\Models\Stage;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Exception;
use Flasher\Laravel\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherRepository implements TeacherRepositoryInterface{

  public function getAllTeachers(){
      return Teacher::all();
  }


  public function getSpecializations(){
    $specializations = Specialization::all();
    return $specializations;
  }
  public function getGenders(){
    $genders = Gender::all();
    return $genders;
  }

  public function storeTeacher($request){
  
      $Teachers = new Teacher();
      $Teachers->email = $request->email;
      $Teachers->password =  Hash::make($request->password);
      $Teachers->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
      $Teachers->specialization_id = $request->specialization_id;
      $Teachers->gender_id = $request->gender_id;
      $Teachers->joining_date = $request->joining_date;
      $Teachers->address = $request->address;
      $Teachers->save();

     // toastr()->success(trans('messages.success'));
      return redirect()->route('teachers');

  }

  
  public function editTeacher($id) {
    return Teacher::findOrFail($id)->first();
  }

  public function updateTeacher($request){
    $teacher = Teacher::findOrFail($request->id);
    $teacher->email = $request->email;
    $teacher->password =  Hash::make($request->password);
    $teacher->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
    $teacher->specialization_id = $request->specialization_id;
    $teacher->gender_id = $request->gender_id;
    $teacher->joining_date = $request->joining_date;
    $teacher->address = $request->address;
    $teacher->save();
    return redirect()->route('teachers');

  }

  public function deleteTeacher($request){
    Teacher::findOrFail($request->id)->delete();
    return redirect()->route('teachers');

  }

  public function dashboardData(){
    $teacher_id =  Auth('teacher')->user()->id;
    $classroom_ids = Subject::where('teacher_id',Auth('teacher')->user()->id)->pluck('classroom_id');
    $subject_count = Subject::where('teacher_id',Auth('teacher')->user()->id)->count();
    $classroom_count = count(array_unique(array($classroom_ids)));
  
    $studentcount = Student::whereIn('classroom_id',$classroom_ids)->count();
  
    $classroom_ids = Subject::where('teacher_id',$teacher_id)->pluck('classroom_id');
    $students = Student::whereIn('classroom_id',$classroom_ids)->get();
    $subjects = Subject::where('teacher_id',$teacher_id)->get();
    $classrooms = Classroom::whereIn('id',$classroom_ids)->get();

    return view('pages.teachers.dashboard',compact('studentcount','subject_count','classroom_count','teacher_id','students','subjects','classrooms'));
  }

  public function studentsbyteacher($id) {
    $classroom_ids = Subject::where('teacher_id',$id)->pluck('classroom_id');
    $students = Student::whereIn('classroom_id',$classroom_ids)->get();
    return view('pages.students.index',compact('students'));
  }

  

  public function subjectsbyteacher($id) {
    $subjects = Subject::where('teacher_id',$id)->get();
    return view('pages.Subjects.index',compact('subjects'));
  }

  public function classroomsbyteacher($id) {
    $classroom_ids = Subject::where('teacher_id',$id)->pluck('classroom_id');
    $stages = Stage::all();
    $classrooms = Classroom::whereIn('id',$classroom_ids)->get();
    return view('pages.classrooms.classrooms',compact('classrooms','stages'));
  }

  public function classroomsbyteacher2($id) {
    $classroom_ids = Subject::where('teacher_id',$id)->pluck('classroom_id');
    $stages = Stage::all();
    $classrooms = Classroom::whereIn('id',$classroom_ids)->get();
    return view('pages.teachers.dashboard.classrooms',compact('classrooms','stages'));
  }


  public function teacherAttendence($request) {
    try {

      $attenddate = date('Y-m-d');
      $classid = $request->section_id;
      foreach ($request->attendences as $studentid => $attendence) {

          if ($attendence == 'presence') {
              $attendence_status = true;
          } else if ($attendence == 'absent') {
              $attendence_status = false;
          }

          Attendance::create([
              'student_id' => $studentid,
              'grade_id' => $request->grade_id,
              'classroom_id' => $request->classroom_id,
              'section_id' => $request->section_id,
              'teacher_id' => 1,
              'attendence_date' => $attenddate,
              'attendence_status' => $attendence_status
          ]);
      }
      toastr()->success(trans('messages.success'));
      return redirect()->back();
  } catch (Exception $e) {
      return redirect()->back()->withErrors(['error' => $e->getMessage()]);
  }
  }
  

}
