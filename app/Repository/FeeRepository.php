<?php


namespace App\Repository;

use App\Models\Classroom;
use App\Models\Fee;
use App\Models\FeeType;
use App\Models\Grade;
use App\Models\Stage;

class FeeRepository implements FeeRepositoryInterface
{

    public function index(){

        $fees = Fee::all();
        $stages = Stage::all();
        return view('pages.fees.index',compact('fees','stages'));

    }

    public function create(){

        $stages = Stage::all();
        $feetypes = FeeType::all();
        return view('pages.fees.add',compact('stages','feetypes'));
    }

    public function edit($id){

        
        $fee = Fee::findorfail($id);
        $stages = Stage::all();
        $feetypes = FeeType::all();

        return view('pages.fees.edit',compact('fee','stages','feetypes'));

    }


    public function store($request)
    {
        try {
            
            $fees = new Fee();
            $fees->name =  ['en' => $request->name_en, 'ar' => $request->name_ar];
            $fees->type_id = $request->type;
            $fees->amount  =$request->amount;
            $fees->stage_id  = $request->stage_id; 
            $fees->classroom_id  =$request->classroom_id;
            $fees->description  =$request->description;
            $fees->year  =$request->year;
            $fees->save();
            toastr()->success(trans('messages.success'));
            return redirect()->route('fees.create');

        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update($request)
    {
        try {
            $fees = Fee::findorfail($request->id);
            $fees->name =  ['en' => $request->name_en, 'ar' => $request->name_ar];
            $fees->type_id = $request->type;
            $fees->amount  =$request->amount;
            $fees->stage_id  =$request->stage_id;
            $fees->classroom_id  =$request->classroom_id;
            $fees->description  =$request->description;
            $fees->year  =$request->year;
            $fees->save();
            toastr()->success(trans('messages.Update'));
            return redirect()->route('fees');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try {
            Fee::destroy($request->id);
            toastr()->error(trans('messages.Delete'));
            return redirect()->back();
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroyall($request){
        $delete_all_id = explode(",", $request->delete_all_id);

        Fee::whereIn('id', $delete_all_id)->Delete();
        toastr()->error(trans('messages.Delete'));
        return redirect()->route('fees');
    }


    public function Get_FeeAmount($id){
        //return redirect()->route('fees');
      $feeAmount = Fee::where("id", $id)->pluck("amount");
      return response()->json($feeAmount);
      //return $feeAmount; 
    }
}
