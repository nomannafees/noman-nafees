var jQuery = jQuery.noConflict(), $ = jQuery, window = window, document = document;
// valid area codes as of 2015-03-01
var areaCodes = [201,202,203,204,205,206,207,208,212,213,214,215,216,217,218,301,302,303,304,305,306,307,312,313,314,315,316,317,319,401,402,403,404,405,406,412,413,414,415,416,418,419,501,502,503,504,505,512,513,514,515,517,518,601,602,603,604,605,612,613,614,616,617,618,701,702,703,704,712,713,715,716,717,801,802,803,812,814,815,816,901,902,913,914,915,916,219,417,516,714,519,813,817,918,308,507,606,607,615,912,919,506,608,209,309,318,509,705,805,806,808,819,907,609,809,408,707,906,709,807,904,800,900,804,619,409,700,710,718,818,407,508,719,708,903,310,410,510,908,210,600,706,909,917,456,810,905,910,610,334,352,360,423,441,500,520,540,541,770,860,864,941,954,970,242,246,250,268,281,320,345,561,573,630,664,757,758,773,787,847,869,888,937,972,228,240,248,253,254,264,267,284,330,336,340,425,435,440,443,473,530,562,580,626,649,650,660,732,734,740,760,765,767,781,785,830,850,867,868,870,876,920,931,940,956,973,978,225,252,256,323,450,559,570,651,678,720,724,727,775,784,786,828,831,843,877,925,949,231,262,270,321,337,347,361,469,480,484,623,631,636,646,661,662,780,832,856,858,863,865,229,234,478,571,641,682,763,845,859,866,936,952,971,979,989,251,276,289,339,351,386,434,551,563,586,620,647,731,754,774,848,857,862,878,928,939,980,985,224,260,269,479,567,574,585,772,947,239,325,430,432,951,769,829,226,424,438,331,575,762,779,581,587,657,778,385,442,475,533,681,747,872,343,458,470,534,544,579,938,249,531,539,721,855,929,431,566,667,669,873,984,236,272,365,437,639,737,844,346,364,577,725,782,930,959,220,628,629,854,548,743,825,934];


function isValidEmailAddress(emailAddress) {
    var pattern = new RegExp(/^(("[\w-\s]+")|([\w-]+(?:\.[\w-]+)*)|("[\w-\s]+")([\w-]+(?:\.[\w-]+)*))(@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$)|(@\[?((25[0-5]\.|2[0-4][0-9]\.|1[0-9]{2}\.|[0-9]{1,2}\.))((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\.){2}(25[0-5]|2[0-4][0-9]|1[0-9]{2}|[0-9]{1,2})\]?$)/i);
    return pattern.test(emailAddress);
};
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
        // $(this).addClass('is-valid');
        $(this).parent().find('.invalid-feedback').html('');
        $(this).parent().find('.help-block').html('');

    }

});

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
    var $btn_html = "";
    var return_data = [];
    if (form_id != false){
        var form = $('#'+form_id);
        $btn_html = form.find(':button[type="submit"]').html();
        form.find(':button[type="submit"]').prop('disabled', true);
        form.find(':button[type="submit"]').html('Please Wait <i class="fa fa-spinner fa-spin"></i>');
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

    if(form_id != false && return_data['status'] == false) {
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
        form.find(':button[type="submit"]').prop('disabled', false);
        form.find(':button[type="submit"]').html($btn_html);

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

        Toast.fire({
            icon: 'error',
            title: 'Something went wrong, You enter incorrect data'
        });
    }
    // else if(return_data['exception'] == 'exception'){
    //     form.find(':button[type="submit"]').prop('disabled', false);
    //     // form.find(':button[type="submit"]').html($btn_html);
    //     Toast.fire({
    //         icon: 'error',
    //         title: 'Something went wrong, You enter incorrect data'
    //     });
    // }

    if(form_id != false){
        var form = $('#'+form_id);

    }

    return return_data;
}


