<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Fetch_datas extends CI_Model
{
	//login check function
	public function validate_user($tab,$uname,$pwd)
	{
		$query	=	$this->db
							->where(['username'=>$uname,'password'=>$pwd])
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->id;
		}
		else
		{
			return FALSE;
		}
	}
	
	//get username function
	public function get_username($id,$tab,$value)
	{
		$query	=	$this->db
							->where('id',$id)
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->$value;
		}
		else
		{
			return FALSE;
		}
		
		
	}
	
	// add function
	public function insert_data($tab,$post)
	{
		$query = $this->db->insert($tab,$post);
	}

	public function register($data) {
        $this->db->insert('users', $data);
    }

    public function get_user_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row_array();
    }

    public function verify_user($email) {
        $this->db->where('email', $email);
        $this->db->update('users', ['is_verified' => 1, 'otp' => null]);
    }

    public function get_pending_users() {
	    return $this->db->where('status', 0)->get('users')->result_array();
	}

	public function update_user_status($email, $data) {
	    return $this->db->where('email', $email)->update('users', $data);
	}
	
	// fetch the data
	public function fetch_all($tab)
	{
		$query = $this->db
					->select()
					->get($tab);

		return $query->result();
	}
	
	public function fetch_all_cond($tab,$status)
	{
		$query = $this->db
					->select()
					->where("status",$status)
					->get($tab);

		return $query->result();
	}
	
	public function fetch_all_cond_except($tab,$ids,$status)
	{
		$query = $this->db
					->select()
					->where_not_in('id', $ids)
					->where("status",$status)
					->get($tab);

		return $query->result();
	}
	
	public function fetch_all_latest($tab)
	{
		$query = $this->db
					->select()
					->order_by('id','DESC')
					->get($tab);

		return $query->result();
	}
	public function fetch_all_latest2($tab,$status)
	{
		$query = $this->db
					->select()
					->order_by('id','DESC')
					->where("status",$status)
					->get($tab);

		return $query->result();
	}

	public function fetch_filter($tab,$filter_id,$cat_id,$group)
	{
		$query = $this->db
					->select()
					->distinct()
					->where("filter_id",$filter_id)
					->where("cat_id",$cat_id)
					->group_by($group)
					->get($tab);

		return $query->result();
	}

	public function fetch_distinct($tab,$id,$status)
	{
		$query = $this->db
					->distinct()
					->select($id)
					->where('status',$status)
					->get($tab);

		return $query->result();
	}

	public function fetch_all_distinct($tab)
	{
		$query = $this->db
					->distinct()
					->get($tab);

		return $query->result();
	}

	public function search_wiki($table, $conditions) {
	    $this->db->from($table);
	    foreach ($conditions as $column => $value) {
	        $this->db->like($column, $value);
	    }
	    $query = $this->db->get();
	    return $query->result_array();
	}

	public function wiki(){
		 $this->db->select('p.id as product_id, p.pro_name, p.pro_cat as category_id, pc.name as category_name, pc.short_description');
    $this->db->from('wiki_content wc');
    $this->db->join('products p', 'wc.pid = p.id');
    $this->db->join('product_categories pc', 'p.pro_cat = pc.id');
    $this->db->order_by('pc.id', 'ASC'); // optional, for neat display
    $query = $this->db->get();
    return $query->result(); // return flat list
	}

	public function save_trusted_device($email, $token)
	{
	    $hashed_token = hash('sha256', $token);

	    $this->db->insert('trusted_devices', [
	        'email' => $email,
	        'device_token' => $hashed_token,
	        'expires_at' => date('Y-m-d H:i:s', strtotime('+7 days'))
	    ]);
	}

	public function is_trusted_device($email, $token)
	{
	    if (!$token) return false;

	    $hashed_token = hash('sha256', $token);
	    $this->db->where('email', $email);
	    $this->db->where('device_token', $hashed_token);
	    $this->db->where('expires_at >=', date('Y-m-d H:i:s'));
	    $query = $this->db->get('trusted_devices');

	    return $query->num_rows() > 0;
	}
	
	//update function
	public function update_condition($tab,$update,$where,$value)
	{
		return	$this->db
							->where($where,$value)
							->update($tab,$update);
	}
	
	// delete function
	public function delete($val , $id, $tab)
	{
		return $this->db->where($val, $id)
						->delete($tab);
	}
	
	public function delete_multiple($id,$tblName){
        if(is_array($id)){
            $this->db->where_in('id', $id);
        }else{
            $this->db->where('id', $id);
        }
        $delete = $this->db->delete($tblName);
        return $delete?true:false;
    }
	
	// fetch one row 
	public function fetch_details($tab,$condition,$value)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->get();

		return $query->row();
	}
	
	// fetch all row with condition
	public function fetch_detail($tab,$condition,$value)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->get();

		return $query->result();
	}
	
	public function limit_offset($tab,$condition,$value,$record,$offset)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->limit($record,$offset)
							->get();

		return $query->result();
	}
	
	public function fetch_array($tab,$where,$value)
	{
		$query	=	$this->db
							->select("id")
							->where($where,$value)
							->get($tab);
		return $query->result();

	}
	
	// fetch multiple condition value
	public function fetch_multiple_detail($tab,$condition,$value,$condition2,$value2)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->order_by('id','ASC')
							->get();

		return $query->result();
	}
	
	public function fetch_multiple_detail2($tab,$condition,$value,$condition2,$value2,$condition3,$value3)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->where($condition3,$value3)
							->order_by('id','ASC')
							->get();

		return $query->result();
	}
	
	public function fetch_multiple_groupby($tab,$condition,$value,$condition2,$value2,$group)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->group_by($group)
							->order_by('id','ASC')
							->get();

		return $query->result();
	}

	public function get_global_categories()
{
    $query = $this->db->select('pro_cat')
                      ->from('products')
                      ->where('globally', 1)
                      ->group_by('pro_cat')   // ensures unique category IDs
                      ->get();

    return $query->result();
}

