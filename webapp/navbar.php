<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Shop - Bootstrap</title>

  <!-- Bootstrap CSS (comment out to see plain HTML) -->
  <link href="./dist/styles.css" rel="stylesheet">
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
  
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-success" href="./bootstrap.html">Daisy Daze</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="./bootstrap.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="./product.html">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="./about.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="./contact.html">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="./cart.html">Cart</a></li>
        <li class="nav-item"><button type="button" class="btn btn- nav-link" data-bs-toggle="modal" data-bs-target="#authModal">Login / Signup</button></li>
      
  </div>
</nav>

<!-- MODAL -->
<div class="modal fade" id="authModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Login</h5>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- LOGIN FORM -->
        <form id="loginForm">
          <div class="mb-3">
            <label for="loginEmail" class="form-label">Email</label>
            <input type="email" id="loginEmail" name="loginEmail" class="form-control" required placeholder="Enter your email">
          </div>
          <div class="mb-3">
            <label for="loginPassword" class="form-label">Password</label>
            <input type="password" id="loginPassword" name="loginPassword" class="form-control" required placeholder="Enter your password">
          </div>
          <button type="submit" class="btn btn-login w-100">Login</button>
          <p class="text-center mt-3 mb-0">
            No account yet? <a href="#" id="showSignup" class="text-success fw-bold text-decoration-none">Sign up here</a>
          </p>
        </form>

        <!-- SIGNUP FORM (hidden initially) -->
        <form id="signupForm" class="d-none">
          <div class="mb-3">
            <label for="signupFirstName" class="form-label">First Name</label>
            <input type="text" id="signupFirstName" name="signupFirstName" class="form-control" required placeholder="Enter your first name">
          </div>
          <div class="mb-3">
            <label for="signupLastName" class="form-label">Last Name</label>
            <input type="text" id="signupLastName" name="signupLastName" class="form-control" required placeholder="Enter your last name">
          </div>
          <div class="mb-3">
            <label for="signupBirthdate" class="form-label">Birthdate</label>
            <input type="text" id="datepicker" name="signupBirthdate" class="form-control" required placeholder="Select your birthdate" >
          </div>
          <div class="mb-3">
            <label for="signupAddress" class="form-label">Address</label>
            <input type="text" id="signupAddress" name="signupAddress" class="form-control" required placeholder="Enter your complete address">
          </div>
          <div class="mb-3">
            <label for="signupEmail" class="form-label">Email address</label>
            <input type="email" id="signupEmail" name="signupEmail" class="form-control" required placeholder="Enter your email">
          </div>
          <div class="mb-3">
            <label for="signupContact" class="form-label">Contact Number</label>
            <input type="text" id="signupContact" name="signupContact" class="form-control" required placeholder="Enter your contact number">
          </div>
          <div class="mb-3">
            <label for="signupPassword" class="form-label">Password</label>
            <input type="password" id="signupPassword" name="signupPassword" class="form-control" required placeholder="Create a password" minlength="8">
          </div>
          <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm Password</label>
            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required placeholder="Confirm your password">
          </div>
          <button type="submit" class="btn btn-signup w-100">Sign Up</button>
          <p class="text-center mt-3 mb-0">
            Already have an account? <a href="#" id="showLogin" class="text-success fw-bold text-decoration-none">Login here</a>
          </p>
        </form>

      </div>
    </div>
  </div>
</div>

<div class="position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1055">
  <div id="loginSuccessToast" class="toast align-items-center text-bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        Login successful!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<div class="position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1055">
  <div id="signupSuccessToast" class="toast align-items-center text-bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        Signup successful!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>


<script>
$(document).ready(function() {

  // Trim whitespace on submit
  $("#signupForm, #loginForm").on("submit", function() {
    $(this).find("input, textarea").each(function() {
      $(this).val($.trim($(this).val()));
    });
  });

  
  $("#showSignup").click(function(e) {
    e.preventDefault();
    $("#loginForm").addClass("d-none");
    $("#signupForm").removeClass("d-none");
    $("#modalTitle").text("Sign Up");
  });

  $("#showLogin").click(function(e) {
    e.preventDefault();
    $("#signupForm").addClass("d-none");
    $("#loginForm").removeClass("d-none");
    $("#modalTitle").text("Login");
  });

 
  $.validator.addMethod("noSpace", function(value) {
    return value.trim().length > 0;
  }, "This field cannot be empty or spaces only.");

  $.validator.addMethod("emailcheck", function(value) {
    return /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
  }, "Please enter a valid email address.");

  $.validator.addMethod("contactcheck", function(value) {
    return /^[0-9+]+$/.test(value);
  }, "Please enter a valid contact number.");

  
  $("#datepicker").datepicker({
    changeMonth: true,
    changeYear: true,
    yearRange: "-100:2007",
    dateFormat: "mm/dd/yy",
    maxDate: "-18y"
  });

  // LOGIN VALIDATION
  $("#loginForm").validate({
    rules: {
      loginEmail: { required: true, emailcheck: true, noSpace: true },
      loginPassword: { required: true, minlength: 8, noSpace: true }
    },
    messages: {
      loginEmail: {
        required: "Please enter your email",
        emailcheck: "Please enter a valid email address"
      },
      loginPassword: {
        required: "Please provide a password",
        minlength: "Password must be at least 8 characters long"
      }
    },
    errorClass: "text-danger",
    errorElement: "div",
    submitHandler: function(form) {
      form.reset();
      const toast = new bootstrap.Toast($("#loginSuccessToast")[0]);
      toast.show();
      return false;
    }
  });

  // SIGNUP VALIDATION
  $("#signupForm").validate({
    rules: {
      signupFirstName: { required: true, minlength: 2, noSpace: true },
      signupLastName: { required: true, minlength: 2, noSpace: true },
      signupBirthdate: { required: true, date: true },
      signupAddress: { required: true, noSpace: true },
      signupEmail: { required: true, emailcheck: true, noSpace: true },
      signupContact: { required: true, contactcheck: true, minlength: 11, maxlength: 12 },
      signupPassword: { required: true, minlength: 8, noSpace: true },
      confirmPassword: { required: true, equalTo: "#signupPassword", noSpace: true }
    },
    messages: {
      signupFirstName: "Please enter your first name.",
      signupLastName: "Please enter your last name.",
      signupBirthdate: "Please enter a valid birthdate.",
      signupAddress: "Please enter your address.",
      signupEmail: "Please enter a valid email.",
      signupContact: "Please enter a valid contact number.",
      signupPassword: "Password must be at least 8 characters long.",
      confirmPassword: "Passwords do not match."
    },
    errorClass: "text-danger",
    errorElement: "div",
    submitHandler: function(form) {
      form.reset();
      const toast = new bootstrap.Toast($("#signupSuccessToast")[0]);
      toast.show();
      return false;
    }
  });

});
</script>

</body>
</html> 