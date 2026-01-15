@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{trans('fee_trans.editfees')}}
@stop
@endsection
@section('page-header')
    <!-- breadcrumb -->
@section('PageTitle')
{{trans('fee_trans.editfees')}}
@stop
<!-- breadcrumb -->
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

                    <form action="{{route('fees.update','test')}}" method="post" autocomplete="off">
                        @method('PUT')
                        @csrf
                        <div class="form-row">
                         
                            <div class="form-group col">
                                <label for="inputEmail4">{{trans('fee_trans.name_ar')}}</label>
                                <input type="text" value="{{ $fee->getTranslation('name','ar') }}" name="name_ar" class="form-control">
                            </div>   
 
                            <div class="form-group col">
                                <label for="inputEmail4">{{trans('fee_trans.name_en')}}</label>
                                <input type="text" value="{{ $fee->getTranslation('name','en') }}" name="name_en" class="form-control">
                            </div>

                            <input hidden value="{{ $fee->id }}" name="id"/>
                            <div class="form-group col">
                                <label for="inputZip">{{trans('fee_trans.type')}}</label>
                                <select class="custom-select mr-sm-2" name="type">
                                    
                                    
                                   <option  value="{{ $fee->type_id }}">{{ $fee->feetype->type}}</option>
                                 
                                </select>
                            </div>


                        </div>


                        <div class="form-row">

                            <div class="form-group col">

                                <label for="inputEmail4">{{trans('fee_trans.stage_related')}}</label>
                                <input type="checkbox" value="0" id="stage_related" name="stage_related" onClick="ckChange1(this)" @if($fee->stage == null) disabled @else checked @endif>
                               
                                <select class="custom-select mr-sm-2" id="stage_id" name="stage_id" @if($fee->stage == null) disabled @endif>
                                    @foreach($stages as $stage)
                                        <option @if($fee->stage != null) value="{{ $stage->id }}" {{$stage->id == $fee->stage_id ? 'selected' : ""}}>{{ $stage->stage_name }}  @endif</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col">

                                <label for="inputEmail4">{{trans('fee_trans.classroom_related')}}</label>
                                <input type="checkbox" value="0" id="classroom_related" name="classroom_related" onClick="ckChange2(this)" @if($fee->classroom == null) disabled @else checked @endif>


                                
                                <select class="custom-select mr-sm-2" id="classroom_id" name="classroom_id" @if($fee->classroom_id == null) disabled  @endif>
                                    <option @if($fee->classroom != null) value="{{$fee->classroom_id}}">{{$fee->classroom->classroom_name}} @endif</option>
                                </select>
                            </div>
                            <div class="form-group col">
                                <label for="inputZip">{{trans('fee_trans.year')}}</label>
                                <select class="custom-select mr-sm-2" name="year">
                                    @php
                                        $current_year = date("Y")
                                    @endphp
                                    @for($year=$current_year; $year<=$current_year +1 ;$year++)
                                        <option value="{{ $year}}" {{$year == $fee->year ? 'selected' : ' '}}>{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        

                        

                        <div class="form-group col">
                            <label for="inputEmail4">{{trans('fee_trans.amount')}}</label>
                            <input type="number" value="{{$fee->amount}}" name="amount" class="form-control">
                        </div>
                    </div>

                        <div class="form-group">
                            <label for="inputAddress">{{trans('fee_trans.notes')}}</label>
                            <textarea class="form-control" name="description" id="exampleFormControlTextarea1"
                                      rows="4">{{$fee->description}}</textarea>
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
@endsection
