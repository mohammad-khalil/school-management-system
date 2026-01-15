@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{trans('main_trans.Tuition_fees_list')}}
@stop
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="page-title">
    <div class="row">
    
        <div class="col-sm-12">
            <ol class="breadcrumb pt-0 pr-0 float-right float-sm-right ">
                <li class="breadcrumb-item"><a href="/" class="text-secondary ">{{trans('main_trans.home')}}</a></li>
                <li  class="breadcrumb-item active text-primary"><a>{{trans('main_trans.Tuition_fees_list')}}</a></li>
            </ol>
        </div>
    </div>
</div>
<!-- breadcrumb -->
@endsection

@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics h-100">
                

                            <div class="card-header bg-white">
         		
                                <div class="col mg-t-20 mg-md-t-0">
                                   <a href="{{route('fees.create')}}" class="btn btn-primary">
                                        <i class="fa fa-plus"></i>
                                   </a>


                                    <a type="button" class="btn btn-primary" id="btn_delete_selected">
                                       <p class="text-white"> {{ trans('Classroom_trans.delete_all') }}</p>
                                    </a>
                                       
                                       <br><br>
                                </div>
                    
                            </div>

                            <div class="card-body">
                               
                                   
                                  
                                <div class="table-responsive">
                                    <table id="datatable" class="table  table-hover table-sm table-bordered p-0"
                                           data-page-length="50"
                                           style="text-align: center">
                                        <thead>
                                        <tr class="alert-success">
                                           
                                            <th><input name="select_all" id="select-all" type="checkbox" /></th>
                                            <th>#</th>
                                            <th>{{trans('fee_trans.name')}}</th>
                                            <th>{{trans('fee_trans.type')}}</th>
                                            <th>{{trans('fee_trans.amount')}}</th>
                                            <th>{{trans('fee_trans.stage')}}</th>
                                            <th>{{trans('fee_trans.classroom')}}</th>
                                            <th>{{trans('fee_trans.year')}}</th>
                                            <th>{{trans('fee_trans.description')}}</th>
                                            <th>{{trans('fee_trans.processes')}}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 0; ?>
                                        @foreach($fees as $fee)
                                            <tr>
                                            <td><input type="checkbox" class="form-check-input"  value="{{ $fee->id }}" name="checkbox-{{$i}}" id="checkbox-{{$i}}"></td>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{$fee->name}}</td>
                                            <td>{{$fee->feetype->type}}</td>
                                            <td>{{ number_format($fee->amount, 2) }}</td>
                                            <td>@if($fee->stage != null){{$fee->stage->stage_name}} @else {{"-"}} @endif</td>
                                            <td>@if($fee->classroom != null){{$fee->classroom->classroom_name}} @else {{"-"}} @endif</td>
                                            <td>{{$fee->year}}</td>
                                            <td>{{$fee->description}}</td>
                                                <td>
                                                    <a href="{{route('fees.edit',$fee->id)}}" class="btn btn-primary" role="button" aria-pressed="true"><i class="fa fa-edit"></i></a>
                                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#Delete_Fee{{ $fee->id }}" title="{{ trans('fee_trans.Delete') }}"><i class="fa fa-trash"></i></button>
                                                    <a href="#" class="btn btn-warning" role="button" aria-pressed="true"><i class="fa-info-circle"></i></a>
                                                </td>
                                            </tr>
                                        @include('pages.fees.Delete')
                                        
                                        @endforeach
                                    </table>
                                </div>


<!-- حذف مجموعة صفوف -->
<div class="modal fade" id="Delete_Fee" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                    {{ trans('fee_trans.delete_fee_title') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('fees.destroyall') }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    {{ trans('fee_trans.delete_invoice_msg') }}
                    <input class="text" type="hidden" id="delete_all_id" name="delete_all_id" value=''>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{ trans('fee_trans.close') }}</button>
                    <button type="submit" class="btn btn-danger">{{ trans('fee_trans.Delete') }}</button>
                </div>
            </form>
        </div>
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


    <script type="text/javascript">

        $(function() {
            $("#btn_delete_selected").click(function() {
                var selected = new Array();
                $("#datatable input[type=checkbox]:checked").each(function() {
                    selected.push(this.value);
                });
    
                if (selected.length > 0) {
                    $('#Delete_Fee').modal('show')
                    $('input[id="delete_all_id"]').val(selected);
                }
            });
        });
    
    </script>
    
    <script type="text/javascript">
    $('#select-all').click(function(event) {   
        if(this.checked) {
            // Iterate each checkbox
            $(':checkbox').each(function() {
                this.checked = true;                        
            });
        } else {
            $(':checkbox').each(function() {
                this.checked = false;                       
            });
        }
    }); 
    </script>
@endsection
