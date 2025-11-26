<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Jobs</title>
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
									<li><span class="bread-blod">View Jobs</span>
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
                                    <h1>View <span class="table-project-n">Jobs</span></h1>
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
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                                        data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar">
                                        <thead>
                                            <tr>
                                                <th data-field="state" data-checkbox="true"></th>
                                                <th data-field="id">ID</th>
                                                <th data-field="job_position" data-editable="true">Job Position</th>
                                                <th data-field="location" data-editable="true">Location</th>
                                                <th data-field="work_experience" data-editable="true">Work Experience</th>
                                                <th data-field="qualification" data-editable="true">Qualification</th>
                                                <th data-field="openings" data-editable="true">Openings</th>
                                                <th data-field="roles" data-editable="true">Roles & Responsibilities</th>
                                                <th data-field="requirements" data-editable="true">Requirements</th>
                                                <th data-field="status" data-editable="true">Status</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all('career');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
                                            <tr>
                                                <td></td>
                                                <td><?=$i++;?></td>
                                                <td><?=$row->job_position;?></td>
                                                <td><?=$row->location;?></td>
                                                <td><?=$row->work_experience;?></td>
                                                <td><?=$row->qualification;?></td>
                                                <td><?=$row->openings;?></td>
                                                <td><?=$row->roles;?></td>
                                                <td><?=$row->requirements;?></td>
                                                <td>
													<?php $status = $row->status;
														if($status=='1'){
															echo "Active";
														}
														else{
															echo "Disable";
														}
													?>
												</td>
                                                <td>
													<?php $edit='<i class="fa fa-pencil-square-o" aria-hidden="true"></i>';
													
														  $trash='<i class="fa fa-trash-o" aria-hidden="true"></i>';
													?>
													
													<?=anchor("crud/job_update/{$row->id}",$edit,['class'=>'pd-setting-ed','title'=>'Edit']);?>
													&nbsp;
													<?=anchor("crud/job_delete/{$row->id}",$trash,['class'=>'pd-setting-ed','title'=>'Delete']);?>                    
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
	