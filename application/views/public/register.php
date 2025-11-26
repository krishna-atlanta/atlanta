<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
		
	<?php include("header.php")?>
	<style>
		.field-icon {
		  float: right;
			right: 10px;
		  top: -29px;
		  position: relative;
		  z-index: 2;
		}
		.form-box{
			box-shadow: 0px 1px 5px #606060;
			padding: 20px 30px;
			border-radius: 10px;
		}
	</style>
</head>
<body>
	<div class="about-area about-top-area counter-area pb-50 pt-50">
            <div class="container">
				<div class="heading-title">
					<h2>Create an Account</h2>
				</div>
				<div class="row about-top pt-20">
					<div class="col-md-3"></div>
					<div class="col-md-6">
						<?php
								$message = $this->session->flashdata('reg_msg');
								if (isset($message)): ?>
						    <div class="alert <?=$this->session->flashdata('reg_msg_class')?> alert-dismissible fade show"><?= $message ?>
						    	<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						    </div>
						<?php endif; ?>
						<div class="form-box">
							<?=form_open("auth/register")?>
							<div class="row">
								<div class="col-md-6">
									<label for="fname">First Name<span class="text-danger">*</span>:</label><br>
									<input type="text" name="fname" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label for="lname">Last Name<span class="text-danger">*</span>:</label><br>
									<input type="text" name="lname" class="form-control" required>
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-6">
									<label for="email">Email<span class="text-danger">*</span>:</label><br>
									<input type="text" name="email" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label for="phone">Phone<span class="text-danger">*</span>:</label><br>
									<input type="text" name="phone" class="form-control" required>
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-6">
									<label for="password">Password<span class="text-danger">*</span>:</label><br>
									<input id="password-field" type="password" class="form-control" name="password" >
									<span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
								</div>
								<div class="col-md-6">
									<label for="cpassword">Confirm Password<span class="text-danger">*</span>:</label><br>
									<input id="cpassword-field" type="password" class="form-control" name="cpassword" >
									<span toggle="#cpassword-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-12" align="center">
									<button type="submit" class="btn btn-primary">Register</button><br><br>
									<p>Already have an account <?=anchor("login","Sign in here")?></p>
								</div>
							</div>
							</form>
						</div>
					</div>
				</div>
            </div>
        </div>	
<?php include("footer.php")?>
<script>
		$(".toggle-password").click(function() {

  $(this).toggleClass("fa-eye fa-eye-slash");
  var input = $($(this).attr("toggle"));
  if (input.attr("type") == "password") {
    input.attr("type", "text");
  } else {
    input.attr("type", "password");
  }
});
	</script>