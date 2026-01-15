@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
    اضافة رسوم جديدة
@stop
@endsection



@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="post" action="{{ route('fees.store') }}" autocomplete="off">
                        @csrf
                        <div class="form-row">
                            
                            
                            <div class="form-group col">
                                <label for="inputEmail4">{{trans('fee_trans.name_ar')}}</label>
                                <input type="text" value="{{ old('name') }}" name="name_ar" class="form-control">
                            </div>

                            <div class="form-group col">
                                <label for="inputEmail4">{{trans('fee_trans.name_en')}}</label>
                                <input type="text" value="{{ old('name') }}" name="name_en" class="form-control">
                            </div>

                            <div class="form-group col">
                                <label for="inputZip">{{trans('fee_trans.type')}}</label>
                                <select class="custom-select mr-sm-2" name="type">
                                    <option selected disabled>{{trans('Parent_trans.Choose')}}...</option>
                                    @foreach($feetypes as $feetype)
                                        <option value="{{ $feetype->id }}">{{ $feetype->type}}</option>
                                    @endforeach
                                </select>
                            </div>

                    

                        </div>


                        <div class="form-row">

                            <div class="form-group col">

                                <label for="inputEmail4">{{trans('fee_trans.stage_related')}}</label>
                                <input type="checkbox" value="0" id="stage_related" name="stage_related" onClick="ckChange1(this)">

                                
                                <select class="custom-select" id="stage_id" name="stage_id" disabled>
                                    <option value="-1" selected disabled>{{trans('fee_trans.stage')}}</option>
                                    @foreach($stages as $stage)
                                        <option value="{{ $stage->id }}">{{ $stage->stage_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col">

                                <label for="inputEmail4">{{trans('fee_trans.classroom_related')}}</label>
                                <input type="checkbox" value="0" id="classroom_related" name="classroom_related" onClick="ckChange2(this)">

                                
                                <select class="custom-select mr-sm-2" name="classroom_id" id="classroom_id" disabled>
                                    <option value="-1" selected disabled>{{trans('fee_trans.classroom')}}</option>
                                </select>
                            </div>
                             <div class="form-group col">
                                <label for="inputZip">{{trans('fee_trans.year')}}</label>
                                <select class="custom-select mr-sm-2" name="year">
                                    <option selected disabled>{{trans('Parent_trans.Choose')}}...</option>
                                    @php
                                        $current_year = date("Y")
                                    @endphp
                                    @for($year=$current_year; $year<=$current_year +5 ;$year++)
                                        <option value="{{ $year}}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div> 

                            
                            <div class="form-group col">
                                <label for="inputEmail4">{{trans('fee_trans.amount')}}</label>
                                <input type="number" value="{{ old('amount') }}" name="amount" class="form-control">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputAddress">{{trans('fee_trans.description')}}</label>
                            <textarea class="form-control" name="description" id="exampleFormControlTextarea1" rows="4"></textarea>
                        </div>
                        <br>

                        <button type="submit" class="btn btn-success"><i class="fa fa-save"></i></button>

                    </form>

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

    function ckChange1(ckType){
        var checkBox1 = document.getElementById(ckType.id);

     if(checkBox1.checked)
     {
        document.getElementById("stage_id").disabled = false;
     }
     else{
        document.getElementById("stage_id").disabled = true;
     }
    }


    function ckChange2(ckType){
        var checkBox2 = document.getElementById(ckType.id);

     if(checkBox2.checked)
     {
        document.getElementById("classroom_id").disabled = false;
     }
     else{
        document.getElementById("classroom_id").disabled = true;
     }
    }


    
    </script>    



    <script>
        $(document).ready(function () {
            $('select[name="stage_id"]').on('change', function () {
                /* $('#select_classroom').attr("disabled", false); */
                
                
                var stage_id = $(this).val();
                if (stage_id) {
                    $.ajax({
                        url: "{{ URL::to('Get_classrooms') }}/" + stage_id,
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
