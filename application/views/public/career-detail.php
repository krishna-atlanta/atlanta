<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<?php include("header.php")?>
		
		<section class="product_banner  pt-50 pb-50">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-md-12">
						<h2 class="self-h2"><?=$careers->job_position?></h2>
						<p><i class="fas fa-map-marker-alt"></i> <?=$careers->location?></p>
						<p class="product_description">
							No. Of Openings: <?=$careers->openings?><br>
							Work Experience: <?=$careers->work_experience?><br>
							Qualification: <?=$careers->qualification?>
						</p>
						<h4>Roles &amp; Responsibility</h4>
						<?=$careers->roles?><br>
						
						<h4>Requirements</h4>
						<?=$careers->requirements?>
						<br>
						<a href="javascript:;" class="product-btn hidden-lg hidden-md edit"  data-toggle="modal" data-target=".edits" data-name="<?=$careers->job_position?>" >Apply Now</a>
					</div>
				</div>
			</div>
		</section>

       <?php include("footer.php")?>
		<script>
		$(document).ready(function(){
			$(document).on('click', '.edit', function(){   
				var name = $(this).data('name');   
				$('.edits').modal('show'); 
				$('input#name').val(name);  
			});
			
			$(".close").click(function(){
            $(".modal").modal('hide');
        });
		});
	 </script>
	
	<!-- Edit Modal-->
    <div class="modal fade edits" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <center>
						<h4 class="modal-title" id="myModalLabel">Apply Online</h4>
					</center>
					<span>Note: <span style="color: red">*</span> fields are mandatory</span>
                </div>
					<?=form_open_multipart("email_send/sendCareer")?>
                		<div class="modal-body">
							<div class="container-fluid">
								<div class="row">
									<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
										<label><strong>Apply For</strong></label>
										<input type="text" class="form-control" id="name" name="job_position">
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>First Name<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="fname" placeholder="First Name" required>
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Last Name<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="lname" placeholder="Last Name" required>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Email<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="email" placeholder="Email Address" required>
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Contact Number<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="contact" placeholder="Contact Number" required>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Highest Qualification<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="qualification" placeholder="Highest Qualification" required>
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Experience<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="experience" placeholder="Experience" required>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
										<label><strong>Write Something about yourself<span style="color: red">*</span></strong></label>
										<textarea class="form-control" name="description" required></textarea>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
										<label><strong>Upload Resume (Only doc & PDF)<span style="color: red">*</span></strong></label>
										<input type="file" class="form-control" accept=".doc,.docx,application/msword,application/pdf" name="resume" required>
									</div>
								</div>
							</div>
						</div>
						<br>
						<div class="g-recaptcha" data-sitekey="6LcmqdgrAAAAAGlNj0UTxEbdUr6PONu_iiPFrXLw"></div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Cancel</button>

							<button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-send"></span> </i> Apply</button>
						</div>
				<?=form_close()?>
            </div>
        </div>
    </div>
<!-- /.modal -->