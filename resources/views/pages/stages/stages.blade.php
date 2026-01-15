@extends('layouts.master')
@section('css')

@section('title')
{{trans('main_trans.Stage_List')}}
@stop
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="page-title">
    <div class="row">
    
        <div class="col-sm-12">
            <ol class="breadcrumb pt-0 pr-0 float-right float-sm-right ">
                <li class="breadcrumb-item"><a href="/" class="text-secondary ">{{trans('main_trans.home')}}</a></li>
                <li  class="breadcrumb-item active text-primary"><a>{{trans('main_trans.Stage_List')}}</a></li>
            </ol>
        </div>
    </div>
</div>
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
    <div class="col-xl-12 mb-30">     
      <div class="card card-statistics h-100"> 
        <div class="card-header bg-white">
         		
            <div class="col-1 mg-t-20 mg-md-t-0">
               <button type="butto" class="btn btn-primary" data-toggle="modal" data-target="#modaldemo8">
                    <i class="fa fa-plus"></i>
                </button>
            </div>

        </div>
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
          <div class="table-responsive">
          <table id="datatable" class="table table-striped table-bordered p-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{trans('Stage_trans.Stage_Name')}}</th>
                    <th>{{trans('Stage_trans.Stage_Note')}}</th>
                    <th>{{trans('Stage_trans.Stage_Process')}}</th>
                   
                </tr>
            </thead>
            <tbody>
                @php
                $i = 0;
                @endphp
                @foreach ($stages as $stage)
                    @php
                    $i++
                    @endphp
                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{$stage->stage_name}}</td>
                        <td>{{$stage->stage_note}}</td>
                        <td> 
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#edit{{$stage->id}}" title="  {{trans('Stage_trans.Stage_update')}}"><i class="fa fa-edit"></i></button>
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#delete{{$stage->id}}" title="  {{trans('Stage_trans.Stage_delete')}}"><i class="fa fa-trash"></i></button>      
                         
                        </td>
                    </tr>

                       <!-- edit -->
                       <div class="modal fade" id="edit{{$stage->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">{{trans('Stage_trans.Stage_update_title')}}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="{{route('stages.update')}}" method="post" autocomplete="off">
                                    {{ method_field('PUT') }}
                                    {{ csrf_field() }}
                                
                                    <div class="form-group">
                                        <input type="hidden" name="id" id="id" value="{{$stage->id}}">
                                        <label for="recipient-name" class="col-form-label">{{trans('Stage_trans.Stage_Name_En')}}</label>
                                        <input type="text" class="form-control" id="stage_name_en" name="stage_name_en" value="{{$stage->getTranslation('stage_name','en')}}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="recipient-name" class="col-form-label">{{trans('Stage_trans.Stage_Name_Ar')}}</label>
                                        <input type="text" class="form-control" id="stage_name_ar" name="stage_name_ar" value="{{$stage->getTranslation('stage_name','ar')}}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">{{trans('Stage_trans.Stage_Note')}}</label>
                                        <textarea class="form-control" id="stage_note" name="stage_note">{{$stage->stage_note}}</textarea>
                                    </div>
                            </div>
                            <div class="modal-footer">
                                
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i></button>
                                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i></button>
                            </div>
                            </form>
                            </div>
                         
                          </div>
                        </div>
                      </div>

                             <!-- delete -->
                             <div class="modal fade" id="delete{{$stage->id}}">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content modal-content-demo">
                                        <div class="modal-header">
                                            <h6 class="modal-title">{{trans('Stage_trans.Stage_delete_title')}}</h6><button aria-label="Close" class="close" data-dismiss="modal"
                                                type="button"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <form action="{{route('stages.destroy')}}" method="post">
                                            {{ method_field('delete') }}
                                            {{ csrf_field() }}
                                            <div class="modal-body">
                                                <p>{{trans('Stage_trans.Stage_delete_msg')}}</p><br>
                                                <input type="hidden" name="id" id="id" value="{{$stage->id}}">
                                                <input class="form-control" name="stage_name_en" id="stage_name_en" type="text" value="{{$stage->stage_name}}" readonly>
                                                {{-- <input class="form-control" name="stage_name_ar" id="stage_name_ar" type="text" value="{{$stage->getTranslation('stage_name','ar')}}" readonly> --}}
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i></button>
                                                <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                            </div>
                                      
                                        </form>
                                    </div>
                                </div>
                            </div>
                    @endforeach
              
            
                   
                   
                    </tbody>
            <tfoot>
        
            </tfoot>
            
         </table>
        </div>
        </div>
      </div>   
    </div>
</div>

						 
               
                                            
                                        </div>
                                        <!-- row closed -->
                                    </div>
                                    <!-- Container closed -->
                                </div>
                                <!-- main-content closed -->
                        
                                <div class="modal fade" id="modaldemo8" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                      <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title">{{trans('Stage_trans.Stage_add_title')}}</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('stages.store') }}" method="post">
                                                {{ csrf_field()}}
                        
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">{{trans('Stage_trans.Stage_Name_En')}}</label>
                                                    <input type="text" class="form-control" id="stage_name_en" name="stage_name_en" required>
                                                </div>

                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">{{trans('Stage_trans.Stage_Name_Ar')}}</label>
                                                    <input type="text" class="form-control" id="stage_name_ar" name="stage_name_ar" required>
                                                </div>
                        
                                                <div class="form-group">
                                                    <label for="exampleFormControlTextarea1">{{trans('Stage_trans.Stage_Note')}}</label>
                                                    <textarea class="form-control" id="stage_note" name="stage_note" rows="3"></textarea>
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
<script src="{{URL::asset('assets/js/modal.js')}}"></script>

{{-- <script>
    $('#exampleModal2').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget)
        var id = button.data('id')
        var stage_name = button.data('name')
        var stage_note = button.data('note')
        var modal = $(this)
        modal.find('.modal-body #id').val(id);
        modal.find('.modal-body #stage_name').val(stage_name);
        modal.find('.modal-body #stage_note').val(stage_note);
    })

</script>

<script>
    $('#modaldemo9').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget)
        var id = button.data('id')
        var stage_name = button.data('name')
        var modal = $(this)
        modal.find('.modal-body #id').val(id);
        modal.find('.modal-body #stage_name').val(stage_name);
    })

</script> --}}
@endsection
