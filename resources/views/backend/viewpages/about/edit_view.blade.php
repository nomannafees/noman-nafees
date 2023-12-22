@extends('backend.layouts.app')
@section('title','Logo')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Logo Section</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-about"><a href="#">Logo</a></li>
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
                                        <h3 style="padding-top: 10px" class="card-title">Logo Section Create & View</h3>
                                    </div>
                                </div>


                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form id="myForm" action="{{ isset($edit_data) ? route('about.update',$edit_data->id) : route('about.store') }}"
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
                                                   placeholder="Title" name="name"/>
                                            @error('name')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-6 mb-3">
                                            <div class="form-group">
                                                <label for="inputGroupFile01">Image</label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                               accept="image/*"
                                                               aria-describedby="inputGroupFileAddon01" name="image"
                                                               onchange="preview()">
                                                        <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                                    </div>
                                                </div>
                                                @error('image')
                                                <span class="text-danger">{{$message}}*</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-6">
                                            @if(isset($edit_data->image)?$edit_data->image:false)
                                                <img style="height: 120px" id="image"
                                                     src="{{asset('upload/about/'.$edit_data->image)}}"
                                                     class="img-thumbnail"/>
                                            @else
                                                <img id="image" class="img-thumbnail" src="{{asset('default.jpg')}}"
                                                     style="height: 74px;object-fit: contain;">
                                            @endif

                                        </div>

                                        <div class="col-sm-12 col-12">
                                            <button id="submitButton" onclick="formSubmit()" class="btn btn-primary my-1 float-right">Save</button>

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

