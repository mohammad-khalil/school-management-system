<?php

namespace App\Http\Controllers\Classroom;

use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClassroomStoreRequest;
use App\Models\Stage;


class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $classrooms = Classroom::all();
       $stages = Stage::all();
        return view('pages.classrooms.classrooms',compact('classrooms','stages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ClassroomStoreRequest $request)
    {
        $List_Classes = $request->List_Classes;

        try {

            foreach ($List_Classes as $List_Class) {

                $My_Classes = new Classroom();

                $My_Classes->classroom_name = ['en' => $List_Class['classroom_name_en'], 'ar' => $List_Class['classroom_name_ar']];

                $My_Classes->stage_id = $List_Class['Grade_id'];

                $My_Classes->save();

            }

//            toastr()->success(trans('messages.success'));
           // toastr()->success('Operation completed successfully.');
           toastify()->success('تمت الاضافة بنجاح');
            return redirect()->route('classrooms');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Classroom  $classroom
     * @return \Illuminate\Http\Response
     */
    public function show(Classroom $classroom)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Classroom  $classroom
     * @return \Illuminate\Http\Response
     */
    public function edit(Classroom $classroom)
    {
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Classroom  $classroom
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        try {

            $Classrooms = Classroom::findOrFail($request->id);

            $Classrooms->update([
                'classroom_name' => ['ar' => $request->classroom_name_ar, 'en' => $request->classroom_name_en],
                'stage_id' => $request->stage_id,
            ]);
            //toastr()->success(trans('messages.Update'));
            // Display a success toast with no title
            return redirect()->route('classrooms');
        }

        catch
        (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Classroom  $classroom
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $Classrooms = Classroom::findOrFail($request->id)->delete();
        toastr()->error(trans('messages.Delete'));
        return redirect()->route('classrooms');
    }

    public function destroyall(Request $request)
    {
    $delete_all_id = explode(",", $request->delete_all_id);

        Classroom::whereIn('id', $delete_all_id)->Delete();
        toastr()->error(trans('messages.Delete'));
        return redirect()->route('classrooms');
    }


    
    public function classroomsFilter(Request $request)
    {
        $stages = Stage::all();
        $classrooms = Classroom::select('*')->where('stage_id','=',$request->Stage_id)->get();
        return view('pages.classrooms.classrooms',compact('stages','classrooms'));

    }    
}
