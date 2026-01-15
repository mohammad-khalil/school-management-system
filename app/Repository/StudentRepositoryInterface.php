<?php

namespace App\Repository;

interface StudentRepositoryInterface{


    // Get Add Form Student
    public function Create_Student();

    // Get classrooms
    public function Get_classrooms($id);
    public function Edit_Student($id);
    //Store_Student
    public function Store_Student($request);
    public function Show_Student($id);

    public function Get_Students();
    public function Get_Students_By_Classroom($request);
    public function Update_Student($request);
    public function Delete_Student($request);

 //Upload_attachment
 public function Upload_attachment($request);

 //Download_attachment
 public function Download_attachment($studentsname,$filename);

 //Delete_attachment
 public function Delete_attachment($request);

    
    

}


