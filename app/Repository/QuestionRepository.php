<?php

namespace App\Repository;

use App\Models\Choice;
use App\Models\Connection;
use App\Models\Grade;
use App\Models\Question;
use App\Models\QuestionTypes;
use App\Models\Quizze;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\Teacher;

class QuestionRepository implements QuestionRepositoryInterface
{
    

    public function index($id)
    {
        $quizze_id = $id;
        $questions = Question::where('quizze_id',$id)->get();
        return view('pages.Questions.index', compact('questions','quizze_id'));
    }

    public function create($id)
    {
        $quizze_id = $id;
        $data['questiontypes'] = QuestionTypes::all();
        return view('pages.Questions.create', $data,compact('quizze_id'));
    }

    public function store($request)
    {
        $quizze_id = $request->quizze_id;
        switch($request->questiontype){
            case 1:
                {
                    try {
                      
                        $question = new Question();
                        $question->content = $request->content;
                        $question->answer = $request->answer;
                        $question->mark = $request->mark;
                        $question->quizze_id = $request->quizze_id;
                        $question->questiontype = $request->questiontype;
                        $question->save();
                        toastr()->success(trans('messages.success'));
                        //return view('pages.Questions.create',compact('quizze_id'));
                        //return redirect()->route('questions',['id' => $request->quizze_id]);
                    }
                    catch (\Exception $e) {
                        return redirect()->back()->with(['error' => $e->getMessage()]);
                    }
                    break;
                }

            case 2:{
                    try {
                        $question = new Question();
                        $question->content = $request->content;
                        $question->answer = null;
                        $question->mark = $request->mark;
                        $question->quizze_id = $request->quizze_id;
                        $question->questiontype = $request->questiontype;
                        $question->number_of_choices = $request->number_of_choices;
                        $question->save();

                        for($i=1;$i<= $request->number_of_choices ;$i++){
                            $choice = new Choice();
                            $choice->number = $i;
                            $choice->content = $request['choice'.$i];
                            $choice->right = $request->right; 
                            $choice->question_id = $question->id;
                            $choice->save();
                        }
                        toastr()->success(trans('messages.success'));
                        //return view('pages.Questions.create',compact('quizze_id'));
                        //return redirect()->route('questions',['id' => $request->quizze_id]);
                    }
                    catch (\Exception $e) {
                        return redirect()->back()->with(['error' => $e->getMessage()]);
                    }
                    break;
                }

                case 3:{
                    try {
                        $question = new Question();
                        $question->content = $request->content;
                        $question->answer = null;
                        $question->number_of_choices = $request->number_of_choices;
                        $question->mark = $request->mark;
                        $question->quizze_id = $request->quizze_id;
                        $question->questiontype = $request->questiontype;
                        $question->save();
                        $noc = $request->number_of_connections;
                        $j = $noc;

                        for($i=1; $i<=$noc ; $i++){
                            $connection = new Connection();
                            $connection->num1 = $i;
                            $connection->col1 = $request['first_col'.$i];
                            $connection->num2 = $i;
                            $connection->col2 = $request['second_col'.$i];
                            $connection->num_1_2 = $request['second_col_r'.$i];
                            $connection->question_id = $question->id;
                            $connection->save();
                            
                        }
                        toastr()->success(trans('messages.success'));
                        //return view('pages.Questions.create',compact('quizze_id'));
                        //return redirect()->route('questions',['id' => $request->quizze_id]);
                    }
                    catch (\Exception $e) {
                        return redirect()->back()->with(['error' => $e->getMessage()]);
                    }
                    break;
                }

        }
    }

    public function edit($id)
    {
        $question = Question::findorFail($id);
      
        return view('pages.Questions.edit', compact('question'));
    }

    public function update($request)
    {
        //$quizze_id = $request->quizze_id;
        $question = Question::findorFail($request->question_id);
        switch($request->questiontype){
            case 1:
                {
                    try {
                        $question->content = $request->content;
                        $question->answer = $request->answer;
                        $question->mark = $request->mark;
                        $question->save();
                        toastr()->success(trans('messages.success'));
                        //return view('pages.Questions.create',compact('quizze_id'));
                        //return redirect()->route('questions',['id' => $request->quizze_id]);
                    }
                    catch (\Exception $e) {
                        return redirect()->back()->with(['error' => $e->getMessage()]);
                    }
                    break;
                }

            case 2:{
                    try {
                        Choice::where('question_id',$question->id)->delete();
                        $question->content = $request->content;
                        $question->mark = $request->mark;
                        $question->number_of_choices = $request->number_of_choices;
                        $question->right = $request->right; 
                        $question->save();

                        for($i=1;$i<= $request->number_of_choices ;$i++){
                            $choice = Choice::where('question_id',$question->id)->get();
                            $choice->number = $i;
                            $choice->content = $request['choice'.$i];
                            $choice->question_id = $request->question_id;
                            $choice->save();
                        }
                        toastr()->success(trans('messages.success'));
                        //return view('pages.Questions.create',compact('quizze_id'));
                        //return redirect()->route('questions',['id' => $request->quizze_id]);
                    }
                    catch (\Exception $e) {
                        return redirect()->back()->with(['error' => $e->getMessage()]);
                    }
                    break;
                }

                case 3:{
                    try {
                        Connection::where('question_id',$question->id)->delete();
                        $question->content = $request->content;
                        $question->number_of_choices = $request->number_of_choices;
                        $question->mark = $request->mark;
                        $question->save();
                        $noc = $request->number_of_connections;
                        $j = $noc;

                        for($i=1; $i<=$noc ; $i++){
                            $connection = new Connection();
                            $connection->num1 = $i;
                            $connection->col1 = $request['first_col'.$i];
                            $connection->num2 = $i;
                            $connection->col2 = $request['second_col'.$i];
                            $connection->num_1_2 = $request['second_col_r'.$i];
                            $connection->question_id = $question->id;
                            $connection->save();
                            
                        }
                        toastr()->success(trans('messages.success'));
                        //return view('pages.Questions.create',compact('quizze_id'));
                        //return redirect()->route('questions',['id' => $request->quizze_id]);
                    }
                    catch (\Exception $e) {
                        return redirect()->back()->with(['error' => $e->getMessage()]);
                    }
                    break;
                }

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