function ajax_call_return(form_id = false,url = "", method ="", data ="",data_type = 'json') {
    $('#default_loader').css('display', 'block');
    data =new FormData($('.create_plan')[0]);
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        url: base_url+'/returnsave',
        type: "post",
        data: data,
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function (data) {
            $('#default_loader').css('display', 'none');
            $('#consumer-id').val(data.consumer_id);
            $('#save-return-modal-btn').trigger('click');
        },
        error: function (xhr, textStatus, errorThrown) {
            $('#default_loader').css('display', 'none');
            if (xhr.hasOwnProperty('responseJSON')) {
                var showerror = "";
                if (xhr.responseJSON)
                    showerror = (xhr.responseJSON.data ? xhr.responseJSON.data : '');

                //Default validator function error parsing
                $('.help-block').remove();
                $('.form-group').removeClass('has-error');
                var errors = $.parseJSON(xhr.responseText);
                var is_defaulter = false;
                $.each(errors.errors, function (key, value) {
                    //$('#'+CurrentObjValidate).find("#" + key + "-input").parent().append('<span class="help-block"> '+value[0]+' </span>');
                    if (value[0] == 'popup-error') {
                        is_defaulter = true;
                        showerror += value[1] + '</br>';
                        $('.override-code').show();
                        //$('#OverrideCode-input').val(value[2]);
                        $('.defaulter-pop-body').html(value[1]);
                        $('.override-code-modal').html(value[2]);
                        $('#Contact-info-tab-btn').trigger('click');
                    } else {
                        if ($('#' +form_id).find("#" + key + "-input").parent().find('.help-block').length) {
                            $('#' +form_id).find("#" + key + "-input").parent().find('.help-block').html(value[0]);
                        } else {
                            $('#' +form_id).find("#" + key + "-input").parent().append('<span class="help-block"> '+value[0]+' </span>')
                        }
                        $('#' +form_id).find("#" + key + "-input").parents('.form-group').addClass('has-error');
                        if (!$('#' +form_id).find("#" + key + "-input").length)
                            showerror += value[0] + '</br>';
                    }


                });
                if (showerror != "")
                    $('.res').html('<div class="alert alert-danger">' + showerror + '</div>');

                if (is_defaulter) {
                    $('#defaulter-modal-btn').trigger('click');
                }
            }
        }
    });

}


$(document).on('click','.sync-from-lgs',function () {
    $('.preloader').show();
    var module = $(this).data('module');
    var url = base_url+'/sync-from-lgs?module='+module;
    var response = ajax_call(false,url,'POST',null);
    $('.preloader').hide();
    if (response['status']){
        swal("Done!",response['data'], "success").then(function() {
            window.location.reload();
        });
    }else{
        swal("Error!",response['data'], "error");
    }
});