public function is_global_category($cat_id)
{
    $query = $this->db->select('id')
                      ->from('products')
                      ->where('pro_cat', $cat_id)
                      ->where('globally', 1)
                      ->limit(1)   // no need to fetch all, just check existence
                      ->get();

    return $query->num_rows() > 0 ? true : false;
}
	
	public function fetch_one($tab,$condition,$value,$condition2,$value2)
	{
		$query = $this->db
							->select()
							->from($tab)
							->where($condition,$value)
							->where($condition2,$value2)
							->get();

		return $query->row();
	}
	
	// fetch last inserted value
	public function last_id($tab,$value)
	{
		$query	=	$this->db
							->order_by('id','DESC')
							->limit('1')
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->$value;
		}
		else
		{
			return FALSE;
		}
	}
	
	// fetch asc order value
	public function first_value($cond,$val,$tab,$value)
	{
		$query	=	$this->db
							->order_by('id','ASC')
							->where($cond,$val)
							->limit('1')
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->$value;
		}
		else
		{
			return FALSE;
		}
	}
	
	public function insert_separate($tab,$id,$img)
	{
		$query = "insert into $tab values('','$id','$img')";
		$this->db->query($query);
	}
	
	public function insert_separate2($tab,$id,$name,$img)
	{
		$query = "insert into $tab values('','$id','$name','$img')";
		$this->db->query($query);
	}
	
	public function latest_product($ascdesc,$cond,$val,$cond2,$val2,$limit,$tab)
	{
		$query	= $this->db
						->order_by('id',$ascdesc)
						->where($cond,$val)
						->where($cond2,$val2)
						->limit($limit)
						->get($tab);
		return $query->result();
	}
	
	public function latest_product_mul($ascdesc,$cond,$val,$cond2,$val2,$cond3,$val3,$limit,$tab)
	{
		$query	= $this->db
						->order_by('id',$ascdesc)
						->where($cond,$val)
						->where($cond2,$val2)
						->where($cond3,$val3)
						->limit($limit)
						->get($tab);
		return $query->result();
	}
	
	public function offset_condition($ascdesc,$cond,$val,$limit,$offset,$tab)
	{
		$query	= $this->db
						->order_by('id',$ascdesc)
						->where($cond,$val)
						->limit($limit,$offset)
						->get($tab);
		return $query->result();
	}
	
	public function latest($cond,$val,$limit,$tab)
	{
		$query	= $this->db
						->order_by('id','DESC')
						->where($cond,$val)
						->limit($limit)
						->get($tab);
		return $query->result();
	}
	
	public function latest_cond($ascdesc,$cond,$val,$limit,$tab)
	{
		$query	= $this->db
						->order_by('id',$ascdesc)
						->where($cond,$val)
						->limit($limit)
						->get($tab);
		return $query->result();
	}
	
	public function count_list($tab,$where,$value)
	{
		$query	=	$this->db
							->select('count(*) as ids')
							->where($where,$value)
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->ids;
		}
		else
		{
			return FALSE;
		}

	}
	
	public function count_cond($tab,$where,$value,$where2,$value2)
	{
		$query	=	$this->db
							->select('count(*) as ids')
							->where($where,$value)
							->where($where2,$value2)
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->ids;
		}
		else
		{
			return FALSE;
		}

	}
	
	public function count_cond_groupby($tab,$where,$value,$where2,$value2,$group)
	{
		$query	=	$this->db
							->select('count(*) as ids')
							->where($where,$value)
							->where($where2,$value2)
							->group_by($group)
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->ids;
		}
		else
		{
			return FALSE;
		}

	}
	
	public function counts($tab)
	{
		$query	=	$this->db
							->select('count(*) as ids')
							->get($tab);
		if( $query->num_rows() )
		{
			return $query->row()->ids;
		}
		else
		{
			return FALSE;
		}

	}
	
	public function search($tab,$array)
	{
		$query = $this->db
					->select()
					->from($tab)
					->or_like($array)
					->order_by('id','DESC')
					->get();

		return $query->result();
	}
	
	public function logout(){
		$this->session->sess_destroy();
		header("Location:index.php");
	}
	
	// filter option
	function make_query($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
	{
		// Values for the IN clauses
		//$nameValues = $interface;
		//$valueValues = $connectivity;
		$val='';
		// Create strings of placeholders for the IN clauses
		//$namePlaceholders = rtrim(str_repeat('?, ', count($nameValues)), ', ');
		//$valuePlaceholders = rtrim(str_repeat('?, ', count($valueValues)), ', ');
		 
//		
//		for($i=0;$i<$interface_count;$i++){
//			$inte  = $interface[$i];
//			$val .= "isset(".$inte.")";
//			
//			if($i==$interface_count-1){
//				$val .= " ";
//			}
//			else{
//				$val .= " && ";
//			}
//		}
			//$inte.="";
			//$intes= $inte;
			//echo $intes;exit;
		//print_r($connectivity); exit;
		
		
		$query = "SELECT * FROM product_specification WHERE cat_id='".$defaultt."' and status = '1' GROUP BY product_id  ";
		
		if(isset($interface) || isset($connectivity) || isset($power) || isset($bluetooth) || isset($connector) || isset($sim) || isset($ingress) || isset($battery) || isset($antenna) || isset($memory))
		{
			$query .=" having ";
		}
		
		if(isset($interface)){
			$interface_count = count($interface);
			
			for($i=0;$i<$interface_count;$i++){
				$inte  = $interface[$i];
				$query .= "SUM(name='$inte')>0";

				if($i==$interface_count-1){
					$query .= " ";
				}
				else{
					$query .= " AND ";
				}
			}
		}
		if(isset($interface) && isset($connectivity)){
			$query .= " AND ";
		}
		
		if(isset($connectivity)){
			if(isset($interface) || isset($power) || isset($bluetooth) || isset($connector) || isset($sim) || isset($ingress) || isset($battery) || isset($antenna) || isset($memory))
			{
				$connectivity_count = count($connectivity);
			
				for($i=0;$i<$connectivity_count;$i++){
					$conn  = $connectivity[$i];
					$query .= "SUM(name='$conn')>0";

					if($i==$connectivity_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
			else{
				$connectivity_count = count($connectivity);
			
				for($i=0;$i<$connectivity_count;$i++){
					$conn  = $connectivity[$i];
					$query .= "SUM(name='$conn')>0";

					if($i==$connectivity_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		
		
		if(isset($power)){
			if(isset($interface) || isset($connectivity))
			{
				$query .=" AND ";
				$power_count = count($power);
			
				for($i=0;$i<$power_count;$i++){
					$pow  = $power[$i];
					$query .= "SUM(value='$pow')>0";

					if($i==$power_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
			else{
				$power_count = count($power);
			
				for($i=0;$i<$power_count;$i++){
					$pow  = $power[$i];
					$query .= "SUM(value='$pow')>0";

					if($i==$power_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		if(isset($bluetooth)){
			if(isset($interface) || isset($connectivity) || isset($power) || isset($connector) || isset($sim) || isset($ingress) || isset($battery) || isset($antenna) || isset($memory))
			{
				$query .=" AND ";
				$bluetooth_count = count($bluetooth);
			
				for($i=0;$i<$bluetooth_count;$i++){
					$ble  = $bluetooth[$i];
					$query .= "SUM(value='$ble')>0";

					if($i==$bluetooth_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
			else{
				$bluetooth_count = count($bluetooth);
			
				for($i=0;$i<$bluetooth_count;$i++){
					$ble  = $bluetooth[$i];
					$query .= "SUM(value='$ble')>0";

					if($i==$bluetooth_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		if(isset($connector)){
			if(isset($interface) || isset($connectivity) || isset($power) || isset($bluetooth) || isset($sim) || isset($ingress) || isset($battery) || isset($antenna) || isset($memory))
			{
				$query .=" AND ";
				$connector_count = count($connector);
			
				for($i=0;$i<$connector_count;$i++){
					$connect  = $connector[$i];
					$query .= "SUM(value='$connect')>0";

					if($i==$connector_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
			else{
				$connector_count = count($connector);
			
				for($i=0;$i<$connector_count;$i++){
					$connect  = $connector[$i];
					$query .= "SUM(value='$connect')>0";

					if($i==$connector_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		if(isset($sim)){
			if(isset($interface) || isset($connectivity) || isset($power) || isset($bluetooth) || isset($connector) || isset($ingress) || isset($battery) || isset($antenna) || isset($memory))
			{
				$query .=" AND ";
				$sim_count = count($sim);
			
				for($i=0;$i<$sim_count;$i++){
					$simm  = $sim[$i];
					$query .= "SUM(value='$simm')>0";

					if($i==$sim_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
			else{
				$sim_count = count($sim);
			
				for($i=0;$i<$sim_count;$i++){
					$simm  = $sim[$i];
					$query .= "SUM(value='$simm')>0";

					if($i==$sim_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		if(isset($ingress)){
			if(isset($interface) || isset($connectivity) || isset($power) || isset($connector) || isset($sim) || isset($bluetooth) || isset($battery) || isset($antenna) || isset($memory))
			{
				$query .=" AND ";
				$ingress_count = count($ingress);
			
				for($i=0;$i<$ingress_count;$i++){
					$ing  = $ingress[$i];
					$query .= "SUM(value='$ing')>0";

					if($i==$ingress_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
			else{
				$ingress_count = count($ingress);
			
				for($i=0;$i<$ingress_count;$i++){
					$ing  = $ingress[$i];
					$query .= "SUM(value='$ing')>0";

					if($i==$ingress_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		if(isset($battery)){
			if(isset($interface) || isset($connectivity) || isset($power) || isset($connector) || isset($sim) || isset($bluetooth) || isset($ingress) || isset($antenna) || isset($memory))
			{
				$query .=" AND ";
				$battery_count = count($battery);
			
				for($i=0;$i<$battery_count;$i++){
					$bat  = $battery[$i];
					$query .= "SUM(value='$bat')>0";

					if($i==$battery_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
			else{
				$battery_count = count($battery);
			
				for($i=0;$i<$battery_count;$i++){
					$bat  = $battery[$i];
					$query .= "SUM(value='$bat')>0";

					if($i==$battery_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		if(isset($antenna)){
			if(isset($interface) || isset($connectivity) || isset($power) || isset($connector) || isset($sim) || isset($bluetooth) || isset($ingress) || isset($battery) || isset($memory))
			{
				$query .=" AND ";
				$antenna_count = count($antenna);
			
				for($i=0;$i<$antenna_count;$i++){
					$ant  = $antenna[$i];
					$query .= "SUM(name='$ant')>0";

					if($i==$antenna_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
			else{
				$antenna_count = count($antenna);
			
				for($i=0;$i<$antenna_count;$i++){
					$ant  = $antenna[$i];
					$query .= "SUM(value='$ant')>0";

					if($i==$antenna_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		if(isset($memory)){
			if(isset($interface) || isset($connectivity) || isset($power) || isset($connector) || isset($sim) || isset($bluetooth) || isset($ingress) || isset($battery) || isset($antenna))
			{
				$query .=" AND ";
				$memory_count = count($memory);
			
				for($i=0;$i<$memory_count;$i++){
					$mem  = $memory[$i];
					$query .= "SUM(value='$mem')>0";

					if($i==$memory_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			$query .= " AND ";
			}
			else{
				$memory_count = count($memory);
			
				for($i=0;$i<$memory_count;$i++){
					$mem  = $memory[$i];
					$query .= "SUM(value='$mem')>0";

					if($i==$memory_count-1){
						$query .= " ";
					}
					else{
						$query .= " AND ";
					}
				}
			}
		}
		
		return $query;
	}

	function fetch_data($limit, $start, $connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
	{
		$query = $this->make_query($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt);

		$ip = $_SERVER['REMOTE_ADDR'];
		$ipInfo = file_get_contents("https://ipinfo.io/{$ip}?token=07a5649436c2a1");
		$ipData = json_decode($ipInfo, true);
		if ($ipData['country'] != 'IN') {
			$query .=" order by FIELD(globally,'1') DESC, FIELD(ordering,'4G Band') DESC,  product_id Limit  ".$start.", " . $limit;
		}
		else{
			
			$query .=" order by FIELD(globally,'0') DESC, FIELD(ordering,'4G Band') DESC, product_id Limit  ".$start.", " . $limit;
		}
		//$query .=" order by FIELD(ordering,'4G Band') DESC, product_id Limit  ".$start.", " . $limit;
			
			//$query .=" order by FIELD(ordering,'4G Band') DESC, product_id Limit  ".$start.", " . $limit;
		//SELECT * FROM `products` WHERE `id` = '5' AND `status` = '1' GROUP BY `spec_id` ORDER BY `id` ASC

		$data = $this->db->query($query);

		$output = '';
		if($data->num_rows() > 0)
		{
			$pn = $this->get_username($defaultt,"product_categories","name");
			$sd = $this->get_username($defaultt,"product_categories","short_description");
			$output .='<div class="heading-title">
							<h2 style="text-align: left;">'.$pn.' 
							<small style="font-size: 15px">('.$data->num_rows().' Products)</small></h2>
							<p>'.$sd.'</p>
						</div>';

			//code begins for cards

			$fd = $this->is_global_category($defaultt);
			
			// fd if loop start
			if (!empty($fd)){
				$output .= '<div class="custom-tabs mb-3">
							<div class="d-flex">';
				if($ipData['country'] != 'IN'){
				$output .= '<button class="tab-button active" onclick="showTab(\'international\', this)">INTERNATIONAL</button>

							<button class="tab-button" onclick="showTab(\'india\', this)"> INDIA </button>';
				}
				else{
						$output .= '<button class="tab-button active" onclick="showTab(\'india\', this)">INDIA</button>

							<button class="tab-button" onclick="showTab(\'international\', this)"> INTERNATIONAL </button>';
				}
				
				$output .= '</div>
							</div>
						
						<div class="tab-content-container">';
				if($ipData['country'] != 'IN'){
				$output .= '<div id="international" class="tab-content-panel active">';
				}
				else{
					$output .= '<div id="international" class="tab-content-panel">';
				}
						
				$output .= '<div class="row gx-5" style="--bs-gutter-y: 1rem;">';
						foreach($data->result_array() as $row){
							$pro_id = $row['product_id'];
							$res = $this->fetch_multiple_detail2("products","id",$pro_id,"globally","1","status","1");

							if(isset($res)){
								foreach($res as $rows){
									$prodname = strtolower(str_replace(" ","--",$rows->pro_name));
									if($defaultt=='9'){
										$output .= '<div class="col-md-4 d-flex">';
										$an = '<div class="row align-items-center justify-content-center pro-bx h-100">
											<div class="col-md-5"><img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'"></div>
											<div class="col-md-7">
												<div class="product-details">
													<h4>'.$rows->pro_name.'</h4>
													<!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
													<span>'.$rows->type.'</span>
													<ul>';
													$feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
													if(isset($feat)){
														foreach($feat as $fea){
															$an.="<li>$fea->feature_name</li>";
														}
													}
													$an .='</ul>
													<div class="product-bottom-details">
													<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i> </span> </div>
												</div>
											</div>
										</div>
									</div>';
									$output .= anchor("product/{$prodname}",$an);
									$output .= '</div>';
									}
									else{
									$output.= '<div class="col-md-6 d-flex">';
						
									$an = '<div class="row align-items-center justify-content-center pro-bx h-100">
												<div class="col-md-5">
													<img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'">
												</div>
												<div class="col-md-7">
													<div class="product-details">
														<h4>'.$rows->pro_name.'</h4>
														<!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
														<span>'.$rows->type.'</span>
														<ul>';
													$feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
													if(isset($feat)){
														foreach($feat as $fea){
															$an.="<li>$fea->feature_name</li>";
														}
													}
														$an .='</ul><div class="product-bottom-details">
															<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
														</div>
													</div>
												</div>
											</div>';
										$output .= anchor("product/{$prodname}",$an);
										$output .= '</div>';
									}
								}
							}
							else{

							}
					}
			    $output.='</div></div>';
			    
			    if($ipData['country'] == 'IN'){
				$output .= '<div id="india" class="tab-content-panel active">';
				}
				else{
					$output .= '<div id="india" class="tab-content-panel">';
				}  	  
		        $output .= '<div class="row gx-5"  style="--bs-gutter-y: 1rem;">';
	            		foreach($data->result_array() as $row){
						$pro_id = $row['product_id'];
						$res = $this->fetch_multiple_detail2("products","id",$pro_id,"globally","0","status","1");

						if(isset($res)){
							foreach($res as $rows){
								$prodname = strtolower(str_replace(" ","--",$rows->pro_name));
								if($defaultt=='9'){
									$output .= '<div class="col-md-4 d-flex">';
									$an = '<div class="row align-items-center justify-content-center pro-bx h-100">
										<div class="col-md-5"><img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'"></div>
										<div class="col-md-7">
											<div class="product-details">
												<h4>'.$rows->pro_name.'</h4>
												<!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
												<span>'.$rows->type.'</span>
												<ul>';
												$feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
												if(isset($feat)){
													foreach($feat as $fea){
														$an.="<li>$fea->feature_name</li>";
													}
												}
												$an .='</ul>
												<div class="product-bottom-details">
												<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i> </span> </div>
											</div>
										</div>
									</div>
								</div>';
								$output .= anchor("product/{$prodname}",$an);
								$output .= '</div>';
								}
								else{
								$output .= '<div class="col-md-6 d-flex">';
					
								$an = '<div class="row align-items-center justify-content-center pro-bx h-100">
											<div class="col-md-5">
												<img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'">
											</div>
											<div class="col-md-7">
												<div class="product-details">
													<h4>'.$rows->pro_name.'</h4>
													<!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
													<span>'.$rows->type.'</span>
													<ul>';
												$feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
												if(isset($feat)){
													foreach($feat as $fea){
														$an.="<li>$fea->feature_name</li>";
													}
												}
													$an .='</ul><div class="product-bottom-details">
														<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
													</div>
												</div>
											</div>
										</div>';
									$output .= anchor("product/{$prodname}",$an);
									$output .= '</div>';
								}
							}
						}
						else{
							
						}
					}
		        $output.='</div></div>';

			    $output.='</div>';
			}
			// fd if loop end

			// fd else loop start
			else{
				$output .= '<div class="custom-tabs mb-3">
							<div class="d-flex">';
				$output .= '<button class="tab-button active" onclick="showTab(\'india\', this)">INDIA & INTERNATIONAL</button>';
				$output .= '</div>
							</div>
						
						<div class="tab-content-container">
						<div id="india" class="tab-content-panel active">';
				$output .= '<div class="row gx-5 gy-5">';
						foreach($data->result_array() as $row){
						$pro_id = $row['product_id'];
						$res = $this->fetch_multiple_detail2("products","id",$pro_id,"globally","0","status","1");

						if(isset($res)){
							foreach($res as $rows){
								$prodname = strtolower(str_replace(" ","--",$rows->pro_name));
								if($defaultt=='9'){
									$output .= '<div class="col-md-4 d-flex">';
									$an = '<div class="row align-items-center justify-content-center pro-bx h-100">
										<div class="col-md-5"><img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'"></div>
										<div class="col-md-7">
											<div class="product-details">
												<h4>'.$rows->pro_name.'</h4>
												<!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
												<span>'.$rows->type.'</span>
												<ul>';
												$feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
												if(isset($feat)){
													foreach($feat as $fea){
														$an.="<li>$fea->feature_name</li>";
													}
												}
												$an .='</ul>
												<div class="product-bottom-details">
												<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i> </span> </div>
											</div>
										</div>
									</div>
								</div>';
								$output .= anchor("product/{$prodname}",$an);
								$output .= '</div>';
								}
								else{
								$output .= '<div class="col-md-6 d-flex">';
					
								$an = '<div class="row align-items-center justify-content-center pro-bx h-100">
											<div class="col-md-5">
												<img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'">
											</div>
											<div class="col-md-7">
												<div class="product-details">
													<h4>'.$rows->pro_name.'</h4>
													<!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
													<span>'.$rows->type.'</span>
													<ul>';
												$feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
												if(isset($feat)){
													foreach($feat as $fea){
														$an.="<li>$fea->feature_name</li>";
													}
												}
													$an .='</ul><div class="product-bottom-details">
														<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
													</div>
												</div>
											</div>
										</div>';
									$output .= anchor("product/{$prodname}",$an);
									$output .= '</div>';
								}
							}
						}
						else{
							
						}
					}
			        $output.='</div></div>
			              	  
			              	  <div id="international" class="tab-content-panel">
			              	  <div class="row gx-5 gy-5">';
			            		foreach($data->result_array() as $row){
							$pro_id = $row['product_id'];
							$res = $this->fetch_multiple_detail2("products","id",$pro_id,"globally","0","status","1");

							if(isset($res)){
								foreach($res as $rows){
									$prodname = strtolower(str_replace(" ","--",$rows->pro_name));
									if($defaultt=='9'){
										$output .= '<div class="col-md-4 d-flex">';
										$an = '<div class="row align-items-center justify-content-center pro-bx h-100">
											<div class="col-md-5"><img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'"></div>
											<div class="col-md-7">
												<div class="product-details">
													<h4>'.$rows->pro_name.'</h4>
													<!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
													<span>'.$rows->type.'</span>
													<ul>';
													$feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
													if(isset($feat)){
														foreach($feat as $fea){
															$an.="<li>$fea->feature_name</li>";
														}
													}
													$an .='</ul>
													<div class="product-bottom-details">
													<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i> </span> </div>
												</div>
											</div>
										</div>
									</div>';
									$output .= anchor("product/{$prodname}",$an);
									$output .= '</div>';
									}
									else{
									$output .= '<div class="col-md-6 d-flex">';
						
									$an = '<div class="row align-items-center justify-content-center pro-bx h-100">
												<div class="col-md-5">
													<img src="'.base_url().'assets/product_img/'. $rows->image .'" class="pro-imgs" alt="'.$rows->pro_name.'">
												</div>
												<div class="col-md-7">
													<div class="product-details">
														<h4>'.$rows->pro_name.'</h4>
														<!--<span>'.$this->get_username($rows->pro_cat,"product_categories","name").'</span>-->
														<span>'.$rows->type.'</span>
														<ul>';
													$feat = $this->fetch_multiple_detail("product_feature","pro_id",$rows->id,"status","1");
													if(isset($feat)){
														foreach($feat as $fea){
															$an.="<li>$fea->feature_name</li>";
														}
													}
														$an .='</ul><div class="product-bottom-details">
															<div class="product-price"><span>View Details <i class="fas fa-angle-double-right"></i></span></div>
														</div>
													</div>
												</div>
											</div>';
										$output .= anchor("product/{$prodname}",$an);
										$output .= '</div>';
									}
								}
							}
							else{
								
							}
					}
			        $output.='</div></div>';

			    $output.='</div>';
			}
			// fd else loop ends
		}
		else
		{
			$output = '<h3>No Product Found!!!</h3>';
		}
		return $output;
	}

	function count_all($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
	{
		$query = $this->make_query($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt);
		$data = $this->db->query($query);
		return $data->num_rows();
	}
	
}
?>