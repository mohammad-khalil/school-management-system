@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{trans('quizze_trans.edit')}} {{$question->quizze->name}}
@stop
@endsection

@section('page-header')
<div class="page-title">
    <div class="row">
        <div class="col-sm-6">
            <h4 class="mb-0">{{trans('quizze_trans.edit')}} - {{$question->quizze->name}}</h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                <li class="breadcrumb-item"><a href="/" class="text-secondary ">{{trans('main_trans.home')}}</a></li>
                <li class="breadcrumb-item active text-primary">{{trans('quizze_trans.edit')}} - {{$question->quizze->name}}</li>
            </ol>
        </div>
    </div>
</div>
@endsection



@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics h-100">
                
                <div class="card-body">

                    @if(session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ session()->get('error') }}</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if($question->questiontype==1)

                    <div class="col-xs-12" id="c1">
                        <div class="col-md-12">
                            <br>
                            <form action="{{route('questions.update','test')}}" method="post">
                                @csrf
                                @method('PUT')

                                <div class="form-row">
                                    <div class="col">
                                        <label for="title">{{trans('question_trans.content')}}</label>
                                        <input type="string" name="content" value="{{$question->content}}" class="form-control">
                                        <input type="hidden" name="questiontype" value="1">
                                        <input type="hidden" name="question_id" value="{{$question->id}}"> 
                                    </div>
                                </div>
                                <br>

                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.answer')}} <span class="text-danger">*</span></label>
                                            <input type="text" name="answer" value="{{$question->answer}}" class="form-control">
                                        </div>
                                    </div>
                                </div>


                                <div class="form-row">

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.mark')}} <span class="text-danger">*</span></label>
                                            <input type="number" name="mark" value="{{$question->mark}}" class="form-control">
                                        </div>
                                    </div>
                                </div>

                             
                                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i></button>
                            </form>
                        </div>
                    </div>
                

                 @elseif($question->questiontype==2)

                    <div class="col-xs-12" id="c2">
                        <div class="col-md-12">
                            <br>
                            <form action="{{route('questions.update','test')}}" method="post">
                                @csrf
                                @method('PUT')

                                <div class="form-row">

                                    <div class="col">
                                        <label for="title">{{trans('question_trans.content')}}</label>
                                        <input type="string" name="content" value="{{$question->content}}" class="form-control">
                                        <input type="hidden" name="questiontype" value="2">
                                        {{-- <input type="hidden" name="quizze_id" value="{{$quizze_id}}"> --}}
                                    </div>
                                </div>
                                <br>

                                <div class="form-row">

                                    <div class="col-3">
                                        <div class="form-group">
                                            <?$n=0;?>
                                    
                                            <label for="subject_id"> {{trans('question_trans.number_of_choices')}} <span class="text-danger">*</span></label>
                                            <input type="number" id="number_of_choices" name="number_of_choices" value="{{$question->number_of_choices}}" class="form-control" onkeyup="choiceFun()"  oninput="choiceFun()">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group" id="choices" name="choices">
                                            <? $i=1 ?>
                                            <label class="col-2">الخيارات:</label><br>
                                            @foreach($question->choices as $choice)
                                                <label class="col-2">({{ $choice->number }})</label>
                                                <input type="text" class="form-control col-6" id="choices".$i name="choices[]"  value="{{ $choice->content }}" {{-- @if($choice->id == $question->choices->stage->id) selected @endif --}}>
                                                <? $i++ ?>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>


                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.right')}} <span class="text-danger">*</span></label>
                                            <input type="number" name="right" value="{{$question->right}}" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.mark')}} <span class="text-danger">*</span></label>
                                            <input type="number" name="mark" value="{{$question->mark}}" class="form-control">
                                        </div>
                                    </div>
                                </div>

                             
                                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i></button>
                            </form>
                        </div>
                    </div>
                

                @else                
                    <div class="col-xs-12" id="c3">
                        <div class="col-md-12">
                            <br>
                            <form action="{{route('questions.update','test')}}" method="post">
                                @csrf
                                @method('PUT')
                            
    
                                    <div class="form-row">
    
                                        <div class="col">
                                            <label for="title">{{trans('question_trans.content')}}</label>
                                            <input type="string" name="content" value="{{$question->content}}" class="form-control">
                                            <input type="hidden" name="questiontype" value="{{$question->questiontype}}">
                                            {{-- <input type="hidden" name="quizze_id" value="{{$quizze_id}}"> --}}
                                        </div>
                                    </div>
                                    <br>
    
                                    <div class="form-row">
    
                                        <div class="col-3">
                                            <div class="form-group">
                                            
                                            
                                                <label for="subject_id"> {{trans('question_trans.number_of_connections')}} <span class="text-danger">*</span></label>
                                                <input type="number" id="number_of_connections" name="number_of_connections" value="{{$question->number_of_choices}}" class="form-control" onkeyup="connectionFun()"  oninput="connectionFun()">
                                            </div>
                                        </div>
                                    </div>
    
                                    <div class="form-row">
    
                                        <div class="col">
                                            <div class="form-group" id="connections" name="connections">
                                                <label class="col-2">جدول التوصيل: </label><br>
                                                <? $i=1 ?>
                                                <table>
                                                <tr>
                                                 <td>العمود الاول</td>
                                                 <td>العمود الثاني</td>   
                                                </tr>    
                                            @foreach($question->connections as $connection)
                                               <tr>
                                                <td><input type="text" id="connections".$i name="connections[]" class="form-control"  value="{{ $connection->col1 }}"></td>
                                                <td><input type="text" id="connections".$i name="connections[]" class="form-control"  value="{{ $connection->col2 }}"></td>
                                               </tr>
                                                <? $i++ ?>
                                            @endforeach
                                                </table>
                                            </div>
                                        </div>
                                    </div>
    
                                    <div class="form-row">
    
                                        <div class="col">
                                            <div class="form-group" id="connections" name="connections">
                                                <label class="col-2"> التوصيل الصحيح:</label><br>
                                                <? $i=1 ?>
                                                <table>
                                                <tr>
                                                 <td>العمود الاول</td>
                                                 <td>العمود الثاني</td>   
                                                </tr>    
                                            @foreach($question->connections as $connection)
                                               <tr>
                                                <td><input type="text" id="connections".$i name="connections[]" class="form-control"  value="{{ $connection->num1 }}"></td>
                                                <td><input type="text" id="connections".$i name="connections[]" class="form-control"  value="{{ $connection->num_1_2 }}"></td>
                                               </tr>
                                                <? $i++ ?>
                                            @endforeach
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                      
    
                                    <div class="form-row">
    
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label for="subject_id"> {{trans('question_trans.mark')}} <span class="text-danger">*</span></label>
                                                <input type="number" name="mark" value="{{$question->mark}}" class="form-control">
                                            </div>
                                        </div>
                                    </div>
    
                                 
                                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i></button>
                               


                                
                            </form>
                        </div>
                    </div>

                @endif

                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection
@section('js')
    @toastr_js
    @toastr_render

    


@endsection
