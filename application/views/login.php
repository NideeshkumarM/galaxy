<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link href="<?= base_url('static/css/bootstrap.min.css') ?>" rel="stylesheet">
<script src="<?= base_url('static/js/jquery-3.6.0.min.js') ?>"></script>
<script src="<?= base_url('static/js/jquery.validate.min.js') ?>"></script>

</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow p-4" style="width:100%; max-width:400px;">
        <h3 class="text-center mb-4">Login</h3>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <form id="loginForm" method="post" action="<?= base_url('auth/login') ?>">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" id="email" class="form-control">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
<script>
$(document).ready(function() {

    $.validator.addMethod("gmail", function(value, element) {
        return this.optional(element) ||  /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[A-Za-z]{2,}$/.test(value);
    }, "Only Gmail address allowed");

    $("#loginForm").validate({
        rules: {
            email: {
                required: true,
                email: true,
                gmail: true 
            },
            password: {
                required: true,
                minlength: 3
            }
        },
        messages: {
            email: {
                required: "Please enter your email",
                email: "Enter a valid email"
            },
            password: {
                required: "Please enter password",
                minlength: "Password must be at least 3 characters"
            }
        },
        errorClass: 'is-invalid',
        validClass: 'is-valid',
        errorElement: "div",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            error.insertAfter(element);
        },
        highlight: function(element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },
    });
});
</script>



</body>
</html>
