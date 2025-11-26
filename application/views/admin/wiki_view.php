<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Wiki</title>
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
                                    <li><span class="bread-blod">View Wiki</span>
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
    <div class="single-pro-review-area mt-t-30 mg-b-15">
            <div class="container-fluid">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12">
                            <h4>WIKI DETAILS</h4><hr>
                            <?=form_open_multipart("crud/editwiki/{$ress->id}",["style"=>"padding: 0 30px;"]);?>
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>For SEO</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="basic-login-inner">
                                        <div class="form-group-inner">
                                            <label>Title<span style="color: red">*</span></label>
                                            <?=form_input(['name'=>'title','class'=>'form-control','placeholder'=>'Enter Meta Title','value'=>$ress->title]);?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="basic-login-inner">
                                        <div class="form-group-inner">
                                            <label>Meta Description<span style="color: red">*</span></label>
                                            <?=form_input(['name'=>'meta_description','class'=>'form-control','placeholder'=>'Enter Meta Description','value'=>$ress->meta_description]);?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br><hr><br>                
                            
                                
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <div class="basic-login-inner">
                                        <div class="form-group-inner">
                                            <label>Select Product<span style="color: red">*</span></label>
                                            <select class="selectdata form-control" name="product" id="led-effect" required>
                                                <option value="<?=$ress->pid?>"><?=$this->fetch->get_username($ress->pid,"products","pro_name");?></option>
                                                <?php
                                                    $pro = $this->fetch->fetch_all('products');
                                                    if(isset($pro)):
                                                    foreach($pro as $product):
                                                ?>
                                                <option value="<?=$product->id;?>"><?=$product->pro_name;?></option>
                                                <?php endforeach; endif;?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                            <div class="basic-login-inner">
                                                <div class="form-group-inner">
                                                    <label>Select Wiki Category<span style="color: red">*</span></label>
                                                    <select class="form-control" name="category" required>
                                                        <option value="<?=$ress->wiki_category?>"><?=$this->fetch->get_username($ress->wiki_category,"wiki_category","name");?></option>
                                                        <?php
                                                            $wikicat = $this->fetch->fetch_all('wiki_category');
                                                            if(isset($wikicat)):
                                                            foreach($wikicat as $wc):
                                                        ?>
                                                        <option value="<?=$wc->id;?>"><?=$wc->name;?></option>
                                                        <?php endforeach; endif;?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                            <div class="basic-login-inner">
                                                <div class="form-group-inner">
                                                    <label>Select Wiki Sub Category<span style="color: red">*</span></label>
                                                    <select class="form-control" name="subcategory" id="palette-color" required>

                                                    <option value="<?=$ress->wiki_subcategory?>"><?=$this->fetch->get_username($ress->wiki_subcategory,"wiki_subcategory","subcategory");?></option>

                                                    <?php
                                                            $wikisubcat = $this->fetch->fetch_detail('wiki_content','pid',$ress->pid);
                                                            if(isset($wikisubcat)):
                                                            foreach($wikisubcat as $wsc):
                                                        ?>
                                                        <option value="<?=$wsc->wiki_subcategory;?>">
                                                            <?=$this->fetch->get_username($wsc->wiki_subcategory,"wiki_subcategory","subcategory");?>
                                                        </option>
                                                        <?php endforeach; endif;?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                            </div>
                            <br><br>
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="basic-login-inner">
                                        <div class="form-group-inner">
                                            <label>Page Description<span style="color: red">*</span></label>
                                            <textarea class="editor1" name="description"><?=$ress->discription?></textarea>
                                            <?php echo form_error('description');?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <label>Status</label>
                                    <select class="form-control" name="status">
                                        <?php $status = $ress->status;
                                            if($status=='1'):
                                        ?>
                                        <option value="1">Active</option>
                                        <option value="0">Deactive</option>
                                        <?php else: ?>
                                        <option value="0">Deactive</option>
                                        <option value="1">Active</option>
                                        <?php endif;?>
                                    </select>
                                </div>
                            </div>
                            <br><br>
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12" align="right">
                                    <button type="submit" style="border: 1px solid #00a1ff;padding: 10px 20px;background: #bcf7fd;border-radius: 5px;">SAVE</button>
                                </div>
                            </div><br>
                            <?=form_close();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php include('footer.php')?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.12.1/ckeditor.js"></script>
    <script>
        /*
 * Included Jquery
 */
