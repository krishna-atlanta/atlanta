<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Add Blog</title>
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
									<li><span class="bread-blod">Add Blog</span>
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
                                    <h1>Add Blog Here</h1>
                                </div>
                            </div>
							<hr>
                            <div class="sparkline8-graph">
								<div class="basic-login-form-ad">
									<?=form_open_multipart('crud/addblog');?>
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
													<?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>set_value('title')]);?>
													<span style="color: red"><?php echo form_error('title');?></span>
												</div>
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Meta Description<span style="color: red">*</span></label>
													<?=form_input(['name'=>'meta_description','class'=>'form-control','placeholder'=>'Enter Meta Description','value'=>set_value('meta_description')]);?>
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
													<?=form_input(['name'=>'heading','class'=>'form-control','placeholder'=>'Enter Blog Heading','value'=>set_value('heading')]);?>
													<?php echo form_error('heading');?>
												</div>
											</div>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Category<span style="color: red">*</span></label>
													<select class="form-control" name="category">
														<option value="">Please Select</option>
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
													<textarea class="form-control" name="short_description"><?=set_value('short_description')?></textarea>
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
													<textarea class="editor1" name="table_of_content"><?=set_value('table_of_content')?></textarea>
													<?php echo form_error('table_of_content');?>
												</div>
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Blog Description<span style="color: red">*</span></label>
													<textarea id="summernote3" name="description"><?=set_value('description')?></textarea>
													<?php echo form_error('description');?>
												</div>
											</div>
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
											<label>Image</label><br>
											<input type="file" name="img" class="form-control" accept="image/*">	
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Benefits</label>
													<textarea id="summernote4" name="benefits"><?=set_value('benefits')?></textarea>
												</div>
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Why Atlanta</label>
													<textarea id="summernote5" name="why_atlanta"><?=set_value('why_atlanta')?></textarea>
												</div>
											</div>
										</div>
									</div>
									<br><br>
									<div class="row">
										<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
											<label>Banner Images<span style="color: red">*</span></label><br>
											<input type="file" name="banner_img" class="form-control" accept="image/*" required>	
										</div>
									</div>
									<br><br>
									<div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="login-social-inner">
                                                <?= form_submit(['name'=>'submit','value'=>'Add Blog','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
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
	<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.12.1/ckeditor.js"></script>
	<script>
		/*
 * Included Jquery
 */
/*
https://drive.google.com/uc?export=view&id=1MAcF2ydw_b_9ZNhBpnw03euC1GhSULmW
*/

function createNewEditor(targetElement) {
  var element = document.createElement("textarea");
  $(element)
    .addClass(".editor1")
    .appendTo(targetElement);
  return CKEDITOR.replace(element);
}

$(document).ready(function() {
  $(".editor1").each(function(_, ckeditor) {
    CKEDITOR.replace(ckeditor);
  });

  $(".chapter-video").each(function(_, chapterVideo) {
    var chapterVideoInput = $(chapterVideo).find(".file-input");
    var chapterFileUploadName = $(chapterVideo).find(".upload-file-name");
    $(chapterVideoInput).on("change", function(e) {
      var filesLength = e.target.files.length;
      if (filesLength) {
        $(chapterFileUploadName)
          .find("span")
          .text(e.target.files[0].name);
      }
    });
  });
  $(".add-chapter-para").each(function(_, addParaBtn) {
    var addTo = $(addParaBtn).data("add-to");
    $(addParaBtn).on("click", function() {
      createNewEditor(addTo);
    });
  });
  
  $(".delete-editor").on("click", function() {
    var editorsList = Object.keys(CKEDITOR.instances);
    var editorElement = $(".editor");
    editorsList.forEach(function(_, i) {
      if (i === editorsList.length - 1) {
        CKEDITOR.instances[editorsList[i]].destroy();
        $(editorElement[i]).remove();
      }
    });
  });
});

	</script>
        