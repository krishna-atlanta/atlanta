<?php 
    defined('BASEPATH') OR exit('No direct script access allowed');
	class Admin extends CI_Controller
	{
		//Constructor Declaration
		public function __construct(){
			parent::__construct();
			$this->load->model('Fetch_datas','fetch'); 
		}
		
		
		public function index()
		{

			$this->load->view('admin/index');
		}
		
		public function home()
		{
			if( ! $this->session->userdata('user_id'))
			{
				return redirect('login');

			}
			$cat_count = $this->fetch->count_list("product_categories","status","1");
			$pro_count = $this->fetch->count_list("products","status","1");
			$faq_count = $this->fetch->count_list("faq","status","1");
			$job_count = $this->fetch->count_list("career","status","1");
			$career_count = $this->fetch->counts("career_form");
//			$support_count = $this->fetch->counts("support");
//			$partner_count = $this->fetch->counts("partner");
			$contact_count = $this->fetch->counts("contact");
			
			/*$this->load->view('admin/home',["category"=>$cat_count,"product"=>$pro_count,"faq"=>$faq_count,"job"=>$job_count,"career"=>$career_count,"support"=>$support_count,"partner"=>$partner_count,"contact"=>$contact_count]);*/
			$this->load->view('admin/home',["category"=>$cat_count,"product"=>$pro_count,"faq"=>$faq_count,"job"=>$job_count,"career"=>$career_count,"contact"=>$contact_count]);
		}
		
		// redirect page function
		public function page($data)
		{
			if( !$this->session->userdata('user_id') ){
				return redirect('login/index');
			}
			else{
				$this->load->view('admin/'.$data);
			}
			
			
		}
		
	
		
		
	}
?>