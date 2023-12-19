@extends('backend.layouts.app')
@section('title','Information')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Information</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-about"><a href="#">Home</a></li>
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
                                        <h3 style="padding-top: 10px" class="card-title">Information Create & View</h3>
                                    </div>
                                </div>


                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form id="myForm"
                                      action="{{ isset($edit_data) ? route('info.update',$edit_data->id) : route('info.store') }}"
                                      method="post" enctype="multipart/form-data">
                                    @csrf
                                    @isset($edit_data)
                                        {{ method_field('PUT') }}
                                    @endisset
                                    <div class="row gutters">
                                        <div class="col-sm-6 col-6 mb-3">
                                            <label for="inputGroupFile01">Name</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->name}}" @endisset
                                                   placeholder="Name" name="name"/>
                                            @error('name')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-6 mb-3">
                                            <label for="inputGroupFile01">Email</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->email}}" @endisset
                                                   placeholder="Email" name="email"/>
                                            @error('email')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-12 mb-3">
                                            <label for="inputGroupFile01">Description</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->description}}" @endisset
                                                   placeholder="Description" name="description"/>
                                            @error('description')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-12 mb-3">
                                            <label for="inputGroupFile01">Phone</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->phone}}" @endisset
                                                   placeholder="Phone" name="phone"/>
                                            @error('phone')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-6 mb-3">
                                            <label for="inputGroupFile01">Address</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->address}}" @endisset
                                                   placeholder="Name" name="address"/>
                                            @error('address')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-6 mb-3">
                                            <label for="inputGroupFile01">Skype</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->skype}}" @endisset
                                                   placeholder="skype" name="skype"/>
                                            @error('skype')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-12 mb-3">
                                            <label for="inputGroupFile01">Linked in</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->linked_in}}" @endisset
                                                   placeholder="Linked in" name="linked_in"/>
                                            @error('linked_in')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-12 mb-3">
                                            <label for="inputGroupFile01">Facebook</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->facebook}}" @endisset
                                                   placeholder="facebook" name="facebook"/>
                                            @error('facebook')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-12 mb-3">
                                            <label for="inputGroupFile01">Github</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->github}}" @endisset
                                                   placeholder="Github" name="github"/>
                                            @error('github')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-12 mb-3">
                                            <label for="inputGroupFile01">Status</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->status}}" @endisset
                                                   placeholder="Status" name="status"/>
                                            @error('status')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>


                                        <div class="col-sm-12 col-12">
                                            <button id="submitButton" onclick="formSubmit()"
                                                    class="btn btn-primary my-1 float-right">Save
                                            </button>

                                        </div>

                                    </div>
                                </form>

                            </div>
                            <!-- /.card-body -->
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
@endsection
@section('script')
@endsection

