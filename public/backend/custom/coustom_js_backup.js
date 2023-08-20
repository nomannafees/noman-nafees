var areaCodes = [201,202,203,204,205,206,207,208,212,213,214,215,216,217,218,301,302,303,304,305,306,307,312,313,314,315,316,317,319,401,402,403,404,405,406,412,413,414,415,416,418,419,501,502,503,504,505,512,513,514,515,517,518,601,602,603,604,605,612,613,614,616,617,618,701,702,703,704,712,713,715,716,717,801,802,803,812,814,815,816,901,902,913,914,915,916,219,417,516,714,519,813,817,918,308,507,606,607,615,912,919,506,608,209,309,318,509,705,805,806,808,819,907,609,809,408,707,906,709,807,904,800,900,804,619,409,700,710,718,818,407,508,719,708,903,310,410,510,908,210,600,706,909,917,456,810,905,910,610,334,352,360,423,441,500,520,540,541,770,860,864,941,954,970,242,246,250,268,281,320,345,561,573,630,664,757,758,773,787,847,869,888,937,972,228,240,248,253,254,264,267,284,330,336,340,425,435,440,443,473,530,562,580,626,649,650,660,732,734,740,760,765,767,781,785,830,850,867,868,870,876,920,931,940,956,973,978,225,252,256,323,450,559,570,651,678,720,724,727,775,784,786,828,831,843,877,925,949,231,262,270,321,337,347,361,469,480,484,623,631,636,646,661,662,780,832,856,858,863,865,229,234,478,571,641,682,763,845,859,866,936,952,971,979,989,251,276,289,339,351,386,434,551,563,586,620,647,731,754,774,848,857,862,878,928,939,980,985,224,260,269,479,567,574,585,772,947,239,325,430,432,951,769,829,226,424,438,331,575,762,779,581,587,657,778,385,442,475,533,681,747,872,343,458,470,534,544,579,938,249,531,539,721,855,929,431,566,667,669,873,984,236,272,365,437,639,737,844,346,364,577,725,782,930,959,220,628,629,854,548,743,825,934];


function isValidEmailAddress(emailAddress) {
    var pattern = new RegExp(/^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i);
    return pattern.test(emailAddress);
}

// $(document).on("change keyup",":input,select2",function () {
//     $(this).parents('.form-group').removeClass('has-error');
//     if ($(this).parent().find('.help-block').length) {
//         $(this).parent().find('.help-block').html('');
//     }
// });

$(document).on("change keyup",":input,select2",function () {
    if(!$.trim(this.value).length){
        $(this).removeClass('is-valid');
        $(this).addClass('is-invalid');
        if ($(this).parent().find('.invalid-feedback').length) {
            $(this).parent().find('.invalid-feedback').html('This Field is Required');
        } else {
            // $(this).parent().append('<span class="invalid-feedback">This Field is Required</span>');
        }

    }
    else {
        $(this).removeClass('is-invalid');
        $(this).addClass('is-valid');
        $(this).parent().find('.invalid-feedback').html('');
        $(this).parent().find('.help-block').html('');

    }

});



function validate_form(id) {
    var status = true;
    var selector = '#' + id + ' :input, #' + id + ' :select';
    $('#' + id + ' *').filter(':input:visible,select2').each(function () {
        var $type = $(this).attr('type');
        var val = $(this).val();
        if ($type !== 'hidden' && !$(this).prop('disabled') && !$(this).prop('readonly')) {
            // $(this).parents('.form-group').removeClass('has-error');
            $(this).removeClass('is-invalid');
            if ($(this).parent().find('.invalid-feedback').length) {
                $(this).parent().find('.invalid-feedback').html('');
            }
            if ($type == 'email') {
                if ($(this).prop('required') && !isValidEmailAddress(val)) {
                    status = false;
                    // $(this).parents('.form-group').addClass('has-error');
                    $(this).addClass('is-invalid');
                    if ($(this).parent().find('.invalid-feedback').length) {
                        $(this).parent().find('.invalid-feedback').html('Invalid Email Value');
                    } else {
                        $(this).parent().append('<div class="invalid-feedback"> Invalid Email Value </div>')
                    }
                }
            }
            if ($type == 'number') {
                var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
                if ($(this).prop('required') && !numberRegex.test(val)) {
                    status = false;
                    // $(this).parents('.form-group').addClass('has-error');
                    $(this).addClass('is-invalid');
                    if ($(this).parent().find('.invalid-feedback').length) {
                        $(this).parent().find('.invalid-feedback').html('Invalid Number');
                    } else {
                        $(this).parent().append('<div class="invalid-feedback"> Invalid Number</div>')
                    }
                }
            }
            if ($(this).prop('required')) {
                if (val == "" || val == null) {
                    $(this).addClass('is-invalid');
                    $(this).parent().find('.select2-selection--single').addClass('is-invalid');
                    if ($(this).parent().find('.invalid-feedback').length) {
                        $(this).parent().find('.invalid-feedback').html('This Field is Required');
                    } else {
                        $(this).parent().append('<span class="invalid-feedback">This Field is Required</span>');
                    }
                    status = false;
                }

            }
        }
    });

    return status;
}

