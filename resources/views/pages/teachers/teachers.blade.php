@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
    {{trans('main_trans.Teachers_List')}}
@stop
@endsection

    

    @section('page-header')
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6">
                <h4 class="mb-0"> {{trans('main_trans.Teachers_List')}}</h4>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                    <li class="breadcrumb-item"><a href="#" class="default-color">Home</a></li>
                    <li class="breadcrumb-item active">{{trans('main_trans.Teachers_List')}}</li>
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
                       <a href="{{route('teachers.create')}}" class="btn btn-primary" role="button"
                       aria-pressed="true">
                            <i class="fa fa-plus"></i>
                       </a>
                    </div>
        
                </div>

                <div class="card-body">
                    <div class="col-xl-12 mb-30">
                        
                            
                                
                                <div class="table-responsive">
                                    <table id="datatable" class="table  table-hover table-sm table-bordered p-0"
                                           data-page-length="50"
                                           style="text-align: center">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{trans('teacher_trans.Name_Teacher')}}</th>
                                            <th>{{trans('teacher_trans.Gender')}}</th>
                                            <th>{{trans('teacher_trans.Joining_Date')}}</th>
                                            <th>{{trans('teacher_trans.specialization')}}</th>
                                            <th>العمليات</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i = 0; ?>
                                        @foreach($teachers as $teacher)
                                            <tr>
                                            <?php $i++; ?>
                                            <td>{{ $i }}</td>
                                            <td>{{$teacher->name}}</td>
                                            <td>{{$teacher->gender->name}}</td>
                                            <td>{{$teacher->joining_date}}</td>
                                            <td>{{$teacher->specialization->name}}</td>
                                                <td>
                                                   
                                                    <a type="button" href="{{route('teachers.edit',$teacher->id)}}" class="btn btn-primary"  role="button" aria-pressed="true"><i class="fa fa-edit"></i></a>
                                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#delete_Teacher{{ $teacher->id }}" title="{{ trans('Grades_trans.Delete') }}"><i class="fa fa-trash"></i></button>      
                                                 
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="delete_Teacher{{$teacher->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <form action="{{route('teachers.destroy','test')}}" method="post">
                                                        {{method_field('delete')}}
                                                        {{csrf_field()}}
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">{{ trans('teacher_trans.Delete_Teacher') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p> {{ trans('main_trans.delete_msg') }}</p>
                                                            <input class="form-control" type="text" value="{{$teacher->name}}" readonly>
                                                            <input type="hidden" name="id"  value="{{$teacher->id}}">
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
    </div>
    <!-- row closed -->
@endsection
@section('js')
    @toastr_js
    @toastr_render
@endsection
