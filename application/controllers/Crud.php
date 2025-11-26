<?php 
    defined('BASEPATH') OR exit('No direct script access allowed');
	class Crud extends CI_Controller
	{
		//Constructor Declaration
		public function __construct(){
			parent::__construct();
			$this->load->model('Fetch_datas','fetch'); 
			date_default_timezone_set("Asia/Kolkata");
		}
		
		public function index()
		{
			$this->load->view('admin/add-product');
		}
		
		// add product category
		public function addproductcategory()
		{
			if( $this->form_validation->run('product_category') )
			{
				
				$features_img = $_FILES['features_img']['name'];
				if(!empty($features_img)){
                 	$config['upload_path'] = 'assets/product_category/';
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['file_name'] = $_FILES['features_img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('features_img')){
						$uploadData = $this->upload->data();
						$featuresimg = $uploadData['file_name'];
					}
					else{
						$featuresimg = "";
					}
				}
				else{
					$featuresimg = "features.jpg";
				}
				
				date_default_timezone_set("Asia/Kolkata");
				
				$data = [
					'title' 			=> $this->input->post('title'),
					'meta_description' 	=> $this->input->post('meta_description'),
					'name' 				=> $this->input->post('name'),
					'short_description' => $this->input->post('short_description'),
					'features_img' 		=> $featuresimg,
					'status'			=> '1',
					'row_created'		=> date("d/m/Y h:i:sa")
				];	
				
				
				if($this->fetch->insert_data('product_categories',$data))
				{
					$this->session->set_flashdata('feedback',"Product Category Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_product_category");	
				}

				else{
					$this->session->set_flashdata('feedback',"Product Category Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_product_category");
				}
			}
			else
			{
				$this->load->view('admin/add-product-category');
			}
		}
		
		// view product category page
		public function view_product_category()
		{
			$this->load->view('admin/view-product-category');
		}
		
		//product view
		public function product_category_view($id)
		{
			$res = $this->fetch->fetch_details('product_categories','id',$id);
			$this->load->view('admin/product_category_view',['ress'=>$res]);
		}
		
		//product category update
		public function product_category_update($id)
		{
			if( $this->form_validation->run('product_category') )
			{				
				
				$features_img = $_FILES['features_img']['name'];
				if(!empty($features_img)){
                 	$config['upload_path'] = 'assets/product_category/';
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['file_name'] = $_FILES['features_img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('features_img')){
						$uploadData = $this->upload->data();
						$featuresimg = $uploadData['file_name'];
					}
					else{
						$featuresimg = "";
					}
				}
				else{
					$featuresimg = $this->input->post("featureimg");
				}
				
				
				$data = [
					'title' 			=> $this->input->post('title'),
					'meta_description' 	=> $this->input->post('meta_description'),
					'name' 				=> $this->input->post('name'),
					'short_description' => $this->input->post('short_description'),
					'features_img' 		=> $featuresimg,
					'status'			=> $this->input->post('status'),
				];	
				
				if($this->fetch->update_condition('product_categories',$data,'id',$id))
				{
					$this->session->set_flashdata('feedback',"Product Category Succesfully Updated");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_product_category");	
				}

				else{
					$this->session->set_flashdata('feedback',"Product Not Updated!! Please Try Again");
					$this->session->set_flashdata('feedback_class','alert-danger');
					return redirect("crud/view_product_category");
				}
			}
			
			else
			{
				$this->load->view("admin/view-product-category");
			}
		}
		
		// delete product category
		public function product_category_delete($id)
		{
			if($this->fetch->delete('id',$id,'product_categories'))
			{
				$this->load->view('admin/view-product-category');
			}
			else{
				$this->load->view('admin/view-product-category');
			}
		}
		
		// add specification category
		public function addspecificationcategory()
		{
			if( $this->form_validation->run('specification_category') )
			{
				date_default_timezone_set("Asia/Kolkata");
				
				$data = [
					'name' 				=> $this->input->post('name'),
					'status'			=> '1',
					'row_created'		=> date("d/m/Y h:i:sa")
				];	
				
				
				if($this->fetch->insert_data('specification_category',$data))
				{
					$this->session->set_flashdata('feedback',"Specification Category Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_specification_category");	
				}

				else{
					$this->session->set_flashdata('feedback',"Specification Category Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_specification_category");
				}
			}
			else
			{
				$this->load->view('admin/add-specification-category');
			}
		}
		
		// view specification category page
		public function view_specification_category()
		{
			$this->load->view('admin/view-specification-category');
		}
		
		//specification view
		public function specification_category_view($id)
		{
			$res = $this->fetch->fetch_details('specification_category','id',$id);
			$this->load->view('admin/specification_category_view',['ress'=>$res]);
		}
		
		//specification category update
		public function specification_category_update($id)
		{
			if( $this->form_validation->run('specification_category') )
			{	
				$data = [
					'name' 				=> $this->input->post('name'),
					'status'			=> $this->input->post('status'),
				];	
				
				if($this->fetch->update_condition('specification_category',$data,'id',$id))
				{
					$this->session->set_flashdata('feedback',"Specification Category Succesfully Updated");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_specification_category");	
				}

				else{
					$this->session->set_flashdata('feedback',"Specification Category Not Updated!! Please Try Again");
					$this->session->set_flashdata('feedback_class','alert-danger');
					return redirect("crud/view_specification_category");
				}
			}
			
			else
			{
				$this->load->view("admin/view-specification-category");
			}
		}
		
		// delete specification category
		public function specification_category_delete($id)
		{
			if($this->fetch->delete('id',$id,'specification_category'))
			{
				$this->load->view('admin/view-specification-category');
			}
			else{
				$this->load->view('admin/view-specification-category');
			}
		}
		
		//add product
		public function addproduct()
		{
			
			if( $this->form_validation->run('product') )
			{
				//main image upload
				$main_img = $_FILES['main_img']['name'];
				if(!empty($main_img)){
                 	$config['upload_path'] = 'assets/product_img/';
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['file_name'] = $_FILES['main_img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('main_img')){
						$uploadData = $this->upload->data();
						$mainimg = $uploadData['file_name'];
					}
					else{
						$mainimg = "";
					}
				}
				else{
					$mainimg = "default.png";
				}
				
				date_default_timezone_set("Asia/Kolkata");
				
				//brochure upload
				$brochures = $_FILES['brochure']['name'];
				if(!empty($brochures)){
                 	$config['upload_path'] = 'assets/brochure/';
					$config['allowed_types'] = 'pdf';
					$config['file_name'] = $_FILES['brochure']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('brochure')){
						$uploadData = $this->upload->data();
						$brochure = $uploadData['file_name'];
					}
					else{
						$brochure = "Null";
					}
				}
				else{
					$brochure = "Null";
				}
				
				
				//user manual upload
				$manual = $_FILES['user_manual']['name'];
				if(!empty($manual)){
                 	$config['upload_path'] = 'assets/manual/';
					$config['allowed_types'] = 'pdf';
					$config['file_name'] = $_FILES['user_manual']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('user_manual')){
						$uploadData = $this->upload->data();
						$user_manual = $uploadData['file_name'];
					}
					else{
						$user_manual = "Null";
					}
				}
				else{
					$user_manual = "Null";
				}
				
				//wiring upload
				$wiring = $_FILES['wiring']['name'];
				if(!empty($wiring)){
                 	$config['upload_path'] = 'assets/wiring/';
					$config['allowed_types'] = 'pdf';
					$config['file_name'] = $_FILES['wiring']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('wiring')){
						$uploadData = $this->upload->data();
						$wiring = $uploadData['file_name'];
					}
					else{
						$wiring = "Null";
					}
				}
				else{
					$wiring = "Null";
				}
				
				//driver upload
				$driver = $_FILES['driver']['name'];
				if(!empty($driver)){
                 	$config['upload_path'] = 'assets/driver/';
					$config['allowed_types'] = 'zip';
					$config['file_name'] = $_FILES['driver']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('driver')){
						$uploadData = $this->upload->data();
						$driver = $uploadData['file_name'];
					}
					else{
						$driver = "Null";
					}
				}
				else{
					$driver = "Null";
				}
				
				
				$v = $this->input->post('video_url'); 
				if(empty($v)){
					$video="";
				}
				else{
					$video = "https://www.youtube.com/embed/".$v;
				}
				
				$data = [
					'title'				=> $this->input->post('title'),
					'meta_description'	=> $this->input->post('meta_description'),
					'pro_name' 			=> $this->input->post('pro_name'),
					'pro_cat' 			=> $this->input->post('pro_cat'),
					'pro_tech' 			=> $this->input->post('pro_tech'),
					'type' 				=> $this->input->post('type'),
					'description' 		=> $this->input->post('description'),
					'image'				=> $mainimg,
					'brochure'			=> $brochure,
					'user_manual'		=> $user_manual,
					'wiring_scheme'		=> $wiring,
					'driver'			=> $driver,
					'video_url'			=> $video,
					'status'			=> '1',
					'position'			=> $this->input->post('position'),
					'row_created'		=> date("d/m/Y h:i:sa")
				];
					
				$this->fetch->insert_data('products',$data);
				
				$product_id	=	$this->fetch->last_id('products','id');
				
				//feature insert
				$feature_name = $this->input->post('feature_name');
				$feature_description = $this->input->post('feature_description');
				$fimg = $_FILES["image"]["name"];
				for($i=0;$i<count($feature_name);$i++)
				{
					$f_name = $feature_name[$i];
					$f_des = $feature_description[$i];
					
					$ftmp = $_FILES["image"]["tmp_name"][$i];
					$f_img = time().$fimg[$i];
					$path = "assets/product_feature/".$f_img;
					move_uploaded_file($ftmp,$path);
					
					$fdata = [
						'feature_name'			=>	$f_name,
						'feature_description'	=>	$f_des,
						'pro_id'				=>	$product_id,
						'image'					=>	$f_img,
						'status'				=>	'1',
						'row_created'			=> date("d/m/Y h:i:sa")
					];
					
					$this->fetch->insert_data('product_feature',$fdata);
				}
				
				//specification insert
				$spec_id = $this->input->post('spec_id');
				$spec_name = $this->input->post('spec_name');
				$spec_value = $this->input->post('spec_value');
				for($j=0;$j<count($spec_id);$j++){
					$s_id = $spec_id[$j];
					$s_name = $spec_name[$j];
					$s_value = $spec_value[$j];
					
					$sdata = [
						'product_id'	=>	$product_id,
						'spec_id'		=>	$s_id,
						'name'			=>	$s_name,
						'value'			=>	$s_value,
						'ordering'		=>	$this->input->post('pro_tech'),
						'globally'		=>	$this->input->post('global'),
						'status'		=>	'1',
						'row_created'	=> date("d/m/Y h:i:sa")
					];
					
					$this->fetch->insert_data('product_specification',$sdata);
				}
				
								
				// product image inserted into product table
				$proimg = 	$_FILES['pro_img']['name'];
				if(!empty($proimg[0]))
				{
					for($i=0;$i<count($proimg);$i++)
					{
						$ftmp = $_FILES["pro_img"]["tmp_name"][$i];
						$pro_img = time().$proimg[$i];
						$path = "assets/product_img/".$pro_img;
						move_uploaded_file($ftmp,$path);

						$image_data = [
								"img"		=>	$pro_img,
								"pro_id"	=>	$product_id
							];
						$this->fetch->insert_separate('pro_image',$pro_img,$product_id);
					}
				}
				else
				{
					$this->fetch->insert_separate('pro_image',"default.png",$product_id);
				}
				
				$this->session->set_flashdata('feedback',"Product  Succesfully Added");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_product");	
			}
			
			else
			{
				$this->load->view('admin/view-products');
			}
		}
		
		public function delete_feature($id,$pid)
		{
			if($this->fetch->delete('id',$id,'product_feature'))
			{
				return redirect("crud/product_view/$pid");
			}
			else{
				return redirect("crud/product_view/$pid");
			}
		}
		
		public function delete_specification($id,$pid)
		{
			if($this->fetch->delete('id',$id,'product_specification'))
			{
				return redirect("crud/product_view/$pid");
			}
			else{
				return redirect("crud/product_view/$pid");
			}
		}
		
		public function view_product()
		{
			$this->load->view('admin/view-products');
		}
		
		//product view
		public function product_view($id)
		{
			$res = $this->fetch->fetch_details('products','id',$id);
			$use_case = $this->fetch->fetch_detail('product_usecase','product_id',$id);
			$feature = $this->fetch->fetch_detail('product_feature','pro_id',$id);
			$pro_img = $this->fetch->fetch_detail('pro_image','pro_id',$id);
			$pro_spec = $this->fetch->fetch_detail('product_specification','product_id',$id);
			$this->load->view('admin/product_view',['ress'=>$res,"features"=>$feature,'use_cases'=>$use_case,'img'=>$pro_img, 'spec'=>$pro_spec]);
		}
		
		//product update redirection
		public function product_update($id)
		{
			$res = $this->fetch->fetch_details('products','id',$id);
		
			$this->load->view('admin/product_edit',['ress'=>$res]);
		}
		
		//product update
		public function editproduct($id)
		{
			//main image upload
				$main_img_val = $this->input->post('main_img_value');
				$main_img = $_FILES['main_img']['name'];
				if(isset($main_img)){
                 	$config['upload_path'] = 'assets/product_img/';
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['file_name'] = $_FILES['main_img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('main_img')){
						$uploadData = $this->upload->data();
						$mainimg = $uploadData['file_name'];
					}
					else{
						$mainimg = $main_img_val;
					}
				}
				else{
					$mainimg = $main_img_val;
				}
			
			//brochure upload
			$brochure_uploaded = $this->input->post('brochure_value');
			$brochures = $_FILES['brochure']['name'];
			if(!empty($brochures)){
				$config['upload_path'] = 'assets/brochure/';
				$config['allowed_types'] = 'pdf';
				$config['file_name'] = $_FILES['brochure']['name'];

				//Load upload library and initialize configuration
				$this->load->library('upload',$config);
				$this->upload->initialize($config);

				if($this->upload->do_upload('brochure')){
					$uploadData = $this->upload->data();
					$brochure = $uploadData['file_name'];
				}
				else{
					$brochure = $brochure_uploaded;
				}
			}
			else{
				$brochure = $brochure_uploaded;
			}
				
			//user manual upload
			$manual_uploaded = $this->input->post('usermanual_value');
			$manual = $_FILES['user_manual']['name'];
			if(!empty($manual)){
				$config['upload_path'] = 'assets/manual/';
				$config['allowed_types'] = 'pdf';
				$config['file_name'] = $_FILES['user_manual']['name'];

				//Load upload library and initialize configuration
				$this->load->library('upload',$config);
				$this->upload->initialize($config);

				if($this->upload->do_upload('user_manual')){
					$uploadData = $this->upload->data();
					$user_manual = $uploadData['file_name'];
				}
				else{
					$user_manual = $manual_uploaded;
				}
			}
			else{
				$user_manual = $manual_uploaded;
			}
			
			//wiring upload
			$wiring_scheme = $this->input->post('wiring_upload');
			$wiring = $_FILES['wiring']['name'];
			if(!empty($wiring)){
				$config['upload_path'] = 'assets/wiring/';
				$config['allowed_types'] = 'pdf';
				$config['file_name'] = $_FILES['wiring']['name'];

				//Load upload library and initialize configuration
				$this->load->library('upload',$config);
				$this->upload->initialize($config);

				if($this->upload->do_upload('wiring')){
					$uploadData = $this->upload->data();
					$wiring = $uploadData['file_name'];
				}
				else{
					$wiring = $wiring_scheme;
				}
			}
			else{
				$wiring = $wiring_scheme;
			}
				
			//driver upload
			$driver_uploaded = $this->input->post('driver_upload');
			$driver = $_FILES['driver']['name'];
			if(!empty($driver)){
				$config['upload_path'] = 'assets/driver/';
				$config['allowed_types'] = 'zip';
				$config['file_name'] = $_FILES['driver']['name'];

				//Load upload library and initialize configuration
				$this->load->library('upload',$config);
				$this->upload->initialize($config);

				if($this->upload->do_upload('driver')){
					$uploadData = $this->upload->data();
					$driver = $uploadData['file_name'];
				}
				else{
					$driver = $driver_uploaded;
				}
			}
			else{
				$driver = $driver_uploaded;
			}
			
			
			$data = [
					'title'				=> $this->input->post('title'),
					'meta_description'	=> $this->input->post('meta_description'),
					'pro_name' 			=> $this->input->post('pro_name'),
					'pro_cat' 			=> $this->input->post('pro_cat'),
					'pro_tech' 			=> $this->input->post('pro_tech'),
					'type' 				=> $this->input->post('type'),
					'description' 		=> $this->input->post('description'),
					'image'				=> $mainimg,
					'brochure'			=> $brochure,
					'user_manual'		=> $user_manual,
					'wiring_scheme'		=> $wiring,
					'driver'			=> $driver,
					'video_url'			=> $this->input->post('video_url'),
					'status'			=> $this->input->post('status'),
					'position'			=> $this->input->post('position'),
				];
			
			$product_update = $this->fetch->update_condition('products',$data,'id',$id);
			
			//product feature update
			$fid = $this->input->post('feature_id');
			for($i=0;$i<count($fid);$i++)
			{
				$f_name = $this->input->post('feature_name')[$i];
				$f_des = $this->input->post('feature_descriptions')[$i];
				//image_value[]
				
				$feature_img = $_FILES['fimage']['name'][$i];
				
				if(empty($feature_img)){
					$f_img=$this->input->post('image_value')[$i];
				}
				else{
					$fimg = $_FILES["fimage"]["name"][$i];
					$ftmp = $_FILES["fimage"]["tmp_name"][$i];
					$f_img = time().$fimg;
					$path = "assets/product_feature/".$f_img;
					move_uploaded_file($ftmp,$path);
				}
				

				$feature_result = $this->db->where(['id'=>$fid[$i]])
							 ->update('product_feature',[
										'feature_name'			=>	$f_name,
										'feature_description'	=>	$f_des,
								 		'image'					=>	$f_img
							]);
			}
			
			if($this->input->post('feature_names')!==null){
				$featurename = $this->input->post('feature_names');
				$featuredes = $this->input->post('feature_description');
				$fimgs = $_FILES["feature_image"]["name"];
				for($i=0;$i<count($featurename);$i++){

					$ftmp = $_FILES["feature_image"]["tmp_name"][$i];
					$f_imgs = time().$fimgs[$i];
					$path = "assets/product_feature/".$f_imgs;
					move_uploaded_file($ftmp,$path);

					$fdata = [
						'feature_name'			=>	$featurename[$i],
						'feature_description'	=>	$featuredes[$i],
						'pro_id'				=>	$id,
						'image'					=>	$f_imgs,
						'status'				=>	'1',
						'row_created'			=> date("d/m/Y h:i:sa")
					];

					$this->fetch->insert_data('product_feature',$fdata);
				}
			}
			
			//product specification update
			$ids 		 = $this->input->post('specs_id');
			$spec_cat_id = $this->input->post('spec_cat_id');
			$specs_name	 = $this->input->post('specs_name');
			$specs_value = $this->input->post('specs_value');
			
			for($i=0;$i<count($ids);$i++)
			{
				$specification_result = $this->db->where(['id'=>$ids[$i]])
							 ->update('product_specification',[
										'cat_id' 	=> $this->input->post('pro_cat'),
										'spec_id'	=>	$spec_cat_id[$i],
										'name'		=>	$specs_name[$i],
										'value'		=>	$specs_value[$i],
								 		'ordering'	=>	$this->input->post('pro_tech'),
								 		'globally'	=>	$this->input->post('global')
							]);
			}
			
			if($this->input->post('spec_id')!==null){
				$spec_id = $this->input->post('spec_id');
			$spec_name = $this->input->post('spec_name');
			$spec_value = $this->input->post('spec_value');
			for($j=0;$j<count($spec_id);$j++){
				$spec_cat_id = $spec_id[$j];
				$spec_names = $spec_name[$j];
				$spec_values = $spec_value[$j];

				$sdata = [
					'product_id'	=>	$id,
					'spec_id'		=>	$spec_cat_id,
					'name'			=>	$spec_names,
					'value'			=>	$spec_values,
					'status'		=>	'1',
					'row_created'	=> date("d/m/Y h:i:sa")
				];

				$this->fetch->insert_data('product_specification',$sdata);
			}
			}
			
			// product image update
			$pro_img_id 	= $this->input->post('pro_img_id');
			$pro_img 		= $_FILES["pro_img"]["name"];
			
			for($i=0;$i<count($pro_img_id);$i++)
			{
				$ftmp = $_FILES["pro_img"]["tmp_name"][$i];
				$product_img = time().$pro_img[$i];
				$path = "assets/product_img/".$product_img;
				if (move_uploaded_file($ftmp, $path))  {
					$pro_img = $product_img;
				}
			else{
					$pro_img = $this->input->post('pro_img2')[$i];
			  }

				$pro_img_result = $this->db->where(['id'=>$pro_img_id[$i]])
							 ->update('pro_image',[
										'pro_img'	=>	$pro_img
							]);
			}
			
			
			// add product image
			$add_pro_img = 	$_FILES['add_pro_img']['name'];
			
			if(!empty($add_pro_img[0]))
			{
				for($i=0;$i<count($add_pro_img);$i++)
				{
					$ftmp = $_FILES["add_pro_img"]["tmp_name"][$i];
				
					$add_pro_imgs = time().$add_pro_img[$i];

					$path = "assets/product_img/".$add_pro_imgs;

					move_uploaded_file($ftmp,$path);

					$product_img_success = $this->fetch->insert_separate('pro_image',$add_pro_imgs,$id);
				}
			}
			else
			{
				
			}
			
			if(!empty($product_update) && !empty($feature_result) && !empty($specification_result) && !empty($pro_img_result) || !empty($product_img_success))
			{
				$this->session->set_flashdata('feedback',"Product Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/product_view/$id");	
			}

			else{
				$this->session->set_flashdata('feedback',"Product Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/product_view/$id");
			}
		}
		
				
		public function product_case_update($id)
		{
			$ids 				= $this->input->post('case_id');
			$name 				= $this->input->post('name');
			$use_case_img_name 	= $this->input->post('use_case_img_name');
			$uimg 				= $_FILES["use_case_img"]["name"];
			
			for($i=0;$i<count($ids);$i++)
				{
					$ftmp = $_FILES["use_case_img"]["tmp_name"][$i];
					$use_img = time().$uimg[$i];
					$path = "assets/use_cases/".$use_img;
					if (move_uploaded_file($ftmp, $path))  {
						$img = $use_img;
					}
				else{
						$img = $this->input->post('use_case_img_name')[$i];
				  }
				
					
					$result = $this->db->where(['id'=>$ids[$i]])
								 ->update('product_use_cases',[
											'pro_id'	=>	$id,
											'name'		=>	$name[$i],
											'img'		=>	$img
								]);
				}
			
			if($result)
			{
				$this->session->set_flashdata('feedback',"Product Cases Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/product_view/$id");	
			}

			else
			{
				$this->session->set_flashdata('feedback',"Product Cases Not Updated!! Please Try Again");
				$this->session->set_flashdata('feedback_class','alert-danger');
				return redirect("crud/product_view/$id");
			}
		}
		
		public function addusecase()
		{
			if( $this->form_validation->run('usecase') ){
				$imgs = $_FILES['img']['name'];
				
				if(!empty($imgs)){
                 	$config['upload_path'] = 'assets/use_cases';
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['file_name'] = $_FILES['img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('img')){
						$uploadData = $this->upload->data();
						$img = $uploadData['file_name'];
					}
					else{
						//$img = "";
						$this->upload->do_upload('img');
						$uploadData = $this->upload->data();
						$img = $uploadData['file_name'];
					}
				}
				else{
					$img = "default2.jpg";
				}
				
				$bannerimg = $_FILES['banner_img']['name'];
				
				if(!empty($bannerimg)){
                 	$config['upload_path'] = 'assets/use_cases';
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['file_name'] = $_FILES['banner_img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('banner_img')){
						$uploadData = $this->upload->data();
						$banner_img = $uploadData['file_name'];
					}
					else{
						$banner_img = "";
					}
				}
				else{
					$banner_img = "default.jpg";
				}
				
				$data = [
					'title' 			=> $this->input->post('title'),
					'meta_description'	=> $this->input->post('meta_description'),
					'product_id'		=> $this->input->post('pro_name'),
					'name'				=> $this->input->post('name'),
					'category'			=> $this->input->post('category'),
					'introduction'		=> $this->input->post('introduction'),
					'challenge'			=> $this->input->post('challenge'),
					'solution'			=> $this->input->post('solution'),
					'benefits'			=> $this->input->post('benefits'),
					'why'				=> $this->input->post('why'),
					'banner_img'		=> $banner_img,
					'img' 				=> $img,
					'status'			=> '1',
					'row_created'		=>	date("d/m/Y h:i:sa")
				];
					
				if($this->fetch->insert_data('product_usecase',$data))
				{
					$this->session->set_flashdata('feedback',"Product Use Case Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_usecase");	
				}

				else{
					$this->session->set_flashdata('feedback',"Product Use Case Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_usecase");
				}
			}
			else
			{
				$this->load->view('admin/add-usecase');
			}
		}
		
		// view use case page
		public function view_usecase()
		{
			$this->load->view('admin/view-usecase');
		}
		
		public function usecase_view($id){
			$res = $this->fetch->fetch_details('product_usecase','id',$id);
			$this->load->view('admin/usecase_view',['ress'=>$res]);		
		}
		
		public function editusecase($id)
		{
			$img2 = $this->input->post('img2');
			$img = $_FILES['img']['name'];
			
			if(!empty($img)){
				$config['upload_path'] = 'assets/use_cases/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp|svg';
				$config['file_name'] = $_FILES['img']['name'];

				//Load upload library and initialize configuration
				$this->load->library('upload',$config);
				$this->upload->initialize($config);

				if($this->upload->do_upload('img')){
					$uploadData = $this->upload->data();
					$imgs = $uploadData['file_name'];
				}
				else{
					$imgs = "";
				}
			}
			
			else{
				$imgs = $img2;
			}
			
			$bimg = $this->input->post('bimg');
			$banner_img = $_FILES['banner_img']['name'];
				if(!empty($banner_img)){
                 	$config['upload_path'] = 'assets/use_cases';
					$config['allowed_types'] = 'jpg|jpeg|png|webp|svg';
					$config['file_name'] = $_FILES['banner_img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('banner_img')){
						$uploadData = $this->upload->data();
						$banner_imgs = $uploadData['file_name'];
					}
					else{
						$banner_imgs = "";
					}
				}
				else{
					$banner_imgs = $bimg;
				}
			//echo $blog; exit;
			$data = [
					'title' 			=> $this->input->post('title'),
					'meta_description'	=> $this->input->post('meta_description'),
					'product_id'		=> $this->input->post('product_id'),
					'name'				=> $this->input->post('name'),
					'category'			=> $this->input->post('category'),
					'introduction'		=> $this->input->post('introduction'),
					'challenge'			=> $this->input->post('challenge'),
					'solution'			=> $this->input->post('solution'),
					'benefits'			=> $this->input->post('benefits'),
					'why'				=> $this->input->post('why'),
					'banner_img'		=> $banner_imgs,
					'img' 				=> $imgs,
					'status'			=> $this->input->post('status'),
				];
			
			$usecase_update = $this->fetch->update_condition('product_usecase',$data,'id',$id);
			
			if(!empty($usecase_update))
			{
				$this->session->set_flashdata('feedback',"Use Case Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/usecase_view/$id");	
			} 

			else{
				$this->session->set_flashdata('feedback',"Use Case Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/usecase_view/$id");
			}
		}
		
		public function usecase_delete($id)
		{
			$img = $this->fetch->get_username($id,"product_usecase","img");
			$banner_img = $this->fetch->get_username($id,"product_usecase","banner_img");
			if($this->fetch->delete('id',$id,'product_usecase'))
			{
				unlink("assets/use_cases/" . $img);
				unlink("assets/use_cases/" . $banner_img);
				
				$this->session->set_flashdata('feedback',"Use Case Deleted");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_usecase");
			}
			else{
				$this->session->set_flashdata('feedback',"Use Case Not Deleted");
				$this->session->set_flashdata('feedback_class','alert-danger');
				return redirect("crud/view_usecase");
			}
		}
		
		public function product_image_update($id)
		{
			$pro_img_id 				= $this->input->post('pro_img_id');
			$pro_img 			= $_FILES["pro_img"]["name"];
			
			for($i=0;$i<count($pro_img_id);$i++)
				{
					$ftmp = $_FILES["pro_img"]["tmp_name"][$i];
					$product_img = time().$pro_img[$i];
					$path = "assets/product_img/".$product_img;
					if (move_uploaded_file($ftmp, $path))  {
						$img = $product_img;
					}
				else{
						$img = $this->input->post('pro_img2')[$i];
				  }
				
					$result = $this->db->where(['id'=>$pro_img_id[$i]])
								 ->update('product_img',[
											'pro_id'	=>	$id,
											'img'		=>	$img
								]);
				}
			
			if($result)
			{
				$this->session->set_flashdata('feedback',"Product Image Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/product_view/$id");	
			}

			else
			{
				$this->session->set_flashdata('feedback',"Product Image Not Updated!! Please Try Again");
				$this->session->set_flashdata('feedback_class','alert-danger');
				return redirect("crud/product_view/$id");
			}
		}
		
		public function product_img($id)
		{
			$proimg = 	$_FILES['pro_img']['name'];
			if(!empty($proimg[0]))
			{
				for($i=0;$i<count($proimg);$i++)
				{
					$ftmp = $_FILES["pro_img"]["tmp_name"][$i];
					$pro_img = time().$proimg[$i];
					$path = "assets/product_img/".$pro_img;
					move_uploaded_file($ftmp,$path);
					$this->fetch->insert_separate('product_img',$id,$pro_img);
				}
			}
			else
			{
				$this->fetch->insert_separate('product_img',$product_id,"default.png");
			}
			$this->session->set_flashdata('feedback',"Product Image Succesfully Updated");
			$this->session->set_flashdata('feedback_class','alert-success');
			return redirect("crud/product_view/$id");
		}
		
		//product delete
		public function product_delete($id)
		{
			$img_id = $this->fetch->fetch_detail("pro_image","pro_id",$id);
			$manual = $this->fetch->get_username($id,"products","user_manual");
			$wiring_scheme = $this->fetch->get_username($id,"products","wiring_scheme");
			$brochure = $this->fetch->get_username($id,"products","brochure");
			$driver = $this->fetch->get_username($id,"products","driver");
			$feature = $this->fetch->fetch_detail("product_feature","pro_id",$id);
			$specification = $this->fetch->fetch_detail("product_specification","product_id",$id);
			if($this->fetch->delete('id',$id,'products'))
			{
				unlink("assets/manual/" . $manual);
				unlink("assets/wiring/" . $wiring_scheme);
				unlink("assets/brochure/" . $brochure);
				unlink("assets/driver/" . $driver);
				
				foreach($img_id as $img)
				{
					$result = $this->db->delete('pro_image',[
						'id'	=>	$img->id
					]);
					unlink("assets/product_img/" . $img->pro_img);
				}
				
				foreach($feature as $f)
				{
					$fresult = $this->db->delete('product_feature',[
						'id'	=>	$f->id
					]);
					unlink("assets/product_feature/" . $f->image);
				}
				
				foreach($specification as $s)
				{
					$sresult = $this->db->delete('product_specification',[
						'id'	=>	$s->id
					]);
				}
				
				$this->session->set_flashdata('feedback',"Product Deleted");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_product");
			}
			else{
				$this->session->set_flashdata('feedback',"Product Not Deleted");
				$this->session->set_flashdata('feedback_class','alert-danger');
				return redirect("crud/view_product");
			}
		}
		
		
		//add blog
		public function addblog()
		{
			
			if( $this->form_validation->run('blog') )
			{
				$img = $_FILES['img']['name'];
				if(!empty($img)){
                 	$config['upload_path'] = 'assets/img/blog';
					$config['allowed_types'] = 'jpg|jpeg|png|webp|svg';
					$config['file_name'] = $_FILES['img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('img')){
						$uploadData = $this->upload->data();
						$img = $uploadData['file_name'];
					}
					else{
						$img = "";
					}
				}
				else{
					$img = "";
				}
				
				$banner_img = $_FILES['banner_img']['name'];
				if(!empty($banner_img)){
                 	$config['upload_path'] = 'assets/img/blog';
					$config['allowed_types'] = 'jpg|jpeg|png|webp|svg';
					$config['file_name'] = $_FILES['banner_img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('banner_img')){
						$uploadData = $this->upload->data();
						$banner_img = $uploadData['file_name'];
					}
					else{
						$banner_img = "";
					}
				}
				else{
					$banner_img = "";
				}
				
				$current_date = date("d F Y");
				
				$data = [
					'title' 			=> $this->input->post('title'),
					'meta_description'	=> $this->input->post('meta_description'),
					'category'			=> $this->input->post('category'),
					'heading'			=> $this->input->post('heading'),
					'short_description'	=> $this->input->post('short_description'),
					'table_of_content'	=> $this->input->post('table_of_content'),
					'description'		=> $this->input->post('description'),
					'img' 				=> $img,
					'benefits'			=> $this->input->post('benefits'),
					'why_atlanta'		=> $this->input->post('why_atlanta'),
					'banner_img'		=> $banner_img,
					'date' 				=> $current_date,
					'status'			=> '1',
				];
					
				$this->fetch->insert_data('blog',$data);
				
				$this->session->set_flashdata('feedback',"Product  Succesfully Added");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_blog");	
			}
			
			else
			{
				$this->load->view('admin/view-blog');
			}
		}
		
		
		public function view_blog()
		{
			$this->load->view('admin/view-blog');
		}
		
		//blog view
		public function blog_view($id)
		{
			$res = $this->fetch->fetch_details('blog','id',$id);
			$this->load->view('admin/blog_view',['ress'=>$res]);
		}
		
		//blog update redirection
		/*public function blog_update($id)
		{
			$res = $this->fetch->fetch_details('blog','id',$id);
		
			$this->load->view('admin/blog_edit',['ress'=>$res]);
		}*/
		
		//blog update
		public function editblog($id)
		{
			$img2 = $this->input->post('img2');
			$manual = $_FILES['img']['name'];
			
			if(!empty($manual)){
				$config['upload_path'] = 'assets/img/blog/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp|svg';
				$config['file_name'] = $_FILES['img']['name'];

				//Load upload library and initialize configuration
				$this->load->library('upload',$config);
				$this->upload->initialize($config);

				if($this->upload->do_upload('img')){
					$uploadData = $this->upload->data();
					$blog = $uploadData['file_name'];
				}
				else{
					$blog = "";
				}
			}
			
			else{
				$blog = $img2;
			}
			
			$bimg = $this->input->post('bimg');
			$banner_img = $_FILES['banner_img']['name'];
				if(!empty($banner_img)){
                 	$config['upload_path'] = 'assets/img/blog';
					$config['allowed_types'] = 'jpg|jpeg|png|webp|svg';
					$config['file_name'] = $_FILES['banner_img']['name'];

					//Load upload library and initialize configuration
					$this->load->library('upload',$config);
					$this->upload->initialize($config);

					if($this->upload->do_upload('banner_img')){
						$uploadData = $this->upload->data();
						$banner_img = $uploadData['file_name'];
					}
					else{
						$banner_img = "";
					}
				}
				else{
					$banner_img = $bimg;
				}
			//echo $blog; exit;
			$data = [
					'title' 			=> $this->input->post('title'),
					'meta_description'	=> $this->input->post('meta_description'),
					'category'			=> $this->input->post('category'),
					'heading'			=> $this->input->post('heading'),
					'short_description'	=> $this->input->post('short_description'),
					'table_of_content'	=> $this->input->post('table_of_content'),
					'description'		=> $this->input->post('description'),
					'img' 				=> $blog,
					'benefits'			=> $this->input->post('benefits'),
					'why_atlanta'		=> $this->input->post('why_atlanta'),
					'banner_img'		=> $banner_img,
					'status'			=>	$this->input->post('status')
				];
			
			$blog_update = $this->fetch->update_condition('blog',$data,'id',$id);
			
			if(!empty($blog_update))
			{
				$this->session->set_flashdata('feedback',"Product Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/blog_view/$id");	
			} 

			else{
				$this->session->set_flashdata('feedback',"Product Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/blog_view/$id");
			}
		}
		
		public function blog_delete($id)
		{
			$img = $this->fetch->get_username($id,"blog","img");
			if($this->fetch->delete('id',$id,'blog'))
			{
				unlink("assets/img/blog/" . $img);
								
				$this->session->set_flashdata('feedback',"Blog Deleted");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_blog");
			}
			else{
				$this->session->set_flashdata('feedback',"Blog Not Deleted");
				$this->session->set_flashdata('feedback_class','alert-danger');
				return redirect("crud/view_blog");
			}
		}
		
		
		public function addwikicategory()
		{
			$current_date = date("d F Y");

			$data = [
				'name'			=> $this->input->post('name'),
				'status'		=> '1',
				'created_on' 	=> $current_date,
			];

			$this->fetch->insert_data('wiki_category',$data);

			$this->session->set_flashdata('feedback',"Wiki Category Succesfully Added");
			$this->session->set_flashdata('feedback_class','alert-success');
			return redirect("crud/view_wiki_category");	
		}
		
		
		public function view_wiki_category()
		{
			$this->load->view('admin/view-wiki-category');
		}
		
		public function wiki_cat_view($id)
		{
			$res = $this->fetch->fetch_details('wiki_category','id',$id);
			$this->load->view('admin/wiki_cat_view',['ress'=>$res]);
		}
		
		public function editwikicat($id)
		{
			
			$data = [
					'name' 		=> $this->input->post('name'),
					'status'	=> $this->input->post('status')
				];
			
			$blog_update = $this->fetch->update_condition('wiki_category',$data,'id',$id);
			
			if(!empty($blog_update))
			{
				$this->session->set_flashdata('feedback',"Wiki Category Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/wiki_cat_view/$id");	
			} 

			else{
				$this->session->set_flashdata('feedback',"Wiki Category Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/wiki_cat_view/$id");
			}
		}
		
		public function wiki_cat_delete($id)
		{
			if($this->fetch->delete('id',$id,'wiki_category'))
			{
				$this->session->set_flashdata('feedback',"Wiki Category Deleted");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_wiki_category");
			}
		}
		
		public function addwikisubcategory()
		{
			$current_date = date("d F Y");
			$product = $this->input->post('product');
			$category = $this->input->post('category');
			$subcategory = $this->input->post('name');
			
			for($i=0;$i<count($product);$i++)
			{
				$pr = $product[$i];
				$cat = $category[$i];
				$sc = $subcategory[$i];
				
				$data = [
						'pid'				=> $pr,
						'wiki_category'		=> $cat,
						'subcategory'		=> $sc,
						'status'			=> '1',
						'created_on' 		=> $current_date,
					];
				$this->fetch->insert_data('wiki_subcategory',$data);
			}

			$this->session->set_flashdata('feedback',"Wiki Sub Category Succesfully Added");
			$this->session->set_flashdata('feedback_class','alert-success');
			return redirect("crud/view_wiki_subcategory");	
		}
		
		public function view_wiki_subcategory()
		{
			$this->load->view('admin/view-wiki-subcategory');
		}
		
		public function wiki_subcat_view($id)
		{
			$res = $this->fetch->fetch_details('wiki_subcategory','id',$id);
			$this->load->view('admin/wiki_subcat_view',['ress'=>$res]);
		}
		
		public function editwikisubcat($id)
		{
			
			$data = [
					'pid'			=> $this->input->post('product'),
					'wiki_category'	=> $this->input->post('category'),
					'subcategory'	=> $this->input->post('name'),
					'status'		=> $this->input->post('status')
				];
			
			$blog_update = $this->fetch->update_condition('wiki_subcategory',$data,'id',$id);
			
			if(!empty($blog_update))
			{
				$this->session->set_flashdata('feedback',"Wiki Sub Category Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/wiki_subcat_view/$id");	
			} 

			else{
				$this->session->set_flashdata('feedback',"Wiki Sub Category Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/wiki_subcat_view/$id");
			}
		}
		
		public function wiki_subcat_delete($id)
		{
			if($this->fetch->delete('id',$id,'wiki_subcategory'))
			{
				$this->session->set_flashdata('feedback',"Wiki Sub Category Deleted");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_wiki_subcategory");
			}
		}
		
		public function addwiki()
		{
			
			if( $this->form_validation->run('wiki') )
			{
				$current_date = date("d F Y");
				
				$data = [
					'title' 			=> $this->input->post('title'),
					'meta_description'	=> $this->input->post('meta_description'),
					'pid'				=> $this->input->post('product'),
					'wiki_category'		=> $this->input->post('category'),
					'wiki_subcategory'		=> $this->input->post('subcategory'),
					'discription'		=> $this->input->post('description'),
					'status'			=> '1',
					'created_on' 		=> $current_date,
				];
					
				$this->fetch->insert_data('wiki_content',$data);
				
				$this->session->set_flashdata('feedback',"Wiki Succesfully Added");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_wiki");	
			}
			
			else
			{
				$this->load->view('admin/view-wiki');
			}
		}
		
		public function view_wiki()
		{
			$this->load->view('admin/view-wiki');
		}
		
		public function wiki_view($id)
		{
			$res = $this->fetch->fetch_details('wiki_content','id',$id);
			$this->load->view('admin/wiki_view',['ress'=>$res]);
		}
		
		public function editwiki($id)
		{
			$data = [
					'title' 			=> $this->input->post('title'),
					'meta_description'	=> $this->input->post('meta_description'),
					'pid'				=> $this->input->post('product'),
					'wiki_category'		=> $this->input->post('category'),
					'wiki_subcategory'		=> $this->input->post('subcategory'),
					'discription'		=> $this->input->post('description'),
					'status'			=> $this->input->post('status'),
				];
			
			$wiki_update = $this->fetch->update_condition('wiki_content',$data,'id',$id);
			
			if(!empty($wiki_update))
			{
				$this->session->set_flashdata('feedback',"Wiki Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/wiki_view/$id");	
			} 

			else{
				$this->session->set_flashdata('feedback',"Wiki Succesfully Updated");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/wiki_view/$id");
			}
		}
		
		public function wiki_delete($id)
		{
			if($this->fetch->delete('id',$id,'wiki_content'))
			{
				$this->session->set_flashdata('feedback',"Wiki Deleted");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_wiki");
			}
		}
		
		// add jobs
		public function addjobs()
		{
			if($this->form_validation->run('jobs'))
			{
				$data = [
					'job_position' 			=> $this->input->post('job_position'),
					'location' 				=> $this->input->post('location'),
					'work_experience' 		=> $this->input->post('work_experience'),
					'qualification' 		=> $this->input->post('qualification'),
					'openings' 				=> $this->input->post('openings'),
					'roles' 				=> $this->input->post('roles'),	
					'requirements' 			=> $this->input->post('requirements'),
					'status'				=> '1'
				];	
				
				if($this->fetch->insert_data('career',$data))
				{
					$this->session->set_flashdata('feedback',"Job Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_jobs");	
				}

				else{
					$this->session->set_flashdata('feedback',"Job Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_jobs");
				}
			}
			else{
				$this->load->view('admin/add-jobs');
			}
		}
		
		// view jobs category page
		public function view_jobs()
		{
			$this->load->view('admin/view-jobs');
		}
		
		//job edit view
		public function job_update($id)
		{
			$res = $this->fetch->fetch_details('career','id',$id);
		
			$this->load->view('admin/job_edit',['ress'=>$res]);
		}
		
		//job update
		public function editjobs($id)
		{
			if( $this->form_validation->run('jobs') )
			{
				$data = [
					'job_position' 			=> $this->input->post('job_position'),
					'location' 				=> $this->input->post('location'),
					'work_experience' 		=> $this->input->post('work_experience'),
					'qualification' 		=> $this->input->post('qualification'),
					'openings' 				=> $this->input->post('openings'),
					'roles' 				=> $this->input->post('roles'),	
					'requirements' 			=> $this->input->post('requirements'),
					'status'				=> $this->input->post('status'),
				];
				
				if($this->fetch->update_condition('career',$data,'id',$id))
				{
					$this->session->set_flashdata('feedback',"Job Succesfully Updated");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_jobs");	
				}

				else{
					$this->session->set_flashdata('feedback',"Job Not Updated!! Please Try Again");
					$this->session->set_flashdata('feedback_class','alert-danger');
					return redirect("crud/view_jobs");
				}
			}
			
			else
			{
				$this->load->view("admin/view-jobs");
			}
		}
		
		// delete job
		public function job_delete($id)
		{
			if($this->fetch->delete('id',$id,'career'))
			{
				$this->load->view('admin/view-jobs');
			}
			else{
				$this->load->view('admin/view-jobs');
			}
		}
		
		//Add FAQ
		public function addfaq()
		{
			if( $this->form_validation->run('faq') )
			{
				$data = [
					'question' 		=> $this->input->post('question'),
					'answer' 		=> $this->input->post('answer'),
					'status'		=> '1'
				];	
				
				if($this->fetch->insert_data('faq',$data))
				{
					$this->session->set_flashdata('feedback',"FAQ Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_faq");	
				}

				else{
					$this->session->set_flashdata('feedback',"FAQ Succesfully Added");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_faq");
				}
			}
			else
			{
				$this->load->view('admin/add-faq');
			}
		}
		
		public function view_faq()
		{
			$this->load->view('admin/view-faq');
		}
		
		public function faq_update()
		{
			if( $this->form_validation->run('faq') )
			{
				$id = $this->input->post("id");
				$data = [
					'question' 		=> $this->input->post('question'),
					'answer' 		=> $this->input->post('answer'),
					'status'		=> $this->input->post('status'),
				];
				
				if($this->fetch->update_condition('faq',$data,'id',$id))
				{
					$this->session->set_flashdata('feedback',"FAQs Succesfully Updated");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("crud/view_faq");	
				}

				else{
					$this->session->set_flashdata('feedback',"Faqs Not Updated!! Please Try Again");
					$this->session->set_flashdata('feedback_class','alert-danger');
					return redirect("crud/view_faq");
				}
			}
			
			else
			{
				$this->load->view("admin/view-faq");
			}
		}
		
		public function faq_delete($id)
		{
			if($this->fetch->delete('id',$id,'faq'))
			{
				$this->load->view('admin/view-faq');
			}
			else{
				$this->load->view('admin/view-faq');
			}
		}
		//TV Program add
		public function addtvprogram()
		{
			if($this->form_validation->run('tvprogram'))
			{
				$data = [
							'url' 		=> $this->input->post('url'),
							'status'	=> $this->input->post('status')
				];
				
				if($this->fetch->insert_data('tvprogram',$data))
				{
					$this->session->set_flashdata('feedback',"TV Program Succesfully Addedd");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("admin/page/view-tv-program");	
				}

				else{
					$this->session->set_flashdata('feedback',"TV Program Succesfully Addedd");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("admin/page/view-tv-program");
				}
			}
			
			else
			{
				$this->load->view('admin/view-tv-program');
			}
		}
		
		
		public function tvprogram_update($id)
		{
			$res = $this->fetch->fetch_details('tvprogram','id',$id);
		
			$this->load->view('admin/tvprogram_edit',['ress'=>$res]);
		}
		
		
		public function edittvprogram($id)
		{
			if($this->form_validation->run('tvprogram'))
			{
				$data = [
							'url'	=>	$this->input->post('url'),
							'status'=>	$this->input->post('status')
					
				];
				
				if($this->fetch->update_condition('tvprogram',$data,'id',$id))
				{
					$this->session->set_flashdata('feedback',"TV Program Succesfully Updated");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("admin/page/view-tv-program");	
				}

				else{
					$this->session->set_flashdata('feedback',"TV Program Succesfully Updated");
					$this->session->set_flashdata('feedback_class','alert-success');
					return redirect("admin/page/view-tv-program");
				}
			}
			else
			{
				$this->load->view("admin/view-tv-program");
			}
		}
		
		public function tvprogram_delete($id)
		{
			if($this->fetch->delete('id',$id,'tvprogram'))
			{
				$this->load->view('admin/view-tv-program');
			}
			else{
				$this->load->view('admin/view-tv-program');
			}
		}
		
		
		//testimonial CRUD Operation
		
		public function addtestimonial()
		{
			if($this->form_validation->run('testimonial'))
			{
				$maxsize    = 2097152;
				$img1 = $_FILES['img1']['name'];
				$size_img1 = $_FILES['img1']['size'];
				
				if(empty($img1))
				{
					$testimonial_file='default.png';
				}
				
				else
				{
					if(($size_img1 >= $maxsize) || ($size_img1==0))
					{
						$error1='error';
						$this->session->set_flashdata('feedback','File too large. File must be less than 2 megabytes.');
						$this->session->set_flashdata('feedback_class','alert-danger');
						return redirect('admin/page/add-testimonial');
					}
					
					else
					{
						$ftmp = $_FILES["img1"]["tmp_name"];
						$testimonial_file = time().$img1;

						$path = "assets/testimonial/".$testimonial_file;

						move_uploaded_file($ftmp,$path);
					}
				}
				
				$data = [
							'name'			=>	$this->input->post('name'),
							'description'	=>	$this->input->post('description'),
							'img'			=>	$testimonial_file,
							'status'		=>	$this->input->post('status')
				];
				
				if(empty($error1))
				{
					if($this->fetch->insert_data('testimonial',$data))
					{
						$this->session->set_flashdata('feedback',"Testimonial Successfully Addedd");
						$this->session->set_flashdata('feedback_class','alert-success');
						return redirect("admin/page/view-testimonial");	
					}
					
					else
					{
						$this->session->set_flashdata('feedback',"Testimonial Successfully Addedd");
						$this->session->set_flashdata('feedback_class','alert-success');
						return redirect("admin/page/view-testimonial");
					}
					
				}
				
				else
				{
					$this->session->set_flashdata('feedback',"Please Upload Image less than 2 MB");
					$this->session->set_flashdata('feedback_class','alert-danger');
					return redirect("admin/page/view-testimonial");
				}
				
			}
			else
			{
				$this->load->view('admin/view-testimonial');	
			}
		}
		
		
		public function testimonial_update($id)
		{
			$res = $this->fetch->fetch_details('testimonial','id',$id);
		
			$this->load->view('admin/testimonial_edit',['ress'=>$res]);
		}
		
		
		public function edittestimonial($id)
		{
			if($this->form_validation->run('testimonial'))
			{
				$maxsize    = 2097152;
				$img1 = $_FILES['img1']['name'];
				$size_img1 = $_FILES['img1']['size'];
				
				if(empty($img1))
				{
					$img1_file=$this->input->post('image');
				}
				
				else
				{
					if(($size_img1 >= $maxsize) || ($size_img1==0))
					{
						$error1='error';
						$this->session->set_flashdata('feedback','File too large. File must be less than 2 megabytes.');
						$this->session->set_flashdata('feedback_class','alert-danger');
						return redirect("crud/testimonial_update/{$id}");
					}
					
					else
					{
						$ftmp = $_FILES["img1"]["tmp_name"];
						$img1_file = time().$img1;

						$path = "assets/testimonial/".$img1_file;

						move_uploaded_file($ftmp,$path);
					}
				}
				
				$data = [
							'name'			=>	$this->input->post('name'),
							'designation'	=>	$this->input->post('designation'),
							'description'	=>	$this->input->post('description'),
							'img'			=>	$img1_file,
							'status'		=>	$this->input->post('status')
				];
				
				if(empty($error1))
				{
					
					if($this->fetch->update_condition('testimonial',$data,'id',$id))
					{
						$this->session->set_flashdata('feedback',"Testimonial Succesfully Updated");
						$this->session->set_flashdata('feedback_class','alert-success');
						return redirect("admin/page/view-testimonial");	
					}
					
					else{
						$this->session->set_flashdata('feedback',"Testimonial Succesfully Updated");
						$this->session->set_flashdata('feedback_class','alert-success');
						return redirect("admin/page/view-testimonial");
					}
					
				}
				
				else
				{
					$this->session->set_flashdata('feedback',"Please Upload Image less than 2 MB");
					$this->session->set_flashdata('feedback_class','alert-danger');
					return redirect("admin/page/view-testimonial");
				}
				
			}
			
			else
			{
				$this->load->view("admin/view-testimonial");
			}
		}

		public function user_delete($id)
		{
			if($this->fetch->delete('id',$id,'users'))
			{
				
				$this->session->set_flashdata('feedback',"User Deleted");
				$this->session->set_flashdata('feedback_class','alert-success');
				return redirect("crud/view_user");
			}
			else{
				$this->session->set_flashdata('feedback',"Product Not Deleted");
				$this->session->set_flashdata('feedback_class','alert-danger');
				return redirect("crud/view_user");
			}
		}
		
		public function view_user()
		{
			$this->load->view('admin/users');
		}
		
		
		public function testimonial_delete($id)
		{
			if($this->fetch->delete('id',$id,'testimonial'))
			{
				$this->load->view('admin/view-testimonial');
			}
			else{
				$this->load->view('admin/view-testimonial');
			}
		}
		
		public function multiple_job_delete(){
			if($this->input->post('bulk_delete_submit')){
				// Get all selected IDs
				$ids = $this->input->post('checked_id');
				//echo print_r($ids); exit;
				 // If id array is not empty
				if(!empty($ids)){
					// Delete records from the database
					$delete = $this->fetch->delete_multiple($ids,"career_form");

					// If delete is successful
					if($delete){
						$this->session->set_flashdata('feedback',"Jobs Form Succesfully Updated");
						$this->session->set_flashdata('feedback_class','alert-success');
						return redirect("admin/page/job_application");
					}
					else{
						$this->session->set_flashdata('feedback',"Some Error Ocurred");
						$this->session->set_flashdata('feedback_class','alert-danger');
						return redirect("admin/page/job_application");
					}
				}
				else{
					$this->session->set_flashdata('feedback',"Select at least 1 record to delete.");
					$this->session->set_flashdata('feedback_class','alert-danger');
					return redirect("admin/page/job_application");
				}
			}
		}
		
	}
?>