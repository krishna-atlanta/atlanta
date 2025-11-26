<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Add Wiki Category</title>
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
									<li><span class="bread-blod">Add Wiki Category</span>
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
                                    <h1>Add Wiki Category Here</h1>
                                </div>
                            </div>
							<hr>
                            <div class="sparkline8-graph">
								<div class="basic-login-form-ad">
									<?=form_open_multipart('crud/addwikicategory');?>
									<div class="row">
<!--
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Select Product<span style="color: red">*</span></label>
													<select class="form-control" name="product" required>
														<option value="">Select Product</option>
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
-->
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="basic-login-inner">
												<div class="form-group-inner">
													<label>Wiki Category Name<span style="color: red">*</span></label>
													<?=form_input(['name'=>'name','class'=>'form-control','placeholder'=>'Enter Wiki Category Name','value'=>set_value('name')]);?>
												</div>
											</div>
										</div>
									</div>
									<br><br>
									<div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="login-social-inner">
                                                <?= form_submit(['name'=>'submit','value'=>'Add Wiki Category','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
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
        