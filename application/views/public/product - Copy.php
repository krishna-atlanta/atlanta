<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title><?=$pro->title?></title>
		<meta description="<?=$pro->meta_description?>">
		<?=link_tag("assets/css/render.css")?>
		<script src="https://cdn.jsdelivr.net/npm/@mladenilic/threesixty.js/dist/threesixty.js"></script>
		<?php include("header.php")?>
		<style>
			.banner-btn .default-btn {
				color: #222;
				border: 1px solid #222;
				background: transparent;
			}
		</style>
		<div class="banner-four-area product-detail-area pt-50 pb-50">
			<div class="container">
				<div class="row  align-items-center justify-content-center">
					<div class="col-lg-5">
						<div class="banner-four-content">
							<div class="heading-title">
								<h2 style="text-align: left;"><?=$pro->pro_name?></h2>
							</div>
							<p><?=$pro->description?></p>
							<div class="banner-btn">
								<a href="javascript:;" class="default-btn btn-bg-two border-radius-50 edit" data-toggle="modal" data-target=".edits">Get Quotation <i class="fas fa-chevron-right"></i></a>
								
								<?php if(!empty($pro->video_url)){ ?>
								<a href="javascript:;" class="play-btn popup-btn ml-20 video" data-toggle="modal" data-target=".videos">
									<i class="fas fa-play"></i>
									<h3 style="color: transparent;">.</h3>
								</a>
								<?php } else{ }?>
							</div>
						</div>
					</div>
					<div class="col-lg-1"></div>
					<div class="col-lg-6">
						<div class="carousel slide" data-bs-ride="carousel" id="carousel-1">
							<div class="carousel-inner" role="listbox">
								<div class="carousel-item active">
									<img src="<?=base_url('assets/product_img/'.$pro->image)?>" itemprop="thumbnail" alt="" class="w-100 d-block" />
								</div>
								<?php
									$pic = $this->fetch->fetch_detail('pro_image','pro_id',$pro->id);
										 if(isset($pic)):
										 foreach($pic as $pics):
								?>
								<div class="carousel-item">
									<img src="<?=base_url('assets/product_img/'.$pics->pro_img)?>" itemprop="thumbnail" class="w-100 d-block" alt="" />
								</div>
								<?php endforeach; endif;?>
							</div>
							<div>
								<button class="carousel-control-prev" href="#carousel-1" role="button" data-bs-slide="prev">
									<span class="carousel-control-prev-icon"></span>
									<span class="sr-only">Previous</span>
							 </button>
								<button class="carousel-control-next" href="#carousel-1" role="button" data-bs-slide="next">
									<span class="carousel-control-next-icon"></span>
									<span class="sr-only">Next</span>
							</button>
							</div>
							<ol class="carousel-indicators">
								<li data-bs-target="#carousel-1" data-bs-slide-to="0" class="active"></li>
								<li data-bs-target="#carousel-1" data-bs-slide-to="1"></li>
								<li data-bs-target="#carousel-1" data-bs-slide-to="2"></li>
							</ol>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="wrapper">
  <h1>ThreeSixty.js</h1>
  <p>Drag, use keyboard arrows (&larr; & &rarr;) or click to rotate image.</p>
  <p>
    <a class="g-hub" href="https://github.com/mladenilic/threesixty" target="_blank">Check out ThreeSixty.js on Github</a>
  </p>
	<div id="threesixty"></div>
  <div class="buttons-wrapper">
    <button class="button" id="prev">Prev</button>
    spin
	  <button class="button" id="next">Next</button>
  </div>
</div>
		<script>
			const threesixty = new ThreeSixty(document.getElementById('threesixty'), {
  image: 'https://atlantasys.com/assets/img/render-1.png',
  width: 320,
  height: 320,
  count: 31,
  perRow: 4,
  speed: 1000,
  prev: document.getElementById('prev'),
  next: document.getElementById('next')
});

threesixty.play();
		</script>
		
		<!-- Import the component -->

<!--
<model-viewer
  id="mv-shark"
   src="https://www.atlantasys.com/assets/img/L-100_horizontal.glb"
  camera-controls
