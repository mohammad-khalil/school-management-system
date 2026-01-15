@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{ trans('fee_trans.fee_invoice') }}
@stop
@endsection


@section('page-header')
<!-- breadcrumb -->
<div class="page-title">
    <div class="row">
    
        <div class="col-sm-12">
            <ol class="breadcrumb pt-0 pr-0 float-right float-sm-right ">
                <li class="breadcrumb-item"><a href="/" class="text-secondary ">{{trans('main_trans.home')}}</a></li>
                <li  class="breadcrumb-item active text-primary"><a>{{trans('fee_trans.fee_invoice')}}</a></li>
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
         		
                    <div class="col-1 mg-t-20 mg-md-t-0">
                       <button type="butto" class="btn btn-primary" data-toggle="modal" data-target="#modaldemo8">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
        
                </div>

                <div class="card-body">
                                            
                                <div class="table-responsive">
                                    <table id="datatable" class="table  table-hover table-sm table-bordered p-0"
                                           data-page-length="50"
                                           style="text-align: center">
                                        <thead>
                                        <tr class="alert-success">
                                            <th>#</th>
                                            <th>{{ trans('fee_trans.student_name') }}</th>
                                            <th>{{ trans('fee_trans.type') }}</th>
                                            <th>{{ trans('fee_trans.totalamount') }}</th>
                                            <th>{{ trans('fee_trans.amount') }}</th>
                                            <th>{{ trans('fee_trans.ramount') }}</th>
                                            <th>{{ trans('fee_trans.description') }}</th>
                                            <th>{{ trans('fee_trans.processes') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($fee_invoices as $fee_invoice)
                                            <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{$fee_invoice->student->name}}</td>
                                            <td>{{$fee_invoice->fees->name}}</td>
                                            <td>{{ number_format($fee_invoice->fees->total_amount, 2) }}</td>
                                            <td>{{$fee_invoice->invoice_amount}}</td>
                                            <td>{{$fee_invoice->remaining_amount}}</td>
                                            <td>{{$fee_invoice->description}}</td>
                                                <td>
                                                    <a href="{{route('fee_invoices.edit',$fee_invoice->id)}}" class="btn btn-primary" role="button" aria-pressed="true"><i class="fa fa-edit"></i></a>
                                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#Delete_Fee_invoice{{$fee_invoice->id}}" ><i class="fa fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        @include('pages.Fee_Invoices.Delete')
                                        @endforeach
                                    </table>
                                </div>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modaldemo8" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">{{trans('fee_trans.add_invoice')}}</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('fee_invoices.store') }}" method="post">
                    {{ csrf_field()}}
                     <input type="hidden" name="fee_id" id="fee_id" value="{{$fee_invoices->last()->fee_id}}"> 
                     <input type="hidden" name="student_id" id="student_id" value="{{$fee_invoices->last()->student_id}}"> 
                     <input type="hidden" name="remaining_amount" id="remaining_amount" value="{{$fee_invoices->last()->remaining_amount}}"> 

                    <div class="form-group">
                        <label for="exampleInputEmail1">{{trans('fee_trans.type')}}</label>
                        <input type="text" class="form-control"  value="{{$fee_invoices->last()->fees->feetype->type}}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="exampleInputEmail1">{{trans('fee_trans.ramount')}}</label>
                        <input type="text" class="form-control" value="{{$fee_invoices->last()->remaining_amount}}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="exampleFormControlTextarea1">{{trans('fee_trans.amount')}}</label>
                        <input type="text" class="form-control" id="invoice_amount" name="invoice_amount">
                    </div>

                    <div class="form-group">
                        <label for="message-text" class="col-form-label">{{trans('fee_trans.description')}}</label>
                        <textarea class="form-control" id="description" name="description"></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i></button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i></button>

                    </div>
                    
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
@endsection
