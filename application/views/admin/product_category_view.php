<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Edit Product Category</title>
	<?php include('header.php')?>
	<!--<link  rel="stylesheet" href="https://itsjavi.com/fontawesome-iconpicker/dist/css/fontawesome-iconpicker.min.css">-->
	<?php include('sidebar.php')?>
	<div class="breadcome-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="breadcome-list">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
								<ul class="breadcome-menu">
									<li><a href="#">Home</a> <span class="bread-slash">/</span>
									</li>
									<li><span class="bread-blod">Edit Product Category</span>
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
                        <div class="sparkline8-list mt-b-30">
                            <div class="sparkline8-hd">
                                <div class="main-sparkline8-hd">
                                    <h1>Edit Product Category Here</h1>
                                </div>
                            </div>
							<hr>
                            <div class="sparkline8-graph">
                                <div class="basic-login-form-ad">
									<div class="row">
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
											<div class="all-form-element-inner">
												<?=form_open_multipart("crud/product_category_update/{$ress->id}");?>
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
																<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>$ress->title]);?>
																<span style="color: red"><?php echo form_error('title');?></span>
															</div>
														</div>
													</div>
													<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
														<div class="basic-login-inner">
															<div class="form-group-inner">
																<label>Meta Description (Max 160 Character)<span style="color: red">*</span></label>
																<textarea class="form-control" name="meta_description" style="height: 40px" placeholder="Enter Meta Description"><?=$ress->meta_description?></textarea>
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
																<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Product Category Name','value'=>$ress->name]);?>
																<span style="color: red"><?php echo form_error('name');?></span>
															</div>
														</div>
													</div>
													<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
														<div class="basic-login-inner">
															<div class="form-group-inner">
																<label>Features Image</label>
																<input type="file" name="features_img" class="form-control" accept="image/*">
																<input type="hidden" name="featureimg" value="<?=$ress->features_img?>">
															</div>
														</div>
														<img src="<?=base_url('assets/product_category/'.$ress->features_img)?>" style="width: 100px">
													</div>
												</div>
												<br>
												<div class="row">
													<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
														<div class="basic-login-inner">
															<div class="form-group-inner">
																<label>Short Description<span style="color: red">*</span></label>
																<textarea class="form-control" name="short_description" style="height: 40px" placeholder="Enter Short Description"><?=$ress->short_description?></textarea>
																<span style="color: red"><?php echo form_error('short_description');?></span>
															</div>
														</div>
													</div>
												</div>
												<br>
												<div class="row">
													<div class="col-md-3">
														<label>Status</label>
														<select class="form-control" name="status">
															<?php
																$status = $ress->status;
																if($status=="1"){
															?>
															<option value="1" selected>Active</option>
															<option value="0">Inactive</option>
															<?php } else{?>
															<option value="0" selected>Inactive</option>
															<option value="1">Active</option>
															<?php }?>
														</select>
													</div>
												</div>
												<br>
												<div class="row">
													<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
														<div class="login-social-inner">
															<?= form_submit(['name'=>'submit','value'=>'Update Category','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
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