></model-viewer>
-->
		<model-viewer src="https://www.atlantasys.com/assets/img/L-100_horizontal.glb"
              ios-src="https://modelviewer.dev/shared-assets/models/Astronaut.usdz"
              alt="A 3D model of an astronaut"
              ar
              auto-rotate
              camera-controls></model-viewer>
		
		<div class="about-area pb-50 pt-50">
            <div class="container">
				<div class="heading-title">
					<h2>Features</h2>
				</div>
				<div class="row align-items-center justify-content-center">
					<?php
						$feat = $this->fetch->fetch_multiple_detail("product_feature","pro_id",$pro->id,"status","1");
						if(isset($feat)){
							foreach($feat as $fea){
					?>
					<div class="col-md-6 pt-50">
						<div class="feature_bx">
							<div class="row align-items-center">
								<div class="col-md-5">
									<img src="<?=base_url('assets/product_feature/'.$fea->image)?>">
								</div>
								<div class="col-md-7">
									<h2 class="feature-h2"><?=$fea->feature_name;?></h2>
									<p><?=$fea->feature_description;?></p>
								</div>
							</div>
						</div>
					</div>
					<?php }}?>
				</div>
            </div>
        </div>
		
		
		<div class="faq-area pt-50 pb-50">
			<div class="container">
				<div class="heading-title">
					<h2>Product Specifications</h2>
				</div>
				<div align="right">
					<button id="collapseAll" onclick="toggleAllAccordions()" class="btn btn-primary mb-3">
					Show all
				</button>
				</div>
		<div class="accordion" id="accordionExample">
			<?php
				$spec = $this->fetch->fetch_multiple_groupby("product_specification","product_id",$pro->id,"status","1","spec_id");
				if(isset($spec)){
					foreach($spec as $s){
			?>
			<div class="accordion-item">
				<h2 class="accordion-header" id="heading<?=$s->id?>">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?=$s->id?>" aria-expanded="false">
						<?=$this->fetch->get_username($s->spec_id,"specification_category","name");?>
					</button>
				</h2>
				<div id="collapse<?=$s->id?>" class="accordion-collapse collapse" aria-labelledby="headingTwo">
					<div class="accordion-body">
						<div class="row align-items-center justify-content-center">
							<div class="col-md-7">
								<table class="table">
									<?php
										$specs = $this->fetch->fetch_multiple_detail("product_specification","spec_id",$s->spec_id,"product_id",$pro->id);
										if(isset($specs)){
											foreach($specs as $ss){
									?>
									<tr>
										<td><?=$ss->name;?></td>
										<td><?=$ss->value;?></td>
									</tr>
									<?php }}?>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php }}?>
		</div>
		</div>
		</div>

		
		<div class="service-area pb-50">
			<div class="container">
				<div class="row align-items-center justify-content-center">
					<?php
						if($pro->brochure!="Null"){ 
					?>
					<div class="col-md-4 pt-50">
						<a href="<?=$pro->brochure?>" download>
							<div class="download_bx">
								<h4><i class="far fa-arrow-to-bottom"></i> <span>Download Brochure</span></h4>
								<p>Download the latest brochure necessary for this device</p>
							</div>
						</a>
					</div>
					<?php } else{ } if($pro->user_manual!="Null"){ ?>
					<div class="col-md-4 pt-50">
						<a href="<?=$pro->user_manual?>" download>
							<div class="download_bx">
								<h4><i class="far fa-arrow-to-bottom"></i> <span>Download User Manual</span></h4>
								<p>Download the latest user manual necessary for this device</p>
							</div>
						</a>
					</div>
					<?php } else{ } if($pro->wiring_scheme!="Null"){ ?>
					<div class="col-md-4 pt-50">
						<a href="<?=$pro->wiring_scheme?>" download>
							<div class="download_bx">
								<h4><i class="far fa-arrow-to-bottom"></i> <span>Download Wiring Scheme</span></h4>
								<p>Download the latest Wiring Scheme necessary for this device</p>
							</div>
						</a>
					</div>
					<?php } else{ }?>
				</div>
			</div>
		</div>
		
		<div class="service-area pt-50">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12" style="padding-right: 0;padding-left: 0">
						<div class="tab">
							<button class="tablinks" onclick="openCity(event, 'fotaweb')" id="defaultOpen">Fota Web<br><p>Solution for managing devices remotely</p></button>
							<button class="tablinks" onclick="openCity(event, 'tct')">CA<br><p>Config App</p></button>
						</div>
						
						<div id="fotaweb" class="tabcontent">
							<div class="row">
								<div class="col-md-6">
									<h3>Fota Web</h3>
									<p>A sophisticated solution for remotely managing devices, featuring a multi-tiered account structure. Establish intelligent groups and schedules to automate firmware and configuration updates.</p>
									<?=anchor("#","Know More")?>
								</div>
								<div class="col-md-6">
									<img src="https://teltonika-gps.com/cdn/extras/9006/fota-web-840xAuto.webp" style="width: 100%">
								</div>
							</div>
						</div>
						<div id="tct" class="tabcontent">
							<div class="row">
								<div class="col-md-6">
									<h3>Config App</h3>
									<p>A cutting-edge device configuration solution equipped with automated software updates. Optimize device usage by leveraging tooltips and a device wizard for helpful guidance, accelerating the configuration process with search and filters.</p>
									<?=anchor("#","Know More")?>
								</div>
								<div class="col-md-6">
									<img src="https://teltonika-gps.com/cdn/products/2022/12/63a2c2cd31b104-40860971/tct-telematics-configuration-tool.png" style="width: 100%">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
	<script>
		$(document).ready(function(){
			$(document).on('click', '.edit', function(){    
				$('.edits').modal('show'); 
			});

			$(".close").click(function(){
				$(".modal").modal('hide');
			});
		});
	</script>
	<div class="modal fade edits" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="max-width: 700px;">
		<div class="modal-content" style="padding: 10px 25px">
			<p align="right" style="margin-bottom: 0">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="border: none;font-size: 26px;">&times;</button></p>
			<div class="heading-title">
				<h2 style="text-align: left;">Get Quotation</h2>
			</div>
			<span>Note: <span style="color: red">*</span> fields are mandatory</span><br>
			<?=form_open("Email_send/quotation_send")?>
				<div class="row">
					<div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
						<div class="form-group">
							<span class="has-float-label">
							<label for="full_name">Full Name<span class="text-danger">*</span></label>
							<input type="text" required id="full_name" class="form-control" name="full_name" placeholder="Enter Full Name" onkeyup="validate_name(this.id,this.value)">
							</span>
							<span id="full_name_err" style="color: #FF3333"><small></small></span>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
						<div class="form-group">
							<span class="has-float-label">
							<label for="mobile_no">Mobile Number<span class="text-danger">*</span></label>
							<input type="text" required id="mobile_no" class="form-control" name="mobile_no" placeholder="Enter Mobile No." onkeyup="validate_digit(this.id,this.value)">
							</span>
							<span id="mobile_no_err" style="color: #FF3333"><small></small></span>
						</div>
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
						<div class="form-group">
							<span class="has-float-label">
							<label for="email">Email Address<span class="text-danger">*</span></label>
							<input type="text" required id="email" class="form-control" name="email" placeholder="Enter Email Address" onkeyup="validate_email(this.id,this.value)">
							</span>
							<span id="email_err" style="color: #FF3333"><small></small></span>
						</div>
					</div>
					<div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
						<div class="form-group">
							<span class="has-float-label">
							<label for="location">Location<span class="text-danger">*</span></label>
							<input type="text" required id="location" class="form-control" name="location" placeholder="Enter Location">
							</span>
						</div>
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<div class="form-group">
							<span class="has-float-label">
							<label for="company_name">Company Name</label>
							<input type="text" id="company_name" class="form-control" name="company_name" placeholder="Enter Company Name">
							</span>
						</div>
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<div class="form-group">
							<span class="has-float-label">
							<label for="message">Message<span class="text-danger">*</span></label>
							<textarea id="message" class="form-control" name="message" placeholder="Enter Message"></textarea>
							</span>
						</div>
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-md-12">
						<input type="hidden" name="product_name" value="<?=$pro->pro_name?>">
						 <input type="hidden" name="pro_id" value="<?=$pro->id?>">
						<input type="checkbox" id="privacy" required> <label for="privacy">I agree to share my personal data in accordance with the <a href="" target="_blank">Privacy Policy</a></label><br><br>
						<button type="submit" class="btn btn-primary">Submit</button>
					</div>
				</div><br>
			</form>
		</div>
	</div>
