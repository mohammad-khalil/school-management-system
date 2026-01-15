@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
    {{ trans('main_trans.Classroom_List') }}
@stop
@endsection
@section('page-header')


<div class="page-title">
    <div class="row">
        <div class="col-sm-6">
            <h4 class="mb-0"> {{ trans('main_trans.Classroom_List') }}</h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                <li class="breadcrumb-item"><a href="/" class="text-secondary ">{{trans('main_trans.home')}}</a></li>
                <li class="breadcrumb-item active text-primary">{{trans('main_trans.Classroom_List')}}</li>
            </ol>
        </div>
    </div>
</div>


<!-- breadcrumb -->
@endsection
@section('content')
<!-- row -->
<div class="row">

<div class="col-xl-12 mb-30">
    <div class="card card-statistics h-100">

        <div class="card-header bg-white mg-t-20 mg-md-t-0">
         		
            
               <button type="button" class="col-1 btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                    <i class="fa fa-plus"></i>
                </button>
                <button type="button" class="col-1 ml-1 btn btn-primary" id="btn_delete_all">
                    {{ trans('Classroom_trans.delete_all') }}
                </button>
                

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
            <form class="col-1" action="{{ route('classrooms.filter') }}" method="POST" >
                {{ csrf_field() }}
                <select style="width: fit-content;height:fit-content" class="form-control " name="Stage_id" required
                        onchange="this.form.submit()">
                    <option value="" selected disabled><p class="font-weight-bold">{{ trans('Classroom_trans.Search_By_Stage') }} </p></option>
                    @foreach ($stages as $stage)
                        <option value="{{ $stage->id }}">{{ $stage->stage_name }}</option>
                    @endforeach
                </select>
            </form>
             <br>
            <div class="table-responsive">
                <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
                    style="text-align: center">
                    <thead>
                        <tr>
                            <th><input name="select_all" name="select-all" id="select-all" type="checkbox" /></th>
                            <th>#</th>
                            <th>{{ trans('Classroom_trans.Classroom_Name') }}</th>
                            <th>{{ trans('Classroom_trans.Classroom_Stage') }}</th>
                            <th>{{ trans('Classroom_trans.Classroom_Process') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                       
                        @foreach ($classrooms as $classroom)
                            <tr>
                                <?php $i++; ?>
                                <td><input type="checkbox" class="form-check-input"  value="{{ $classroom->id }}" name="checkbox-{{$i}}" id="checkbox-{{$i}}" onclick="validate()"></td>
                                <td>{{ $i }}</td>
                                <td>{{ $classroom->classroom_name }}</td>
                                <td>{{ $classroom->stage->stage_name }}</td>
                                <td>
                                   

                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#edit{{$classroom->id}}" title=" {{ trans('Grades_trans.Edit') }}"><i class="fa fa-edit"></i></button>
                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#delete{{$classroom->id}}" title=" {{ trans('Grades_trans.Delete') }}"><i class="fa fa-trash"></i></button>      
                                         


                                </td>
                            </tr>

                            <!-- edit_modal_Grade -->
                            <div class="modal fade" id="edit{{ $classroom->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title"
                                                id="exampleModalLabel">
                                                {{ trans('Classroom_trans.Classroom_edit') }}
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- add_form -->
                                            <form action="{{ route('classrooms.update', 'test') }}" method="post">
                                                {{ method_field('PUT') }}
                                                @csrf
                                                <div class="row">
                                                    <div class="col">
                                                        <label for="Name"
                                                            class="mr-sm-2">{{ trans('Classroom_trans.Classroom_Name_ar') }}
                                                            :</label>
                                                        <input id="Name" type="text" name="classroom_name_ar"
                                                            class="form-control"
                                                            value="{{$classroom->getTranslation('classroom_name','ar')}}"
                                                            required>
                                                        <input id="id" type="hidden" name="id" class="form-control"
                                                            value="{{ $classroom->id }}">
                                                    </div>
                                                    <div class="col">
                                                        <label for="Name_en"
                                                            class="mr-sm-2">{{ trans('Classroom_trans.Classroom_Name_en') }}
                                                            :</label>
                                                        <input type="text" class="form-control"
                                                            value="{{$classroom->getTranslation('classroom_name','en')}}"
                                                            name="classroom_name_en" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label
                                                        for="exampleFormControlTextarea1">{{ trans('Classroom_trans.Classroom_Stage') }}
                                                        :</label>
                                                    <select class="form-control form-control-lg"
                                                            id="exampleFormControlSelect1" name="stage_id">
                                    
                                                        @foreach ($stages as $stage)
                                                            <option @if($classroom->stage->id == $stage->id) selected @endif value="{{ $stage->id }}">
                                                                {{ $stage->stage_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                                <div class="form-group">
                                                    <label
                                                        for="exampleFormControlTextarea1">{{ trans('Classroom_trans.Notes') }}
                                                        :</label>
                                                    <textarea class="form-control" name="classroom_notes"
                                                        id="exampleFormControlTextarea1"
                                                        rows="3"></textarea>
                                                </div>
                                                <br><br>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">{{ trans('Classroom_trans.Close') }}</button>
                                                    <button type="submit"
                                                        class="btn btn-success">{{ trans('Classroom_trans.submit') }}</button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- delete_modal_Grade -->
                            <div class="modal fade" id="delete{{ $classroom->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title"
                                                id="exampleModalLabel">
                                                {{ trans('Classroom_trans.Classroom_delete_title') }}
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('classrooms.destroy', 'test') }}" method="post">
                                                {{ method_field('Delete') }}
                                                @csrf
                                                {{  trans('Classroom_trans.Classroom_delete_warning') }}
                                                <input id="id" type="hidden" name="id" class="form-control"
                                                    value="{{ $classroom->id }}">
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">{{ trans('Classroom_trans.Close') }}</button>
                                                    <button type="submit"
                                                        class="btn btn-danger">{{ trans('Classroom_trans.submit') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                </table>
            </div>
        </div>
    </div>
</div>


<!-- add_modal_class -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                    {{ trans('Classroom_trans.Classroom_Add') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form class=" row mb-30" action="{{ route('classrooms.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="repeater">
                            <div data-repeater-list="List_Classes">
                                <div data-repeater-item>
                                    <div class="row">

                                        <div class="col">
                                            <label for="Name"
                                                class="mr-sm-2">{{ trans('Classroom_trans.Classroom_Name_ar') }}
                                                :</label>
                                            <input class="form-control" type="text" name="classroom_name_ar" />
                                        </div>


                                        <div class="col">
                                            <label for="Name"
                                                class="mr-sm-2">{{ trans('Classroom_trans.Classroom_Name_en') }}
                                                :</label>
                                            <input class="form-control" type="text" name="classroom_name_en" />
                                        </div>

                                        <div class="col">
                                            <label
                                                for="mr-sm-2">{{ trans('Classroom_trans.Notes') }}
                                                :</label>
                                            <textarea class="form-control" name="classroom_notes"
                                                id="classroom_notes"
                                                rows="3"></textarea>
                                        </div>
                                    

                                        <div class="col">
                                            <label for="Name_en"
                                                class="mr-sm-2">{{ trans('Classroom_trans.Classroom_Stage') }}
                                                :</label>

                                            <div class="box">
                                                <select class="fancyselect" name="Grade_id">
                                                    @foreach ($stages as $stage)
                                                        <option value="{{ $stage->id }}">{{$stage->getTranslation('stage_name','ar')}}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                        </div>

                                        <div class="col">
                                            <label for="Name_en"
                                                class="mr-sm-2">{{ trans('Classroom_trans.Processes') }}
                                                :</label>
                                                <button type="button" class="btn btn-danger btn-block" data-repeater-delete>
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                        </div>
                                    </div>
                                </div>
                           
                            <div class="row mt-20 mb-10">
                                <div class="col-12">
                                    <button type="button" class="btn btn-primary" data-repeater-create>
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                       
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
</div>
<!-- حذف مجموعة صفوف -->
<div class="modal fade" id="delete_all" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                    {{ trans('Classroom_trans.delete_class') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{route('classrooms.destroyall')}}" method="POST">
                {{ method_field('Delete') }}
                @csrf
                <div class="modal-body">
                    {{ trans('Classroom_trans.Classroom_delete_warning') }}
                    <input class="text" type="hidden" id="delete_all_id" name="delete_all_id" value=''>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{ trans('Classroom_trans.Close') }}</button>
                    <button type="submit" class="btn btn-danger">{{ trans('Classroom_trans.submit') }}</button>
                </div>
            </form>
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
        $("#btn_delete_all").click(function() {
            var selected = new Array();
            $("#datatable input[type=checkbox]:checked").each(function() {
                selected.push(this.value);
            });

            if (selected.length > 0) {
                $('#delete_all').modal('show')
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

{{-- <script type="text/javascript">
    function validate() {
        document.getElementById("btn_delete_all").style.display == "none";
        var hidden = true;
        var inputs = document.getElementsByTagName("input");
        for(var i = 0; i < inputs.length; i++) {
           if(inputs[i].type == "checkbox" && inputs[i].checked) {
            //alert('checked');
           document.getElementById("btn_delete_all").style.display == "block"; hidden == false;
          }
        } 
     
    }
</script> --}}

@endsection
