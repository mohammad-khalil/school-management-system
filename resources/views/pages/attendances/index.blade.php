@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{ trans('attendance.attendance') }}
@stop
@endsection

@section('page-header')
<div class="page-title">
    <div class="row">
        <div class="col-sm-6">
            <h4 class="mb-0">{{ trans('main_trans.Attendance_absence') }}</h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                <li class="breadcrumb-item"><a href="/" class="text-secondary">{{trans('main_trans.home')}}</a></li>
                <li class="breadcrumb-item active text-primary">{{trans('main_trans.Attendance_absence')}}</li>

            </ol>
        </div>
    </div>
</div>
@endsection



@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-danger">
            <ul>
                <li>{{ session('status') }}</li>
            </ul>
        </div>
    @endif



    <div class="row">   
        <div class="col-xl-12 mb-30">     
          <div class="card card-statistics h-100"> 
            <div class="card-header bg-white">
                     
                <div >
                    <h5 style="font-family: 'Cairo', sans-serif;color: red"> {{ trans('attendance.today') }} : {{ date('Y-m-d') }}</h5>
                </div>
    
            </div>

 <div class="card-body">
    
    <form method="post" action="{{ route('attendances.store') }}">

        @csrf
        <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
               style="text-align: center">
            <thead>
            <tr>
                <th class="alert-success">#</th>
                <th class="alert-success">{{ trans('student_trans.name') }}</th>
                <th class="alert-success">{{ trans('student_trans.email') }}</th>
                <th class="alert-success">{{ trans('student_trans.gender') }}</th>
                <th class="alert-success">{{ trans('student_trans.stage') }}</th>
                <th class="alert-success">{{ trans('student_trans.classroom') }}</th>
                <th class="alert-success">{{ trans('student_trans.Processes') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->gender->name }}</td>
                    <td>{{ $student->stage->stage_name }}</td>
                    <td>{{ $student->classroom->classroom_name }}</td>  
                    <td>

                         @if(isset($student->attendance()->where('attendence_date',date('Y-m-d'))->first()->student_id))

                            <label class="block text-gray-500 font-semibold sm:border-r sm:pr-4">
                                <input name="attendences[{{ $student->id }}]" disabled
                                       {{ $student->attendance()->first()->attendence_status == 1 ? 'checked' : '' }}
                                       class="leading-tight" type="radio" value="presence">
                                <span class="text-success">{{ trans('attendance.present') }}</span>
                            </label>

                            <label class="ml-4 block text-gray-500 font-semibold">
                                <input name="attendences[{{ $student->id }}]" disabled
                                       {{ $student->attendance()->first()->attendence_status == 0 ? 'checked' : '' }}
                                       class="leading-tight" type="radio" value="absent">
                                <span class="text-danger">{{ trans('attendance.absent') }}</span>
                            </label>

                        @else

                            <label class="block text-gray-500 font-semibold sm:border-r sm:pr-4">
                                <input name="attendences[{{ $student->id }}]" class="leading-tight" type="radio"
                                       value="presence">
                                <span class="text-success">{{ trans('attendance.present') }}</span>
                            </label>

                            <label class="ml-4 block text-gray-500 font-semibold">
                                <input name="attendences[{{ $student->id }}]" class="leading-tight" type="radio"
                                       value="absent">
                                <span class="text-danger">{{ trans('attendance.absent') }}</span>
                            </label>

                        @endif

                        <input type="hidden" name="student_id[]" value="{{ $student->id }}">
                        <input type="hidden" name="stage_id" value="{{ $student->stage_id }}">
                        <input type="hidden" name="classroom_id" value="{{ $student->classroom_id }}">
                       
 
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <P>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i></button>
        </P>
    </form><br>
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
