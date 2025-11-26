<meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<?=link_tag("assets/css/style.css")?>

		<link rel="icon" href="assets/img/favicon-32x32.png" sizes="32x32" />
		<link rel="icon" href="assets/img/favicon-64x64.png" sizes="64x64" />
		<link rel="icon" href="assets/img/favicon-128x128.png" sizes="128x128" />
		<link rel="icon" href="assets/img/favicon-512x512.png" sizes="512x512" />
		<link rel="apple-touch-icon" href="assets/img/favicon-128x128.png" />
    </head>
    <body>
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
                            <img src="<?=base_url('assets/img/logo-1.png')?>" class="logo-one" alt="Logo" />
                            <img src="<?=base_url('assets/img/logo-1.png')?>" class="logo-two" alt="Logo" />
                        </a>
                        <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                            <ul class="navbar-nav m-auto">
                                <li class="nav-item">
									<?=anchor("gps-tracking-company","About Us",["class"=>"nav-link"])?>
                                </li>
                                <li class="nav-item megamenu">
                                    <a href="#" class="nav-link">
                                        Products
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-2 col-lg-2 col-sm-12 col-xs-12">
												<?php
													$category_fetch = $this->fetch->offset_condition("ASC","status","1","2","0","product_categories");
													if(isset($category_fetch)):
														foreach($category_fetch as $category):
													$quot = ["-"," "];
													$val2 = [".","-"];
													$catname = strtolower(str_replace($quot,$val2,$category->name));
													
												?>
													<li><?=anchor("trackers/{$catname}","$category->name",["title"=>"$category->name"])?></li>
												<?php endforeach; endif;?>
											</div>
											<div class="col-md-2 col-lg-2 col-sm-12 col-xs-12">
												<?php
													$category_fetch = $this->fetch->offset_condition("ASC","status","1","2","2","product_categories");
													if(isset($category_fetch)):
														foreach($category_fetch as $category):
													$quot = ["-"," "];
													$val2 = [".","-"];
													$catnames = strtolower(str_replace($quot,$val2,$category->name));
															if($category->name=="Electronic Logging Device"):
												?>
													<li><?=anchor("trackers/{$catnames}","ELD",["title"=>"Electronic Logging Device"])?></li>
												<?php else:?>
													<li><?=anchor("trackers/{$catnames}","$category->name",["title"=>"$category->name"])?></li>
												<?php endif; endforeach; endif;?>
											</div>
											<div class="col-md-2 col-lg-2 col-sm-12 col-xs-12">
												<?php
													$category_fetch = $this->fetch->offset_condition("ASC","status","1","2","4","product_categories");
													if(isset($category_fetch)):
														foreach($category_fetch as $category):
														$quot = ["-"," "];
														$val2 = [".","-"];
														$catnames = strtolower(str_replace($quot,$val2,$category->name));
												?>
													<li><?=anchor("trackers/{$catnames}","$category->name",["title"=>"$category->name"])?></li>
												<?php endforeach; endif;?>
											</div>
											<div class="col-md-2 col-lg-2 col-sm-12 col-xs-12">
												<?php
													$category_fetch = $this->fetch->offset_condition("ASC","status","1","2","6","product_categories");
													if(isset($category_fetch)):
														foreach($category_fetch as $category):
														$quot = ["-"," "];
														$val2 = [".","-"];
														$catnames = strtolower(str_replace($quot,$val2,$category->name));
												?>
													<li><?=anchor("trackers/{$catnames}","$category->name",["title"=>"$category->name"])?></li>
												<?php endforeach; endif;?>
											</div>
											<div class="col-md-2 col-lg-2 col-sm-12 col-xs-12">
												<?php
													$category_fetch = $this->fetch->offset_condition("ASC","status","1","2","8","product_categories");
													if(isset($category_fetch)):
														foreach($category_fetch as $category):
														$quot = ["-"," "];
														$val2 = [".","-"];
														$catnames = strtolower(str_replace($quot,$val2,$category->name));
												?>
													<li><?=anchor("trackers/{$catnames}","$category->name",["title"=>"$category->name"])?></li>
												<?php endforeach; endif;?>
											</div>
										</div>
									</ul>
                                </li>
<!--
								<li class="nav-item megamenu">
                                    <a href="#" class="nav-link">
                                        Solutions
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu mega">
										<div class="row">
											<div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
												<li><?=anchor("vehicle-telematics","Vehicle Telematics")?></li>
												<li><?=anchor("adas","ADAS")?></li>
												<li><?=anchor("healthcare","Healthcare")?></li>
												<li><a href="#">&nbsp;</a></li>
											</div>
											<div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
												<li><?=anchor("school-solution","School Buddy")?></li>
												<li><?=anchor("parking-solution","Parking Management")?></li>
											</div>
											<div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
												<li><?=anchor("indoor-tracking","Indoor Tracking")?></li>
												<li><?=anchor("smart-city-solution","Smart City")?></li>
											</div>
											<div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
												<p>Need Customized Device?</p>
												<?=anchor("contact","Contact Us",["class"=>"default-btn btn-bg-two border-radius-5","style"=>"color: #fff!important;padding: 5px 15px;"])?>
											</div>
										</div>
									</ul>
                                </li>
-->
                                <li class="nav-item">
                                    <?=anchor("gps-device-for-tracking-blogs","Blogs",["class"=>"nav-link"])?>
                                </li>
                                
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        Support
                                        <i class="fas fa-caret-down"></i>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <?=anchor("partner-with-us","Partner With Us",["class"=>"nav-link"])?>
                                        </li>
                                        <li class="nav-item">
                                            <?=anchor("career","Career",["class"=>"nav-link"])?>
                                        </li>
                                        <li class="nav-item">
                                            <?=anchor("contact","Reach Us",["class"=>"nav-link"])?>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                            <div class="nav-side d-display">
                                <div class="nav-side-item">
                                    <div class="search-box">
                                        <i class="far fa-search"></i>
                                    </div>
                                </div>
<!--
                                <div class="nav-side-item">
                                    <div class="get-btn">
                                        <a href="https://www.atlantacrm.com" class="default-btn btn-bg-two border-radius-50" target="_blank">Login <i class="bx bx-chevron-right"></i></a>
                                    </div>
                                </div>
-->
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
										<?=anchor("#","Login",["class"=>"default-btn btn-bg-two border-radius-50"])?>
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
                        <?=form_open("search/product")?>
                            <input type="text" class="input-search" name="search" placeholder="Search here..." />
                            <button type="submit"><i class="bx bx-search"></i></button>
                        <?=form_close();?>
                    </div>
                </div>
            </div>
        </div>