</div>
	
	
	<!--Video Modal-->
	<script>
		$(document).ready(function(){
			$(document).on('click', '.video', function(){    
				$('.videos').modal('show'); 
			});

			$(".close").click(function(){
				$(".modal").modal('hide');
			});
		});
	</script>
		<div class="modal fade videos" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 800px;">
            <div class="modal-content" style="padding: 0px">
				<iframe width="100%" height="500px" src="<?=$pro->video_url?>?autoplay=1"></iframe>
            </div>
        </div>
    </div>
	
	<!--specification---->
	<script>
		function toggleAllAccordions() {
  var button = document.getElementById("collapseAll");
  var accordionHeaders = document.querySelectorAll(".accordion-header button");
  var accordionCollapses = document.querySelectorAll(".accordion-collapse");

  var isCollapsed = Array.from(accordionHeaders).some(function (header) {
    return !header.classList.contains("collapsed");
  });

  if (isCollapsed) {
    console.log("isCollapsed");
    button.innerHTML = "Show all";
    accordionHeaders.forEach(function (header) {
      header.classList.add("collapsed");
    });
    accordionCollapses.forEach(function (collapse) {
      collapse.classList.remove("show");
    });
  } else {
    button.innerHTML = "Close all";
    accordionHeaders.forEach(function (header) {
      header.classList.remove("collapsed");
    });
    accordionCollapses.forEach(function (collapse) {
      collapse.classList.add("show");
    });
  }
}

	</script>
	
	
	<!--fota & TCT--->
	<script>
function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();
</script>
	
	<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
	