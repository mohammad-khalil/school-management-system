@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{ trans('main_trans.list_subjects') }} 
@stop
@endsection


@section('page-header')


<div class="page-title">
    <div class="row">
        <div class="col-sm-6">
            <h4 class="mb-0">{{ trans('main_trans.list_subjects') }}</h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                <li class="breadcrumb-item"><a href="/" class="text-secondary ">{{trans('main_trans.home')}}</a></li>
                <li  class="breadcrumb-item active text-primary"><a>{{ trans('main_trans.list_subjects') }}</a></li>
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
                       <a href="{{route('subjects.create')}}" class="btn btn-primary" role="button"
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
                                            <th>{{ trans('subject_trans.name') }}</th>
                                            <th>{{ trans('subject_trans.stage') }}</th>
                                            <th>{{ trans('subject_trans.classroom') }}</th>
                                            <th>{{ trans('subject_trans.teacher') }}</th>
                                            <th>{{ trans('subject_trans.processes') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($subjects as $subject)
                                            <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$subject->name}}</td>
                                            <td>{{$subject->stage->stage_name}}</td>
                                            <td>{{$subject->classroom->classroom_name}}</td>
                                            <td>{{$subject->teacher->name}}</td>
                                                <td>
                                                    <a href="{{route('subjects.edit',$subject->id)}}" class="btn btn-primary" role="button" aria-pressed="true"><i class="fa fa-edit"></i></a>
                                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#delete_subject{{ $subject->id }}" title="حذف"><i class="fa fa-trash"></i></button>

                                                   
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="delete_subject{{$subject->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <form action="{{route('subjects.destroy','test')}}" method="post">
                                                        {{method_field('delete')}}
                                                        {{csrf_field()}}
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">{{ trans('subject_trans.delete_subject') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p> {{ trans('main_trans.delete_msg') }}</p>
                                                            <input class="form-control"  type="text" value="{{$subject->name}}" readonly>
                                                            <input type="hidden" name="id"  value="{{$subject->id}}">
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
