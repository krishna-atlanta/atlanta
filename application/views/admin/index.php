<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Login | Atlanta</title>
    <meta name="description" content="">
   <?php include('header.php')?>
	<style>
		.error p{color: red}
	</style>
<body>
    <!--[if lt IE 8]>
		<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
	<![endif]-->
	<div class="error-pagewrap">
		<div class="error-page-int">
			<div class="text-center m-b-md custom-login">
				<h3>PLEASE LOGIN TO APP</h3>
				<p>This is the best app ever!</p>
			</div>
			<div class="content-error">
				<div class="hpanel">
					<?php $err = $this->session->flashdata('login_failed');
						if($err):
					?>
					<div class="alert alert-dismissible alert-danger">
					  <button type="button" class="close" data-dismiss="alert">&times;</button>
					  <?=$err;?>
					</div>
					<?php endif;?>
                    <div class="panel-body">
						<?=form_open('login/admin_login',['id'=>'loginForm']);?>
                            <div class="form-group">
                                <label class="control-label" for="username">Username</label>
								<?=form_input(['name'=>'username','class'=>'form-control','placeholder'=>'Username','value'=>set_value('username'),'title'=>'Please Enter Your Username']);?>
								<span class="error"><?php echo form_error('username');?></span>
							</div>
                            <div class="form-group">
                                <label class="control-label" for="password">Password</label>
								<?=form_password(['name'=>'password','class'=>'form-control','placeholder'=>'*******','title'=>'Please Enter Your Password']);?>
								<span class="error"><?php echo form_error('password');?></span>
                            </div>
                            <div class="checkbox login-checkbox">
                                <label>
										<input type="checkbox" class="i-checks"> Remember me </label>
                                <p class="help-block small">(if this is a private computer)</p>
                            </div>
							<?=form_submit(['name'=>'submit','value'=>'LOGIN','class'=>'btn btn-success btn-block loginbtn']);
							?>
                        </form>
                    </div>
                </div>
			</div>
			<div class="text-center login-footer">
				<p>Copyright © 1994-2021. All rights reserved. Atlanta Systems</p>
			</div>
		</div>   
    </div>
 <?php include('footer.php')?>