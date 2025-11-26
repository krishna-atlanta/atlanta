<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<?php include("header.php")?>
		<div class="about-area about-top-area pt-50 pb-50">
			<div class="container">
				<div class="heading-title">
					<h2>Our Products</h2>
					<p align="center">World-leading tracking hardware for aftermarket and OEM applications. From easy track &amp; trace to professional CAN bus data reading, we cover it all.</p>
				</div>
			</div>
			<div class="tabs--container pt-50">
				<div class="tabs js-tabs">
					<div class="tabs--scrollable">
						<button class="tabs__scroller tabs__scroller--left js-action--scroll-left"><i class="fa fa-chevron-left"></i></button>
						<div class="tabs__toggle-group">
							<div class="tabs__toggle tabs__toggle--active">
								<?php
									$path = base_url("assets/img/trackers.png");
									$img ='<img src="'.$path.'" alt="Images" />';
								?>
								<?=anchor("trackers",$img)?><br>
								<div class="content">
									<h3><?=anchor("trackers","Trackers")?></h3>
								</div>
							</div>
							<?php
								if(isset($cate)):
									foreach($cate as $cats):
							?>
							<div class="tabs__toggle">
								<?php
									$img_path = base_url("assets/product_category/$cats->features_img");
									$img ='<img src="'.$img_path.'" alt="Images" />';
									$quot = ["-"," "];
									$val2 = [".","-"];
									$catname = strtolower(str_replace($quot,$val2,$cats->name));
								?>
								<?=anchor("trackers/{$catname}",$img)?>
								<div class="content">
									<h3><?=anchor("trackers/{$catname}","$cats->name")?></h3>
								</div>
							</div>
							<?php endforeach; else: endif;?>
						</div>
						<button class="tabs__scroller tabs__scroller--right js-action--scroll-right"><i class="fa fa-chevron-right"></i></button>
					</div>
				</div>
			</div>
			<button class="js-action--add-tab" style="display: none">Add Tab</button>
		</div>
		
		<div class="product-area pt-10 pb-50">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-9">
						<div class="heading-title">
							<h2 style="text-align: left;">All Trackers <small style="font-size: 15px">(<?=$counts?> Products)</small></h2>
							<p>Atlanta Systems offers a wide range of vehicle tracking products dedicated to professional applications. We constantly upgrade our existing products and launch new ones to meet the expectations of our customers. If you do not find a product that can meet your requirements, please contact us as we might have a solution available.</p>
						</div>
						
						<div class="row">
							<?php
								if(!empty($product)){
									foreach($product as $pro){
							?>
							<div class="col-md-4">
								<?php
								$image_path = base_url('assets/product_img/'.$pro->image);
								$content = '<div class="inner-box">
									<div class="product-cards">
										<div class="pro-badge">'.$this->fetch->get_username($pro->id,"product_categories","name").'</div>
										<div class="product-tumb">
											<img src="'.$image_path.'" alt="'.$pro->pro_name.'">
										</div>
										<div class="product-details">
											<h4>'.$pro->pro_name.'</h4>
											<ul>'?>
											<?php
												$feat = $this->fetch->fetch_multiple_detail("product_feature","pro_id",$pro->id,"status","1");
												if(isset($feat)){
													foreach($feat as $fea){
														$content.="<li>$fea->feature_name</li>";
													}
												}
											?>
											<?php 
											$content.='</ul>
											<div class="product-bottom-details">
												<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
											</div>
										</div>
									</div>
								</div>';
										$prodname = strtolower(str_replace(" ","+",$pro->pro_name));
										echo anchor("product/{$prodname}",$content);
								?>
							</div>
							<?php }} else{?>
							<div class="col-md-12">
								<h3>No Product!!!</h3>
							</div>
							<?php }?>
						</div>
						
						<div align="center" id="pagination_link"></div>
						<br /><br /><br />
						<div class="row filter_data"></div>
					</div>
					<div class="col-md-3">
						<h3 class="filter-h3"><i class="fas fa-filter"></i> Filter</h3>
						<hr>
						
						<div class="list-group">
							<h5>Connectivity</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector connectivity" value="2G Bands"> 2G Bands</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector connectivity" value="4G Bands"> 4G Bands</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector connectivity" value="4G LTE Cat M1 Bands"> 4G LTE Cat M1 Bands</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>Interface</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="Digital Input"> Digital Input</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="Digital Output"> Digital Output</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="Analog Input"> Analog Input</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="Impulse Input"> Impulse Input</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="Negative Input"> Negative Input</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="1-Wire"> 1-Wire</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="RS-232"> RS-232</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="RS-485"> RS-485</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="Uart"> Uart</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="Can"> Can</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector interface" value="K-Line"> K-Line</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>Power</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector power" value="8-36V DC"> 8-36V DC</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector power" value="8-55V DC"> 8-55V DC</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector power" value="9-90V DC"> 9-90V DC</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>Bluetooth</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector bluetooth" value="BLE 4.0"> BLE 4.0</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector bluetooth" value="BLE 5.0"> BLE 5.0</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>Connector Type</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector connector" value="Wired"> Wired</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector connector" value="Plug-in"> Plug-in</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>SIM</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector sim" value="Plastic SIM"> Plastic SIM</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector sim" value="Micro SIM"> Micro SIM</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector sim" value="eSIM"> eSIM</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>Ingress Protection</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector ingress" value="IP30"> IP30</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector ingress" value="IP41"> IP41</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector ingress" value="IP54"> IP54</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector ingress" value="IP65"> IP65</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector ingress" value="IP67"> IP67</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector ingress" value="IP68"> IP68</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector ingress" value="IP69"> IP69</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>Battery</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="120mAh Li-Poly 3.7V"> 120mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="170mAh Li-Poly 3.7V"> 170mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="250mAh Li-Poly 3.7V"> 250mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="300mAh Li-Poly 3.7V"> 300mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="500mAh Li-Poly 3.7V"> 500mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="1000mAh Li-Poly 3.7V"> 1000mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="2600mAh Li-Poly 3.7V"> 2600mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="5000mAh Li-Poly 3.7V"> 5000mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="10000mAh Li-Poly 3.7V"> 10000mAh Li-Poly 3.7V</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector battery" value="19000mAh Li-Poly 3.7V"> 19000mAh Li-Poly 3.7V</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>Antennas</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector antenna" value="Internal GNSS"> Internal GNSS</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector antenna" value="External GNSS"> External GNSS</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector antenna" value="Internal GSM"> Internal GSM</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector antenna" value="External GSM"> External GSM</label>
							</div>
						</div>
						<br>
						<div class="list-group">
							<h5>Memory</h5>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="6,000 Log Packets"> 6,000 Log Packets</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="10,000 Log Packets"> 10,000 Log Packets</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="12,000 Log Packets"> 12,000 Log Packets</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="27,000 Log Packets"> 27,000 Log Packets</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="40,000 Log Packets"> 40,000 Log Packets</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="50,000 Log Packets"> 50,000 Log Packets</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="80,000 Log Packets"> 80,000 Log Packets</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="32Mb"> 32Mb</label>
							</div>
							<div class="list-group-item checkbox"> 
								<label><input type="checkbox" class="common_selector memory" value="16GB SD Card & 4MB Flash"> 16GB SD Card &amp; 4MB Flash</label>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		

       <?php include("footer.php")?>
		
		