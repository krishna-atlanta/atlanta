<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Dashboard | Atlanta Systems</title>
    <meta name="description" content="">
	<?php include('header.php')?>
	<?php include('sidebar.php')?>
        <div class="analytics-sparkle-area">
            <div class="container-fluid">
				<div class="row">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<div class="white-box" style="background: #eaeaea">
							<h3 class="box-title">Total Numbers Of Added Items</h3>
						</div>
					</div>
				</div><br>
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <a href="page/view-product-category">
							<div class="white-box">
								<h3 class="box-title">Product Category</h3>
								<ul class="basic-list">
									<li>Total No. Of Category <span class="pull-right label-danger label-1 label"><?=$category?></span></li>
								</ul>
							</div>
						</a>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <a href="page/view-products">
							<div class="white-box">
								<h3 class="box-title">Product</h3>
								<ul class="basic-list">
									<li>Total No. Of Product <span class="pull-right label-success label-3 label"><?=$product?></span></li>
								</ul>
							</div>
						</a>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <a href="page/view-faq">
							<div class="white-box">
								<h3 class="box-title">FAQ's</h3>
								<ul class="basic-list">
									<li>Total No. Of FAQ's Added <span class="pull-right label-purple label-2 label"><?=$faq?></span></li>
								</ul>
							</div>
						</a>
                    </div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <a href="page/view-jobs">
							<div class="white-box">
								<h3 class="box-title">Job's</h3>
								<ul class="basic-list">
									<li>Total No. Of Job's Added <span class="pull-right label-info label-4 label"><?=$job?></span></li>
								</ul>
							</div>
						</a>
                    </div>
                </div>
            </div>
        </div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br> 
	</div>
    <?php include('footer.php')?>
