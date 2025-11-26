<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Wiki Sub Category</title>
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
									<li><span class="bread-blod">View Wiki Sub Category</span>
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
							<h4>WIKI SUB CATEGORY DETAILS</h4><hr>
							<?=form_open_multipart("crud/editwikisubcat/{$ress->id}",["style"=>"padding: 0 30px;"]);?>
							<div class="row">
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Select Product<span style="color: red">*</span></label>
											<select class="form-control" name="product" required>
												<option value="<?=$ress->pid?>"><?=$this->fetch->get_username($ress->pid,"products","pro_name");?></option>
												<?php
													$pro = $this->fetch->fetch_all('products');
													if(isset($pro)):
													foreach($pro as $product):
												?>
												<option value="<?=$product->id;?>"><?=$product->pro_name;?></option>
												<?php endforeach; endif;?>
											</select>
										</div>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Select Wiki Category<span style="color: red">*</span></label>
											<select class="form-control" name="category" required>
												<option value="<?=$ress->wiki_category?>"><?=$this->fetch->get_username($ress->wiki_category,"wiki_category","name");?></option>
												<?php
													$wc = $this->fetch->fetch_all('wiki_category');
													if(isset($wc)):
													foreach($wc as $wcs):
												?>
												<option value="<?=$wcs->id;?>"><?=$wcs->name;?></option>
												<?php endforeach; endif;?>
											</select>
										</div>
									</div>
								</div>
								
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<label>Wiki Sub Category Name<span style="color: red">*</span></label>
											<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Wiki Sub Category Name','value'=>$ress->subcategory]);?>
										</div>
									</div>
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