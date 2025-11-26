<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('Fetch_datas','fetch');
	}
	public function index()
	{
		
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->latest_cond("DESC","status","1",$desc,"product_categories");
		$all = $this->fetch->fetch_all("product_categories");
		$ais_140 = $this->fetch->fetch_details('products','pro_cat','AIS-140 (Vehicle Tracking Device)');
//		$product = $this->fetch->latest_product("DESC","latest","1","status","1","10","products");
		$this->load->view('public/index',["cat"=>$all,"ais"=>$ais_140,"catasc"=>$cat_asc,"catdesc"=>$cat_des]);
	}
	
	public function product(){
		$query = $this->input->post('search');
		$arr = ['pro_name'=>$query,'pro_cat'=>$query];
		$search_data = $this->fetch->search("products",$arr);	
		
		$arr2 = ['title'=>$query,'name'=>$query];
		$cat_search = $this->fetch->search("product_categories",$arr2);
		
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->latest_cond("DESC","status","1",$desc,"product_categories");
		$all = $this->fetch->fetch_all("product_categories");
		$ais_140 = $this->fetch->fetch_details('products','pro_cat','AIS-140 (Vehicle Tracking Device)');
//		$product = $this->fetch->latest_product("DESC","latest","1","status","1","10","products");
		$this->load->view('public/search',["search"=>$search_data,"cat_search"=>$cat_search,"cat"=>$all,"ais"=>$ais_140,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"search_for"=>$query]);
	}
	public function suggest() {
	    $query = trim($this->input->post('query'));
	    $output = '';

	    if (!empty($query)) {
	        // Fetch matching results (adjust based on your model)
	        $arr = ['title' => $query, 'meta_description' => $query];
	        $results = $this->fetch->search_wiki("products", $arr);

	        if (!empty($results)) {
	            $output .= '<ul class="list-group list-group-flush">';
	            foreach ($results as $row) {
	                $output .= '<li class="list-group-item suggest-item" style="cursor:pointer;">'
	                         . htmlspecialchars($row['title']) . 
	                         '</li>';
	            }
	            $output .= '</ul>';
	        }
	    }

	    echo $output;
	}

	
	// public function wiki(){
	// 	$query = $this->input->post('search');
		
	// 	$ar = ['title'=>$query,'pro_name'=>$query,'pro_tech'=>$query,'type'=>$query,'description'=>$query,'meta_description'=>$query];
	// 	$pro_search = $this->fetch->search("products",$ar);

	// 	$this->load->view('public/wiki_search',["search"=>$pro_search,"search_for"=>$query]);
	// }

	public function wiki(){
    if($this->input->server('REQUEST_METHOD') === 'POST'){
        $query = trim($this->input->post('search'));
        // Redirect to GET method with query string
        redirect('search/wiki?query=' . urlencode($query));
    } else {
        $query = $this->input->get('query');
        if($query){
            $ar = [
                'title' => $query,
                'pro_name' => $query,
                'pro_tech' => $query,
                'type' => $query,
                'description' => $query,
                'meta_description' => $query
            ];
            $pro_search = $this->fetch->search("products", $ar);
            $this->load->view('public/wiki_search', ["search" => $pro_search, "search_for" => $query]);
        } else {
            // No query, show the normal wiki home page
            $this->load->view('public/wiki_home');
        }
    }
}
}