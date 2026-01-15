<?php

namespace App\Repository;

use App\Models\Grade;
use App\Models\Quizze;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\Teacher;

class QuizzRepository implements QuizzRepositoryInterface
{

    public function index()
    {
        $quizzes = Quizze::get();
        return view('pages.Quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $data['stages'] = Stage::all();
        $data['subjects'] = Subject::all();
        $data['teachers'] = Teacher::all();
        return view('pages.Quizzes.create', $data);
    }

    public function store($request)
    {
        try {

            $quizzes = new Quizze();
            $quizzes->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
            $quizzes->subject_id = $request->subject_id;
           // $quizzes->stage_id = $request->stage_id;
            //$quizzes->classroom_id = $request->classroom_id;
            $quizzes->academic_year = $request->academic_year;
            $quizzes->teacher_id = $request->teacher_id;
            $quizzes->save();
            toastr()->success(trans('messages.success'));
            return redirect()->route('quizzes.create');
        }
        catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $quizze = Quizze::findorFail($id);
        $data['stages'] = Stage::all();
        $data['subjects'] = Subject::all();
        $data['teachers'] = Teacher::all();
        return view('pages.Quizzes.edit', $data, compact('quizze'));
    }

    public function update($request)
    {
        try {
            $quizz = Quizze::findorFail($request->id);
            $quizz->name = ['en' => $request->name_en, 'ar' => $request->name_ar];
            $quizz->subject_id = $request->subject_id;
            //$quizz->grade_id = $request->Grade_id;
            //$quizz->classroom_id = $request->Classroom_id;
            $quizz->academic_year = $request->academic_year;
            $quizz->teacher_id = $request->teacher_id;
            $quizz->save();
           // toastr()->success(trans('messages.Update'));
            return redirect()->route('quizzes');
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try {
            Quizze::destroy($request->id);
            toastr()->error(trans('messages.Delete'));
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
