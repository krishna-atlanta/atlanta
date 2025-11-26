<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Product</title>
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
									<li><span class="bread-blod">View Product</span>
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
	
	<!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline13-list">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1>View <span class="table-project-n">Product</span></h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" >
                                        <thead>
                                            <tr>
                                                <th data-field="state" data-checkbox="true"></th>
                                                <th data-field="id">ID</th>
                                                <th data-field="product_name" data-editable="true">Product Name</th>
                                                <th data-field="category" data-editable="true">Category</th>
                                                <th data-field="image" data-editable="true">Image</th>
                                                <th data-field="brochure" data-editable="true">Brochure</th>
                                                <th data-field="usermanual" data-editable="true">User Manual</th>
                                                <th data-field="wiringdiagram" data-editable="true">Wiring Diagram</th>
                                                <th data-field="status" data-editable="true">Status</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all('products');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
											
                                            <tr>
                                                <td></td>
                                                <td><?=$i++;?></td>
                                                <td><?=$row->pro_name;?></td>
                                                <td><?=$this->fetch->get_username($row->pro_cat,"product_categories","name");?></td>
												<td><img src="<?=base_url('assets/product_img/'.$row->image)?>" style="width: 50px"></td>
												<td><a href="<?=base_url('assets/brochure/'.$row->brochure)?>" target="_blank">View Brochure</a></td>
												<td><a href="<?=base_url('assets/manual/'.$row->user_manual)?>" target="_blank">View User Manual</a></td>
												<td><a href="<?=base_url('assets/wiring/'.$row->wiring_scheme)?>" target="_blank">View Wiring Scheme</a></td>
                                                <td><?php $status = $row->status;
														if($status=='1'):
															echo "Active";
														else:
															echo "Deactive";
														endif;
													?></td>
                                                <td>
													<?php $edit='<i class="fa fa-pencil-square-o" aria-hidden="true"></i>';
													
														  $trash='<i class="fas fa-trash" aria-hidden="true"></i>';
													
														  $view='<i class="fa fa-eye" aria-hidden="true"></i>';
													?>
													
													<?=anchor("crud/product_view/{$row->id}",$edit,['class'=>'pd-setting-ed','title'=>'View']);?>
													
													&nbsp;
													<?=anchor("crud/product_delete/{$row->id}",$trash,['class'=>'pd-setting-ed','title'=>'Delete']);?>                                         
													
                                        		</td>
                                            </tr>
											<?php endforeach;endif;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->
	<?php include('footer.php')?>
	<script>
		$(document).ready(function() {
		  var table = $('#table').DataTable({
			language: {
			  searchPlaceholder: "Search Results",
			},
			"lengthMenu": [
			  [5, 10, 25, 50, 100, -1],
			  [5, 10, 25, 50, 100, "All"]
			],
			"autoWidth": true,
			"responsive": true,
			"lengthChange": true,
			"ordering": true,
			columnDefs: [{
			  targets: [1, 4],
			  createdCell: function(cell) {
				var $cell = $(cell);


				$(cell).contents().wrapAll("<div class='content'></div>");
				var $content = $cell.find(".content");

				$(cell).append($("<button>Read more</button>"));
				$btn = $(cell).find("button");

				$content.css({
				  "height": "50px",
				  "overflow": "hidden"
				})
				$cell.data("isLess", true);

				$btn.click(function() {
				  var isLess = $cell.data("isLess");
				  $content.css("height", isLess ? "auto" : "50px")
				  $(this).text(isLess ? "Read less" : "Read more")
				  $cell.data("isLess", !isLess)
				})
			  }
			}]
		  });

		  //Moving Table Filtering Search Bar To A Table Header.
		  $('#tableSearch').html($('.dataTables_filter'));
		  //Moving Results Per Page DropDown Menu To A Table Header.
		  $('#tablePerPage').html($('#table_length'));
		});
	</script>