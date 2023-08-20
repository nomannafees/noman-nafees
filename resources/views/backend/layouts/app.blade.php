<!DOCTYPE html>
<html lang="en">
@include('backend.layouts.head')
<style>
    /*.modal-content.print-modal{*/
    /*    max-height: 93vh !important;*/
    /*    overflow: auto !important;*/
    /*}*/
    #dynamic-content-print{
        max-height:80vh !important;
        overflow: auto !important;
    }
    .change-theme{
        padding: 7px 11px !important;
    }

</style>
<body
    class="hold-transition sidebar-mini layout-fixed top_remove">

<div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        {{--        <img class="animation__shake" src="{{asset('backend/dist/img/AdminLTELogo.png')}}" alt="AdminLTELogo"--}}
        {{--             height="60" width="60">--}}
    </div>

    <!-- Navbar -->
@include('backend.layouts.nav')
<!-- /.navbar -->

    <!-- Main Sidebar Container -->

@include('backend.layouts.sidenav')


<!-- Content Wrapper. Contains page content -->

@yield('content')
<!-- /.content-wrapper -->


{{--   @include('backend.layouts.footer')--}}

<!-- Control Sidebar -->
{{--@include('backend.layouts.right-sidebar')--}}
<!-- /.control-sidebar -->
    <div id="deleteModal" class="modal fade" data-animation="false" role="dialog">
        <div class="modal-dialog" role="document">
            <!-- Modal content-->
            <div class="modal-content modal-content-set">
                <form action="#" id="deleteForm" method="post">
                    <input type="hidden" name="_token" value="{{  csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">
                    <div class="modal-header">
                        <h4 class="modal-title">Delete</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="m-0 del-modal-p" id="deleteFormBody">Are you sure to Delete?</p>
                    </div>
                    <div style="padding-top:1rem" class="modal-footer modal-footer pb-2">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger" onclick="return delete_entity()">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade come-from-modal right" id="modal-calculator">
        <div class="modal-dialog modal-sm modal-dialog-left">
            <div class="modal-content cal_div">

{{--                @include('backend.calculator')--}}
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="printModal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-xl">
            <div class="modal-content print-modal">

                <div>
                    <div id="modal-loader" class="loader" style="display: none; text-align: center; padding: 10px">
                        <img src="{{asset('ajax-loading-1.gif')}}">
                    </div>
                    <div id="dynamic-content-print">


                    </div>
                </div>
                <div style="padding-top:1rem" class="modal-footer modal-footer pb-3">
                    <a href="javaScript:void(0)" class="btn btn-primary print-btn">Print <i class="fa fa-print"></i></a>
                    <button type="button" class="btn btn-secondary print_clone_btn" data-dismiss="modal">Close</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

</div>
<!-- ./wrapper -->

{{--@include('backend.layouts.print')--}}
@include('backend.layouts.script')
@yield('script')
</body>
</html>
