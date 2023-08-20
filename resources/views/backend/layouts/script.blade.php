
<!-- jQuery -->
<script src="{{asset('backend/plugins/jquery/jquery.min.js')}}"></script>

<!-- jQuery UI 1.11.4 -->
<script src="{{asset('backend/plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
{{--<script>--}}
{{--    $.widget.bridge('uibutton', $.ui.button)--}}
{{--</script>--}}
<!-- Bootstrap 4 -->
<script src="{{asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<script src="{{asset('backend/plugins/select2/js/select2.full.min.js')}}"></script>
<!-- ChartJS -->
<script src="{{asset('backend/plugins/chart.js/Chart.min.js')}}"></script>
<!-- Sparkline -->
<script src="{{asset('backend/plugins/sparklines/sparkline.js')}}"></script>
<!-- JQVMap -->
<script src="{{asset('backend/plugins/jqvmap/jquery.vmap.min.js')}}"></script>
<script src="{{asset('backend/plugins/jqvmap/maps/jquery.vmap.usa.js')}}"></script>
<!-- jQuery Knob Chart -->
<script src="{{asset('backend/plugins/jquery-knob/jquery.knob.min.js')}}"></script>
<!-- daterangepicker -->
<script src="{{asset('backend/plugins/moment/moment.min.js')}}"></script>
<script src="{{asset('backend/plugins/inputmask/jquery.inputmask.min.js')}}"></script>
<script src="{{asset('backend/plugins/daterangepicker/daterangepicker.js')}}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{asset('backend/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<!-- Summernote -->
<script src="{{asset('backend/plugins/summernote/summernote-bs4.min.js')}}"></script>
<!-- overlayScrollbars -->
<script src="{{asset('backend/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('backend/dist/js/adminlte.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{asset('backend/dist/js/demo.js')}}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{asset('backend/dist/js/pages/dashboard.js')}}"></script>
{{--<script src="{{asset('backend/dist/js/pages/dashboard3.js')}}"></script>--}}
<script src="{{asset('backend/dist/js/pages/dashboard2.js')}}"></script>

<script src="{{asset('backend/jQuery.print.js')}}"></script>
{{--<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>--}}
{{--<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>--}}
{{--<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>--}}



<script>
    $(document).on('click','.close_btn',function() {
        location.reload();
    });
    {{--$(document).on('click' , '.get-font' , function () {--}}
    {{--    var font_id = $(this).attr("data-id");--}}
    {{--    $.ajax({--}}
    {{--        type: "get",--}}
    {{--        url: "{{route('user-font')}}",--}}
    {{--        data: {'font_id':font_id},--}}
    {{--        success: function (data) {--}}
    {{--            window.location.reload();--}}
    {{--        },--}}
    {{--        error: function (data) {--}}
    {{--            Toast.fire({--}}
    {{--                icon: 'error',--}}
    {{--                title: 'Something went wrong'--}}
    {{--            });--}}
    {{--        }--}}

    {{--    });--}}
    {{--});--}}
    $(document).ready(function() {
        // Detect change event on the checkbox
        $('.setting_form input[type="checkbox"]').change(function() {
            // Set the value attribute based on the checked state
            if ($(this).is(":checked")) {
                $(this).val(1);
            } else {
                if ($(this).is(":checked")) {
                    $(this).val(1);
                } else {
                    $(this).val(0);
                    // Create a hidden input with the same name and value 0
                    $("<input>").attr({
                        type: "hidden",
                        name: $(this).attr("name"),
                        value: 0
                    }).appendTo($(this).closest("form"));
                }
            }
        });
    });
    $('.cnicmasking').inputmask("99999-9999999-9");
    $('.phonemasking').inputmask("0399-999-9999");
    $('.date_range_picker').daterangepicker({
        "autoApply": true,
        locale: {
            format: 'YYYY-MM-DD',
            separator: "/",
        },
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
        },
        // "startDate": "2023-03-15",
        // "endDate": "2023-03-21",
        "drops": "auto"
    }, function(start, end, label) {
        console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
    });
    $('.date_range_picker_set').daterangepicker({
        "autoApply": true,
        locale: {
            format: 'YYYY-MM-DD',
            separator: "/",
        },
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
        },
        // "startDate": "2023-03-15",
        // "endDate": "2023-03-21",
        "drops": "auto"
    }, function(start, end, label) {
        console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
    });
    $(document).ready(function () {
        $('.date_range_picker').val('');
        $('.date_range_picker').attr("placeholder", "Select Date");
    });
    $("#ele2").find('.print-link').on('click', function () {
        //Print ele2 with default options
        $.print("#ele2");
    });
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script>



    // $('.expiry_date').val(new Date().toJSON().slice(0,10));
    $(".date_selected").val(new Date().toJSON().slice(0,10));


    $(document).ready(function () {
        $('.flash-message p').addClass('d-none');
        $('.flash-message').addClass('d-none');
    })

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
    @foreach (['danger', 'warning', 'success', 'info'] as $msg)
    @if(Session::has('alert-' . $msg))
    Toast.fire({
        icon: 'success',
        title: "{{Session::get('alert-' . $msg)}}"
    });
    @endif
    @endforeach
    $('.select2').select2({
        width: '100%',
    });
