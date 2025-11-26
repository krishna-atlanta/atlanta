<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Add Specification Category</title>
	<?php include('header.php')?>
	
	<link  rel="stylesheet" href="https://itsjavi.com/fontawesome-iconpicker/dist/css/fontawesome-iconpicker.min.css">
	<?php include('sidebar.php')?>
	<div class="breadcome-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="breadcome-list single-page-breadcome">
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
								<div class="breadcome-heading">
								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
								<ul class="breadcome-menu">
									<li><a href="#">Home</a> <span class="bread-slash">/</span>
									</li>
									<li><span class="bread-blod">Add Specification Category</span>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
	
	<?php $for_err = $this->session->flashdata('feedback');
		  $for_class = $this->session->flashdata('feedback_class');
		  if($for_err):
	?>
	<div class="alert alert-dismissible <?=$for_class?>">
	  <button type="button" class="close" data-dismiss="alert">&times;</button>
	  <?=$for_err;?>
	</div>
	<?php endif;?>
	
	
	<div class="basic-form-area mg-b-15">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="sparkline12-list mt-b-30">
						<div class="sparkline12-hd">
							<div class="main-sparkline12-hd">
								<h1>Add Specification Category Here</h1>
							</div>
						</div>
						<hr>
						<div class="sparkline12-graph">
							<div class="basic-login-form-ad">
								<div class="row">
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="all-form-element-inner">
											<?=form_open_multipart('crud/addspecificationcategory');?>
											<div class="row">
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Specification Category Name<span style="color: red">*</span></label>
															<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Spcification Category Name','value'=>set_value('name')]);?>
															<span style="color: red"><?php echo form_error('name');?></span>
														</div>
													</div>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
													<div class="login-social-inner">
														<?= form_submit(['name'=>'submit','value'=>'Add Specification Category','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
													</div>
												</div>
											</div>
											<?=form_close();?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php include('footer.php')?>
	<script src="https://code.jquery.com/jquery-2.2.1.min.js"></script>
	<script src="https://itsjavi.com/fontawesome-iconpicker/dist/js/fontawesome-iconpicker.js"></script>
	
	<script>
		$('.icp-auto').iconpicker();
	</script>