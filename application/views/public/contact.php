<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<?php include("header.php")?>
		<div class="about-area about-top-area pb-50 pt-50">
            <div class="container">
				<div class="heading-title">
					<h2>Reach Us</h2>
				</div>
				<div class="row about-top pt-20">
					<div class="col-md-12">
						<p align="center">Revolutionize your fleet management with our Telematics solutions. Enhance efficiency, monitor vehicle health, and optimize routes with cutting-edge technology. Reach us for tailored solutions that drive productivity and fuel your business success.</p>
					</div>
				</div>
            </div>
        </div>
		
		<div class="container-fluid" style="padding-top: 0px; padding-bottom: 100px;">
			<div class="container">
				<div class="row">
					<div class="col-md-6"> 
        				<h2 class="self-h2">HEAD OFFICE</h2>
						<h3>Atlanta Systems Pvt. Ltd.</h3>
						<p><a href="https://g.page/atlanta-systems-pvt-ltd-?share" target="_blank" style="color: #222; font-size: 18px"><i class="fas fa-map-marker-alt"></i> M-135, 2nd Floor, Connaught Place, New Delhi – 110001</a></p>
						<p style="font-size:20px; color:#000" id="support">For Sales Enquiry<br>
							<a href="tel:919990333888" style="color: #222; font-size: 18px"><i class="fas fa-phone-alt"></i>+91 9990 333 888</a><br>
							<a href="tel:049039700" style="color: #222; font-size: 18px"><i class="far fa-phone-office"></i> +91-11-49039700(100 Lines)</a><br>
							<a href="mailto:enquiry@atlantasys.com" style="color: #222; font-size: 18px"><i class="fas fa-envelope"></i> enquiry@atlantasys.com</a>
						</p><br>
						<p style="font-size:20px; color:#000">In case of any complaint please write to us or contact our customer support center at<br>
							<a href="tel:01149039798" style="color: #222; font-size: 18px"><i class="fas fa-phone-alt"></i>+91 1149039798 / 799</a><br>
							<a href="mailto:support@atlantasys.com" style="color: #222; font-size: 18px"><i class="fas fa-envelope"></i> support@atlantasys.com</a>
						</p>
					</div>
					<div class="col-md-6"> 
        				<h2 class="self-h2">Enquiry Form</h2>
						<p>Note: <span style="color: red">*</span> fields are mandatory</p>
						<?=form_open("email_send/contact")?>
								<div class="row">
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Full Name<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="name" placeholder="Full Name" required>
									</div>
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<label><strong>Phone<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="contact" placeholder="Contact No." required>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
										<label><strong>Email Address<span style="color: red">*</span></strong></label>
										<input type="text" class="form-control" name="email" placeholder="Email Address" required>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
										<label><strong>Leave us a message</strong><span style="color: red">*</span></label>
										<textarea class="form-control" name="message" required></textarea>
									</div>
								</div>
								<br>
								<div class="g-recaptcha" data-sitekey="6LcmqdgrAAAAAGlNj0UTxEbdUr6PONu_iiPFrXLw"></div>
								<br>
								<div class="row">
									<div class="col-md-12 col-lg-12" align="right">
										<button type="button" class="btn btn-default" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Cancel</button>
										<button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-send"></span> </i> Submit</button>
									</div>
								</div>	
				<?=form_close()?>
					</div>
				</div>
			</div>
		</div>
		
		<div class="container-fluid">
		<div class="row">
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.874944575708!2d77.2225933!3d28.6335099!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce2d6c1143121%3A0x4010a3b8bb14e624!2sAtlanta%20Systems%20Private%20Limited!5e0!3m2!1sen!2sin!4v1710137559131!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
	</div>
		

       <?php include("footer.php")?>
		<script>
			$(document).ready(function () {
	//Enable Tooltips
	var tooltipTriggerList = [].slice.call(
		document.querySelectorAll('[data-bs-toggle="tooltip"]')
	);
	var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
		return new bootstrap.Tooltip(tooltipTriggerEl);
	});

	//Advance Tabs
	$(".next").click(function () {
		const nextTabLinkEl = $(".nav-tabs .active")
			.closest("li")
			.next("li")
			.find("a")[0];
		const nextTab = new bootstrap.Tab(nextTabLinkEl);
		nextTab.show();
	});

	$(".previous").click(function () {
		const prevTabLinkEl = $(".nav-tabs .active")
			.closest("li")
			.prev("li")
			.find("a")[0];
		const prevTab = new bootstrap.Tab(prevTabLinkEl);
		prevTab.show();
	});
});

		</script>
		