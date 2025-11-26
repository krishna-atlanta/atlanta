<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Product</title>
	<?php include('header.php')?>
	<?=link_tag('admin/texteditor/res/style.css')?>
	<?=link_tag('admin/texteditor/richtexteditor/rte_theme_default.css')?>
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
	<div class="basic-form-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="sparkline8-list mt-b-30">
                            <div class="sparkline8-hd">
                                <div class="main-sparkline8-hd">
                                    <h1>Edit Product</h1>
                                </div>
                            </div>
							<hr>
							<div class="sparkline8-graph">
								<div class="basic-login-form-ad">
									<?=form_open_multipart("crud/editproduct/{$ress->id}");?>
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
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="line-height: 2.5">
											<label>Product Name</label>
											<input type="text" class="form-control" value="<?=$ress->pro_name?>" name="pro_name">
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="line-height: 2.5">
											<label>Product Category</label>
											<select name="pro_cat" class="form-control">
												<option value="<?=$ress->pro_cat?>"><?=$this->fetch->get_username($ress->pro_cat,"product_categories","name");?></option>
												<?php
													$cat = $this->fetch->fetch_all('product_categories');
													if(isset($cat)):
													foreach($cat as $pro_cat):
												?>
												<option value="<?=$pro_cat->id;?>"><?=$pro_cat->name;?></option>
												<?php endforeach; endif;?>
											</select>
										</div>
									</div>
									<br>
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="line-height: 2.5">
											<label>Product Technology</label>
											<select name="pro_tech" class="form-control">
												<?php if($ress->pro_tech=="2G"):?>
												<option value="<?=$ress->pro_tech?>" selected><?=$ress->pro_tech?></option>
												<option value="4G">4G</option>
												<option value="NA">NA</option>

												<?php elseif($ress->pro_tech=="4G"):?>
												<option value="2G">2G</option>
												<option value="<?=$ress->pro_tech?>" selected><?=$ress->pro_tech?></option>
												<option value="NA">NA</option>

												<?php else:?>
												<option value="2G">2G</option>
												<option value="4G">4G</option>
												<option value="<?=$ress->pro_tech?>" selected><?=$ress->pro_tech?></option>
												<?php endif;?>
											</select>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="line-height: 2.5">
											<label>Product Category Type</label>
											<input type="text" class="form-control" value="<?=$ress->type?>" name="type">
										</div>
									</div>
									<br>
									<div class="row">
										<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Description</label>
													<textarea class="form-control" name="description"><?=$ress->description?></textarea>
												</div>
											</div>
										</div>
									</div><br>
									
									<div class="row">
										<div class="col-md-4 col-lg-4 col-sm-4 col-xs-6">
											<label>Brochure (Only PDF) <a href="<?=base_url('assets/brochure/'.$ress->brochure)?>" target="_blank">View Brochure</a></label><br>
											<input type="file" name="brochure" class="form-control" accept="application/pdf">
											<input type="hidden" name="brochure_value" value="<?=$ress->brochure?>">
										</div>
										<div class="col-md-4 col-lg-4 col-sm-4 col-xs-6">
											<label>User Manual (Only PDF) <a href="<?=base_url('assets/manual/'.$ress->user_manual)?>" target="_blank">View User Manual</a></label><br>
											<input type="file" name="user_manual" class="form-control" accept="application/pdf">
											<input type="hidden" name="usermanual_value" value="<?=$ress->user_manual?>">
										</div>
										<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
											<label>Wiring Scheme (Only PDF) <a href="<?=base_url('assets/wiring/'.$ress->wiring_scheme)?>" target="_blank">View Wiring Scheme</a></label><br>
											<input type="hidden" name="wiring_upload" value="<?=$ress->wiring_scheme?>">
											<input type="file" name="wiring" class="form-control" accept="application/pdf">
										</div>
										<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
											<label>Driver <a href="<?=base_url('assets/driver/'.$ress->driver)?>" target="_blank">View Driver</a></label><br>
											<input type="hidden" name="driver_upload" value="<?=$ress->driver?>">
											<input type="file" name="driver" class="form-control" accept="application/zip">
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-md-3 col-lg-3 col-sm-3 col-xs-12">
											<label>Product Main Image</label><br>
											<input type="file" name="main_img" class="form-control" multiple accept="image/*">	
										</div>
										<div class="col-md-2 col-lg-2 col-sm-2 col-xs-12">
											<img src="<?=base_url('assets/product_img/'.$ress->image)?>" style="width: 100px">
											<input type="hidden" name="main_img_value" value="<?=$ress->image?>">	
										</div>
										<div class="col-md-2 col-lg-2 col-sm-2 col-xs-12">
											<label>Product Other Images <br><?php if(count($img)){?>
											( <a onClick="showHideDiv('proImg')">Edit Product Images Click Here</a> )
											<?php } else{ }?></label><br>
											<div id="proImg" style="display: none">
											<?php if(isset($img)):
													$i = 1; $j = 1;
													foreach($img as $pro_img):
											?>
											<div class="row">
												<div class="col-md-6 col-sm-6 col-xs-12" style="line-height: 2.5">
													<label>Product Image<?=$i++;?></label><br>
													<input type="hidden" value="<?=$pro_img->id?>" name="pro_img_id[]">
													<input type="hidden" value="<?=$pro_img->pro_img?>" name="pro_img2[]">
													<input type="file" name="pro_img[]" class="form-control" accept="image/*">
												</div>
												<div class="col-md-6 col-sm-6 col-xs-12" style="line-height: 2.5">
													<label>Uploaded Images</label><br>
													<img src="<?=base_url('assets/product_img/'.$pro_img->pro_img)?>" style="width: 80px">
												</div>
											</div>
											<?php endforeach; endif;?>
											</div>
										</div>
										
										<div class="col-md-3 col-lg-3 col-sm-3 col-xs-12">
											<label>Add More Images</label>
											<input type="file" name="add_pro_img[]" class="form-control" multiple accept="image/*">
										</div>
										
										<div class="col-md-2 col-lg-2 col-sm-2 col-xs-12">
											<label>Position</label><br>
											<input type="text" name="position" class="form-control" placeholder="<?=$this->fetch->last_id("products","position");?>" value="<?=$ress->position?>">	
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<label>Video Url</label><br>
											<input type="text" name="video_url" class="form-control" value="<?=set_value('video_url')?>" placeholder="Youtube video url">
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
											<label>Global</label>
											<select class="form-control" name="global">
												<?php 
													$global = $this->fetch->fetch_multiple_groupby("product_specification","product_id",$ress->id,"status","1","product_id");
												   
												   if(isset($global)){
													   foreach($global as $glob){
														if($glob->globally=='1'):
												?>
												<option value="1">Yes</option>
												<option value="0">No</option>
												<?php else: ?>
												<option value="0">No</option>
												<option value="1">Yes</option>
												<?php endif; }
												   } else{ }?>
											</select>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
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
									
									<br><hr><br>
									
									<!----Feature start---->
									<div class="row">
										<div class="col-md-12">
											<h4>Product Features 
												<?php if(count($features)){?>
												( <a onClick="showHideDiv2('divMsg2')">Edit Product Features Click Here</a> )
												<?php } else{ }?>
											</h4>
										</div>
									</div>
									<div id="divMsg2" style="display: none">
										<?php if(isset($features)):
												$i = 1; $j = 1;
												foreach($features as $feature):
										?><br>
										<div class="row">
											<div class="col-md-3 col-sm-3 col-xs-12">
												<label><?=$i++;?>. Feature Name</label><br>
												<input type="hidden" name="feature_id[]" value="<?=$feature->id?>">
												<input type="text" name="feature_name[]" class="form-control" placeholder="Enter Feature Name" value="<?=$feature->feature_name?>">
											</div>
											<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
												<label>Feature Description</label>
												<textarea name="feature_descriptions[]" class="form-control"><?=$feature->feature_description?></textarea>
											</div>
											<div class="col-md-3 col-lg-3 col-sm-3 col-xs-6">
												<label>Feature Image</label>
												<input type="file" name="fimage[]" class="form-control" accept="image/*">
											</div>	
											<div class="col-md-2 col-lg-2 col-sm-2">
												<img src="<?=base_url('assets/product_feature/'.$feature->image)?>">
												<input type="hidden" name="image_value[]" value="<?=$feature->image?>">
											</div>
											<div class="col-md-1 col-lg-1">
												<?=anchor("crud/delete_feature/{$feature->id}/{$ress->id}","<i class='fas fa-trash text-danger'></i>");?>
											</div>
										</div>
										<?php endforeach; endif;?>
									</div>
									<div id="TextBoxContainer2"></div><br>
									<button id="btnAdd2" type="button" data-toggle="tooltip" data-original-title="Add More Features" style="border: none;padding: 10px;background: #262647;color: #fff;"><i class="fa fa-plus"></i> Add More Features</button>
									<!---Feature end----->
									
									<br><br><hr><br>
									<div class="row">
										<div class="col-md-12">
											<h4>PRODUCT SPECIFICATION 
												<?php if(count($spec)){?>
												( <a onClick="showHideDiv('divMsg')">Edit Product Specification</a> )
												<?php } else{ }?>
											</h4>
										</div>
									</div>
									<div id="divMsg" style="display: none">
									<?php if(isset($spec)):
											$i = 1; $j = 1;
											foreach($spec as $specs):
									?><br>
									<div class="row">
										<div class="col-md-3 col-sm-3 col-xs-12">
											<label><?=$i++;?>. Specification Category</label><br>
											<input type="hidden" value="<?=$specs->id?>" name="specs_id[]">
											<select class="form-control" name="spec_cat_id[]">
												<option value="<?=$specs->spec_id;?>"><?=$this->fetch->get_username($specs->spec_id,"specification_category","name");?></option>
												<?php
													$spec_cat = $this->fetch->fetch_all('specification_category');
													if(isset($spec_cat)):
													foreach($spec_cat as $spec_cats):
												?>
												<option value="<?=$spec_cats->id;?>"><?=$spec_cats->name;?></option>
												<?php endforeach; endif;?>
											</select>
										</div>
										<div class="col-md-4 col-sm-4 col-xs-12">
											<label>Specification Name</label>
											<input type="text" class="form-control" name="specs_name[]" value="<?=$specs->name?>">
										</div>
										<div class="col-md-4 col-sm-4 col-xs-12">
											<label>Specification Value</label><br>
											<input type="text" class="form-control" name="specs_value[]" value="<?=$specs->value?>">
										</div>
										<div class="col-md-1 col-lg-1">
											<?=anchor("crud/delete_specification/{$specs->id}/{$ress->id}","<i class='fas fa-trash text-danger'></i>");?>
										</div>
									</div>
									<?php endforeach; endif;?>
									</div>
									<br>
									<div id="TextBoxContainer"></div>
									<div class="row">
										<div class="col-md-12 col-sm-12 col-xs-12">
											<button id="btnAdd" type="button" class="button-self" data-toggle="tooltip" data-original-title="Add More Specifications" style="border: none;padding: 10px;background: #262647;color: #fff;"><i class="fa fa-plus"></i> Add More Specifications</button>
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
						</div>
					</div>
				</div>
            </div>
        </div>
	<?php include('footer.php')?>
	<script type="text/javascript" src="<?=base_url('admin/texteditor/richtexteditor/rte.js')?>"></script>
	<script>RTE_DefaultConfig.url_base='<?=base_url("admin/texteditor/richtexteditor")?>'</script>
	<script type="text/javascript" src="<?=base_url('admin/texteditor/richtexteditor/plugins/all_plugins.js')?>"></script>
	
	<script>
		var editor1 = new RichTextEditor("#div_editor1");
	</script>
	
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
			return '<div class="row"><div class="col-md-3 col-lg-3 col-sm-3 col-xs-12"><label>Specification Category</label><select class="form-control" name="spec_id[]"><option value="">Please Select Specification Category</option><?php $spec_cat = $this->fetch->fetch_all('specification_category'); if(isset($spec_cat)): foreach($spec_cat as $spec_cats): ?><option value="<?=$spec_cats->id;?>"><?=$spec_cats->name;?></option><?php endforeach; endif;?></select></div><div class="col-md-3 col-lg-3 col-sm-3 col-xs-12"><label>Specification Name</label><input type="text" name="spec_name[]" class="form-control" placeholder="Enter Specification Name"></div><div class="col-md-3 col-lg-3 col-sm-3 col-xs-12"><label>Specification Value</label><input type="text" name="spec_value[]" class="form-control" placeholder="Enter Specification Value"></div><div class="col-md-2 col-lg-2 col-sm-2 col-xs-2"><br><button type="button" class="btn btn-danger remove"><i class="fa fa-trash"></i></button></div></div><br>'
		}
		
		//feature
		$(function () {
			$("#btnAdd2").bind("click", function () {
				var div = $("<span />");
				div.html(GetDynamicTextBox2(""));
				$("#TextBoxContainer2").append(div);
			});
			$("body").on("click", ".remove2", function () {
				$(this).closest("span").remove();
			});
		});
		
		function GetDynamicTextBox2(value) {
			return '<br><div class="row"><div class="col-md-3 col-lg-3 col-sm-3 col-xs-3"><label>Feature Name</label><input type="text" name="feature_names[]" class="form-control" placeholder="Enter Feature Name"></div><div class="col-md-3 col-lg-3 col-sm-3 col-xs-3"><label>Feature Description</label><input type="text" name="feature_description[]" class="form-control" placeholder="Enter Feature Short Description" onclick="myFunction()"></div><div class="col-md-3 col-lg-3 col-sm-3 col-xs-6"><label>Feature Image</label><input type="file" name="feature_image[]" class="form-control"></div>	<div class="col-md-2 col-lg-2 col-sm-2 col-xs-2"><br><button type="button" class="btn btn-danger remove2"><i class="fa fa-trash"></i></button></div></div><br>'
		}
	</script>
	
	<script>
		 function showHideDiv(ele) {
			var srcElement = document.getElementById(ele);
			if (srcElement != null) {
				if (srcElement.style.display == "block") {
					srcElement.style.display = 'none';
				}
				else {
					srcElement.style.display = 'block';
				}
				return false;
			}
		}
		
		
		//feature
		function showHideDiv2(ele2) {
			var srcElement2 = document.getElementById(ele2);
			if (srcElement2 != null) {
				if (srcElement2.style.display == "block") {
					srcElement2.style.display = 'none';
				}
				else {
					srcElement2.style.display = 'block';
				}
				return false;
			}
		}
		
		$(document).ready(function() {
  $('#summernote').summernote();
});
	</script>
	<script src="https://code.jquery.com/jquery-2.2.1.min.js"></script>
	<script src="https://itsjavi.com/fontawesome-iconpicker/dist/js/fontawesome-iconpicker.js"></script>
	<script>
		$('.icp-auto').iconpicker();
		
		function myFunction(){
			$('.icp-auto').iconpicker();
		}
	</script>