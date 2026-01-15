<?php


namespace App\Repository;


use App\Models\Grade;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\Teacher;

class SubjectRepository implements SubjectRepositoryInterface
{

    public function index()
    {
        $subjects = Subject::get();
        return view('pages.Subjects.index',compact('subjects'));
    }

    public function create()
    {
        $stages = Stage::get();
        $teachers = Teacher::get();
        return view('pages.Subjects.create',compact('stages','teachers'));
    }


    public function store($request)
    {
        try {
            $subjects = new Subject();
            $subjects->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
            $subjects->stage_id = $request->stage_id;
            $subjects->classroom_id = $request->classroom_id;
            $subjects->teacher_id = $request->teacher_id;
            $subjects->save();
           // toast()->info('Notification from the backend...', 'data inserted sucessfully!!!')->push();
            return redirect()->route('subjects.create')->with(['success' => "data inserted sucessfully!!!"]);;
        }
        catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }


    public function edit($id){

        $subject =Subject::findorfail($id);
        $stages = Stage::get();
        $teachers = Teacher::get();
        return view('pages.Subjects.edit',compact('subject','stages','teachers'));

    }

    public function update($request)
    {
        try {
            $subjects =  Subject::findorfail($request->id);
            $subjects->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
            $subjects->stage_id = $request->stage_id;
            $subjects->classroom_id = $request->classroom_id;
            $subjects->teacher_id = $request->teacher_id;
            $subjects->save();
           /// toastr()->success(trans('messages.Update'));
           return redirect()->route('subjects.create')->with(['success' => "data updated sucessfully!!!"]);
           // return redirect()->route('subjects.create');
        }
        catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try {
            Subject::destroy($request->id);
            return redirect()->back()->with(['success' => "data destroyed sucessfully!!!"]);;
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }




    public function Get_subjects_by_classroom($id){
        $subjects =  Subject::where('classroom_id',$id)->pluck("name", "id");
        return $subjects;
    }

    
    public function Get_teachers_by_subject($id){
        $teacher_ids =  Subject::where('id',$id)->pluck("teacher_id");
        $teachers = Teacher::whereIn('id', [$teacher_ids])->pluck("name","id");

        return $teachers;
    }
}
