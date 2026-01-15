@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{trans('fee_trans.add_invoice')}}
@stop
@endsection
@section('page-header')
    <!-- breadcrumb -->
@section('PageTitle')
{{trans('fee_trans.add_invoice')}}
@stop
<!-- breadcrumb -->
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
    <!-- row -->
    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-header bg-white mg-t-20 mg-md-t-0">
                    <form class=" row mb-30" action="{{route('students_fees')}}" method="get">
                        @csrf

                        <div class="form-group col-3">
                        <label for="inputState">{{trans('student_trans.stage')}}</label>
                        <select class="custom-select mr-sm-2" name="stage_id" required>
                            {{-- <option selected disabled>{{trans('Parent_trans.Choose')}}...</option> --}}
                            @if ($stage != "") <option selected disabled>{{$stage->getTranslation('stage_name','ar')}}</option>
                            @else <option selected disabled>{{trans('Parent_trans.Choose')}}...</option>
                            @endif

                            @foreach($stages as $stage)
                                <option value="{{$stage->id}}">{{$stage->stage_name}}</option>
                            @endforeach
                        </select>
                        </div>
                        <div class="form-group col-3">
                           
                            {{-- <input type="hidden" name="stage_id" value=""> --}}
                            <label for="classroom_id">{{trans('student_trans.classroom')}} : <span class="text-danger">*</span></label>
                            {{--  <option selected disabled value="-1">{{trans('Parent_trans.Choose')}}...</option> --}}
                           
                            <select class="custom-select mr-sm-2" name="classroom_id" onchange="this.form.submit()" >
                                @if ($classroom != "") <option selected disabled>{{$classroom->getTranslation('classroom_name','ar')}}</option>
                                @else <option selected disabled>{{trans('Parent_trans.Choose')}}...</option>
                                @endif
                            </select>
                           
                            
                            
                        </div>
                       
                        <br>
                    
                </form>
                 </div>
               




                        <form class=" row mb-30" action="" method="POST">
                            @csrf
                            <div class="card-body">
                                
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-hover table-sm table-bordered p-0" data-page-length="50"
                                        style="text-align: center">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{trans('fee_trans.student_name')}}</th>
                                                <th>{{trans('fee_trans.stage')}}</th>
                                                <th>{{trans('fee_trans.classroom')}}</th>
                                                <th>{{trans('main_trans.processes')}}</th>
                                               {{--  <th><input name="select_all" name="select-all" id="select-all" type="checkbox" /></th> --}}
                                                
                                              
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 0; ?>
                                           
                                            @foreach ($list_students as $list_student)
                                                <tr>
                                                    <?php $i++; ?>
                                                    <td>{{$i}}</td>
                                                    <td>{{$list_student->name}}</td>
                                                    <td>{{$list_student->stage->stage_name}}</td>
                                                    <td>{{$list_student->classroom->classroom_name}}</td>
                                                    <td>
                                                        <a href="{{route('fee_invoices.show',$list_student->id)}}" class="btn btn-info btn-sm">إضافة فواتير</button>
                                                    </td>
                                                </tr>
                    
                                          
                    
                                             
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                           
                                    <input type="hidden" name="stage_id" {{-- value="{{$student->stage_id}}" --}}>
                                    <input type="hidden" name="classroom_id" {{-- value="{{$student->classroom_id}}" --}}>

                                    <button type="submit" class="btn btn-primary">{{ trans('fee_trans.save') }}</button>
                                
                            </div>
                        </form>

              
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
        $('select[name="stage_id"]').on('change', function () {
            /* $('#select_classroom').attr("disabled", false); */
            
            
            var stage_id = $(this).val();

            
            //document.getElementById("stage_id").value = stage_id;
            if (stage_id) {
                $.ajax({
                    url: "{{URL::to('Get_classrooms')}}/" + stage_id,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('select[name="classroom_id"]').empty();
                        $('select[name="classroom_id"]').append('<option selected disabled >{{trans('Parent_trans.Choose')}}...</option>');
                        $.each(data, function (key, value) {
                            $('select[name="classroom_id"]').append('<option value="' + key + '">' + value + '</option>');
                        });

                    },
                });
            }

            else {
                console.log('AJAX load did not work');
            }
        });
    });
</script>


@endsection
