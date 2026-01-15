<?php

namespace App\Repository;

use Flasher\Laravel\Http\Request;

interface TeacherRepositoryInterface{

    // get all Teachers
    public function getAllTeachers();


    public function getSpecializations();
    public function getGenders();
    public function editTeacher($id);
    public function storeTeacher($request);
    public function updateTeacher($request);
    public function deleteTeacher($request);
    public function dashboardData();
    public function studentsbyteacher($id);
    public function subjectsbyteacher($id);
    public function classroomsbyteacher($id);
    public function classroomsbyteacher2($id);
    public function teacherAttendence($request);
     

}