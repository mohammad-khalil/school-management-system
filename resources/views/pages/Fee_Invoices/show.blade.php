@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{trans('fee_trans.add_invoice')}}
@stop
@endsection

@section('page-header')


<div class="page-title">
    <div class="row">
        <div class="col-sm-6">
            <h4 class="mb-0"> {{trans('fee_trans.fee_invoice')}} : </h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                <li class="breadcrumb-item"><a href="#" class="default-color">Home</a></li>
                <li class="breadcrumb-item active">{{trans('fee_trans.add_invoice')}}</li>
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

             

                

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    

                            <div class="card-body">
                          
                                <div class="table-responsive">
                                    <table id="datatable" class="table  table-hover table-sm table-bordered p-0"  data-page-length="50" style="text-align: center">
                                        <thead>
                                        <tr class="alert-success">
                                            <th>#</th>
                                            <th>{{ trans('fee_trans.student_name') }}</th>
                                            <th>{{ trans('fee_trans.name') }}</th>
                                            <th>{{ trans('fee_trans.type') }}</th>
                                            <th>{{ trans('fee_trans.totalamount') }}</th>
                         
                                            <th>{{ trans('fee_trans.processes') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($student_fees as $student_fee)
                                            <tr>
                                                
                                               
                                                    
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $student_fee->student_name }}</td>
                                                    <td>{{ $student_fee->fee_name }}</td>
                                                    <td>{{$student_fee->type }}</td>
                                                                                         
                                                  
                                                    <td>{{ number_format($student_fee->total_amount, 2) }}</td>
                                          
                                                    <td>
                                                        <form action="{{ route('fee_invoices') }}" method="get">
                                                            @csrf
                                                            <input type="hidden" name="fee_id" value="{{$student_fee->fee_id}}" style="size: 0px">
                                                            <input type="hidden" name="student_id" value="{{$student_fee->student_id}}" style="size: 0px">

                                                            <button type="submit" class="btn btn-primary" style="text-align: center"><i class="fa fa-info"></i></button>
                                                        

                                                        </form>
                                                    </td>
                                                    
                                          
                                                



                                            </tr>
                                            
                                        
                                        
                                            @endforeach
                                        </tbody>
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
