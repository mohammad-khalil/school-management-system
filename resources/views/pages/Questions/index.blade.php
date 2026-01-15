@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
    {{trans('quizze_trans.questions')}}
@stop
@endsection

@section('page-header')
<div class="page-title">
    <div class="row">
        <div class="col-sm-6">
            <h4 class="mb-0">{{trans('quizze_trans.questions')}}</h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                <li class="breadcrumb-item"><a href="/" class="text-secondary ">{{trans('main_trans.home')}}</a></li>
                <li class="breadcrumb-item active text-primary">{{trans('quizze_trans.questions')}}</li>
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

                <div class="card-header bg-white">
         		
                    <div class="col-1 mg-t-20 mg-md-t-0">
                       <a href="{{route('questions.create',$quizze_id)}}" class="btn btn-primary"  role="button"
                                   aria-pressed="true">
                            <i class="fa fa-plus"></i>
                       </a>
                    </div>
        
                </div>

                <div class="card-body">
                    
                                <div class="table-responsive">
                                    <table id="datatable" class="table  table-hover table-sm table-bordered p-0"
                                           data-page-length="50"
                                           style="text-align: center">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{trans('question_trans.quizze')}}</th>
                                            <th>{{trans('question_trans.subject')}}</th>
                                            <th>{{trans('question_trans.teacher')}}</th>
                                            <th>{{trans('question_trans.content')}}</th>
                                            <th>{{trans('question_trans.mark')}}</th>
                                            <th>{{trans('question_trans.processes')}}</th>
                                           
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($questions as $question)
                                            <tr>
                                                <td>{{ $loop->iteration}}</td>
                                                <td>{{$question->quizze->name}}</td>
                                                <td>{{$question->quizze->subject->name}}</td>
                                                <td>{{$question->quizze->teacher->name}}</td>
                                                <td>{{$question->content}}</td>
                                                <td>{{$question->mark}}</td>
                                               {{--  <td>{{$question->subject->stage->stage_name}}</td> --}}
                                                
                                               
                                                <td>
                                                    <a href="{{route('questions.edit',$question->id)}}"
                                                       class="btn btn-primary" role="button" aria-pressed="true"><i
                                                            class="fa fa-edit"></i></a>
                                                    <button type="button" class="btn btn-danger"
                                                            data-toggle="modal"
                                                            data-target="#delete_exam{{ $question->id }}" title="حذف"><i
                                                            class="fa fa-trash"></i></button>    
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="delete_exam{{$question->id}}" tabindex="-1"
                                                 role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <form action="{{route('quizzes.destroy','test')}}" method="post">
                                                        {{method_field('delete')}}
                                                        {{csrf_field()}}
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 style="font-family: 'Cairo', sans-serif;"
                                                                    class="modal-title" id="exampleModalLabel">{{trans('question_trans.delete')}}</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                        aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p> {{trans('main_trans.delete_msg')}} </p>
                                                                <input type="text" class="form-control" value="{{$question->content}}">
                                                                <input type="hidden" name="id" value="{{$question->id}}">
                                                            </div>
                                                            <div class="modal-footer">
                                                               
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i></button>
                                                                <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                                            
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </table>
                                </div>
                           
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
