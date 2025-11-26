<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Blog</title>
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
									<li><span class="bread-blod">View Blog</span>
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
	<div class="single-pro-review-area mt-t-30 mg-b-15">
            <div class="container-fluid">
                <div class="container-fluid">
					<div class="row">
						<div class="col-md-12 col-lg-12 col-xs-12 col-sm-12">
							<h4>BLOG DETAILS</h4><hr>
							<?=form_open_multipart("crud/editblog/{$ress->id}",["style"=>"padding: 0 30px;"]);?>
							<div class="row">
								<div class="col-md-12">
									<h3>For SEO</h3>
								</div>
							</div>
							<div class="row">
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Title<span style="color: red">*</span></label>
											<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>$ress->title]);?>
											<span style="color: red"><?php echo form_error('title');?></span>
										</div>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Meta Description<span style="color: red">*</span></label>
											<?=form_input(['name'=>'meta_description','class'=>'form-control','placeholder'=>'Enter Meta Description','value'=>$ress->meta_description]);?>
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
								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Heading<span style="color: red">*</span></label>
											<?=form_input(['name'=>'heading','class'=>'form-control','placeholder'=>'Enter Blog Heading','value'=>$ress->heading]);?>
											<?php echo form_error('heading');?>
										</div>
									</div>
								</div>
								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Category<span style="color: red">*</span></label>
											<select class="form-control" name="category">
												<option value="<?=$ress->category?>"><?=$ress->category?></option>
												<option value="GPS Fleet Tracking">GPS Fleet Tracking</option>
												<option value="IOT">IOT</option>
												<option value="Fleet Management">Fleet Management</option>
												<option value="Fleet Optimization">Fleet Optimization</option>
												<option value="Fuel Management">Fuel Management</option>
												<option value="EV Vehicles">EV Vehicles</option>
												<option value="Solutions">Solutions</option>
												<option value="ADAS">ADAS</option>
												<option value="Asset Tracking">Asset Tracking</option>
												<option value="Personal Tracking">Personal Tracking</option>
											</select>
											<?php echo form_error('category');?>
										</div>
									</div>
								</div>
								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Short Description(Upto 160 Character)<span style="color: red">*</span></label>
											<textarea class="form-control" name="short_description"><?=$ress->short_description?></textarea>
											<?php echo form_error('short_description');?>
										</div>
									</div>
								</div>
							</div>
							
							<br><br>
							<div class="row">
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Table of Content<span style="color: red">*</span></label>
											<textarea id="summernote2" name="table_of_content"><?=$ress->table_of_content?></textarea>
											<?php echo form_error('table_of_content');?>
										</div>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Blog Description<span style="color: red">*</span></label>
											<textarea id="summernote3" name="description"><?=$ress->description?></textarea>
											<?php echo form_error('description');?>
										</div>
									</div>
								</div>
							</div>
							<br><br>
							<div class="row">
								<div class="col-md-8 col-lg-8 col-sm-8 col-xs-12">
									<label>Image</label><br>
									<input type="hidden" name="img2" value="<?=$ress->img?>">
									<input type="file" name="img" class="form-control" accept="image/*">
								</div>
								<div class="col-md-4 col-lg-4 col-sm-4 col-xs-4">
									<img src="<?=base_url('assets/img/blog/'.$ress->img)?>" style="width: 100px">
								</div>
							</div>
							<br><br>
							<div class="row">
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Benefits</label>
											<textarea id="summernote4" name="benefits"><?=$ress->benefits?></textarea>
										</div>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Why Atlanta</label>
											<textarea id="summernote5" name="why_atlanta"><?=$ress->why_atlanta?></textarea>
										</div>
									</div>
								</div>
							</div>
							<br><br>
							<div class="row">
								<div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
									<label>Banner Images<span style="color: red">*</span></label><br>
									<input type="hidden" name="bimg" value="<?=$ress->banner_img?>">
									<input type="file" name="banner_img" class="form-control" accept="image/*">
									<img src="<?=base_url('assets/img/blog/'.$ress->banner_img)?>" style="width: 100px">
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<label>Status</label>
									<select class="form-control" name="status">
										<?php $status = $ress->status;
											if($status=='1'):
										?>
										<option value="1">Active</option>
										<option value="0">Deactive</option>
										<?php else: ?>
										<option value="0">Deactive</option>
										<option value="1">Active</option>
										<?php endif;?>
									</select>
							  	</div>
							</div>
							<br><br>
							<div class="row">
								<div class="col-md-12 col-sm-12 col-xs-12" align="right">
									<button type="submit" style="border: 1px solid #00a1ff;padding: 10px 20px;background: #bcf7fd;border-radius: 5px;">SAVE</button>
								</div>
							</div><br>
							<?=form_close();?>
						</div>
					</div>
				</div>
            </div>
        </div>
	<?php include('footer.php')?>
	<script>
		$(document).ready(function() {
  $('#summernote').summernote();
});
	</script>