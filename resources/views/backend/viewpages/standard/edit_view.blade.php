@extends('backend.layouts.app')
@section('title','Standard Pricing')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Standard Pricing</h1>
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
                                        <h3 style="padding-top: 10px" class="card-title">Standard Pricing Create & View</h3>
                                    </div>
                                </div>


                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form id="myForm" action="{{ isset($edit_data) ? route('standard-pricing.update',$edit_data->id) : route('standard-pricing.store') }}"
                                      method="post" enctype="multipart/form-data">
                                    @csrf
                                    @isset($edit_data)
                                        {{ method_field('PUT') }}
                                    @endisset
                                    <div class="row gutters">
                                        <div class="col-sm-6 col-6 mb-3">
                                            <label for="inputGroupFile01">Title</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->title}}" @endisset
                                                   placeholder="Title" name="title"/>
                                            @error('title')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6 col-6 mb-3">
                                            <label for="inputGroupFile01">Price</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->price}}" @endisset
                                                   placeholder="Title" name="price"/>
                                            @error('price')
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
                                            <label for="inputGroupFile01">Points</label>
                                            <input type="text" class="form-control" id="inputEmail"
                                                   @isset($edit_data) value="{{$edit_data->point}}" @endisset
                                                   placeholder="Points" name="point"/>
                                            @error('point')
                                            <span class="text-danger">{{$message}}*</span>
                                            @enderror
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

