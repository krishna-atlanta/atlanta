<meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<?=link_tag("assets/css/style.css")?>

		<link rel="icon" href="assets/img/favicon-32x32.png" sizes="32x32" />
		<link rel="icon" href="assets/img/favicon-64x64.png" sizes="64x64" />
		<link rel="icon" href="assets/img/favicon-128x128.png" sizes="128x128" />
		<link rel="icon" href="assets/img/favicon-512x512.png" sizes="512x512" />
		<link rel="apple-touch-icon" href="assets/img/favicon-128x128.png" />
	<style>
		.sticky-nav .main-nav nav .navbar-nav .nav-item a, .sticky-nav .main-nav nav .navbar-nav .nav-item a i,.sticky-nav .main-nav .nav-side .nav-side-item .search-box i{
			color: #FFFFFF !important;
		}
	</style>
    </head>
    <body>
		<div class="floating-form" id="contact_form">
			<div class="contact-opener">Let's Connect</div>
				<div class="floating-form-heading">Please Contact Us</div>
				<?=form_open("email_send/contact")?>
					<div class="row">
						<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
							<label><strong>Full Name<span style="color: red">*</span></strong></label>
							<input type="text" class="form-control" name="name" placeholder="Full Name" required>
						</div>
					</div>
					<br>
					<div class="row">
						<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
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
							<label><strong>Leave us a message<span style="color: red">*</span></strong></label>
							<textarea class="form-control" name="message" required></textarea>
						</div>
					</div>
					<br>
					<div class="g-recaptcha" data-sitekey="6Le7gNgmAAAAAMwP-EGHPI0jetUmPZk3kMBDSPmH"></div>
					<br>
					<div class="row">
						<div class="col-md-12 col-lg-12" align="right">
							<button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-send"></span> </i> Submit</button>
						</div>
					</div>	
				<?=form_close()?>
			</div>
<!--
        <div class="preloader">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="spinner"></div>
                </div>
            </div>
        </div>
