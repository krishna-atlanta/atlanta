<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Product</title>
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
									<li><span class="bread-blod">View Product</span>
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
                <div class="container">
					<div class="row">
						<div class="col-md-12 col-lg-12 col-xs-12 col-sm-12">
							<h4>PRODUCT DETAILS</h4><hr>
							<?=form_open_multipart("crud/editproduct/{$ress->id}",["style"=>"padding: 0 30px;"]);?>
							<div class="row">
							  	<div class="col-md-3 col-sm-4 col-xs-12" style="line-height: 2.5">
									<label>Product Name</label>
							  	</div>
								<div class="col-md-9 col-sm-8 col-xs-12" >
									<input type="text" class="form-control" value="<?=$ress->pro_name?>" name="pro_name">
							  	</div>
							</div><br>
							<div class="row">
							  	<div class="col-md-3 col-sm-4 col-xs-12" style="line-height: 2.5">
									<label>Product Category</label>
							  	</div>
								<div class="col-md-9 col-sm-8 col-xs-12" >
									<select name="pro_cat" class="form-control">
										<option value="<?=$ress->pro_cat?>"><?=$ress->pro_cat?></option>
										<?php
											$cat = $this->fetch->fetch_all('product_category');
											if(isset($cat)):
											foreach($cat as $pro_cat):
										?>
										<option value="<?=$pro_cat->name;?>"><?=$pro_cat->name;?></option>
										<?php endforeach; endif;?>
									</select>
							  	</div>
							</div><br>
							<div class="row">
							  	<div class="col-md-3 col-sm-4 col-xs-12" style="line-height: 2.5">
									<label>Other Category</label>
							  	</div>
								<div class="col-md-9 col-sm-8 col-xs-12" >
									<select name="other_cat" class="form-control">
										<option value="<?=$ress->other_cat?>"><?=$ress->other_cat?></option>
										<?php
											$cat = $this->fetch->fetch_all('product_category');
											if(isset($cat)):
											foreach($cat as $pro_cat):
										?>
										<option value="<?=$pro_cat->name;?>"><?=$pro_cat->name;?></option>
										<?php endforeach; endif;?>
									</select>
							  	</div>
							</div><br>
							<div class="row">
							  	<div class="col-md-3 col-sm-4 col-xs-12" style="line-height: 2.5">
									<label>Description</label>
							  	</div>
								<div class="col-md-9 col-sm-8 col-xs-12" >
									<textarea name="description" class="form-control"><?=$ress->description?></textarea>
							  	</div>
							</div><br>
							<div class="row">
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<div class="tinymce-single responsive-mg-b-30">
												<div class="alert-title">
													<label>Product Features</label>
												</div>
												<textarea id="summernote1" name="features"><?=$ress->features?></textarea>
											</div>
										</div>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
									<div class="basic-login-inner">
										<div class="form-group-inner">
											<div class="tinymce-single responsive-mg-b-30">
												<div class="alert-title">
													<label>Technical Specification</label>
												</div>
												<textarea id="summernote2" name="specification"><?=$ress->specification?></textarea>
											</div>
										</div>
									</div>
								</div>
							</div><br>
							<div class="row">
							  	<div class="col-md-3 col-sm-4 col-xs-12" style="line-height: 2.5">
									<label>User Manual</label>
							  	</div>
								<div class="col-md-3 col-sm-4 col-xs-12" style="line-height: 2.5">
									<a href="<?=base_url('assets/manual/'.$ress->user_manual)?>" target="_blank">View Previous User Manual</a>
							  	</div>
								<div class="col-md-6 col-sm-4 col-xs-12" >
									<input type="hidden" name="user_manual" value="<?=$ress->user_manual?>">
									<input type="file" name="user_manual" class="form-control" accept=".doc,.docx,application/pdf">
							  	</div>
							</div><br>
							<div class="row">
							  	<div class="col-md-3 col-sm-4 col-xs-12" style="line-height: 2.5">
									<label>Video URL</label>
							  	</div>
								<div class="col-md-9 col-sm-8 col-xs-12" >
									<input type="text" class="form-control" value="<?=$ress->video_url?>" name="video_url">
							  	</div>
							</div><br>
							<div class="row">
							  	<div class="col-md-3 col-sm-4 col-xs-12" style="line-height: 2.5">
									<label>Status</label>
							  	</div>
								<div class="col-md-9 col-sm-8 col-xs-12" style="line-height: 2.5">
									<?php $status = $ress->status;
											if($status=='1'):
									?>
									<input type="radio" value="1" name="status" id="active" checked> <label for="active">Active</label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" value="0" name="status" id="deactive"> <label for="deactive">Deactive</label>
									<?php else: ?>
									<input type="radio" value="0" name="status" id="deactive2" checked> <label for="deactive2">Deactive</label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<input type="radio" value="1" name="status" id="active2"> <label for="active2">Active</label>
									<?php endif;?>
							  	</div>
							</div><br>
							<div class="row">
								<div class="col-md-12 col-sm-12 col-xs-12" align="right">
									<button type="submit" style="border: 1px solid #00a1ff;padding: 10px 20px;background: #bcf7fd;border-radius: 5px;">SAVE</button>
								</div>
							</div><br>
							<?=form_close();?>
						</div>
					</div>
					<br>
					<div class="row">
						<div class="col-md-12 col-lg-12 col-xs-12 col-sm-12">
							<h4>PRODUCT USE CASES</h4><hr>
							<?=form_open_multipart("crud/product_case_update/{$ress->id}",["style"=>"padding: 0 30px;"]);?>
							<?php if(isset($use_cases)):
									$i = 1; $j = 1;
									foreach($use_cases as $use):
							?>
							<div class="row">
							  	<div class="col-md-4 col-sm-4 col-xs-12" style="line-height: 2.5">
									<label>Use Case Name<?=$i++;?></label><br>
									<input type="hidden" value="<?=$use->id?>" name="id[]">
									<input type="text" class="form-control" value="<?=$use->name?>" name="name[]">
							  	</div>
								<div class="col-md-5 col-sm-5 col-xs-12" style="line-height: 2.5">
									<label>Use Case Image<?=$j++;?></label>
									<input type="file" name="use_case_img[]" class="form-control" accept="image/*">
									<input type="hidden" name="use_case_img_name[]" value="<?=$use->img?>">
							  	</div>
								<div class="col-md-3 col-sm-3 col-xs-12" style="line-height: 2.5">
									<label>Uploaded Image</label><br>
									<img src="<?=base_url('assets/use_cases/'.$use->img)?>" style="width: 150px">
							  	</div>
							</div>
							<?php endforeach; endif;?>
							<br>
							<div class="row">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<button type="submit" style="border: 1px solid #00a1ff;padding: 10px 20px;background: #bcf7fd;border-radius: 5px;">SAVE</button>
								</div>
							</div><br><br>
							<?=form_close();?>
							<br>
							<h4>ADD MORE PRODUCT USE CASES</h4><hr>
							<?=form_open_multipart("crud/add_product_case/{$ress->id}",["style"=>"padding: 0 30px;"]);?>
							<div class="row">
								<div class="col-md-5 col-lg-5 col-sm-5 col-xs-5">
									<input type="text" name="use_case_name[]" class="form-control" placeholder="Enter Use Case Name">
								</div>
								<div class="col-md-5 col-lg-5 col-sm-5 col-xs-5">
									<input type="file" name="use_case_img[]" class="form-control" accept="image/*">
								</div>
							</div><br>
							<div id="TextBoxContainer"></div>
							<br>
							<div class="row">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<button type="submit" style="border: 1px solid #00a1ff;padding: 10px 20px;background: #bcf7fd;border-radius: 5px;">Add Cases</button>
									<button id="btnAdd" type="button" class="button-self" data-toggle="tooltip" data-original-title="Add More Use Cases" style="padding: 10px 20px !important;background: #025bff;border: 1px solid #061c86;border-radius: 5px;color: #fff;"><i class="fa fa-plus"></i></button>
								</div>
							</div>
							<?=form_close();?>
						</div>
					</div>
					<br><br><br>
					<div class="row">
						<div class="col-md-12 col-lg-12 col-xs-12 col-sm-12">
							<h4>PRODUCT IMAGES</h4><hr>
							<?=form_open_multipart("crud/product_image_update/{$ress->id}",["style"=>"padding: 0 30px;"]);?>
							<div class="row">
							<?php if(isset($img)):
									$i = 1; $j = 1;
									foreach($img as $pro_img):
							?>
								<div class="col-md-3 col-sm-3 col-xs-12" style="line-height: 2.5">
									<label>Product Image<?=$i++;?></label>
									<input type="hidden" value="<?=$pro_img->id?>" name="id[]">
									<input type="hidden" value="<?=$pro_img->img?>" name="pro_img2[]"><input type="file" name="pro_img[]" class="form-control" accept="image/*">
							  	</div>
								<div class="col-md-3 col-sm-3 col-xs-12" style="line-height: 2.5">
									<label>Uploaded Image</label><br>
									<img src="<?=base_url('assets/product_img/'.$pro_img->img)?>" style="width: 150px">
							  	</div>
							<?php endforeach; endif;?>
							</div>
							<br>
							<div class="row">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<button type="submit" style="border: 1px solid #00a1ff;padding: 10px 20px;background: #bcf7fd;border-radius: 5px;">SAVE</button>
								</div>
							</div><br><br>
							<?=form_close();?>
							<?=form_open_multipart("crud/product_img/{$ress->id}",["style"=>"padding: 0 30px;"]);?>
							<div class="row">
								<div class="col-md-9 col-lg-9 col-sm-9 col-xs-12">
									<label>Add More Image</label>
									<input type="file" name="pro_img[]" class="form-control" multiple accept="image/*">
								</div>
								<div class="col-md-3 col-lg-3 colsm-3 col-xs-12" style="line-height: 2"><br>
									<button type="submit" style="border: 1px solid #00a1ff;padding: 10px 20px;background: #bcf7fd;border-radius: 5px;">ADD</button>
								</div>
							</div>
							<?=form_close();?>
						</div>
					</div>
				</div>
            </div>
        </div>
	<?php include('footer.php')?>
	<script>
		$(function () {
			$("#btnAdd").bind("click", function () {
				var div = $("<span />");
				div.html(GetDynamicTextBox(""));
				$("#TextBoxContainer").append(div);
			});
			$("body").on("click", ".remove", function () {
				$(this).closest("span").remove();
			});
		});
		
		function GetDynamicTextBox(value) {
			return '<div class="row"><div class="col-md-5 col-lg-5 col-sm-5 col-xs-5"><input type="text" name="use_case_name[]" class="form-control" placeholder="Enter Use Case Name" required></div><div class="col-md-5 col-lg-5 col-sm-5 col-xs-5"><input type="file" name="use_case_img[]" class="form-control" accept="image/*"></div><div class="col-md-2 col-lg-2 col-sm-2 col-xs-2"><button type="button" class="btn btn-danger remove"><i class="fa fa-trash"></i></button></div></div>'
		}
	</script>