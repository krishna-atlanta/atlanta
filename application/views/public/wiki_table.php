<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		<?=link_tag('assets/css/wiki_style.css')?>
		<?php include("wiki_header.php")?>
		
		<div class="about-area pt-10 pb-50">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<h3 class="wiki_h3"><?=$this->fetch->get_username($product_id,"products","pro_name");?> <?=$this->fetch->get_username($wiki_category,"wiki_category","name");?></h3>
						<hr>
						
						<div class="wiki_table_of_content">
						<h6>Topic Overview</h6>
						<?php
							$wc = $this->fetch->fetch_multiple_detail2('wiki_subcategory','pid',$product_id,'wiki_category',$wiki_category,'status','1');
							if(isset($wc)){
								$i=1;
								foreach($wc as $ws){
									$j=$i++;
						?>
						<p>
							<a href="#<?=$ws->id?>"><?=$j.' '.$ws->subcategory?></a>
						
						</p>
						<?php }}?>
						</div>
						<br><br>
						<div class="wiki_bx_right">
					    <?php
					    // get subcategories in the order you already fetched above
					    $wc = $this->fetch->fetch_multiple_detail2('wiki_subcategory','pid',$product_id,'wiki_category',$wiki_category,'status','1');

					    if (isset($wc) && !empty($wc)) {
					        foreach ($wc as $idx => $ws) {
					            // fetch content for this specific subcategory (keeps content aligned to the Topic Overview order)
					            $contents = $this->fetch->fetch_multiple_detail2(
					                "wiki_content",
					                "pid", $product_id,
					                "wiki_category", $wiki_category,
					                "wiki_subcategory", $ws->id
					            );

					            // heading uses the subcategory id so the overview anchor #id will match
					            $num = $idx + 1;
					            echo "<div id='{$ws->id}' class='wiki_id scroll-page'>";
					            echo "<h3 style='font-weight:600'>{$num}. " . htmlspecialchars($ws->subcategory) . "</h3>";
					            echo "<hr>";

					            if (isset($contents) && !empty($contents)) {
					                // if multiple content rows exist for the same subcategory, show them in the DB order
					                foreach ($contents as $cont) {
					                    // assuming description contains HTML; echo as-is. If it's plain text, use nl2br(htmlspecialchars(...))
					                    echo $cont->discription;
					                }
					            } else {
					                echo "<p><em>No content for this topic yet.</em></p>";
					            }

					            echo "</div>";
					        }
					    } else {
					        echo "<p>No subcategories available.</p>";
					    }
					    ?>
					</div>

					</div>
				</div>
				<hr>
				<br>
				<div class="row">
					<div class="col-md-6">
							Category: <?php $catid = $this->fetch->get_username($product_id,"products","pro_cat");
							echo $this->fetch->get_username($catid,"product_categories","name");
						?>
					</div>
					<div class="col-md-6" align="right">
						<?php
							$link = $this->fetch->get_username($product_id,"products","pro_name");
							$prodname = strtolower(str_replace(" ","--",$link));
						?>
							External Link: <?=anchor("product/{$prodname}",base_url('product/'.$prodname),["target"=>"_blank"]);?>
					</div>
				</div>
			</div>
		</div>
       <?php include("footer.php")?>
		