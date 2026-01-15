@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{trans('quizze_trans.edit')}} {{$quizze->name}}
@stop
@endsection
@section('page-header')
    <!-- breadcrumb -->
@section('PageTitle')
{{trans('quizze_trans.edit')}}  {{$quizze->name}}
@stop
<!-- breadcrumb -->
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
                    <div class="col-xs-12">
                        <div class="col-md-12">
                            <br>
                            <form action="{{route('quizzes.update','test')}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-row">

                                    <div class="col">
                                        <label for="title">{{trans('quizze_trans.name_ar')}}</label>
                                        <input type="text" name="name_ar" value="{{$quizze->getTranslation('name','ar')}}" class="form-control">
                                        <input type="hidden" name="id" value="{{$quizze->id}}">
                                    </div>

                                    <div class="col">
                                        <label for="title">{{trans('quizze_trans.name_en')}}</label>
                                        <input type="text" name="name_en" value="{{$quizze->getTranslation('name','en')}}" class="form-control">
                                    </div>
                                </div>
                                <br>

                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="Grade_id">{{trans('quizze_trans.stage')}} : <span class="text-danger">*</span></label>
                                            <select class="custom-select mr-sm-2" name="stage_id">
                                                <option selected disabled>{{trans('main_trans.choose')}}</option>
                                                @foreach($stages as $stage)
                                                    <option  value="{{ $stage->id }}" @if($stage->id == $quizze->subject->stage->id) selected @endif>{{ $stage->stage_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="Classroom_id">{{trans('quizze_trans.classroom')}} : <span class="text-danger">*</span></label>
                                            <select class="custom-select mr-sm-2" name="classroom_id">
                                                
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="Grade_id"> {{trans('quizze_trans.subject')}} : <span class="text-danger">*</span></label>
                                            <select class="custom-select mr-sm-2" name="subject_id">
                                                {{-- <option selected disabled>{{$quizze->subject->name}}</option> --}}
                                                @foreach($subjects as $subject)
                                                    <option value="{{ $subject->id }}"  @if($subject->id == $quizze->subject->id) selected @endif >{{ $subject->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="Grade_id">{{trans('quizze_trans.teacher')}} : <span class="text-danger">*</span></label>
                                            <select class="custom-select mr-sm-2" name="teacher_id">
                                                 {{-- <option selected disabled>{{$quizze->teacher->name}}</option> --}}
                                                @foreach($teachers as $teacher)
                                                    <option  value="{{ $teacher->id }}" @if($teacher->id == $quizze->teacher->id) selected @endif >{{ $teacher->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="academic_year">{{trans('exam_trans.ay')}} : <span class="text-danger">*</span></label>
                                            <select class="custom-select mr-sm-2" name="academic_year">
                                                <option selected disabled>{{trans('Parent_trans.Choose')}}...</option>
                                                @php
                                                    $current_year = date("Y");
                                                @endphp
                                                @for($year=$current_year; $year<=$current_year +1 ;$year++)
                                                    <option value="{{ $year}}" @if( $year == $quizze->academic_year) selected @endif >{{ $year }}</option>
                                                @endfor
                                            </select>
                                        </div>
    
                                    </div>

                                </div>


                                <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" type="submit">{{trans('main_trans.update')}}</button>
                            </form>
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

    <script>

        $(document).ready(function () {
            $('select[name="stage_id"]').focus(function(){
                var stage_id = $(this).val();
                if (stage_id) {
                    $.ajax({
                        url: "{{ URL::to('Get_classrooms') }}/" + stage_id,
                        type: "GET",
                        dataType: "json",
                        success: function (data) {
                            $('select[name="classroom_id"]').empty();
                            $('select[name="subject_id"]').empty();
                            $('select[name="teacher_id"]').empty();

                            $.each(data, function (key, value) {
                                $('select[name="classroom_id"]').append('<option value="' + key + '">' + value + '</option>');
                            });
                        },
                    });
                } else {
                    console.log('AJAX load did not work');
                }
            });
        });

     </script>

        <script>
           $(document).ready(function () {
           
           var stage_id =$('select[name="stage_id"]').val();
           //alert(stage_id);
               $.ajax({
                   url: "{{ URL::to('Get_classrooms') }}/" + stage_id,
                   type: "GET",
                   dataType: "json",
                   success: function (data) {
                       $('select[name="classroom_id"]').empty();
                     

                       $.each(data, function (key, value) {
                           $('select[name="classroom_id"]').append('<option value="' + key + '">' + value + '</option>');
                       });
                   },
               });
       
       });


       
    </script>




/////////////////////////////


<script>
$(document).ready(function () {
    $('select[name="classroom_id"]').focus(function(){
        var classroom_id = $(this).val();
        if (classroom_id) {
            $.ajax({
                url: "{{ URL::to('Get_subjects_by_classroom') }}/" + classroom_id,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    $('select[name="subject_id"]').empty();
                    $('select[name="teacher_id"]').empty();
                    $.each(data, function (key, value) {
                        $('select[name="subject_id"]').append('<option value="' + key + '">' + value + '</option>');
                    });
                },
            });
        } else {
            console.log('AJAX load did not work');
        }
    });
});
</script>


<script>
$(document).ready(function () {
    $('select[name="subject_id"]').focus(function(){

   // $('select[name="subject_id"]').on('change', function () {
        var subject_id = $(this).val();
        if (subject_id) {
            $.ajax({
                url: "{{ URL::to('Get_teachers_by_subject') }}/" + subject_id,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    $('select[name="teacher_id"]').empty();
                    $.each(data, function (key, value) {
                        $('select[name="teacher_id"]').append('<option value="' + key + '">' + value + '</option>');
                    });
                },
            });
        } else {
            console.log('AJAX load did not work');
        }
    });
});
</script>



////////////////////////////////////


<script>
$(document).ready(function () {
    $('select[name="stage_id"]').change(function(){
        var stage_id = $(this).val();
        if (stage_id) {
            $.ajax({
                url: "{{ URL::to('Get_classrooms') }}/" + stage_id,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    $('select[name="classroom_id"]').empty();
                    $('select[name="subject_id"]').empty();
                    $('select[name="teacher_id"]').empty();

                    $.each(data, function (key, value) {
                        $('select[name="classroom_id"]').append('<option value="' + key + '">' + value + '</option>');
                    });
                },
            });
        } else {
            console.log('AJAX load did not work');
        }
    });
});
</script>

<script>
$(document).ready(function () {
$('select[name="classroom_id"]').change(function(){
    var classroom_id = $(this).val();
    if (classroom_id) {
        $.ajax({
            url: "{{ URL::to('Get_subjects_by_classroom') }}/" + classroom_id,
            type: "GET",
            dataType: "json",
            success: function (data) {
                $('select[name="subject_id"]').empty();
                $('select[name="teacher_id"]').empty();
                $.each(data, function (key, value) {
                    $('select[name="subject_id"]').append('<option value="' + key + '">' + value + '</option>');
                });
            },
        });
    } else {
        console.log('AJAX load did not work');
    }
});
});
</script>


<script>
$(document).ready(function () {
$('select[name="subject_id"]').change(function(){

// $('select[name="subject_id"]').on('change', function () {
    var subject_id = $(this).val();
    if (subject_id) {
        $.ajax({
            url: "{{ URL::to('Get_teachers_by_subject') }}/" + subject_id,
            type: "GET",
            dataType: "json",
            success: function (data) {
                $('select[name="teacher_id"]').empty();
                $.each(data, function (key, value) {
                    $('select[name="teacher_id"]').append('<option value="' + key + '">' + value + '</option>');
                });
            },
        });
    } else {
        console.log('AJAX load did not work');
    }
});
});
</script>


@endsection
