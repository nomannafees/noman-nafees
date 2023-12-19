@extends('backend.layouts.app')
@section('title','Message')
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
                        <h1>Message</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-about"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-about active"><a href="{{route('message.index')}}">Message</a></li>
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
                                <form action="">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card card-dark collapsed-card">
                                                <div class="card-header">
                                                    <h3 class="card-title">Filters</h3>

                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-tool"
                                                                data-card-widget="collapse"><i
                                                                class="mt-2 fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                    <!-- /.card-tools -->
                                                </div>
                                                <!-- /.card-header -->
                                                <div class="card-body"
                                                     @if($_GET && !isset($_GET['page'])) style="display: block;"
                                                     @else  style="display: none;" @endif>
                                                    <div class="row">
                                                        <div class="col-md-3 form-group">
                                                            <input
                                                                value="{{ isset($_GET['name']) ? $_GET['name'] : '' }}"
                                                                class="form-control" name="name" placeholder="Message ">
                                                        </div>
                                                        <div style="padding-top: 3px !important;"
                                                             class="col-md-3 form-group">
                                                            <button class="btn btn-primary btn-sm">Search</button>
                                                            @if($_GET)
                                                                <a href="{{route('message.index')}}"
                                                                   class="btn btn-danger btn-sm">Clear</a>
                                                            @endif
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- /.card-body -->
                                            </div>
                                        </div>


                                    </div>

                                </form>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <h3 style="padding-top: 10px" class="card-title">All Message List</h3>
                                    </div>
                                    <div class="col-md-6">
                                        {{--                                        <button type="button" class="btn btn-primary btn-sm float-right"--}}
                                        {{--                                                data-toggle="modal" data-target="#modal-default">--}}
                                        {{--                                            Create--}}
                                        {{--                                        </button>--}}
                                    </div>
                                </div>


                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr class="text-nowrap">
                                            <th style="width: 10px">#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Message</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($abouts as $key => $about)
                                            <tr class="text-nowrap">
                                                <td style="width: 10px">{{ ($abouts->perPage() * ($abouts->currentPage() - 1)) + ($key + 1) }}</td>

                                                <td>{{isset($about->name)?$about->name:''}}</td>
                                                <td>{{isset($about->email)?$about->email:''}}</td>
                                                <td>{{isset($about->phone)?$about->phone:''}}</td>
                                                <td>{{isset($about->message)?$about->message:''}}</td>
                                                {{--                                                <td>--}}
                                                {{--                                                    <a href="javascript:;" data-toggle="modal"--}}
                                                {{--                                                       data-target="#edit-modal"--}}
                                                {{--                                                       data-action="{{ route('message.edit',$about->id) }}"--}}
                                                {{--                                                       title="Edit Message" onclick="show_edit_modal(this)"><i--}}
                                                {{--                                                            class="fas fa-edit"></i> </a>|--}}
                                                {{--                                                    <a onclick="show_delete_modal(this)" href="javascript:;"--}}
                                                {{--                                                       data-toggle="modal" data-target="#deleteModal"--}}
                                                {{--                                                       data-text="Are You Sure To Delete This Message?"--}}
                                                {{--                                                       data-action="{{route('message.destroy',$about->id) }}"><i--}}
                                                {{--                                                            class="fa fa-trash text-danger"></i> </a>--}}
                                                {{--                                                </td>--}}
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
                                    {{ $abouts->links() }}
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
                    <h4 class="modal-title">Add Message</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @include('backend.viewpages.message.edit')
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
                    <h4 class="modal-title">Edit Message</h4>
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
