<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Edit Product</title>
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
									<li><span class="bread-blod">Edit Product</span>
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
                                    <h1>Edit Product Here</h1>
                                </div>
                            </div>
							<hr>
                            <div class="sparkline8-graph">
                                <div class="basic-login-form-ad">
                                    <?=form_open_multipart("crud/editproduct/{$ress->id}");?>
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Product Name<span style="color: red">*</span></label>
													<?=form_input(['name'=>'name','class'=>'form-control','value'=>$ress->name]);?>
													<span style="color: red"><?php echo form_error('name');?></span>
												</div>
												<div class="form-group-inner">
													<label>Product Discounted Price(if Any)</label>
													<?=form_input(['name'=>'discount','class'=>'form-control','value'=>$ress->discount]);?>
												</div>
											</div>
										</div>
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Product Price<span style="color: red">*</span></label>
														<?=form_input(['name'=>'price','class'=>'form-control','value'=>$ress->price]);?>
														<span style="color: red"><?php echo form_error('price');?></span>
													</div>
													<div class="form-group-inner">
														<label>Cash On Delivery</label><br>
														<div class="i-checks pull-left">
															<?php $cod=$ress->cod;
																	if($cod=='Yes'):
															?>
                                                         	<label class="">
																<div class="iradio_square-green checked" style="position: relative;">
																	<input type="radio" checked="" value="Yes" name="cod" style="position: absolute; opacity: 0;">
																	<ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
																</div> 
																<i></i> Yes </label>
															<?php else:?>
															<label class="">
																<div class="iradio_square-green" style="position: relative;">
																	<input type="radio" value="Yes" name="cod" style="position: absolute; opacity: 0;">
																	<ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
																</div> 
																<i></i> Yes </label>
															<?php endif;
																  if($cod=='No'):
															?>
															&nbsp;&nbsp;&nbsp;
															<label class="">
																<div class="iradio_square-green checked" style="position: relative;">
																	<input type="radio" value="No"  checked="" name="cod" style="position: absolute; opacity: 0;">
																	<ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
																</div> 
																<i></i> No </label>
															<?php else: ?>
															&nbsp;&nbsp;&nbsp;
															<label class="">
																<div class="iradio_square-green" style="position: relative;">
																	<input type="radio" value="No" name="cod" style="position: absolute; opacity: 0;">
																	<ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
																</div> 
																<i></i> No </label>
															<?php endif;?>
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
														<label>Shipping Charge(if Any)</label>
														<?=form_input(['name'=>'shipping','class'=>'form-control','value'=>$ress->shipping]);?>
													</div>
													<div class="form-group-inner">
														<div class="tinymce-single responsive-mg-b-30">
															<div class="alert-title">
																<label>Product Description</label>
															</div>
															<textarea id="summernote1" name="description"><?=$ress->description?></textarea>
														</div>
													</div>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Product Delivered Time</label>
														<?=form_input(['name'=>'delivered','class'=>'form-control','value'=>$ress->delivered]);?>
													</div>
													<div class="form-group-inner">
														<div class="tinymce-single responsive-mg-b-30">
															<div class="alert-title">
																<label>How To Use</label>
															</div>
															<textarea id="summernote2" name="howtouse"><?=$ress->howtouse?></textarea>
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
														<div class="tinymce-single responsive-mg-b-30">
															<div class="alert-title">
																<label>Ingredients</label>
															</div>
															<textarea id="summernote3" name="ingredients"><?=$ress->ingredients?></textarea>
														</div>
													</div>
													
												</div>
												<br><br>
												<div class="form-group">
													<label>Status</label>
													<select name="status" class="form-control">
														<?php if($ress->status=='1'): ?>
														<option value="1">Active</option>
														<?php else:?>
														<option value="0">Deactive</option>
														<?php endif;
															if($ress->status=='0'):
														?>
														<option value="1">Active</option>
														<?php else:?>
														<option value="0">Deactive</option>
														
														<?php endif;?>
														
													</select>
												</div>
											</div>
											<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
												<div class="form-group-inner">
													<label>Product Images (Image should be less than 2MB)</label><br><br>
													<div class="file-upload-inner ts-forms">
														<div class="row">
															<div class="col-md-8">
																<div class="input prepend-small-btn">
																	<div class="file-button">
																		Browse
																		<input type="file" name='img1' onchange="document.getElementById('prepend-small-btn').value = this.value;">
																	</div>
																	<input type="text" id="prepend-small-btn" placeholder="no file selected">
																</div>
															</div>
															<div class="col-md-4">
																<img src="<?=base_url('assets/product/'.$ress->img1)?>" style="width:100px; height: 100px">
															</div>
														</div>
														
														<div class="row">
															<div class="col-md-8">
																<div class="input prepend-small-btn">
																	<div class="file-button">
																		Browse
																		<input type="file" name='img2' onchange="document.getElementById('prepend-small-btn1').value = this.value;">
																	</div>
																	<input type="text" id="prepend-small-btn1" placeholder="no file selected">
																</div>
															</div>
															<div class="col-md-4">
																<img src="<?=base_url('assets/product/'.$ress->img2)?>" style="width:100px; height: 100px">
															</div>
														</div>
														
														<div class="row">
															<div class="col-md-8">
																<div class="input prepend-small-btn">
																	<div class="file-button">
																		Browse
																		<input type="file" name='img3' onchange="document.getElementById('prepend-small-btn2').value = this.value;">
																	</div>
																	<input type="text" id="prepend-small-btn2" placeholder="no file selected">
																</div>
															</div>
															<div class="col-md-4">
																<img src="<?=base_url('assets/product/'.$ress->img3)?>" style="width:100px; height: 100px">
															</div>
														</div>
														
														<div class="row">
															<div class="col-md-8">
																<div class="input prepend-small-btn">
																	<div class="file-button">
																		Browse
																		<input type="file" name='img4' onchange="document.getElementById('prepend-small-btn3').value = this.value;">
																	</div>
																	<input type="text" id="prepend-small-btn3" placeholder="no file selected">
																</div>
															</div>
															<div class="col-md-4">
																<img src="<?=base_url('assets/product/'.$ress->img4)?>" style="width:100px; height: 100px">
															</div>
														</div>
														
														<div class="row">
															<div class="col-md-8">
																<div class="input prepend-small-btn">
																	<div class="file-button">
																		Browse
																		<input type="file" name='img5' onchange="document.getElementById('prepend-small-btn4').value = this.value;">
																	</div>
																	<input type="text" id="prepend-small-btn4" placeholder="no file selected">
																</div>
															</div>
															<div class="col-md-4">
																<img src="<?=base_url('assets/product/'.$ress->img5)?>" style="width:100px; height: 100px">
															</div>
														</div>
													</div>
												</div>
											</div>
											
											<!--product image default value--->
											<input type="hidden" name="image1" value="<?=$ress->img1?>">
											<input type="hidden" name="image2" value="<?=$ress->img2?>">
											<input type="hidden" name="image3" value="<?=$ress->img3?>">
											<input type="hidden" name="image4" value="<?=$ress->img4?>"><input type="hidden" name="image5" value="<?=$ress->img5?>">
 										</div>
										<br>
										<div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="login-social-inner">
                                                <?= form_submit(['name'=>'submit','value'=>'Update Product','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
												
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