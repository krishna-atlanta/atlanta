<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		<?=link_tag('assets/css/wiki_style.css')?>
		<?php include("wiki_header.php")?>
		
		<div class="container-fluid pt-10 pb-50">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-md-12">
				<?php
					$last_category_id = null;
					$displayed_products = [];
					$products = $this->fetch->wiki();

					if(!empty($products)):
					    foreach($products as $prod):
					        // Skip product if already displayed
					        if(in_array($prod->product_id, $displayed_products)) continue;

					        // Check if new category
					        if($last_category_id !== $prod->category_id):
					            // Close previous ul if exists
					            if($last_category_id !== null) echo '</ul>';

								
					            // Display category info
					            echo '<h4 class="wiki_product_heading">' . $prod->category_name . '</h4>';
					            echo '<p>' . $prod->short_description . '</p>';
					            echo '<ul class="wiki_ul">';

					            $last_category_id = $prod->category_id;
					        endif;

					        // Display product
					        if($this->session->userdata('logged_in')):
					            ?>
					            <li class="wiki_product_title"><?php echo anchor("wiki_pages/wiki_page/{$prod->product_id}", $prod->pro_name)?></li>
					            <?php
					        else:
					            ?>
					            <?=form_open('auth/login');?>
					                <input type="hidden" value="wiki_page/<?=$prod->product_id?>/1" name="val">
					                <input type="hidden" value="1" name="ref">
					                <button type="submit" name="send" class="wiki_product_title"><?=$prod->pro_name?></button>
					            </form>
					            <?php
					        endif;

					        // Mark product as displayed **after showing it, regardless of login**
					        $displayed_products[] = $prod->product_id;

					    endforeach;
					    echo '</ul>'; // close last category ul
					else:
					    echo '<p>No products found.</p>';
					endif;
					?>

				</div>
			</div>

				<!--<?php 
					$res=$this->fetch->fetch_detail("product_categories","status","1");
						if(isset($res)){
							foreach($res as $row){
				?>
				<div class="row align-items-center" id="<?=$row->id?>">
					<div class="col-md-4 col-lg-4">
						<h4 class="wiki_product_heading"><?=$row->name;?></h4>
						<p><?=$row->short_description;?></p>
					</div>
					<div class="col-md-8"><br>
						<div class="row">
							<?php 
								$p = $this->fetch->fetch_multiple_detail("products","pro_cat",$row->id,"status","1");
								if(isset($p)){
									foreach($p as $pro){
							?>
							<div class="col-md-2">
								<?php 
									if($this->session->userdata('logged_in')){
								?>
								<p class="wiki_product_title"><?php echo anchor("detail/wiki_page/{$pro->id}",$pro->pro_name)?></p>
								<?php } else{?>
									<?=form_open('auth/login');?>
										<input type="hidden" value="wiki_table/<?=$pro->id?>/1" name="val">
										<input type="hidden" value="1" name="ref">
										<button type="submit" name="send" class="wiki_product_title"><?=$pro->pro_name?></button>
									</form>
								<?php }?>
							</div>
							<?php }} else{ }?>
						</div>
					</div>
				</div>
				<hr>
				<?php }} else{ }?>-->
			</div>
		</div>

       <?php include("footer.php")?>
		