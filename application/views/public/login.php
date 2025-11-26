<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
		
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
			    background: #fff;
    box-shadow: 0px 3px 10px 0px #19171A1A;
    margin-bottom: 24px;
    padding: 32px;
    border-radius:5px;
		}
	</style>
</head>
<body>
	<div class="about-area about-top-area counter-area pb-50 pt-50">
            <div class="container">
				<div class="heading-title">
					<h2>Login</h2>
				</div>
				<div class="row about-top pt-20">
					<div class="col-md-3"></div>
					<div class="col-md-6">
						<?php
								$message = $this->session->flashdata('l_err');
								if (isset($message)): ?>
						    <div class="alert <?=$this->session->flashdata('l_err_class')?> alert-dismissible fade show"><?= $message ?>
						    	<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						    </div>
						<?php endif; ?>

						<div class="form-box">
					    <?php if(!empty($show_otp)): ?>
					        <!-- OTP Verification Form -->
					        <?=form_open("auth/login")?>
					        <input type="hidden" name="otp_submit" value="1">
					        <div class="row">
					            <div class="col-md-12">
					                <label for="otp">Enter OTP (sent to <?=$otp_email?>):</label><br>
					                <input type="text" name="otp" class="form-control" placeholder="Enter 6-digit OTP" required>
					            </div>
					        </div>
					        <br>
					        <div class="row">
					        	<div class="col-md-12">
					        		<div class="form-check mt-2">
									        <input class="form-check-input" type="checkbox" name="remember_device" id="remember_device">
									        <label class="form-check-label" for="remember_device">
									            Remember this device for 7 days
									        </label>
									    </div>
					        	</div>
					        </div>
					        <br>
					        <div class="row">
					            <div class="col-md-12" align="center">
					                <button type="submit" class="btn btn-primary">Verify OTP</button><br><br>
					                <p><a href="<?= base_url('auth/reset_otp') ?>">← Back to Login</a></p>
					            </div>
					        </div>
					        </form>
					    <?php else: ?>
					        <!-- Default Login Form -->
					        <?=form_open("auth/login")?>
					        <div class="row">
					            <div class="col-md-12">
					                <label for="email">Email<span class="text-danger">*</span>:</label><br>
					                <input type="text" name="email" class="form-control" required>
					            </div>
					        </div>
					        <br>
					        <div class="row">
					            <div class="col-md-12">
					                <label for="password">Password<span class="text-danger">*</span>:</label><br>
					                <input id="password-field" type="password" class="form-control" name="password">
					                <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
					            </div>
					        </div>
					        <br>
					        <div class="row">
					            <div class="col-md-12" align="center">
					                <button type="submit" class="btn btn-primary">Login</button><br><br>
					                <div id="loader" style="display:none;">Sending OTP...</div>
					                <p>Doesn't have an account <?=anchor("register","Create here")?></p>
					            </div>
					        </div>
					        </form>
					    <?php endif; ?>
					</div>

					</div>
				</div>
            </div>
        </div>
<?php include("footer.php")?>
<script>
  document.getElementById("loginBtn").addEventListener("click", () => {
    document.getElementById("loader").style.display = "block";
  });
</script>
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
