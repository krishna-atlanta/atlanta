<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Edit Specification Category</title>
	<?php include('header.php')?>
	<link  rel="stylesheet" href="https://itsjavi.com/fontawesome-iconpicker/dist/css/fontawesome-iconpicker.min.css">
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
									<li><span class="bread-blod">Edit Specification Category</span>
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
                                    <h1>Edit Specification Category Here</h1>
                                </div>
                            </div>
							<hr>
                            <div class="sparkline8-graph">
                                <div class="basic-login-form-ad">
									<div class="row">
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
											<div class="all-form-element-inner">
												<?=form_open_multipart("crud/specification_category_update/{$ress->id}");?>
												<div class="row">
													<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
														<div class="basic-login-inner">
															<div class="form-group-inner">
																<label>Specification Category Name<span style="color: red">*</span></label>
																<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Spcification Category Name','value'=>$ress->name]);?>
																<span style="color: red"><?php echo form_error('name');?></span>
															</div>
														</div>
													</div>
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