/*
https://drive.google.com/uc?export=view&id=1MAcF2ydw_b_9ZNhBpnw03euC1GhSULmW
*/

function createNewEditor(targetElement) {
  var element = document.createElement("textarea");
  $(element)
    .addClass(".editor1")
    .appendTo(targetElement);
  return CKEDITOR.replace(element);
}

$(document).ready(function() {
  $(".editor1").each(function(_, ckeditor) {
    CKEDITOR.replace(ckeditor);
  });

  $(".chapter-video").each(function(_, chapterVideo) {
    var chapterVideoInput = $(chapterVideo).find(".file-input");
    var chapterFileUploadName = $(chapterVideo).find(".upload-file-name");
    $(chapterVideoInput).on("change", function(e) {
      var filesLength = e.target.files.length;
      if (filesLength) {
        $(chapterFileUploadName)
          .find("span")
          .text(e.target.files[0].name);
      }
    });
  });
  $(".add-chapter-para").each(function(_, addParaBtn) {
    var addTo = $(addParaBtn).data("add-to");
    $(addParaBtn).on("click", function() {
      createNewEditor(addTo);
    });
  });
  
  $(".delete-editor").on("click", function() {
    var editorsList = Object.keys(CKEDITOR.instances);
    var editorElement = $(".editor");
    editorsList.forEach(function(_, i) {
      if (i === editorsList.length - 1) {
        CKEDITOR.instances[editorsList[i]].destroy();
        $(editorElement[i]).remove();
      }
    });
  });
});

    </script>
    
    <script>
        var data = {"palettelist":{
            <?php
                $pro = $this->fetch->fetch_all('products');
                if(isset($pro)):
                foreach($pro as $product):
                    $out = '"'.$product->id.'":{';
                    $wikisubcategory = $this->fetch->fetch_multiple_detail("wiki_subcategory","pid","$product->id","status","1");
                        if(isset($wikisubcategory)){
                            foreach($wikisubcategory as $wk){
                                $out.='"'.$wk->id.'":"'.$wk->subcategory.'",';
                            }
                        }
                        $out.='},';
                        echo $out;
                endforeach; endif;
            ?>
            
        }}

// Get list of Effects which need the Palette dropdown
var paletteAvailability = $('#palette-color').attr("effect-list");
// Check value when first rendered
var currentVal = $('#led-effect').find(":selected").val();
if (paletteAvailability.indexOf(currentVal) >= 0) {
    // Unhide the Palette dropdown
    $('.palette-selection').removeClass( "hide-control" );
    populatePaletteDropdown(currentVal);
}
else {
    // Hide the Palette dropdown
    $('.palette-selection').addClass( "hide-control" );
}

// Get the selected Effect when the Effects dropdown changes
$('#led-effect').on('change', function() {
    var currentVal = $(this).find(":selected").val();
    if (paletteAvailability.indexOf(currentVal) >= 0) {
        // Unhide the Palette dropdown
        $('.palette-selection').removeClass( "hide-control" );
        populatePaletteDropdown(currentVal);
    }
    else {
        // Hide the Palette dropdown
        $('.palette-selection').addClass( "hide-control" );
    }
});

function populatePaletteDropdown(effectVal) {
    var paletteIndex = 0;
    // Search paletteList data for items to add to dropdown
    $.each(data.palettelist, function(i, v) {
        if (i == effectVal) {
                paletteIndex = i;
                console.log("found ");
        return;
    }
    });
    if(paletteIndex != 0) {
        $('#palette-color').empty();
        $.each(data.palettelist[paletteIndex], function (index, json) {
            $('#palette-color').append($("<option></option>").attr("value", index).text(json));
        });
    }
}

    </script>
        