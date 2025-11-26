<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Add UseCase</title>
	<?php include('header.php')?>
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
									<li><span class="bread-blod">Add UseCase</span>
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
                                    <h1>Add UseCase Here</h1>
                                </div>
                            </div>
							<hr>
                            <div class="sparkline8-graph">
								<div class="basic-login-form-ad">
									<?=form_open_multipart('crud/addusecase');?>
									<div class="row">
										<div class="col-md-12">
											<h3>For SEO</h3>
										</div>
									</div>
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Title</label>
													<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>set_value('title')]);?>
												</div>
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Meta Description</label>
													<?=form_input(['name'=>'meta_description','class'=>'form-control','placeholder'=>'Enter Meta Description','value'=>set_value('meta_description')]);?>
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
										<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Select Product<span style="color: red">*</span></label>
													<select name="pro_name" class="form-control">
														<option value="">Please Select Product</option>
														<option value="E101">E101</option>
														<?php
															$cat = $this->fetch->fetch_all('products');
															if(isset($cat)):
															foreach($cat as $pro_cat):
														?>
														<option value="<?=$pro_cat->id;?>"><?=$pro_cat->pro_name;?></option>
														<?php endforeach; endif;?>
													</select>
													<span style="color: red"><?php echo form_error('pro_name');?></span>
												</div>
											</div>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Name<span style="color: red">*</span></label>
													<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Name','value'=>set_value('name')]);?>
													<span style="color: red"><?php echo form_error('name');?></span>
												</div>
											</div>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Category<span style="color: red">*</span></label>
													<select class="form-control" name="category">
														<option value="">Please Select</option>
														<option value="Fleet Telematics">Fleet Telematics</option>
														<option value="Logistics & Delivery Services">Logistics &amp; Delivery Services</option>
														<option value="Car Sharing, Rental & Leasing">Car Sharing, Rental &amp; Leasing</option>
														<option value="E-Mobility Management">E-Mobility Management</option>
														<option value="Utility & Emergency Transport">Utility &amp; Emergency Transport</option>
														<option value="Agriculture, Construction & Mining">Agriculture, Construction &amp; Mining</option>
														<option value="Assets & Personal">Assets &amp; Personal</option>
														<option value="Driver Safety">Driver Safety</option>
													</select>
													<span style="color: red"><?php echo form_error('category');?></span>
												</div>
											</div>
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Introduction(Upto 60 Words)<span style="color: red">*</span></label>
													<textarea class="form-control" name="introduction"><?=set_value('introduction')?></textarea>
													<span style="color: red"><?php echo form_error('introduction');?></span>
												</div>
											</div>
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Challenge<span style="color: red">*</span></label>
													<textarea id="summernote2" name="challenge"><?=set_value('challenge')?></textarea>
													<span style="color: red"><?php echo form_error('challenge');?></span>
												</div>
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Solution<span style="color: red">*</span></label>
													<textarea id="summernote3" name="solution"><?=set_value('solution')?></textarea>
													<span style="color: red"><?php echo form_error('solution');?></span>
												</div>
											</div>
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Benefits<span style="color: red">*</span></label>
													<textarea id="summernote4" name="benefits"><?=set_value('benefits')?></textarea>
													<span style="color: red"><?php echo form_error('benefits');?></span>
												</div>
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Why Atlanta<span style="color: red">*</span></label>
													<textarea id="summernote5" name="why"><?=set_value('why')?></textarea>
													<span style="color: red"><?php echo form_error('why');?></span>
												</div>
											</div>
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-md-6 col-lg-6 col-sm-6 col-xs-6">
											<label>Banner Images<span style="color: red">*</span></label><br>
											<input type="file" name="banner_img" class="form-control" accept="image/*" required>
										</div>
										<div class="col-md-6 col-lg-6 col-sm-6 col-xs-6">
											<label>Image<span style="color: red">*</span></label><br>
											<input type="file" name="img" class="form-control" accept="image/*" required>
										</div>
									</div>
									<br><br>
									<div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="login-social-inner">
                                                <?= form_submit(['name'=>'submit','value'=>'Add Use Case','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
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
	<?php include('footer.php')?>