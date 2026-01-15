@extends('layouts.master')
@section('css')
    @toastr_css
@section('title')
{{trans('question_trans.new')}}
@stop
@endsection

@section('page-header')
<div class="page-title">
    <div class="row">
        <div class="col-sm-6">
            <h4 class="mb-0"> {{ trans('question_trans.new') }}</h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb pt-0 pr-0 float-left float-sm-right ">
                <li class="breadcrumb-item"><a href="#" class="default-color">Home</a></li>
                <li class="breadcrumb-item active">{{trans('question_trans.new')}}</li>
            </ol>
        </div>
    </div>
</div>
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

                    <div class="form-group">
                        <div class="col-3">
                        <label for="inputState"><b>{{trans('question_trans.questionType')}} :</b></label>
                        <select class="custom-select my-1 mr-sm-2" name="qt">
                            <option selected disabled>{{trans('main_trans.choose')}}</option>
                            @foreach($questiontypes as $qt)
                                <option value="{{$qt->type}}" @if($qt->type==1) selected @endif>{{$qt->name}}</option>
                            @endforeach
                        </select>
                        </div>
                    </div>

                    <div class="col-xs-12" id="c1">
                        <div class="col-md-12">
                            <br>
                            <form action="{{route('questions.store')}}" method="post" autocomplete="off">
                                @csrf

                                <div class="form-row">
                                    <div class="col">
                                        <label for="title">{{trans('question_trans.content')}}</label>
                                        <input type="string" name="content" class="form-control">
                                        <input type="hidden" name="questiontype" value="1">
                                        <input type="hidden" name="quizze_id" value="{{$quizze_id}}">
                                    </div>
                                </div>
                                <br>

                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.answer')}} <span class="text-danger">*</span></label>
                                            <input type="text" name="answer" class="form-control">
                                        </div>
                                    </div>
                                </div>


                                <div class="form-row">

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.mark')}} <span class="text-danger">*</span></label>
                                            <input type="number" name="mark" class="form-control">
                                        </div>
                                    </div>
                                </div>

                             
                                <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" type="submit">{{trans('main_trans.submit')}} </button>
                            </form>
                        </div>
                    </div>


                    <div class="col-xs-12" id="c2">
                        <div class="col-md-12">
                            <br>
                            <form action="{{route('questions.store')}}" method="post" autocomplete="off">
                                @csrf

                                <div class="form-row">

                                    <div class="col">
                                        <label for="title">{{trans('question_trans.content')}}</label>
                                        <input type="string" name="content" class="form-control">
                                        <input type="hidden" name="questiontype" value="2">
                                        <input type="hidden" name="quizze_id" value="{{$quizze_id}}">
                                    </div>
                                </div>
                                <br>

                                <div class="form-row">

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.number_of_choices')}} <span class="text-danger">*</span></label>
                                            <input type="number" id="number_of_choices" name="number_of_choices" class="form-control" onkeyup="choiceFun()"  oninput="choiceFun()">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group" id="choices" name="choices">
                                           
                                        </div>
                                    </div>
                                </div>


                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.right')}} <span class="text-danger">*</span></label>
                                            <input type="number" name="right" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.mark')}} <span class="text-danger">*</span></label>
                                            <input type="number" name="mark" class="form-control">
                                        </div>
                                    </div>
                                </div>

                             
                                <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" type="submit">{{trans('main_trans.submit')}} </button>
                            </form>
                        </div>
                    </div>


                    
                    <div class="col-xs-12" id="c3">
                        <div class="col-md-12">
                            <br>
                            <form action="{{route('questions.store')}}" method="post" autocomplete="off">
                                @csrf

                                <div class="form-row">

                                    <div class="col">
                                        <label for="title">{{trans('question_trans.content')}}</label>
                                        <input type="string" name="content" class="form-control">
                                        <input type="hidden" name="questiontype" value="3">
                                        <input type="hidden" name="quizze_id" value="{{$quizze_id}}">
                                    </div>
                                </div>
                                <br>

                                <div class="form-row">

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.number_of_connections')}} <span class="text-danger">*</span></label>
                                            <input type="number" id="number_of_connections" name="number_of_connections" class="form-control" onkeyup="connectionFun()"  oninput="connectionFun()">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">

                                    <div class="col">
                                        <div class="form-group" id="connections" name="connections">
                                           
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">

                                    <div class="col">
                                        <p id="rs"></p>
                                        <div class="form-group" id="right_connections" name="right_connections">
                                           
                                        </div>
                                    </div>
                                </div>
                  

                                <div class="form-row">

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label for="subject_id"> {{trans('question_trans.mark')}} <span class="text-danger">*</span></label>
                                            <input type="number" name="mark" class="form-control">
                                        </div>
                                    </div>
                                </div>

                             
                                <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" type="submit">{{trans('main_trans.submit')}} </button>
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
        $("#c1").show();$("#c2").hide();$("#c3").hide();

        $('select[name="qt"]').change(function(){
            switch($(this).val()){
                case '1': {$("#c1").show();$("#c2").hide();$("#c3").hide();break;}
                case '2': {$("#c1").hide();$("#c2").show();$("#c3").hide();break;}
                case '3': {$("#c1").hide();$("#c2").hide();$("#c3").show();break;}
            } 
        });
    });

