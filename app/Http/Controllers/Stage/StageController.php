<?php

namespace App\Http\Controllers\Stage;

use App\Models\Stage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StageStoreRequest;
use App\Models\Classroom;
use Illuminate\Support\Facades\Auth;

class StageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $stages = Stage::all();
        return view('pages.stages.stages',compact('stages'));
    }




    public function store(StageStoreRequest $request)
    {
       
        /* 
        if(Stage::where('stage_name->ar',$request->stage_name_ar)->orWhere('stage_name->en',$request->stage_name_en)->exists()){
                  return redirect()->back()->withErrors(trans('Stage_trans.exists'));
        }
        try{
        $request->validate([
            'stage_name_ar' => 'required',
            'stage_name_en' => 'required',
        ],[
            'stage_name_ar.required' => trans('validation.required'),        
            'stage_name_en.required' =>trans('validation.required'),           
        ]); */

            try{
         
            Stage::create([
                'stage_name' => ['en' => $request->stage_name_en, 'ar' => $request->stage_name_ar],
                'stage_note' => $request->stage_note? $request->stage_note : NuLL,
            ]);
/*             $user=User::first();
            $user->notify(new AddSectionNotification()); */

           // toastr()->success(trans('messages.insert'));
           // toastr()->success("inserted succussfully");
          
            return redirect()->route('stages'); 
        
        }
        catch(\Exception $e){
              return redirect()->back()->withErrors(['error'=> $e->getMessage()]);
        } 

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function show(Stage $grade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function edit(Stage $grade)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Stage $grade)
    {
        $id = $request->id;

        $this->validate($request, [
            'stage_name_en' => 'required', 
            'stage_name_ar' => 'required',
           
        ],[
            'stage_name_en.required' =>trans('validation.required'),
            'stage_name_ar.required' => trans('validation.required'),
        ]);

        $stades = Stage::find($id);
        $stades->update([
            'stage_name' => ['en' => $request->stage_name_en, 'ar' => $request->stage_name_ar],
            'stage_note' => $request->stage_note,
        ]);

        toastr()->success(trans('messages.update'));

        return redirect()->route('stages');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $classrooms_count = Classroom::where('stage_id',$id)->count(); 
        
        if($classrooms_count==0){           
            Stage::find($id)->delete();
            //session()->flash('delete','تم حذف المرحلة الدراسية بنجاح');
            flash()->success(trans('messages.delete'));
            return redirect()->route('stages');

        }
        else{
            session()->flash('delete','لا يمكن حذف المرحلة الدراسية كونها تتضمن صفوف');  
            return redirect()->route('stages');
        
        }
    }
}
