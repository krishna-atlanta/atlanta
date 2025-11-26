<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Add Jobs</title>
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
									<li><span class="bread-blod">Add Jobs</span>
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
                                    <h1>Add Jobs</h1>
                                </div>
                            </div>
							<hr>
                            <div class="sparkline8-graph">
                                <div class="basic-login-form-ad">
                                    <?=form_open_multipart('crud/addjobs');?>
                                    	<div class="row">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Job Position<span style="color: red">*</span></label>
														<?=form_input(['name'=>'job_position','class'=>'form-control','placeholder'=>'Enter Job Position','value'=>set_value('job_position')]);?>
														<span style="color: red"><?php echo form_error('job_position');?></span>
													</div>
												</div>
											</div>
										</div>
										<br>
										<div class="row">
											<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Work Experience<span style="color: red">*</span></label>
														<?=form_input(['name'=>'work_experience','class'=>'form-control','placeholder'=>'Enter Work Experience','value'=>set_value('work_experience')]);?>
														<span style="color: red"><?php echo form_error('work_experience');?></span>
													</div>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Qualification<span style="color: red">*</span></label>
														<?=form_input(['name'=>'qualification','class'=>'form-control','placeholder'=>'Enter Qualification','value'=>set_value('qualification')]);?>
														<span style="color: red"><?php echo form_error('qualification');?></span>
													</div>
												</div>
											</div>
										</div>
										<br>
										<div class="row">
											<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Job Location<span style="color: red">*</span></label>
														<?=form_input(['name'=>'location','class'=>'form-control','placeholder'=>'Enter Job Location','value'=>set_value('location')]);?>
														<span style="color: red"><?php echo form_error('location');?></span>
													</div>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Openings<span style="color: red">*</span></label>
														<?=form_input(['name'=>'openings','class'=>'form-control','placeholder'=>'Enter Openings','value'=>set_value('openings')]);?>
														<span style="color: red"><?php echo form_error('openings');?></span>
													</div>
												</div>
											</div>
										</div>
										<br>
										<div class="row">
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<div class="tinymce-single responsive-mg-b-30">
															<div class="alert-title">
																<label>Roles & Responsibilities<span style="color: red">*</span></label>
															</div>
															<textarea id="summernote1" name="roles"></textarea>
														</div>
													</div>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<div class="tinymce-single responsive-mg-b-30">
															<div class="alert-title">
																<label>Requirements<span style="color: red">*</span></label>
															</div>
															<textarea id="summernote2" name="requirements"></textarea>
														</div>
													</div>
												</div>
											</div>
											
										</div>
										<br>
										<div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="login-social-inner">
                                                <?= form_submit(['name'=>'submit','value'=>'Add Jobs','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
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
	<div class="footer-copyright-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="footer-copy-right">
                            <p>Copyright © 2019. All rights reserved. Shishuandmaa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	<?php include('footer.php')?>