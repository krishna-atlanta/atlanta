<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Product Category</title>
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
									<li><span class="bread-blod">View Product Category</span>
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
                                    <h1>View <span class="table-project-n">Product Category</span></h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <div id="toolbar">
                                        <select class="form-control dt-tb">
											<option value="">Export Basic</option>
											<option value="all">Export All</option>
											<option value="selected">Export Selected</option>
										</select>
                                    </div>
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar">
                                        <thead>
                                            <tr>
                                                <th data-field="state" data-checkbox="true"></th>
                                                <th data-field="id">ID</th>
                                                <th data-field="metatitle" data-editable="true">Meta Title</th>
                                                <th data-field="metadescription" data-editable="true">Meta Description</th>
                                                <th data-field="name" data-editable="true">Name</th>
                                                <th data-field="shortdescription" data-editable="true">Description</th>
                                                <th data-field="bannerimage" data-editable="true">Category Image</th>
                                                <th data-field="status" data-editable="true">Status</th>
                                                <th data-field="row_created" data-editable="true">Row Created</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all('product_categories');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
                                            <tr>
                                                <td></td>
                                                <td><?=$i++;?></td>
                                                <td><?=$row->title;?></td>
                                                <td><?=$row->meta_description;?></td>
                                                <td><?=$row->name;?></td>	
                                                <td><?=$row->short_description;?></td>
												<td><img src="<?=base_url('assets/product_category/'.$row->features_img)?>" style="width:250px;"></td>
                                                
												<td>
													<?php $status = $row->status;
														if($status==="1"){
															echo "Active";
														}
														else{
															echo "Inactive";
														}
													?>
												</td>
                                                <td><?=$row->row_created;?></td>
                                                <td>
													<?php $edit='<i class="fa fa-pencil-square-o" aria-hidden="true"></i>';
													
														  $trash='<i class="fas fa-trash" aria-hidden="true"></i>';
													
														  $view='<i class="fa fa-eye" aria-hidden="true"></i>';
													?>
													
													<?=anchor("crud/product_category_view/{$row->id}",$edit,['class'=>'pd-setting-ed','title'=>'View']);?>
													
													&nbsp;
													<?=anchor("crud/product_category_delete/{$row->id}",$trash,['class'=>'pd-setting-ed','title'=>'Delete']);?>                  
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
		$(document).ready(function(){
			$(document).on('click', '.edit', function(){
				var name = $(this).data('name');   
				$('.edits').modal('show'); 
				$('div#name').html(name);  
			});
		});
	 </script>
	
	<!-- Edit Modal-->
    <div class="modal fade edits" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
				<div class="modal-body">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
								<div id="name"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><span class="fas fa-close"></span> Close</button>
				</div>
            </div>
        </div>
    </div>
<!-- /.modal -->
	
	
	
	
 	
	