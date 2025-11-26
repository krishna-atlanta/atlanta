<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Jobs Application</title>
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
									<li><span class="bread-blod">View Jobs Application</span>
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
                                    <h1>View <span class="table-project-n">Jobs Application</span></h1>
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
									<?=form_open("crud/multiple_job_delete",["name"=>"bulk_action_form","onSubmit"=>"return delete_confirm();"])?>
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true">
                                        <thead>
                                            <tr>
                                                <th data-field="state"><input type="checkbox" id="select_all" value="" /></th>
                                                <th data-field="id">ID</th>
                                                <th data-field="job_position" data-editable="true">Job Position</th>
                                                <th data-field="full_name" data-editable="true">Full Name</th>
                                                <th data-field="email" data-editable="true">Email</th>
                                                <th data-field="phone" data-editable="true">Phone</th>
                                                <th data-field="qualification" data-editable="true">Qualification</th>
                                                <th data-field="experience" data-editable="true">Experience</th>
                                                <th data-field="about" data-editable="true">About</th>
                                                <th data-field="date" data-editable="true">Date</th>
                                                <th data-field="resume">Resume</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all_latest('career_form');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
                                            <tr>
                                                <td><input type="checkbox" name="checked_id[]" value="<?php echo $row->id ?>" class="checkbox" /></td>
                                                <td><?=$i++;?></td>
                                                <td><?=$row->job_position;?></td>
                                                <td><?=$row->fname." ".$row->lname;?></td>
                                                <td><?=$row->email;?></td>
                                                <td><?=$row->contact;?></td>
                                                <td><?=$row->qualification;?></td>
                                                <td><?=$row->experience;?></td>
                                                <td><?=$row->about;?></td>
                                                <td><?=$row->date;?></td>
												<td><a href="<?=base_url('uploads/'.$row->resume)?>" target="_blank">View Resume</a></td>
                                            </tr>
											<?php endforeach;endif;?>
                                        </tbody>
                                    </table>
									<input type="submit" class="btn btn-danger" name="bulk_delete_submit" value="DELETE"/>
									</form>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
function delete_confirm(){
    if($('.checkbox:checked').length > 0){
        var result = confirm("Are you sure to delete selected users?");
        if(result){
            return true;
        }else{
            return false;
        }
    }else{
        alert('Select at least 1 record to delete.');
        return false;
    }
}

$(document).ready(function(){
    $('#select_all').on('click',function(){
        if(this.checked){
            $('.checkbox').each(function(){
                this.checked = true;
            });
        }else{
             $('.checkbox').each(function(){
                this.checked = false;
            });
        }
    });
	
    $('.checkbox').on('click',function(){
        if($('.checkbox:checked').length == $('.checkbox').length){
            $('#select_all').prop('checked',true);
        }else{
            $('#select_all').prop('checked',false);
        }
    });
});
</script>
	