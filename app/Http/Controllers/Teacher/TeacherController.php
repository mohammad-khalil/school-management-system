<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeachers;
use App\Models\Gender;
use App\Models\Specialization;
use App\Repository\TeacherRepositoryInterface;

class TeacherController extends Controller
{
    protected $teacher;
    
    public function __construct(TeacherRepositoryInterface $teacher) {
        $this->teacher = $teacher;
    }

    public function index()
    {
        $teachers =  $this->teacher->getAllTeachers();
        return view('pages.teachers.teachers',compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $specializations =  $this->teacher->getSpecializations();
        $genders =  $this->teacher->getGenders();
        return view('pages.teachers.create',compact('specializations','genders'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTeachers $request)
    {
        return $this->teacher->storeTeacher($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Teacher  $teacher
     * @return \Illuminate\Http\Response
     */
    public function show(Teacher $teacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Teacher  $teacher
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $teacher = $this->teacher->editTeacher($id);
        $specializations =  $this->teacher->getSpecializations();
        $genders =  $this->teacher->getGenders();
        return view('pages.teachers.Edit',compact('teacher','specializations','genders'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Teacher  $teacher
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        return $this->teacher->updateTeacher($request);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Teacher  $teacher
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        return $this->teacher->deleteTeacher($request);

    }


    
    public function studentsbyteacher($id)
    {
        return $this->teacher->studentsbyteacher($id);

    }

    public function subjectsbyteacher($id)
    {
        return $this->teacher->subjectsbyteacher($id);

    }

    public function classroomsbyteacher($id)
    {
        return $this->teacher->classroomsbyteacher($id);

    }


    public function classroomsbyteacher2($id)
    {
        return $this->teacher->classroomsbyteacher2($id);

    }

    public function teacherAttendence(Request $request)
    {
        return $this->teacher->teacherAttendence($request);

    }
    
    
    public function dashboardData()
    {
        return $this->teacher->dashboardData();

    }
}
