<button class="btn btn-success btn-sm btn-lg pull-right" wire:click="showformadd" type="button">{{ trans('Parent_trans.add_parent') }}</button><br><br>
<div class="table-responsive">
    <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
           style="text-align: center">
        <thead>
        <tr class="table-success">
            <th>#</th>
            <th>{{ trans('Parent_trans.Email') }}</th>
            <th>{{ trans('Parent_trans.Name_Father') }}</th>
            <th>{{ trans('Parent_trans.National_ID_Father') }}</th>
            <th>{{ trans('Parent_trans.Passport_ID_Father') }}</th>
            <th>{{ trans('Parent_trans.Phone_Father') }}</th>
            <th>{{ trans('Parent_trans.father_job_ar') }}</th>
            <th>{{ trans('Parent_trans.Processes') }}</th>
        </tr>
        </thead>
        <tbody>
        <?php $i = 0; ?>
        @foreach ($my_parents as $my_parent)
            <tr>
                <?php $i++; ?>
                <td>{{ $i }}</td>
                <td>{{ $my_parent->email }}</td>
                <td>{{ $my_parent->father_name }}</td>
                <td>{{ $my_parent->father_national_id }}</td>
                <td>{{ $my_parent->father_passport_id }}</td>
                <td>{{ $my_parent->father_phone }}</td>
                <td>{{ $my_parent->father_job }}</td>
                <td>
                    <button wire:click="edit({{ $my_parent->id }})" title="{{ trans('Stage_trans.Stage_update') }}"
                            class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete{{$my_parent->id}}" title="{{ trans('Stage_trans.Stage_delete') }}"><i class="fa fa-trash"></i></button>     
                </td>
            </tr>

               <!-- delete -->
               <div class="modal fade" id="delete{{$my_parent->id}}">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content modal-content-demo">
                        <div class="modal-header">
                            <h6 class="modal-title">{{trans('Parent_trans.Parent_delete_title')}}</h6><button aria-label="Close" class="close" data-dismiss="modal"
                                type="button"><span aria-hidden="true">&times;</span></button>
                        </div>

                        <div class="modal-body">
                            <p>{{trans('Parent_trans.Parent_delete_msg')}}</p><br>
                            <input class="form-control" type="text" value="{{$my_parent->father_name}}" readonly>
                            
                     <button type="button" class="btn btn-danger btn-sm" wire:click="deleteP({{ $my_parent->id }})" title="{{ trans('Stage_trans.Stage_delete') }}"><i class="fa fa-trash"></i></button>
                        </div>


                </div>
            </div>
        @endforeach
    </table>
</div>