function validateBankingBankName(){
    var elem = $('#ConsumerBankName-input');
    elem.val(elem.val().trim());
    if(elem.val().length > 2){
        removeError(elem);
        return true;
    }else{
        addError(elem,'Invalid Bank Name');
        return false;
    }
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


function validateBankingRoutingNumber(){
    var elem = $('#ConsumerRoutingNumber-input');
    var routing = elem.val();

    if (routing.length < 9) {
        addError(elem,'Routing Number is must be 9 digit');
        return false;
    }

    if (routing.length !== 9) {
        return false;
    }

    // http://en.wikipedia.org/wiki/Routing_transit_number#MICR_Routing_number_format
    var checksumTotal = (7 * (parseInt(routing.charAt(0),10) + parseInt(routing.charAt(3),10) + parseInt(routing.charAt(6),10))) +
        (3 * (parseInt(routing.charAt(1),10) + parseInt(routing.charAt(4),10) + parseInt(routing.charAt(7),10))) +
        (9 * (parseInt(routing.charAt(2),10) + parseInt(routing.charAt(5),10) + parseInt(routing.charAt(8),10)));

    var checksumMod = checksumTotal % 10;
    if (checksumMod !== 0) {
        addError(elem,'Invalid Routing Number');
        return false;
        return false;
    } else {
        removeError(elem);
        return true;
    }
}

function checkRoutingNumber(routing){
    // Ref: http://en.wikipedia.org/wiki/Routing_transit_number#Routing_number_format
    // XXXX-YYYY-C
    // XXXX = Federal Reserve Routing Number
    // YYYY = ABA Institution Identifier
    // C = Check Digit (for checksum)
    // all valid routing numbers are 9 numbers in length
    if (routing.length !== 9) {
        return false;
    }

    // if it aint a number, it aint a routin' number
    if ( !$.isNumeric( routing ) ) {
        return false;
    }

    // routing numbers starting with 5 are internal routing numbers
    // usually found on bank deposit slips
    if ( routing[0] == '5' ) {
        return false;
    }

    // http://en.wikipedia.org/wiki/Routing_transit_number#MICR_Routing_number_format
    var checksumTotal = (7 * (parseInt(routing.charAt(0),10) + parseInt(routing.charAt(3),10) + parseInt(routing.charAt(6),10))) +
        (3 * (parseInt(routing.charAt(1),10) + parseInt(routing.charAt(4),10) + parseInt(routing.charAt(7),10))) +
        (9 * (parseInt(routing.charAt(2),10) + parseInt(routing.charAt(5),10) + parseInt(routing.charAt(8),10)));

    var checksumMod = checksumTotal % 10;
    if (checksumMod !== 0) {
        return false;
    } else {
        return true;
    }
}

function validateBankingAccountNumber(){
    var elem = $('#ConsumerAccountNumber-input');
    if(elem.val().length < 4 || elem.val().length > 191){
        addError(elem,'Invalid Account Number');
        return false;
    }else{
        removeError(elem);
        return true;
    }
}

function validatePhone1(){
    var thisPhone = $('#Consumer_Phone1-input');
    if(thisPhone.val().length >= 14){
        var areaCode = thisPhone.val().substring(1, 4);
        var firstNumber = thisPhone.val().substring(6, 7);
        if(areaCodes.indexOf(parseInt(areaCode)) > 0 && firstNumber != 1){
            var phone2 = $('#Consumer_Phone2-input');
            var phone3 = $('#Consumer_Phone3-input');
            if((thisPhone.val() == phone2.val()) || (thisPhone.val() == phone3.val())){
                thisPhone.focus();
                addError(thisPhone,'Numbers Cannot Match');
                return false;
            }
            thisPhone.val(thisPhone.val().trim());
            removeError(thisPhone);
            return true;
        }else{
            addError(thisPhone,'Invalid Phone #.');
        }
    }else if(thisPhone.val().length > 0 && thisPhone.val().length < 14){
        addError(thisPhone,'Invalid Phone #.');
    }
    return false;
}

function validatePhone2(){
    var thisPhone = $('#Consumer_Phone2-input');
    if(thisPhone.val().length >= 14){
        var areaCode = thisPhone.val().substring(1, 4);
        var firstNumber = thisPhone.val().substring(6, 7);
        if(areaCodes.indexOf(parseInt(areaCode)) > 0 && firstNumber != 1){
            var phone1 = $('#Consumer_Phone1-input');
            var phone3 = $('#Consumer_Phone3-input');
            if((thisPhone.val() == phone1.val()) || (thisPhone.val() == phone3.val())){
                thisPhone.focus();
                addError(thisPhone,'Numbers Cannot Match');
                return false;
            }
            thisPhone.val(thisPhone.val().trim());
            removeError(thisPhone);
            return true;
        }else{
            addError(thisPhone,'Invalid Phone #.');
        }
    }else if(thisPhone.val().length > 0 && thisPhone.val().length < 14){
        addError(thisPhone,'Invalid Phone #.');
    }
    return false;
}

function validatePhone3(){
    var thisPhone = $('#Consumer_Phone3-input');
    if(thisPhone.val().length >= 14){
        var areaCode = thisPhone.val().substring(1, 4);
        var firstNumber = thisPhone.val().substring(6, 7);
        if(areaCodes.indexOf(parseInt(areaCode)) > 0 && firstNumber != 1){
            var phone2 = $('#Consumer_Phone2-input');
            var phone1 = $('#Consumer_Phone1-input');
            if((thisPhone.val() == phone2.val()) || (thisPhone.val() == phone1.val())){
                thisPhone.focus();
                addError(thisPhone,'Numbers Cannot Match');
                return false;
            }
            thisPhone.val(thisPhone.val().trim());
            removeError(thisPhone);
            return true;
        }else{
            addError(thisPhone,'Invalid Phone #.');
        }
    }else if(thisPhone.val().length > 0 && thisPhone.val().length < 14){
        addError(thisPhone,'Invalid Phone #.');
    }
    return false;
}
/*******************************************************8
 @@ ADD dash into SSN

 **********************************************************/
function addHyphen (element) {
    let ele = document.getElementById(element.id);
    if(ele){
        ele = ele.value.split('-').join('');    // Remove dash (-) if mistakenly entered.

        let finalVal = ele.match(/.{1,3}/g).join('-');
        document.getElementById(element.id).value = finalVal;
    }
}

$('.usa-phone-numbers').keydown(function (e) {
    var key = e.which || e.charCode || e.keyCode || 0;
    $phone = $(this);

    // Don't let them remove the starting '('
    if ($phone.val().length === 1 && (key === 8 || key === 46)) {
        $phone.val('(');
        return false;
    }
    // Reset if they highlight and type over first char.
    else if ($phone.val().charAt(0) !== '(') {
        $phone.val('('+String.fromCharCode(e.keyCode)+'');
    }

    // Auto-format- do not expose the mask as the user begins to type
    if (key !== 8 && key !== 9) {
        if ($phone.val().length === 4) {
            $phone.val($phone.val() + ')');
        }
        if ($phone.val().length === 5) {
            $phone.val($phone.val() + ' ');
        }
        if ($phone.val().length === 9) {
            $phone.val($phone.val() + '-');
        }
        if ($phone.val().length === 14) {
            $phone.val($phone.val() + ' x');
        }
    }

    // Allow numeric (and tab, backspace, delete) keys only
    return (key == 8 ||
        key == 9 ||
        key == 46 ||
        (key >= 48 && key <= 57) ||
        (key >= 96 && key <= 105));
})

    .bind('focus click', function () {
        $phone = $(this);

        if ($phone.val().length === 0) {
            $phone.val('(');
        }
        else {
            var val = $phone.val();
            $phone.val('').val(val); // Ensure cursor remains at the end
        }
    })

    .blur(function () {
        $phone = $(this);

        if ($phone.val() === '(') {
            $phone.val('');
        }
    }).change(function () {
    $phone = $(this);

    var phone_regex = new RegExp('^[\\\\(]{0,1}([0-9]){3}[\\\\)]{0,1}[ ]?([^0-1]){1}([0-9]){2}[ ]?[-]?[ ]?([0-9]){4}[ ]*((x){0,1}([0-9]){1,5}){0,1}$');

    if (!phone_regex.test($(this).val())) {
        $phone.val("");
    }
});
$('.credit-card').keydown(function (e) {
    var key = e.which || e.charCode || e.keyCode || 0;
    $phone = $(this);

    // Don't let them remove the starting '('
    if ($phone.val().length === 1 && (key === 8 || key === 46)) {
        $phone.val('(');
        return false;
    }
    // Reset if they highlight and type over first char.
    else if ($phone.val().charAt(0) !== '(') {
        $phone.val('('+String.fromCharCode(e.keyCode)+'');
    }

    // Auto-format- do not expose the mask as the user begins to type
    if (key !== 8 && key !== 9) {
        if ($phone.val().length === 4) {
            $phone.val($phone.val() + ')');
        }
        if ($phone.val().length === 5) {
            $phone.val($phone.val() + ' ');
        }
        if ($phone.val().length === 9) {
            $phone.val($phone.val() + '-');
        }
        if ($phone.val().length === 14) {
            $phone.val($phone.val() + ' x');
        }
    }

    // Allow numeric (and tab, backspace, delete) keys only
    return (key == 8 ||
        key == 9 ||
        key == 46 ||
        (key >= 48 && key <= 57) ||
        (key >= 96 && key <= 105));
})

    .bind('focus click', function () {
        $phone = $(this);

        if ($phone.val().length === 0) {
            $phone.val('(');
        }
        else {
            var val = $phone.val();
            $phone.val('').val(val); // Ensure cursor remains at the end
        }
    })

    .blur(function () {
        $phone = $(this);

        if ($phone.val() === '(') {
            $phone.val('');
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

function show_print_modal($this) {
    var action = $($this).data('action');
    var title = $($this).data('title');
    $('#dynamic-content-print').hide();
    $('#modal-loader').show();
    var response = ajax_call(false,action,'GET',"",'html');
    $('#dynamic-content-print').html(response);
    $('#dynamic-content-print').show();
    $('.modal-title').html(title);
    $('#modal-loader').hide();
};

// $(document).on('click','.print_clone_btn',function () {
//     window.location.reload()
// });

$(document).on('click','.print-btn',function () {
    $.print("#ele2");
});
// $(document).ready(function () {
//     $(document).on("keydown", function (event) {
//         if (event.key === "p" || event.key === "P") {
//             console.log("You pressed the 'P' key.");
//             $.print("#ele2");
//         }
//     });
// });

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
$(document).ready(function () {
    //ajax notification
    function ajax_notification(ajax_feedback) {
        var jsonObj = $.parseJSON(ajax_feedback);
        $('.ajax-notification').html('');
        $('.ajax-notification').html('<div class="alert alert-' + jsonObj["type"] + '">\n' +
            '      <h3>' + jsonObj["header"] + '</h3>\n' +
            '      <p>' + jsonObj["message"] + '</p>\n' +
            '    </div>');
        $("html, body").animate({scrollTop: 0}, "slow");
        return true;
    }

    $('.update-user').click(function () {
        var formData = new FormData($('#user-setting')[0]);
        $.ajax({
            type: "POST",
            url: base_url + 'admin/users/edit',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function (data) {
                ajax_notification(data);
            }
        });
    });

    /*|--------------------------------------------|*/
    /*|                 Tooltip                    |*/
    /*|--------------------------------------------|*/
    $('[data-toggle="tooltip"]').tooltip();

    /*|-----------------------------------------------------|*/
    /*| show/hide target section/tag using checkbox buttons |*/
    /*|-----------------------------------------------------|*/
    if ($('[wt-checkbox]').length) {
        $.fn.WT_CHECKBOX = function ($this) {
            var name = $this.attr('name'), checked = $this.val();
            //console.log(name + ' / ' + checked);
            $('[wt-toggle=' + name + '-' + checked + ']').slideToggle();
        };
        $('[wt-checkbox]').on('change', function () {
            $.fn.WT_CHECKBOX($(this));
        });
        if($('[wt-checkbox]:checked').length)
            $.fn.WT_CHECKBOX($('[wt-checkbox]:checked'));
    }
    /*|--------------------------------------------------|*/
    /*| show/hide target section/tag using radio buttons |*/
    /*|--------------------------------------------------|*/
    if ($('[wt-radio]').length) {

        $.fn.WT_RADIO = function ($this) {
            var name = $this.attr('name'), checked = $this.val();
            $('[wt-collapse*=' + name + '-' + ']').slideUp();
            $('[wt-collapse=' + name + '-' + checked + ']').slideDown();
        };
        $('[wt-radio]').on('change', function () {
            $.fn.WT_RADIO($(this));
        });
        if ($('[wt-radio]:checked').length)
            $.fn.WT_RADIO($('[wt-radio]:checked'));

    }

    /*|---------------------------------------------------|*/
    /*| show/hide target section/tag using select options |*/
    /*|---------------------------------------------------|*/
    if ($('[wt-select]').length){
        $.fn.WT_SELECT = function ($this) {
            $this.children().each(function () {
                //console.log($this.val() + ' / ' + $(this).val());
                if ($(this).val() == $this.val()) {
                    $('[wt-collapse=opt-' + $(this).val() + ']').slideDown("fast");
                } else {
                    $('[wt-collapse=opt-' + $(this).val() + ']').slideUp("fast");
                }
            });
        };
        $('[wt-select]').on('change', function () {
            $.fn.WT_SELECT($(this));
        });
        $('[wt-select]').each(function(value){
            $.fn.WT_SELECT($(value));
        })
    }
    /*|---------------------------------------------------|*/
    /*| show/hide target section/tag using click          |*/
    /*|---------------------------------------------------|*/
    $(document).on('click', '[wt-click]', function () {
        $('[wt-collapse=' + this.id + ']').slideToggle('slow');
    });
    /*|-------------------------|*/
    /*| copy and paste function |*/
    /*|-------------------------|*/
    $.fn.WT_COPY_PASTE = function ($this) {
        var $copy = $('[wt-copy=' + $this.attr('wt-more') + ']');
        $('[wt-paste=' + $this.attr('wt-more') + ']').append($copy.html());
    };
    $(document).on('click', '[wt-more]', function () {
        $.fn.WT_COPY_PASTE($(this));
    });
// DELETE COPY
    $.fn.WT_COPY_DELETE = function ($this) {
        $this.parents('[wt-parent=' + $this.attr('wt-delete') + ']').remove();
    };
    $(document).on('click', '[wt-delete]', function () {
        $.fn.WT_COPY_DELETE($(this));
    });

    /*|---------------------------------------|*/
    /*| table sorting in ascending/descending |*/
    /*|---------------------------------------|*/
    $.fn.WT_SORTING_TABLE = function (order, index, $table) {
        var $rows = $table.find('tbody').find('tr').get();

        $rows.sort(function (a, b) {
            var A = get(a), B = get(b);
            if (A < B) {
                return -1 * order;
            } else {
                return 1 * order;
            }
            return 0;
        });

        function get(elm) {
            var v = $(elm).children('td').eq(index).text().toUpperCase();
            if ($.isNumeric(v)) {
                v = parseInt(v, 10);
            }
            return v;
        }

        $.each($rows, function (index, row) {
            $table.children('tbody').append(row);
        });
    };
    var sortOrder = 1;
    $(document).on('click', 'th:not(:first-child),th.sorted', function () {
        sortOrder *= -1;
        var length = $(this).prevAll().length;
        var $table = $(this).parents('[wt-sorting-table]');
        $.fn.WT_SORTING_TABLE(sortOrder, length, $table);
    });

    /*|------------------------------|*/
    /*| checked/unchecked table rows |*/
    /*|------------------------------|*/
    $('tbody').find('input').on('change', function () {
        var isAllChecked = true;
        $('tbody').find('input').each(function () {
            if (!this.checked) {
                isAllChecked = false;
            }
        });
        if (isAllChecked) {
            $('#checkAll, .checkAll').prop('checked', true);
        } else {
            $('#checkAll, .checkAll').prop('checked', false);
        }
    });

// 'Check All' on change listener
    $('#checkAll, .checkAll').on('change', function () {
        var $tbody = $(this).parents('table').children('tbody');
        if (this.checked) {
            $tbody.find('input').each(function () {
                this.checked = true;
                $(this).parent('span').addClass('checked');
            });
        } else {
            $tbody.find('input').each(function () {
                this.checked = false;
                $(this).parent('span').removeClass('checked');
            });
        }
    });

    /*
    * @Show confirmation message
    * @Use on create plan page
    */
    $(".confirm-box").on('keypress',function (e) {
        if($(this).val() > 10000){
            var confirm_msg=$(this).data('confirm');

            var r = confirm(confirm_msg);
            if (r == true) {
                //alert("You pressed OK!");
            } else {
                return false;
            }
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



    $('.cvv-input2').blur(function () {
        var elem =$('.cvv-input2');
        var routing = elem.val();
        if (routing.length <=2) {
            addError(elem, 'CVV code is incomplete');
            return false;
        }
    });

    if ($("#Card_Num-input").length) {
        var masking = {
            // User defined Values
            creditCardId: 'Card_Num-input',
            maskedNumber: 'X',

            // object re: credit cards
            cardMasks: {
                3: {
                    'card': 'amex',
                    'placeholder': 'XXX XXXXXX XXXXX',
                    'pattern': '3\[47\]\\d \\d{6} \\d{5}',
                    'regex': /^3[47]/,
                    'regLength': 2

                },
                4: {
                    'card': 'visa',
                    'placeholder': 'XXXX XXXX XXXX XXXX',
                    'pattern': '4\\d{3} \\d{4} \\d{4} \\d{4}',
                    'regex': /^4/,
                    'regLength': 1
                },
                5: {
                    'card': 'mastercard',
                    'placeholder': 'XXXX XXXX XXXX XXXX',
                    'pattern': '5\[1-5\]\\d{2} \\d{4} \\d{4} \\d{4}',
                    'regex': /^5[1-5]/,
                    'regLength': 2
                },
                6: {
                    'card': 'discover',
                    'placeholder': 'XXXX XXXX XXXX XXXX',
                    'pattern': '(6011 \\d\\d|6221 2\[6-9\]|6221 3\\d|622\[2-8\] \\d\\d|6229 \[01\]\\d|6229 2\[0-5\]|6226 4\[4-9\]|65\\d\\d \\d\\d)\\d{2} \\d{4} \\d{4}',
                    'regex': /^(6011|6221 2[6-9]|6221 3|622[2-8]|6229 [01]|6229 2[0-5]|6226 4[4-9]|65)/,
                    'regLength': 7
                }
            },

            init: function () {
                masking.createShell(document.getElementById(masking.creditCardId));
                masking.activateMasking(document.getElementById(masking.creditCardId));
            },

            // replaces each masked input with a shall containing the input and it's mask.
            // this should be credit card render in react
            createShell: function (input) {
                var text = '',
                    placeholder = input.getAttribute('placeholder');

                input.setAttribute('data-placeholder', placeholder);
                input.setAttribute('data-original-placeholder', placeholder);
                input.removeAttribute('placeholder');

                text = '<span class="shell">' +
                    '<span aria-hidden="true" id="' + input.id +
                    'Mask""><i></i>' + placeholder + '</span>' +
                    input.outerHTML +
                    '</span>';

                input.outerHTML = text;
            },

            setValueOfMask: function (value, placeholder) {
                return "<i>" + value + "</i>" + placeholder.substr(value.length);
            },

            // add event listeners. only did IE9+. Do we need attach Event?
            activateMasking: function (input) {
                input.addEventListener('keyup', function (e) {
                    masking.handleValueChange(e);
                }, false);
                input.addEventListener('blur', function (e) {
                    masking.handleBlur(e);
                }, false);
                input.addEventListener('focus', function (e) {
                    masking.handleFocus(e);
                }, false);
            },

            handleValueChange: function (e) {
                var id = e.target.getAttribute('id'),
                    currentMaskValue = document.querySelector('#' + id + 'Mask i'),
                    currentInputValue = e.target.value = e.target.value.replace(/\D/g, "");

                // if there is no correct mask or if value hasn't changed, move on
                if (!currentMaskValue || currentInputValue == currentMaskValue.innerHTML) {
                    return;
                }

                // If value is empty, not a number or out of range, remove any current cc type selection
                if (!currentInputValue || currentInputValue[0] < 3 || currentInputValue[0] > 6) {
                    e.target.value = '';
                    masking.returnToDefault(e);
                    return;
                }

                // everything is right in the universe
                masking.setCreditCardType(e, currentInputValue[0]);

            },

            setCreditCardType: function (e, firstDigit) {
                var cc = masking.cardMasks[firstDigit],
                    mask = document.getElementById(e.target.id + 'Mask');

                // set the credit card class
                e.target.parentNode.parentNode.classList.add(cc.card);

                // set the credit card regex
                e.target.setAttribute('pattern', cc.pattern);

                // set the credit card pattern
                e.target.setAttribute('data-placeholder', cc.placeholder);

                // handle the current value
                e.target.value = masking.handleCurrentValue(e);

                // set the inputmask
                mask.innerHTML = masking.setValueOfMask(e.target.value, cc.placeholder);
            },

            returnToDefault: function (e) {
                console.log('return to default');
                var input = e.target,
                    placeholder = input.getAttribute('data-original-placeholder');

                // set original placeholder
                input.setAttribute('data-placeholder', placeholder);
                document.getElementById(e.target.id + 'Mask').innerHTML = "<i></i>" + placeholder;

                // remove possible credit card classes
                input.parentNode.parentNode.classList.remove('error');
                for (var i = 3; i <= 6; i++) {
                    e.target.parentNode.parentNode.classList.remove(masking.cardMasks[i].card);
                }

                // make sure value is empty
                input.value = '';
            },

            handleFocus: function (e) {
                var parentLI = e.target.parentNode.parentNode;
                parentLI.classList.add('focus');
            },

            handleBlur: function (e) {
                var parentLI = e.target.parentNode.parentNode,
                    currValue = e.target.value,
                    pattern, mod10, mod11 = true;

                // if value is empty, remove label parent class
                if (currValue.length == 0) {
                    parentLI.classList.remove('focus');
                } else {
                    pattern = new RegExp(e.target.getAttribute('pattern'));
                    if (mod11 && currValue.replace(/\D/g, '').length == 16) {
                        console.log(masking.testMod11(currValue));
                    }
                    if (currValue.match(pattern) && masking.testMod10(currValue)) {
                        parentLI.classList.remove('error');
                    } else {
                        parentLI.classList.add('error');
                    }
                }
            },

            testMod10: function (value) {
                var strippedValue = value.replace(/\D/g, ''), // numbers only
                    len = strippedValue.length, // 15 or amex, all others 16
                    digit = strippedValue[len - 1], // tester digit
                    i, myCheck,
                    total = 0,
                    temp;
                for (i = 2; i <= len; i++) {
                    if (i % 2 == 0) {
                        temp = strippedValue[len - i] * 2;
                        if (temp >= 10) {
                            total += 1 + (temp % 10);
                        } else {
                            total += temp * 1;
                        }
                    } else {
                        total += strippedValue[len - i] * 1;
                    }
                }
                myCheck = (10 - (total % 10)) % 10;
                return ((myCheck + 1) % 10) == digit;
            },

            testMod11: function (value) {
                var strippedValue = value.replace(/\D/g, ''), // numbers only
                    len = strippedValue.length, // usually 16
                    digit = strippedValue[len - 1], // tester digit
                    testDigits = strippedValue.substr(0, len - 1), // 15 or 12 digits
                    i, myCheck,
                    total = 0,
                    temp;

                for (i = len - 1; i > 0;) {
                    temp = Number(testDigits[--i]);
                    if (i % 2 == 0) {
                        temp *= 2;
                    }

                    if (temp > 9) {
                        temp -= 9;
                    }

                    total += temp;
                    //console.log(total + " : " + temp);
                }
                console.log("Total: " + total);

                /*
                   if card number is 16 digit, then fetch first 15 digits (card15) and last digit is check-digit
                   else if card number is 13 digit, then fetch first 12 digits (card12) and last digit is check-digit
                   as we don't have 13 digit card numbers, we're only doing 16 test.*/


                myCheck = (10 - (total % 10)) % 10;
                myCheck = (myCheck + 1) % 10;
                console.log("MyCheck: " + myCheck);
                var PAN = '' + testDigits + myCheck;
                console.log("Passed PAN {}" + strippedValue);
                console.log("Calculated PAN {}" + PAN);
                if (myCheck == digit && PAN == strippedValue) {
                    return true;
                } else {
                    return false;
                }
            },

            // tests whether there is an error in the credit card number at a specifi
            testRegExProgression: function (e, value) {
                var cc = masking.cardMasks[value[0]];
                if (value.length >= cc.regLength) {
                    if (!cc.regex.test(value) && !e.target.parentNode.parentNode.classList.contains('error')) {
                        // show error message instead
                        e.target.parentNode.parentNode.classList.add('error');
                        masking.errorOnKeyEntry('You have an error in your credit card number', e);
                    }
                } else {
                    // remove error notfications if they deleted the excess characters
                    e.target.parentNode.parentNode.classList.remove('error');
                }

            },

            handleCurrentValue: function (e) {
                var placeholder = e.target.getAttribute('data-placeholder'),
                    value = e.target.value, l = placeholder.length, newValue = '',
                    i, j, isInt, strippedValue;

                // strip special characters
                strippedValue = value.replace(/\D/g, "");

                for (i = 0, j = 0; i < l; i++) {
                    var x =
                        isInt = !isNaN(parseInt(strippedValue[j]));
                    matchesNumber = masking.maskedNumber.indexOf(placeholder[i]) >= 0;

                    if (matchesNumber && isInt) {
                        newValue += strippedValue[j++];
                    } else if (!isInt && matchesNumber) {
                        // masking.errorOnKeyEntry(); // write your own error handling function
                        return newValue;
                    } else {
                        newValue += placeholder[i];
                    }
                    // break if no characters left and the pattern is non-special character
                    if (strippedValue[j] == undefined) {
                        break;
                    }
                }
                masking.testRegExProgression(e, newValue);

                return newValue;
            },

            errorOnKeyEntry: function (message, e) {
                console.log(message);
            }
        };

        masking.init();
    }


});

$(document).on('blur', '.card_number_validate2', function () {
    if($(".card_number_validate2").val() != "" && $(".card_number_validate2").is(":visible") && !$(".card_number_validate2").val().includes("*")) {
        var card_number = $(".card_number_validate2").val();
        num = card_number.replace(/[^\d]/g, '');
        // now test the number against some regexes to figure out the card type.
        if (num.match(/^5[1-5]\d{14}$/)) {
            // addError($(this), ['MasterCard']);

        } else if (num.match(/^4\d{15}/) || num.match(/^4\d{12}/)) {
            // addError($(this), ['Visa']);

        } else if (num.match(/^3[47]\d{13}/)) {
            // addError($(this), ['AmEx']);

        } else if (num.match(/^6011\d{12}/)) {
            // addError($(this), ['Discover']);

        } else {
            $(".card_number_validate2").focus();
            $('#default_loader').css('display', 'none');
            addError($(this), ['Unknown card type']);
        }
    }
});



function creditCardTypeFromNumber(num) {
    // first, sanitize the number by removing all non-digit characters.
    num = num.replace(/[^\d]/g,'');
    // now test the number against some regexes to figure out the card type.
    if (num.match(/^5[1-5]\d{14}$/)) {
        return 'MasterCard';
    } else if (num.match(/^4\d{15}/) || num.match(/^4\d{12}/)) {
        return 'Visa';
    } else if (num.match(/^3[47]\d{13}/)) {
        return 'AmEx';
    } else if (num.match(/^6011\d{12}/)) {
        return 'Discover';
    }
    return 'UNKNOWN';
}
function validate_form_2(id,save_type=null){
    var status = true;

    if(save_type=='save_submit'){
        if($('#Contact-info').find('.has-error').length !== 0){
            $('.parent-tab ').removeClass('active show');
            $('#Contact-info').addClass('active show');
        }
        else if($('#Bank-info').find('.has-error').length !== 0){
            $('.parent-tab ').removeClass('active show');
            $('#Bank-info').addClass('active show');
        }
    }

    $(this).parents('.form-group').removeClass('has-error');
    $('.help-block').remove();
    $('#'+id+' :input[required]').each(function(){
        $type = $(this).attr('type');
        var val  = $(this).val();
        if ($type == 'email') {
            if ($(this).prop('required') && !isValidEmailAddress(val)) {
                status = false;
                $(this).parents('.form-group').addClass('has-error');
                if ($(this).parent().find('.help-block').length) {
                    $(this).parent().find('.help-block').html('Invalid Email Value');
                } else {
                    $(this).parent().append('<div class="help-block" > Invalid Email Value </div>')
                }
            }
        }
        else if ($type == 'number') {
            var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
            if ($(this).prop('required') && !numberRegex.test(val)) {
                status = false;
                $(this).parents('.form-group').addClass('has-error');
                if ($(this).parent().find('.help-block').length) {
                    $(this).parent().find('.help-block').html('Invalid Number');
                } else {
                    $(this).parent().append('<div class="help-block" > Invalid Number</div>')
                }
            }
        }
        else if($type == 'phone'){

            var numberRegex = /[0-9 -()+]+$/;
            if ($(this).prop('required') && !numberRegex.test(val)) {
                status = false;
                $(this).parents('.form-group').addClass('has-error');
                if ($(this).parent().find('.help-block').length) {
                    $(this).parent().find('.help-block').html('Invalid Number');
                } else {
                    $(this).parent().append('<div class="help-block" > Invalid Number</div>')
                }
            }

        }
        else{
            if ($(this).prop('required') && $(this).val() === ""){
                $(this).parents('.form-group').addClass('has-error');
                if ($(this).parent().find('.help-block').length) {
                    $(this).parent().find('.help-block').html('This Field is Required');
                } else {
                    $(this).parent().append('<div class="help-block"> This Field is Required </div>')
                }
                status = false;
            }
        }

    });
    return status;
}


