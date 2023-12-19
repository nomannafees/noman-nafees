@extends('backend.layouts.app')
@section('title','Expertise')
{{--@section('style')--}}
<!-- Select2 -->
<link rel="stylesheet" href="{{asset('backend/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
{{--    @stop--}}
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Features</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-about"><a href="">Home</a></li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>


        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <h3 style="padding-top: 10px" class="card-title">All Expertise List</h3>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-primary btn-sm float-right"
                                                data-toggle="modal" data-target="#modal-default">
                                            Create
                                        </button>
                                    </div>
                                </div>


                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr class="text-nowrap">
                                            <th style="width: 10px">#</th>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($datas as $key => $data)
                                            <tr class="text-nowrap">
                                                <td style="width: 10px">{{ ($datas->perPage() * ($datas->currentPage() - 1)) + ($key + 1) }}</td>
                                                <td>
                                                    @if(isset($data->image))
                                                        <img data-toggle="popover-hover"
                                                             data-img="{{asset('upload/feature/'.$data->image)}}"
                                                             style="max-height: 45px;!important;"
                                                             src="{{asset('upload/feature/'.$data->image)}}"
                                                             style="width:45px"/>
                                                    @else
                                                        <img src="{{asset('frontend/images/default-user.png')}}"
                                                             style="width:45px"/>
                                                    @endif
                                                </td>
                                                <td>{{isset($data->card_title)?$data->card_title:''}}</td>
                                                <td>{{isset($data->card_description)?$data->card_description:''}}</td>
                                                <td>
                                                    <a href="javascript:;" data-toggle="modal"
                                                       data-target="#edit-modal"
                                                       data-action="{{ route('features.edit',$data->id) }}"
                                                       title="Edit Expertise" onclick="show_edit_modal(this)"><i
                                                            class="fas fa-edit"></i> </a>|
                                                    <a onclick="show_delete_modal(this)" href="javascript:;"
                                                       data-toggle="modal" data-target="#deleteModal"
                                                       data-text="Are You Sure To Delete This Expertise?"
                                                       data-action="{{route('features.destroy',$data->id) }}"><i
                                                            class="fa fa-trash text-danger"></i> </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12">
                                                    <div class="text-center alert alert-dark p-3">No record found!</div>
                                                </td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer clearfix">
                                <ul class="pagination pagination-sm m-0 float-right">
                                    {{ $datas->links() }}
                                </ul>
                            </div>
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <!-- modal -->
    <div class="modal fade" id="modal-default">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Expertise</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @include('backend.viewpages.features.edit')
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    <!-- Edit modal -->
    <div class="modal fade" id="edit-modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Expertise</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div>
                    <div id="modal-loader" class="loader" style="display: none; text-align: center; padding: 10px">
                        <img src="{{asset('ajax-loading-1.gif')}}">
                    </div>
                    <div id="dynamic-content">


                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->



@stop
@section('script')
    <script>
        function save_data(id) {
            var validation_response = validate_form(id);
            console.log((validation_response));
            if (validation_response) {
                var response = ajax_call(id);
                $('.res').show();
                $('.res').html(response.data);
                if (response.status)
                    window.location.reload();
            }
            return false;
        }

        function delete_entity() {
            var response = ajax_call('deleteForm');
            if (response['status']) {
                location.reload();
            }
            return false;
        }
        $(document).ready(function () {
            $(".name").keyup(function () {
                var Text = $(this).val();
                Text = Text.toLowerCase();
                Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');
                $(".slug").val(Text);
            });

        });
    </script>
@stop