-->
        <div class="navbar-area" style="border-bottom: 1px solid #eee;">
            <div class="mobile-nav">
                <a href="<?=base_url()?>" class="logo">
                    <img src="<?=base_url('assets/img/logo-1.png')?>" class="logo-one" alt="Logo" />
                    <img src="<?=base_url('assets/img/logo-1.png')?>" class="logo-two" alt="Logo" />
                </a>
            </div>

            <div class="main-nav">
                <div class="container-fluid">
					<nav class="navbar navbar-expand-md navbar-light">
                        <a class="navbar-brand" href="<?=base_url()?>">
                            <img src="<?=base_url('assets/img/logo-white.png')?>" class="logo-one" alt="Logo" />
                            <img src="<?=base_url('assets/img/logo-white.png')?>" class="logo-two" alt="Logo" />
                        </a>
                        <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                            <ul class="navbar-nav m-auto">
								<li class="nav-item megamenu">
                                    <a href="#" class="nav-link">
                                        Discover Atlanta
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-6">
												<li><?php
													$date = date('Y') - '1994';
													$about = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/about.png')."' alt='About Us' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>About Us<br><span class='product_menu_description'>From inception to industry leaders, our ".$date."-year journey in ICT / IoT solutions is a testament to our passion and innovation.</span></p>
														</div>
													</div>";
													echo anchor("gps-tracking-company",$about);
													?>
												</li>
												<li><?php
													$career = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/career.png')."' alt='Career' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Career<br><span class='product_menu_description'>Be a part of our team that's changing the world, one innovation at a time.</span></p>
														</div>
													</div>";
													echo anchor("career",$career);
													?>
												</li>
												<li><?php
													$media = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/gallery.png')."' alt='Media &amp; Gallery' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Media &amp; Gallery<br><span class='product_menu_description'>Explore our involvement and active participation in networking events.</span></p>
														</div>
													</div>";
													echo anchor("#",$media);
													?>
												</li>
											</div>
											<div class="col-md-6">
												<li><?php
													$partner = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/partner.png')."' alt='Partner With Us' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Partner With Us<br><span class='product_menu_description'>Discover the future of connectivity and operational excellence with Atlanta’s premier GPS tracking and IoT solutions.</span></p>
														</div>
													</div>";
													echo anchor("partner-with-us",$partner);
													?>
												</li>
												<li><?php
													$contact = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/contact.png')."' alt='Contact' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Contact<br><span class='product_menu_description'>Get in touch with us and let us know how we can help you.</span></p>
														</div>
													</div>";
													echo anchor("contact",$contact);
													?>
												</li>
											</div>
										</div>
									</ul>
                                </li>
								
                                <li class="nav-item megamenu">
                                    <a href="#" class="nav-link">
                                        Products
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-6">
												<li><?php
													$vehicle = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/vehicle-tracker.png')."' alt='Vehicle Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Vehicle Telematics<br><span class='product_menu_description'>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications.</span></p>
														</div>
													</div>";
													echo anchor("trackers/vehicle-telematics",$vehicle);
													?>
												</li>
												<li><?php
													$evehicle = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/ev-tracker.png')."' alt='Electric Vehicle Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Electric Vehicle Telematics<br><span class='product_menu_description'>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications.</span></p>
														</div>
													</div>";
													echo anchor("trackers/electric-vehicle-telematics",$evehicle);
													?>
												</li>
												<li><?php
													$asset = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/asset.png')."' alt='Assets & Personal Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Assets & Personal Telematics<br><span class='product_menu_description'>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications.</span></p>
														</div>
													</div>";
													echo anchor("trackers/assets-&-personal-telematics",$asset);
													?>
												</li>
												<li><?php
													$obd = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/obd-tracker.png')."' alt='OBD Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>OBD Telematics<br><span class='product_menu_description'>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications.</span></p>
														</div>
													</div>";
													echo anchor("trackers/obd-telematics",$obd);
													?>
												</li>
											</div>
											<div class="col-md-6">
												<li><?php
													$ais = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/ais140.png')."' alt='AIS-140 Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>AIS-140 Telematics<br><span class='product_menu_description'>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications.</span></p>
														</div>
													</div>";
													echo anchor("trackers/ais.140-telematics",$ais);
													?>
												</li>
												<li><?php
													$adas = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/adas.png')."' alt='ADAS & DMS' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>ADAS & DMS<br><span class='product_menu_description'>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications.</span></p>
														</div>
													</div>";
													echo anchor("trackers/adas-&-dms",$adas);
													?>
												</li>
												<li><?php
													$sensor = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/iot-sensors.png')."' alt='IoT Sensors' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>IoT Sensors<br><span class='product_menu_description'>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications.</span></p>
														</div>
													</div>";
													echo anchor("trackers/iot-sensors",$sensor);
													?>
												</li>
												<li><?php
													$taxi = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/taxi.png')."' alt='GPS Taxi Meter' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>GPS Taxi Meter<br><span class='product_menu_description'>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications.</span></p>
														</div>
													</div>";
													echo anchor("trackers/taxi-gps-meter",$taxi);
													?>
												</li>
											</div>
										</div>
									</ul>
                                </li>
								
								<li class="nav-item megamenu">
                                    <a href="#" class="nav-link">
                                        Solutions
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-6">
												<li><?php
													$vehiclet = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/vehicle-tracker.png')."' alt='Vehicle Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Vehicle Telematics<br><span class='product_menu_description'>Discover how vehicle telematics, integrating telecommunications and information systems, revolutionizes fleet management with real-time data.</span></p>
														</div>
													</div>";
													echo anchor("vehicle-telematics",$vehiclet);
													?>
												</li>
												<li><?php
													$adass = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/adas.png')."' alt='Video Telematics' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Video Telematics<br><span class='product_menu_description'>Explore the pivotal role of Advanced Driver Assistance Systems (ADAS) in elevating modern vehicle safety.</span></p>
														</div>
													</div>";
													echo anchor("adas",$adass);
													?>
												</li>
												<li><?php
													$school = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/school.png')."' alt='School Buddy Solution' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>School Buddy Solution<br><span class='product_menu_description'>Our school transport solution ensures safe and efficient transportation for students.</span></p>
														</div>
													</div>";
													echo anchor("school-solution",$school);
													?>
												</li>
											</div>
											<div class="col-md-6">
												<li><?php
													$parking = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/parking.png')."' alt='Parking Management' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Parking Management<br><span class='product_menu_description'>Turning a parking challenge into an opportunity, our solution redefines service, protection, and intent.</span></p>
														</div>
													</div>";
													echo anchor("parking-solution",$parking);
													?>
												</li>
												<li><?php
													$consignment = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/asset.png')."' alt='Safe Consignment Solution' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Safe Consignment Solution<br><span class='product_menu_description'>An IOT based Electro-Mechanical locking solution with inbuilt bluetooth designed to facilitate prevention of theft in container trucks.</span></p>
														</div>
													</div>";
													echo anchor("safe-consignment",$consignment);
													?>
												</li>
												<li><?php
													$smartcity = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/smart-city.png')."' alt='Smart City Solution' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Smart City Solution<br><span class='product_menu_description'>Smart-city technologies hold vast, untapped potential to elevate the quality of urban life significantly.</span></p>
														</div>
													</div>";
													echo anchor("smart-city-solution",$smartcity);
													?>
												</li>
											</div>
										</div>
									</ul>
                                </li>
								
                                <li class="nav-item">
                                    <?=anchor("gps-device-for-tracking-blogs","Blogs",["class"=>"nav-link"])?>
                                </li>
								
								<li class="nav-item megamenu">
                                    <a href="#" class="nav-link">
                                        Support
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-6">
												<li><?php
													$supp = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/support.png')."' alt='Customer Support' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>Customer Support<br><span class='product_menu_description'>Atlanta offers global advisory and support resources at every step of your journey.</span></p>
														</div>
													</div>";
													echo anchor("contact#support",$supp);
													?>
												</li>
											</div>
											<div class="col-md-6">
												<li><?php
													$faq = "<div class='row'>
														<div class='col-md-2'>
															<center><img src='".base_url('assets/img/icon/faq.png')."' alt='FAQ' style='width:70%'>
														</div>
														<div class='col-md-10'>
															<p class='product_menu_name'>FAQ<br><span class='product_menu_description'>Find answers to common inquiries here. Quick, clear, helpful responses.</span></p>
														</div>
													</div>";
													echo anchor("faq",$faq);
													?>
												</li>
											</div>
										</div>
									</ul>
                                </li>
                            </ul>
                            <div class="nav-side d-display">
                                <div class="nav-side-item">
                                    <div class="search-box">
                                        <i class="far fa-search" style="font-size: 19px;"></i>
                                    </div>
                                </div>
                                <div class="nav-side-item">
                                    <div class="">
                                        <?php
                                    		if($this->session->userdata('logged_in')){
                                    			echo anchor("auth/logout","Logout",["class"=>"nav-link", "style"=>"color:#fff"]);
                                    		}
                                    		else{
                                    			echo anchor("login","Login",["class"=>"nav-link", "style"=>"color:#fff"]);
                                    		}
                                    	?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>

            <div class="side-nav-responsive">
                <div class="container-max">
                    <div class="dot-menu">
                        <div class="circle-inner">
                            <div class="in-circle circle-one"></div>
                            <div class="in-circle circle-two"></div>
                            <div class="in-circle circle-three"></div>
                        </div>
                    </div>
                    <div class="container">
                        <div class="side-nav-inner">
                            <div class="side-nav justify-content-center align-items-center">
                                <div class="side-nav-item nav-side">
                                    <div class="search-box">
                                        <i class="bx bx-search"></i>
                                    </div>
                                    <div class="get-btn">
                                    	<?php
                                    		if($this->session->userdata('logged_in')){
                                    			echo anchor("#","Logout",["class"=>"default-btn btn-bg-two border-radius-50"]);
                                    		}
                                    		else{
                                    			echo anchor("login","Login",["class"=>"default-btn btn-bg-two border-radius-50"]);
                                    		}
                                    	?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="search-overlay">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="search-layer"></div>
                    <div class="search-layer"></div>
                    <div class="search-layer"></div>
                    <div class="search-close">
                        <span class="search-close-line"></span>
                        <span class="search-close-line"></span>
                    </div>
                    <div class="search-form">
                        <?=form_open("search/wiki")?>
                        	<input class="form-control" placeholder="Search wiki here..." type="text" name="search" id="wikiSearch" autocomplete="off" style="border-radius: 40px;">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        <?=form_close();?>
                    </div>
                    
                </div>
            </div>
        </div>

        <div class="about-area about-top-area pb-10 pt-50">
            <div class="container">
				<div class="row about-top pt-10">
					<div class="col-md-12">
						<p align="center" style="font-size: 19px"><strong>Welcome to Atlanta Telematics Wiki!</strong><br>Here you will find all technical information resources related to Atlanta products.</p>
					</div>
				</div>
				<hr>
            </div>
        </div>