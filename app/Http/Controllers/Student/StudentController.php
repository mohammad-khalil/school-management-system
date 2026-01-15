<?php

namespace App\Http\Controllers\Student;

use App\Models\Student;
use App\Http\Controllers\Controller;
use App\Http\Requests\StudentStoreRequest;
use App\Http\Requests\StudentUpadeRequest;
use App\Repository\StudentRepositoryInterface;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    
    protected $student;

    public function __construct(StudentRepositoryInterface $student)
    {
        $this->student = $student;
    }

   
    public function index()
    {
        return $this->student->Get_Students();
    }

  

    public function create()
    {
        return $this->student->Create_Student();
    }

    public function store(Request $request)
    {
        return $this->student->Store_Student($request);

    }

    public function show($id){

        return $this->student->Show_Student($id);
   
       }
    public function edit($id)
    {
        return $this->student->Edit_Student($id);
    }

    public function update(StudentUpadeRequest $request)
    {
        return $this->student->Update_Student($request);
    }

    public function destroy(Request $request)
    {
        return $this->student->Delete_Student($request);
    }


    public function Get_classrooms($id)
    {
       return $this->student->Get_classrooms($id);
    }

    public function Get_students($id)
    {
       return $this->student->Get_students($id);
    }

    
    public function Get_Students_By_Classroom($request)
    {
       return $this->student->Get_Students_By_Classroom($request);
    }

    
    

    public function Upload_attachment(Request $request)
    {
        return $this->student->Upload_attachment($request);
    }

    public function Download_attachment($studentsname,$filename)
    {
        return $this->student->Download_attachment($studentsname,$filename);
    }

    public function Delete_attachment(Request $request)
    {
        return $this->student->Delete_attachment($request);

    }
}
