(function($) { 
  $(function() { 

    //  open and close nav 
    $('#navbar-toggle').click(function() {
      $('nav ul').slideToggle();
    });


    // Hamburger toggle
    $('#navbar-toggle').on('click', function() {
      this.classList.toggle('active');
    });


    // If a link has a dropdown, add sub menu toggle.
    $('nav ul li a:not(:only-child)').click(function(e) {
      $(this).siblings('.navbar-dropdown').slideToggle("slow");

      // Close dropdown when select another dropdown
      $('.navbar-dropdown').not($(this).siblings()).hide("slow");
      e.stopPropagation();
    });


    // Click outside the dropdown will remove the dropdown class
    $('html').click(function() {
      $('.navbar-dropdown').hide();
    });
  }); 
})(jQuery); 

$("#floatingInput").validate({
rules:{
  email:{
    email:"true"
  }
},
message:{
 email:"Please enter you email"
},


  submitHandler: function(form) {
    form.submit();
  }
 });
 $('#form_submit').click(function(){
  var login_input= $('.login_input').val();
  if(login_input == ''){
    $('.login_input').addClass('is-invalid');
    $('.error1').removeClass('d-none');
    $('.error2').removeClass('d-none');
    $('.error1').addClass('d-block');
    $('.error2').addClass('d-block');
  }
  else{
    $('.login_input').removeClass('is-invalid');
    $('.error1').addClass('d-none');
    $('.error2').addClass('d-none');
    $('.error1').removeClass('d-block');
    $('.error2').removeClass('d-block');
  }
 })

 $('#contact_submit').click(function(){
  var contact_input= $('.contact_input').val();
  if(contact_input == ''){
    $('.contact_input').addClass('is-invalid');
    $('.contact_error1').removeClass('d-none');
    $('.contact_error2').removeClass('d-none');
    $('.contact_error3').removeClass('d-none');
    $('.contact_error1').addClass('d-block');
    $('.contact_error2').addClass('d-block');
    $('.contact_error3').addClass('d-block');
  }
  else{
    $('.contact_input').removeClass('is-invalid');
    $('.contact_error1').addClass('d-none');
    $('.contact_error2').addClass('d-none');
    $('.contact_error3').addClass('d-none');
    $('.contact_error1').removeClass('d-block');
    $('.contact_error2').removeClass('d-block');
    $('.contact_error3').removeClass('d-block');
  }
 })