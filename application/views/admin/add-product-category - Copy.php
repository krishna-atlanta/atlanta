<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Add Product Category</title>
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
									<li><span class="bread-blod">Add Product Category</span>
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
								<h1>Add Product Category Here</h1>
							</div>
						</div>
						<hr>
						<div class="sparkline12-graph">
							<div class="basic-login-form-ad">
								<div class="row">
									<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
										<div class="all-form-element-inner">
											<?=form_open_multipart('crud/addproductcategory');?>
											<div class="row">
												<div class="col-md-12">
													<h3>For SEO</h3>
												</div>
											</div>
											<div class="row">
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Meta Title (Max 60 Character)<span style="color: red">*</span></label>
															<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>set_value('title')]);?>
															<span style="color: red"><?php echo form_error('title');?></span>
														</div>
													</div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Meta Description (Max 160 Character)<span style="color: red">*</span></label>
															<textarea class="form-control" name="meta_description" style="height: 40px" placeholder="Enter Meta Description"><?=set_value('meta_description')?></textarea>
															<span style="color: red"><?php echo form_error('meta_description');?></span>
														</div>
													</div>
												</div>
											</div>
											<br><br>
											<div class="row">
												<div class="col-md-12">
													<h3>For Front End</h3>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Product Category Name<span style="color: red">*</span></label>
															<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Product Category Name','value'=>set_value('name')]);?>
															<span style="color: red"><?php echo form_error('name');?></span>
														</div>
													</div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Short Description<span style="color: red">*</span></label>
															<textarea class="form-control" name="short_description" style="height: 40px" placeholder="Enter Short Description"><?=set_value('short_description')?></textarea>
															<span style="color: red"><?php echo form_error('short_description');?></span>
														</div>
													</div>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Enter Slogan</label>
															<?=form_input(['name'=>'slogan','class'=>'form-control','placeholder'=>'Enter Slogan','value'=>set_value('slogan')]);?>
														</div>
													</div>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Problems<span style="color: red">*</span></label>
															<textarea id="summernote2" name="features" placeholder="Enter Problem"><?=set_value('features')?></textarea>
															<span style="color: red"><?php echo form_error('features');?></span>
														</div>
													</div>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-lg-12">
													<h3>Solutions</h3>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-md-4">
													<div style="box-shadow: 1px 5px 5px #d9d9d9;padding: 10px;border: 1px solid #ddd;">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Icon1</label>
															<?=form_input(['name'=>'icon1','class'=>'form-control icp icp-auto','placeholder'=>'Enter Font Awesome Icon &#40;Ex. fas fa-user&#41;','value'=>set_value('icon1')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Heading1</label>
															<?=form_input(['name'=>'heading1','class'=>'form-control','placeholder'=>'Enter Heading','value'=>set_value('heading1')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Description1</label>
															<textarea class="form-control" name="description1" style="height: 40px" placeholder="Enter Description"><?=set_value('description1')?></textarea>
														</div>
													</div>
													</div>
												</div>
												<div class="col-md-4">
													<div style="box-shadow: 1px 5px 5px #d9d9d9;padding: 10px;border: 1px solid #ddd;">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Icon2</label>
															<?=form_input(['name'=>'icon2','class'=>'form-control icp icp-auto','placeholder'=>'Enter Font Awesome Icon &#40;Ex. fas fa-user&#41;','value'=>set_value('icon2')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Heading2</label>
															<?=form_input(['name'=>'heading2','class'=>'form-control','placeholder'=>'Enter Heading','value'=>set_value('heading2')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Description2</label>
															<textarea class="form-control" name="description2" style="height: 40px" placeholder="Enter Description"><?=set_value('description2')?></textarea>
														</div>
													</div>
													</div>
												</div>
												<div class="col-md-4">
													<div style="box-shadow: 1px 5px 5px #d9d9d9;padding: 10px;border: 1px solid #ddd;">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Icon3</label>
															<?=form_input(['name'=>'icon3','class'=>'form-control icp icp-auto','placeholder'=>'Enter Font Awesome Icon &#40;Ex. fas fa-user&#41;','value'=>set_value('icon3')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Heading3</label>
															<?=form_input(['name'=>'heading3','class'=>'form-control','placeholder'=>'Enter Heading','value'=>set_value('heading3')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Description3</label>
															<textarea class="form-control" name="description3" style="height: 40px" placeholder="Enter Description"><?=set_value('description3')?></textarea>
														</div>
													</div>
													</div>
												</div>
											</div>
											<br>
											<br>
											<div class="row">
												<div class="col-md-4">
													<div style="box-shadow: 1px 5px 5px #d9d9d9;padding: 10px;border: 1px solid #ddd;">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Icon4</label>
															<?=form_input(['name'=>'icon4','class'=>'form-control icp icp-auto','placeholder'=>'Enter Font Awesome Icon &#40;Ex. fas fa-user&#41;','value'=>set_value('icon4')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Heading4</label>
															<?=form_input(['name'=>'heading4','class'=>'form-control','placeholder'=>'Enter Heading','value'=>set_value('heading4')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Description4</label>
															<textarea class="form-control" name="description4" style="height: 40px" placeholder="Enter Description"><?=set_value('description4')?></textarea>
														</div>
													</div>
													</div>
												</div>
												<div class="col-md-4">
													<div style="box-shadow: 1px 5px 5px #d9d9d9;padding: 10px;border: 1px solid #ddd;">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Icon5</label>
															<?=form_input(['name'=>'icon5','class'=>'form-control icp icp-auto','placeholder'=>'Enter Font Awesome Icon &#40;Ex. fas fa-user&#41;','value'=>set_value('icon5')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Heading5</label>
															<?=form_input(['name'=>'heading5','class'=>'form-control','placeholder'=>'Enter Heading','value'=>set_value('heading5')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Description5</label>
															<textarea class="form-control" name="description5" style="height: 40px" placeholder="Enter Description"><?=set_value('description5')?></textarea>
														</div>
													</div>
													</div>
												</div>
												<div class="col-md-4">
													<div style="box-shadow: 1px 5px 5px #d9d9d9;padding: 10px;border: 1px solid #ddd;">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Icon6</label>
															<?=form_input(['name'=>'icon6','class'=>'form-control icp icp-auto','placeholder'=>'Enter Font Awesome Icon &#40;Ex. fas fa-user&#41;','value'=>set_value('icon6')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Heading6</label>
															<?=form_input(['name'=>'heading6','class'=>'form-control','placeholder'=>'Enter Heading','value'=>set_value('heading6')]);?>
														</div>
													</div>
													<br>
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Description6</label>
															<textarea class="form-control" name="description6" style="height: 40px" placeholder="Enter Description"><?=set_value('description6')?></textarea>
														</div>
													</div>
													</div>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Problem Image</label>
															<input type="file" name="features_img" class="form-control" accept="image/*">
														</div>
													</div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
													<div class="basic-login-inner">
														<div class="form-group-inner">
															<label>Banner Image</label>
															<input type="file" name="banner_img" class="form-control" accept="image/*">
														</div>
													</div>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
													<div class="login-social-inner">
														<?= form_submit(['name'=>'submit','value'=>'Add Category','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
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