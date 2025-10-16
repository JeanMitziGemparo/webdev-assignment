function initAuth() {
  const authModalEl = document.getElementById('authModal');
  if(!authModalEl) return; 
  const authModal = new bootstrap.Modal(authModalEl, { backdrop: 'static', keyboard: false });

  
  $('#openAuthModalBtn').on('click', () => authModal.show());

  
  $(document).on('click', '#showSignup', function(e){
    e.preventDefault();
    $('#loginForm').hide();
    $('#signupForm').removeClass('d-none').show();
    $('#modalTitle').text('Sign Up');
  });
  $(document).on('click', '#showLogin', function(e){
    e.preventDefault();
    $('#signupForm').hide();
    $('#loginForm').show();
    $('#modalTitle').text('Login');
  });

  
  if($.fn.datepicker && $('#datepicker').length) {
    $('#datepicker').datepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: '-100:2007',
      dateFormat: 'mm/dd/yy'
    });
  }

  // Validation
  if($.fn.validate) {
    $.validator.addMethod('noSpace', v => v.trim().length > 0, 'This field cannot be empty or spaces only.');
    $.validator.addMethod('emailcheck', v => /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(v), 'Please enter a valid email address.');
    $.validator.addMethod('contactcheck', v => /^[0-9+]+$/.test(v), 'Please enter a valid contact number.');
    $.validator.addMethod('legalAge', function(v){
      const birth = new Date(v), today = new Date();
      let age = today.getFullYear() - birth.getFullYear();
      const m = today.getMonth() - birth.getMonth();
      if(m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
      return age >= 18;
    }, 'You must be at least 18 years old.');

    $('#signupContact').on('input paste', function(){
      this.value = this.value.replace(/[^0-9+]/g, '');
      if(this.value.length > 12) this.value = this.value.slice(0,12);
    });

    // Login form
    $('#loginForm').validate({
      rules: {
        loginEmail: { required:true, emailcheck:true, noSpace:true },
        loginPassword: { required:true, minlength:8, noSpace:true }
      },
      messages: {
        loginEmail: { required:'Please enter your email' },
        loginPassword: { required:'Please provide a password', minlength:'Password must be at least 8 characters' }
      },
      errorClass:'text-danger', errorElement:'div',
      submitHandler: function(form){
        form.reset();
        new bootstrap.Toast($('#loginSuccessToast')[0]).show();
        authModal.hide();
        return false;
      }
    });

    // Signup form
    $('#signupForm').validate({
      rules: {
        signupFirstName:{ required:true, minlength:2, noSpace:true },
        signupLastName:{ required:true, minlength:2, noSpace:true },
        signupBirthdate:{ required:true, date:true, legalAge:true },
        signupAddress:{ required:true, noSpace:true },
        signupEmail:{ required:true, emailcheck:true, noSpace:true },
        signupContact:{ required:true, contactcheck:true, minlength:11, maxlength:12 },
        signupPassword:{ required:true, minlength:8, noSpace:true },
        confirmPassword:{ required:true, equalTo:'#signupPassword', noSpace:true }
      },
      messages: {
        signupContact: 'Contact number must be 11–12 digits (0916xxx or +63916xxx)'
      },
      errorClass:'text-danger', errorElement:'div',
      submitHandler: function(form){
        form.reset();
        new bootstrap.Toast($('#signupSuccessToast')[0]).show();
        authModal.hide();
        return false;
      }
    });
  }
}

$(function() {
  $("#navbarContainer").load("navbar.html", function() {
    initAuth(); 
  });
});
