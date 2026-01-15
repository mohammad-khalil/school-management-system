<?php

namespace App\Repository;

use App\Models\Bloodtype;
use App\Models\Classroom;
use App\Models\Gender;
use App\Models\Image;
use App\Models\Myparent;
use App\Models\Nationality;
use App\Models\Stage;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class StudentRepository implements StudentRepositoryInterface{


    public function Get_Students()
    {
        $students = Student::all();
        return view('pages.students.index',compact('students'));
    }

   public function Create_Student(){

       $data['stages'] = Stage::all();
       $data['parents'] = Myparent::all();
       $data['genders'] = Gender::all();
       $data['nationals'] = Nationality::all();
       $data['bloodtypes'] = Bloodtype::all();
       return view('pages.students.create',$data);

    }

    public function Edit_Student($id)
    {
        $data['stages'] = Stage::all();
        $data['parents'] = Myparent::all();
        $data['genders'] = Gender::all();
        $data['nationals'] = Nationality::all();
        $data['bloodtypes'] = Bloodtype::all();
        $Students =  Student::findOrFail($id);
        return view('pages.students.edit',$data,compact('Students'));
    }

    public function Get_classrooms($id){

        $list_classes = Classroom::where("stage_id", $id)->pluck("classroom_name", "id");
        return $list_classes; 

    }

    public function Get_Students_By_Classroom($request){
        $list_students = Student::where("classroom_id", $request->classroom_id)->pluck("name", "id");
        return view('pages.Fee_Invoices.create',compact('list_students'));
        //return $list_students; 
    }

    public function Store_Student($request){
        DB::beginTransaction();

         try { 
            $student = new Student();
            $student->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
            $student->email = $request->email;
            $student->password = Hash::make($request->password);
            $student->gender_id = $request->gender_id;
            $student->nationality_id = $request->nationality_id;
            $student->blood_id = $request->blood_id;
            $student->birth_date = $request->birth;
            $student->stage_id = $request->stage_id;
            $student->classroom_id = $request->classroom_id;
            $student->parent_id = $request->parent_id;
            $student->academic_year = $request->academic_year;
            $student->save();
           

            // insert img
            if($request->hasfile('photos'))
            {
                 foreach($request->file('photos') as $file)
                {
                 
                    $name = $file->getClientOriginalName();
                    $file->storeAs('attachments/students/'.$student->name, $file->getClientOriginalName(),'student_attachments');

                    // insert in image_table
                    $images= new Image();
                    $images->filename=$name;
                    $images->imageable_id= $student->id;
                    $images->imageable_type = 'App\Models\Student';
                    $images->save();
                } 
            }
            DB::commit(); 
             // insert data
            
           // toastr()->success(trans('messages.success'));
            return redirect()->route('students');
           }

        catch (\Exception $e){
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        } 

    }

    public function Show_Student($id)
    {
        $Student = Student::findorfail($id);
        return view('pages.students.show',compact('Student'));
    }


    public function Update_Student($request)
    {
        try {
            $Edit_Students = Student::findorfail($request->id);
            $Edit_Students->name = ['ar' => $request->name_ar, 'en' => $request->name_en];
            $Edit_Students->email = $request->email;
            $Edit_Students->password = Hash::make($request->password);
            $Edit_Students->gender_id = $request->gender_id;
            $Edit_Students->nationality_id = $request->nationality_id;
            $Edit_Students->blood_id = $request->blood_id;
            $Edit_Students->birth_date = $request->birth;
            $Edit_Students->stage_id = $request->stage_id;
            $Edit_Students->classroom_id = $request->classroom_id;
            $Edit_Students->parent_id = $request->parent_id;
            $Edit_Students->academic_year = $request->academic_year;
            $Edit_Students->save();
            toastr()->success(trans('messages.Update'));
            return redirect()->route('students');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    
    public function Delete_Student($request)
    {

        Student::destroy($request->id);
        toastr()->error(trans('messages.delete'));
        return redirect()->route('students');
    }


  ///  ----------- Attachments ------ ////

    public function Upload_attachment($request)
    {
        foreach($request->file('photos') as $file)
        {
            $name = $file->getClientOriginalName();
            $file->storeAs('attachments/students/'.$request->student_name, $file->getClientOriginalName(),'student_attachments');

            // insert in image_table
            $images= new image();
            $images->filename=$name;
            $images->imageable_id = $request->student_id;
            $images->imageable_type = 'App\Models\Student';
            $images->save();
        }
        toastr()->success(trans('messages.success'));
        return redirect()->route('students.show',$request->student_id);
    }

    public function Download_attachment($studentsname, $filename)
    {
        return response()->download(storage_path('/app/student_attachments/attachments/students/'.$studentsname.'/'.$filename));
    }


    public function Delete_attachment($request)
    {
        // Delete img in server disk
        Storage::disk('student_attachments')->delete('attachments/students/'.$request->student_name.'/'.$request->filename);

        // Delete in data
        image::where('id',$request->id)->where('filename',$request->filename)->delete();
        toastr()->error(trans('messages.delete'));
        return redirect()->route('students.show',$request->student_id);
    }



}
