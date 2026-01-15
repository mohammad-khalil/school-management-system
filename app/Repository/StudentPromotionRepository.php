<?php


namespace App\Repository;


use App\Models\Grade;
use App\Models\promotion;
use App\Models\Stage;
use App\Models\Student;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudentPromotionRepository implements StudentPromotionRepositoryInterface
{

    public function index()
    {
        $stages = Stage::all();
        return view('pages.students.promotion.index',compact('stages'));
    }

    public function store($request)
    {
        DB::beginTransaction();

        try {

            $students = student::where('stage_id',$request->stage_id)->where('classroom_id',   $request->classroom_id)->where('academic_year',$request->academic_year)->get();

            if($students->count() < 1){
                return redirect()->back()->with('error_promotions', __('لاتوجد بيانات في جدول الطلاب'));
            }

            // update in table student
            foreach ($students as $student){

                $ids = explode(',',$student->id);
                student::whereIn('id', $ids)
                    ->update([
                        'stage_id'=>$request->stage_id_new,
                        'classroom_id'=>$request->classroom_id_new,
                        'academic_year'=>$request->academic_year_new,
                    ]);

                // insert in to promotions
                Promotion::updateOrCreate([
                    'student_id'=>$student->id,
                    'from_stage'=>$request->stage_id,
                    'from_classroom'=>$request->classroom_id,
                    'to_stage'=>$request->stage_id_new,
                    'to_classroom'=>$request->classroom_id_new,
                    'academic_year'=>$request->academic_year,
                    'academic_year_new'=>$request->academic_year_new,
                ]);

            }
            DB::commit();
            toastr()->success(trans('messages.success'));
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }


    }

    public function create(){
        $promotions = promotion::all();
        return view('pages.students.promotion.management',compact('promotions'));
    }

    
    public function destroy($request)
    {
      //  DB::beginTransaction();

      //  try {

            // التراجع عن الكل
            if($request->page_id ==1){

             $Promotions = Promotion::all();
             foreach ($Promotions as $Promotion){

                 //التحديث في جدول الطلاب
                 $ids = explode(',',$Promotion->student_id);
                 student::whereIn('id', $ids)
                 ->update([
                 'stage_id'=>$Promotion->from_stage,
                 'classroom_id'=>$Promotion->from_classroom,
                 'academic_year'=>$Promotion->academic_year,
               ]);

                 //حذف جدول الترقيات
                 Promotion::truncate();

             }
                DB::commit();
                toastr()->error(trans('messages.delete'));
                return redirect()->back();

            }

            else{

                $Promotion = Promotion::findorfail($request->id);
                student::where('id', $Promotion->student_id)
                    ->update([
                        'stage_id'=>$Promotion->from_stage,
                        'classroom_id'=>$Promotion->from_classroom,
                        'academic_year'=>$Promotion->academic_year,
                    ]);


                Promotion::destroy($request->id);
                DB::commit();
                toastr()->error(trans('messages.delete'));
                return redirect()->back();

            }

       // }

       // catch (\Exception $e) {
     //       DB::rollback();
    //        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
      //  }
    }



}