</script>
<script>
    $('.flash-message').slideDown('slow').delay(3000).slideUp('slow');

</script>
<script>

    $(function () {
        bsCustomFileInput.init();
    });

    {{--$(document).on('click', ".switch-theme", function () {--}}
    {{--    var CheckedTheme = $(this).val();--}}
    {{--    // alert(isChecked);--}}
    {{--    var value= $(this).val();--}}

    {{--    if (CheckedTheme) {--}}

    {{--        $.ajax({--}}
    {{--            type: "get",--}}
    {{--            url: "{{route('dark_theme')}}",--}}
    {{--            data: {'id':value,'active':CheckedTheme},--}}
    {{--            success: function (data) {--}}
    {{--                window.location.reload();--}}
    {{--            },--}}
    {{--            error: function (data) {--}}
    {{--                Toast.fire({--}}
    {{--                    icon: 'error',--}}
    {{--                    title: 'Something went wrong'--}}
    {{--                });--}}
    {{--            }--}}

    {{--        });--}}
    {{--    }--}}
    {{--});--}}
    {{--$(document).on('click', ".change-theme", function () {--}}
    {{--    var CheckedTheme = $(this).data('id');--}}
    {{--    var value= $(this).val();--}}
    {{--    if (CheckedTheme) {--}}
    {{--        $.ajax({--}}
    {{--            type: "get",--}}
    {{--            url: "{{route('dark_theme')}}",--}}
    {{--            data: {'id':value,'active':CheckedTheme},--}}
    {{--            success: function (data) {--}}
    {{--                window.location.reload();--}}
    {{--            },--}}
    {{--            error: function (data) {--}}
    {{--                Toast.fire({--}}
    {{--                    icon: 'error',--}}
    {{--                    title: 'Something went wrong'--}}
    {{--                });--}}
    {{--            }--}}

    {{--        });--}}
    {{--    }--}}
    {{--});--}}

</script>
<script>
    $('.choose').click(function() {
        $('#fileinput').trigger('click');
    });

    // $('.wrapper1').on('click', '.remove', function() {
    //     $('.remove').closest('.wrapper1').find('.element').not(':first').last().remove();
    // });
    // $('.wrapper1').on('click', '.clone', function() {
    //     $('.clone').closest('.wrapper1').find('.element').first().clone().appendTo('.results');
    // });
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
        $('.res').show();
        $('.res').html(response.data);
        if (response.status)
            window.location.reload();
        return false;
    }
</script>
<script>
    let file_input = document.querySelector('#fileinput');
    let image_preview = document.querySelector('.image-preview');

    const handle_file_preview = (e) => {
        let files = e.target.files;
        let length = files.length;

        for(let i = 0; i < length; i++) {
            let image = document.createElement('img');
            $('.profile_image').addClass('d-none')
            // use the DOMstring for source
            image.src = window.URL.createObjectURL(files[i]);
            image_preview.appendChild(image);
        }
    }

    file_input.addEventListener('change', handle_file_preview);


</script>

<script src="{{asset('backend/custom/coustom_js.js')}}"></script>