function ajax_call(form_id = false,url = "", method ="", data ="",data_type = 'json') {

    var form1 = $('#'+form_id);
    form1.find(':button[type="submit"]').prop("disabled", true);
    form1.find(':button[type="submit"]').html('Please Wait <i class="fa fa-spinner fa-spin"></i>');

    var $btn_html = "";
    var return_data = [];
    if (form_id != false){
        var form = $('#'+form_id);
        if(url==''){
            url = form.attr('action');
        }
        var form_method = form.attr('method');
        if (typeof form_method !== typeof undefined && form_method !== false){
            method = form_method;
        }
        else{
            method = 'get';
        }
        data = new FormData(form[0]);// form.serialize();
    }



    $.ajax({
        type: method,
        dataType: data_type,
        url: url,
        data: data,
        async: false,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data){
            if (data_type == 'json'){
                return_data['data'] = data.data;
                return_data['status'] = data.status;
            }
            else if (data_type == 'html'){
                return_data = data;
            }

        },
        error: function (xhr, textStatus, errorThrown) {
            return_data['data'] = xhr;
            return_data['status'] = false;

        }
    });

    if(return_data['data'].status === 200){
        var form3 = $('#'+form_id);
        form3.find(':button[type="submit"]').prop("disabled", false);
        form3.find(':button[type="submit"]').html('Save');
    }
    else if(form_id != false && return_data['status'] == false && return_data['data'].status === 422 ) {
        var errors = $.parseJSON(return_data['data'].responseText);
        $.each(errors.errors, function (key, val) {
            if (form.find("#" + key + "-input").parent().find('.help-block').length) {
                form.find("#" + key + "-input").parent().find('.help-block').html(val[0]);
            } else {
                form.find("#" + key + "-input").parent().append('<span class="help-block"> '+val[0]+' </span>')

            }
            // form.find("#" + key + "-input").parents('.form-group').addClass('has-error');
            form.find("#" + key + "-input").addClass('is-invalid')
        });

        var modal = form.parents('.modal');
        var modal_id = null;
        if (modal)
            modal_id = modal.attr('id');
        if (modal_id && modal_id != null)
            $("#"+modal_id).scrollTop(0);
        else
            $([document.documentElement, document.body]).animate({
                scrollTop: $("#"+form_id).offset().top
            }, 500);

        var form3 = $('#'+form_id);
        form3.find(':button[type="submit"]').prop("disabled", false);
        form3.find(':button[type="submit"]').html('Save');
    }

    if(form_id != true){
        // var form = $('#'+form_id);
        // form.find(':button[type="submit"]').prop('disabled', false);
        // form.find(':button[type="submit"]').html($btn_html);
    }

    return return_data;
}



$(".alphabet-only").on('keypress',function (e) {
    var current_obj=$(this).attr('id');
    var error_msg=$(this).data('error');
    var error_msg=(error_msg!==undefined && error_msg!=='') ? error_msg : 'Enter Valid Name';
    $('.errmsg').remove();
    //if the letter is not alphabet then display error and don't type anything
    if ((e.which < 65 || e.which > 90) && (e.which < 97 || e.which > 123) && e.which != 32) {
        //display error message
        $("#"+current_obj).parent().append("<span class='errmsg'>"+error_msg+"</span>");
        $("#"+current_obj).siblings('.errmsg').show().fadeOut("slow");
        return false;
    }
});

$('.alphabet-only').on('paste', function (e) {
    var $this = $(this);
    setTimeout(function (e) {
        if (($this.val()).match(/[^0-9]/g))
        {
            $(".help-block").html("Enter Valid Name").show().delay(2500).fadeOut("slow");
        }
        else {
            setTimeout(function (e) {
                $this.val(null);
            },100);
        }
    }, 5);
});
$('.alphabet-only').on('change', function (e) {
    var $this = $(this);
    var ssn_regex = new RegExp('/^[a-zA-Z ]*$/');
    if(/^[a-zA-Z ]*$/.test($this.val()) == false) {
        $this.val("");
    }
});

function addError(elem,error = "Invalid Value"){
    elem.parents('.form-group').addClass('has-error');
    if (elem.parent().find('.help-block').length) {
        elem.parent().find('.help-block').html(error);
    } else {
        elem.parent().append('<div class="help-block" > '+error+' </div>')
    }
}

function removeError(elem){
    elem.parents('.form-group').removeClass('has-error');
    if (elem.parent().find('.help-block').length) {
        elem.parent().find('.help-block').html('');
    }
}


function show_delete_modal($this) {
    var action = $($this).data('action');
    var text = $($this).data('text');
    $('#deleteFormBody').html(text);
    $('#deleteForm').attr('action', action);
    // $('#deleteModal').modal('show');
};

function show_edit_modal($this) {
    var action = $($this).data('action');
    var title = $($this).data('title');
    $('#dynamic-content').hide();
    $('#modal-loader').show();
    var response = ajax_call(false,action,'GET',"",'html');
    $('#dynamic-content').html(response);
    $('#dynamic-content').show();
    $('.modal-title').html(title);
    $('#modal-loader').hide();
};

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

    /*
    * @Number field validation
    * @Use on create plan page
    */
    $(".digit-only").on('keypress',function (e) {
        var current_obj=$(this).attr('id');
        var error_msg=$(this).data('error');
        var error_msg=(error_msg!==undefined && error_msg!=='') ? error_msg : 'Enter Valid Number';
        $('.errmsg').remove();
        //if the letter is not digit then display error and don't type anything
        if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
            //display error message
            $("#"+current_obj).parent().append("<span class='errmsg'>"+error_msg+"</span>");
            $("#"+current_obj).siblings('.errmsg').show().fadeOut("slow")
            return false;
        }
    });

    $('.digit-only').on('paste', function (e) {
        var $this = $(this);
        setTimeout(function (e) {
            if (($this.val()).match(/[^0-9]/g))
            {
                $(".help-block").html("Enter Valid Number").show().delay(2500).fadeOut("slow");

                setTimeout(function (e) {
                    $this.val(null);
                },100);
            }
        }, 5);
    });

    $(".numbers-only").on("keypress keyup blur",function (event) {
        //this.value = this.value.replace(/[^0-9\.]/g,'');
        $(this).val($(this).val().replace(/[^0-9\.]/g,''));
        if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
            event.preventDefault();
        }
    });