</script>
<script>
    function choiceFun() {
        //var num_choices = $("#number_of_choices").val();
        var num_choices = document.getElementById("number_of_choices").value;
        var container = document.getElementById("choices");
            while (container.hasChildNodes()) {
                container.removeChild(container.lastChild);
            }

            for (let i=1;i<=num_choices;i++)
            {
                container.innerHTML+="("+i+")";
                var input = document.createElement("input");
                input.setAttribute("type","text");
                input.setAttribute("name",'choice'+i);
                input.setAttribute("class", "form-control");
                container.appendChild(input);
                // Append a line break 
                container.innerHTML+="<br>"
            }

        }


        function connectionFun() {
       
        var num_connections = document.getElementById("number_of_connections").value;
        var right_connections = document.getElementById("right_connections");
        var connections = document.getElementById("connections");

            while (connections.hasChildNodes()) {
                connections.removeChild(connections.lastChild);
            }

            while (right_connections.hasChildNodes()) {
                right_connections.removeChild(right_connections.lastChild);
            }

            if(num_connections > 0){
            
            var table = document.createElement('table');
            var tr = document.createElement('tr');
            var th1 = document.createElement('td');
            var th2 = document.createElement('td');
            th1.innerHTML='العمود الأول';
            th2.innerHTML='العمود الثاني';
            tr.appendChild(th1);
            tr.appendChild(th2);
            table.appendChild(tr);

            for (let i=1;i<=num_connections;i++)
            {
                var tr = document.createElement('tr');
                table.setAttribute("class","col");
                var td1 = document.createElement('td');
                var td2 = document.createElement('td');
                td1.setAttribute("class","col-4");
                td2.setAttribute("class","col-4");
                td1.innerHTML+="("+i+")";
                var input = document.createElement("input");
                input.setAttribute("type","text");
                input.setAttribute("name",'first_col'+i);
                input.classList.add('form-control');
              
                td1.appendChild(input);
           
                td2.innerHTML+="("+i+")";
                var input = document.createElement("input");
                input.setAttribute("type","text");
                input.setAttribute("name",'second_col'+i);
                input.classList.add('form-control');
                
                td2.appendChild(input);
                tr.appendChild(td1);
                tr.appendChild(td2);
                table.appendChild(tr);
            }

            connections.appendChild(table);

           
            document.getElementById("rs").innerHTML="الحل الصحيح";

            var table = document.createElement('table');
            var tr = document.createElement('tr');
            var th1 = document.createElement('td');
            var th2 = document.createElement('td');
            th1.innerHTML='العمود الأول';
            th2.innerHTML='العمود الثاني';
            tr.appendChild(th1);
            tr.appendChild(th2);
            table.appendChild(tr);

            for (let i=1;i<=num_connections;i++)
            {
                var tr = document.createElement('tr');
                table.setAttribute("class","col");
                var td1 = document.createElement('td');
                var td2 = document.createElement('td');
                td1.setAttribute("class","col-4");
                td2.setAttribute("class","col-4");
                
                var input = document.createElement("input");
                input.setAttribute("type","text");
                input.setAttribute("name",'first_col_r'+i);
                input.setAttribute("disabled","true");
                input.value = i;
                input.classList.add('form-control');
              
                td1.appendChild(input);
           
               // td2.innerHTML+="("+i+")";
                var input = document.createElement("input");
                input.setAttribute("type","text");
                input.setAttribute("name",'second_col_r'+i);
                input.classList.add('form-control');
                
                td2.appendChild(input);
                tr.appendChild(td1);
                tr.appendChild(td2);
                table.appendChild(tr);
            }

            right_connections.appendChild(table);
        }
        else{
            document.getElementById("rs").innerHTML="";
        }
        } 
    </script>

@endsection
