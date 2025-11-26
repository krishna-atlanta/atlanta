<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {
	private $blacklistedPatterns = [
    '/\bSEO\b/i',
    '/free money/i',
    '/crypto/i',
    '/investment/i',
    '/loan/i',
    '/earn/i',
    '/casino/i',
    '/bitcoin/i',
    '/buybuyavto\.ru/i',               // Blocks any mention of buybuyavto.ru
    '/[А-Яа-яЁё]/u',                    // Matches Cyrillic characters (blocks Russian text)
];
	
	public function __construct(){
		parent::__construct();
		$this->load->model('Fetch_datas','fetch');
		date_default_timezone_set("Asia/Kolkata");
		$this->load->library('phpmailer_lib');
		// Load session library
        $this->load->library('session');
	}
	public function index()
	{
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		$category = $this->fetch->fetch_all_cond("product_categories","1");
		
		$ais_140 = $this->fetch->fetch_details('products','pro_cat','AIS-140 (Vehicle Tracking Device)');
		$blog = $this->fetch->latest_cond("DESC","status","1","3","blog");
		$this->load->library('session');
		
		$this->load->view('public/index',["cat"=>$all,"ais"=>$ais_140,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"blogs"=>$blog,"cate"=>$category]);
	}
	public function page($data,$para="")
	{
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$career = $this->fetch->fetch_detail('career','status','1');
		//$pro = $this->fetch->fetch_detail('products','status','1');
		$faq = $this->fetch->fetch_detail('faq','status','1');
		$all_blog = $this->fetch->fetch_all_latest2('blog','1');
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		$category = $this->fetch->fetch_all_cond("product_categories","1");
		
		$pro = $this->fetch->fetch_all_cond("products","1");
		
		$count = $this->fetch->count_list("products","status","1");
		
		$catt = $this->fetch->fetch_all_cond("product_categories","1");
				
		$this->load->view("public/".$data,["careers"=>$career,"product"=>$pro,"cat"=>$all,"faqs"=>$faq,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"blogsall"=>$all_blog,"cate"=>$category,"counts"=>$count,"categ"=>$catt]);
	}
	
	 public function newsletter()
    {
        $this->load->library('session');
        $this->load->helper('url');

        // Get reCAPTCHA response
        $recaptchaResponse = $this->input->post('g-recaptcha-response');

        if(!$recaptchaResponse) {
            $this->session->set_flashdata('newsletter_msg','Please verify that you are not a robot.');
            redirect("home/index");
        }

        // Verify with Google
        $secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk'; // replace with your secret key
        $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$recaptchaResponse);
        $responseData = json_decode($verifyResponse);

        if(!$responseData->success){
            $this->session->set_flashdata('newsletter_msg','Captcha verification failed. Please try again.');
            redirect("home/index");
        }

        // Captcha verified, process newsletter
        date_default_timezone_set('Asia/Kolkata');
        $email = $this->input->post('email');
        $date = date("d-m-Y h:i:s A");

        $mail = $this->phpmailer_lib->load();

        $mail->isSMTP();                          
        $mail->Host       = 'smtp.gmail.com';  
        $mail->SMTPAuth   = true;                
        $mail->Username   = 'atlinfo@atlantasys.com'; 
        $mail->Password   = 'bjhe zlxl mugx vgsl';  
        $mail->SMTPSecure = 'tls';              
        $mail->Port       = 587;

        $mail->setFrom('atlinfo@atlantasys.com', 'Atlanta');
        $mail->addAddress('enquiry@atlantasys.com');

        $mail->Subject = "New Newsletter Subscription Form Submission";
        $mail->isHTML(true);

        $message = '<html><body>';
        $message .= "<p><strong>Hi Team,</strong></p>
                     <p>We have received a new newsletter subscription from <strong>$email</strong>. Please add the subscriber to our newsletter mailing list.</p>";
        $message .= "</body></html>";

        $mail->Body = $message;

        if($mail->send()){
            // Save in database
            $data = [
                'email' => $email,
                'datetime' => $date
            ];
            $this->fetch->insert_data('newsletter', $data);

            $this->session->set_flashdata('newsletter_msg','Thank you for subscribing to our newsletter! You’ve successfully joined our community. Stay tuned for the latest updates, and exciting news. We look forward to keeping you informed!');
        } else {
            $this->session->set_flashdata('newsletter_msg','Mailer Error: '.$mail->ErrorInfo);
        }

        // Redirect back to home page
        redirect("home/index");
    }

	
	public function brochure()
	{
		$this->load->library('session');
		$brochure_recaptchaResponse = $this->input->post('g-recaptcha-response');

		if(!$brochure_recaptchaResponse) {
            echo "Please verify that you are not a robot.";
            return;
        }

        $brochure_secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk';
        $brochure_verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$brochure_secret.'&response='.$brochure_recaptchaResponse);
        $brochure_responseData = json_decode($brochure_verifyResponse);

           
            if($brochure_responseData->success){
                date_default_timezone_set('Asia/Kolkata');
				$name=$_POST["name"];
				$email=$_POST["email"];
				$date= date("d-m-Y h:i:s A");

				
				$mail = $this->phpmailer_lib->load();

				
				$mail->isSMTP();                          
				$mail->Host       = 'smtp.gmail.com';  
				$mail->SMTPAuth   = true;                
				$mail->Username   = 'atlinfo@atlantasys.com'; 
				$mail->Password   = 'bjhe zlxl mugx vgsl';  
				$mail->SMTPSecure = 'tls';              
				$mail->Port       = 587;

				$mail->setFrom('atlinfo@atlantasys.com', 'Atlanta');
				$mail->addAddress($email);

				$mail->Subject = 'Download - Atlanta Product Catalogue';

				
				$mail->isHTML(true);
				
				$message = '<html><body>';
				$message .= "<p><strong>Hey $name,</strong></p>
				<p>Thank you for your interest in Atlanta Systems!<br><br>As promised, we’ve sent a copy of our product catalogue for you to explore. We hope you find the content insightful and valuable.<br>
				<a href='https://www.atlantasys.com/brochure/Product Catalogue 2025.pdf' target='_blank'>Download Product Catalogue</a>
				<br><br>Should you have any questions or need further information, feel free to reach out.<br><br>Best regards,<br>Team Atlanta</p>";
				$message .= '</body></html>';

				$mail->Body = $message;
				$mail->SMTPDebug = 2; 
				$mail->Debugoutput = 'html';
				
				if($mail->send()){
							$data = [
								'name'=>$name,
								'email'=>$email,
								'datetime'=>$date,
						];

						$res = $this->fetch->insert_data('brochure_download',$data);
						$this->session->set_flashdata('newsletter_msg',"Thank you for your request! A download link for the product catalog has been sent to your email. Please check your inbox (and spam folder, just in case) to access the link. If you have any questions or need further assistance, don't hesitate to reach out!");
						redirect("home/index");	
					
						}
						else{
							echo 'Message could not be sent.';
							echo 'Mailer Error: ' . $mail->ErrorInfo;
						}
			}
		else{
			
			$this->session->set_flashdata('newsletter_msg',"Captcha did not match. Please try again.");
			redirect("home/index");	
		}
			
	}
	
	
	
	public function tracking($para)
	{
			
		
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		
		//$val1 = ["-","+"];
		//$val2 = [" ","-"];
		$val1 = ["-","."];
		$val2 = [" ","-"];
		$catname = strtolower(str_replace($val1,$val2,$para));
		//echo $catname; exit;
		
		$cat = $this->fetch->fetch_details('product_categories','name',$catname);
		
		$id = $cat->id;
		
		$category = $this->fetch->fetch_all_cond_except("product_categories",$id,"1");
		
		$current_cat = $this->fetch->fetch_one("product_categories","id",$id,"status","1");
		
		$catt = $this->fetch->fetch_all_cond("product_categories","1");
		
		$pro = $this->fetch->fetch_multiple_detail("products","pro_cat",$id,"status","1");
		
		$count = $this->fetch->count_cond("products","pro_cat",$id,"status","1");
		
		$this->load->view("public/category",["pro_cat"=>$cat,"product"=>$pro,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"cate"=>$category,"curr_cat"=>$current_cat,"counts"=>$count,"categ"=>$catt,"active"=>$id]);
	}
	public function detail($data,$id)
	{
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$career = $this->fetch->fetch_details('career','id',$id);
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		$this->load->view("public/$data",['careers'=>$career,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des,'product_id'=>$id]);
	}
	public function wiki_pages($data,$id)
	{
		// ✅ Check if user is logged in
	    if (!$this->session->userdata('logged_in')) {
	        redirect('auth/login'); // change 'auth/login' if your login route is different
	        return; // stop further execution
	    }		
		
		$this->load->view("public/$data",['product_id'=>$id]);
	}
	public function wiki($data,$id,$id2)
	{
		// ✅ Check if user is logged in
	    if (!$this->session->userdata('logged_in')) {
	        redirect('auth/login'); // change 'auth/login' if your login route is different
	        return; // stop further execution
	    }		
		
		$this->load->view("public/$data",['product_id'=>$id,"wiki_category"=>$id2]);
	}
	public function products($name)
	{
		$actual_name = str_replace("--"," ",$name);
//		echo $actual_name; exit;
		
		//$actual_name = $name;
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$product = $this->fetch->fetch_details('products','pro_name',$actual_name);
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");
		
		$this->load->view("public/product",["pro"=>$product,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des]);
	}
	public function blogs($name)
	{
		$v1 = ["-","ques","*"];
		$v2 = [" ","?","/"];
		$actual_name = str_replace($v1,$v2,$name);
		
		$v11 = ["+","%E2%80%99","@"];
		$v22 = ["-","'","?"];
		$actual_name2 = str_replace($v11,$v22,$actual_name);
//		echo $actual_name2; exit;
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->offset_condition("ASC","status","1","5","6","product_categories");
		$blog = $this->fetch->fetch_details('blog','title',$actual_name2);
		$all = $this->fetch->offset_condition("ASC","status","1","15","0","product_categories");

		$this->load->view("public/blog",["blogs"=>$blog,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des]);
	}
	public function quotation_send(){
		date_default_timezone_set('Asia/Kolkata');
		$full_name=$_POST['full_name'];
		$mobile_no=$_POST["mobile_no"];
		$email=$_POST["email"];
		$location=$_POST["location"];
		$company_name=$_POST["company_name"];
		$mess=$_POST["message"];
		$product_name=$_POST["product_name"];
		$date= date("d-m-Y h:i:s A");
		
		$message	=	"<div style='margin:0;padding:0;background:#fff;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif'>
<font color='#888888'></font>
<table style='max-width:480px;margin:0 auto;width:100%' cellpadding='0' cellspacing='0' border='0'>
	<tbody>
		<tr>
			<td align='center'>
				<font color='#888888'></font><font color='#888888'></font>
				<table width='100%' align='center' cellpadding='0' cellspacing='0' bgcolor='ffffff'>
					<tbody>
						<tr>
							<td align='center'>
								<table align='center' width='100%' cellspacing='0' cellpadding='0' border='0' style='padding:10px 0px'>
									<tbody>
										<tr>
											<td align='center'>
												<a href='https://www.atlantasys.com/' style='text-decoration:none' target='_blank' data-saferedirecturl=''>
													<img src='https://www.atlantasys.com/assets/img/logo.png' width='300' alt='atlantasys.com' class='CToWUd'>
												</a>
											</td>
										</tr>
									</tbody>
								</table>
							</td>
						</tr>

						<tr>
							<td>
								<div style='border:1px solid #dde1e3;border-bottom:0px;border-top:0px'>
									<table width='100%' cellspacing='0' cellpadding='0' border='0' style='border-collapse:separate'>
										<tbody>
											<tr>
												<td>
													<table width='100%' cellspacing='0' cellpadding='0' border='0' style='line-height:28px'>
														<tbody>
															<tr>
																<td>
																	<div style='text-align:center;color:#ffffff;font-size:22px;font-weight:normal;background:#7323dc;padding:10px 4%;border-bottom-right-radius:2px;border-bottom-left-radius:2px'>
																		$full_name has inquired for a quotation of $product_name.
																	</div>
																</td>
															</tr>
														</tbody>
													</table>
												</td>
											</tr>

											<tr>
												<td>
													<table width='100%' cellspacing='0' cellpadding='0' border='0' style='padding:20px 14px 10px 14px'>
														<tbody><tr>
															<td>
																<div style='font-size:14px;color:#000000;font-weight:bold'>
																   Hi,
																</div>
															</td>
														</tr>
													</tbody></table>
												</td>
											</tr>

											<tr>
												<td>
													<table width='100%' cellspacing='0' cellpadding='0' border='0' style='padding:10px 14px'>
															<tbody><tr>
																<td>
																	<div style='font-size:14px;color:#000000;line-height:22px;font-weight:normal'>
																		$full_name details are as follows:-
																	</div>
																</td>
															</tr>
													</tbody></table>
												</td>
											</tr>

											<tr>
												<td>
													<table width='100%' cellspacing='0' cellpadding='0' border='0' style='padding:10px 14px;line-height:30px'>
															<tbody>
															<tr>
																<td width='40%'>
																	<div style='color:#4c4c4c;font-size:14px'>Full Name:</div>
																</td>
																<td>
																	<div style='color:#000000;font-size:14px;font-weight:bold'>$full_name</div>
																</td>
															</tr>
															<tr>
																<td width='40%'>
																	<div style='color:#4c4c4c;font-size:14px'>Email Address:</div>
																</td>
																<td>
																	<div style='color:#000000;font-size:14px;font-weight:bold'>$email</div>
																</td>
															</tr>
															<tr>
																<td width='40%'>
																	<div style='color:#4c4c4c;font-size:14px'>Contact Number:</div>
																</td>
																<td>
																	<div style='color:#000000;font-size:14px;font-weight:bold'>$mobile_no</div>
																</td>
															</tr>
															<tr>
																<td width='40%'>
																	<div style='color:#4c4c4c;font-size:14px'>Company:</div>
																</td>
																<td>
																	<div style='color:#000000;font-size:14px;font-weight:bold'>$company_name</div>
																</td>
															</tr>
															<tr>
																<td width='40%'>
																	<div style='color:#4c4c4c;font-size:14px'>Location:</div>
																</td>
																<td>
																	<div style='color:#000000;font-size:14px;font-weight:bold'>$location</div>
																</td>
															</tr>
															<tr>
																<td width='40%'>
																	<div style='color:#4c4c4c;font-size:14px'>Query Message:</div>
																</td>
																<td>
																	<div style='color:#000000;font-size:14px;font-weight:bold'>$mess</div>
																</td>
															</tr>
															<tr>
																<td width='40%'>
																	<div style='color:#4c4c4c;font-size:14px'>Enquiry Date:</div>
																</td>
																<td>
																	<div style='color:#000000;font-size:14px;font-weight:bold'>$date</div>
																</td>
															</tr>
													</tbody></table>
												</td>
											</tr>
										</tbody>
									</table>
								</div>    
							</td>
						</tr>

						<tr>
							<td>
								<font color='#888888'></font>
								<font color='#888888'></font>
								<table width='100%' cellspacing='0' cellpadding='0' border='0' style='padding-bottom:24px'>
									<tbody>
										<tr>
											<td>
												<table width='100%' align='center' cellspacing='0' cellpadding='0' border='0'>
													<tbody>
														<tr>
															<td width='25%'>
																<div style='background:#1fc055;border-bottom-left-radius:4px;height:4px'></div>
															</td>

															<td width='25%'>
																<div style='background:#7323dc;height:4px'></div>
															</td>

															<td width='25%'>
																<div style='background:#ffdc00;height:4px'></div>
															</td>

															<td width='25%'>
																<div style='background:#e62878;border-bottom-right-radius:4px;height:4px'></div>
															</td>
														</tr>
													</tbody>
												</table>
											</td>
										</tr> 

										<tr>
											<td>
												<font color='#888888'></font><font color='#888888'></font>
												<table width='100%' cellspacing='0' cellpadding='0' border='0' style='padding:54px 4% 0px 4%'>
													<tbody>
														<tr>
															<td width='60%'>
																<div style='font-size:13px;font-weight:normal;color:#4c4c4c;margin-bottom:5px'>
																	© 1994 - 2021
																	<a href='https://www.atlantasys.com/' style='color:#4c4c4c;font-size:13px;font-weight:normal;text-decoration:underline' target='_blank' data-saferedirecturl=''>atlantasys.com</a> 
																</div>
																<div style='font-size:13px;font-weight:normal;color:#4c4c4c'> All rights reserved.</div>
															</td>

															<td width='40%' style='text-align:right;min-width:120px'>
																<div>
																	<a href='https://twitter.com/atlantasystems' style='text-decoration:none;vertical-align:top' target='_blank' data-saferedirecturl=''>
																		<img src='https://ci3.googleusercontent.com/proxy/wtyIA1xdlJzQFs9m6nRZrGKXWMc7y4EmIRLntmKtUkH_raJmauTKq5JyFzPkNVOeDDVizhzg2ty0bBumJCl1fs4ugUiDHW7L1m6lf1rPbmkFHjT7Hfl3z1Egf3Llzc-Vod7uqAOJuo3HBYogsn5H=s0-d-e1-ft#https://s3-ap-southeast-1.amazonaws.com/email.assets.housingcdn.com/template_/twttr_rect.png' width='32' alt='twitter' class='CToWUd'>
																	</a>
																	<a href='https://business.facebook.com/atlantasys/' style='text-decoration:none;margin-left:6px;vertical-align:top' target='_blank' data-saferedirecturl=''>
																		<img src='https://ci5.googleusercontent.com/proxy/wLB6daKy85whDOhvOvUAKe9YU7puWRw4EmOhi8tI_yuFHoNoPbRQSqEVJTnDycBpla31ROzcJ5qGsoNvgvYvJ8D4I91yMSU9mLPe3K_WZP6VR3ImgarkbNQTj7nLw2sN2Lh47xZtQC47vA5X=s0-d-e1-ft#https://s3-ap-southeast-1.amazonaws.com/email.assets.housingcdn.com/template_/fb_rect.png' width='32' alt='facebook' class='CToWUd'>
																	</a>

																	<a href='https://www.linkedin.com/company/atlanta-systems-pvt-ltd/' style='margin-left:6px;vertical-align:top' target='_blank' data-saferedirecturl=''>
																		<img src='https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.pikpng.com%2Fpngvi%2FowRohx_white-linkedin-icon-transparent-background-clipart%2F&psig=AOvVaw3N6JhDlQdHkSIUdKHB_GWn&ust=1620718974439000&source=images&cd=vfe&ved=0CAIQjRxqFwoTCLCHlO7OvvACFQAAAAAdAAAAABAD' width='32' alt='google-plus' class='CToWUd'>
																		<font color='#888888'></font>
																	</a>

																	<font color='#888888'></font>
																</div>

																<font color='#888888'></font>
															</td>
														</tr>
													</tbody>
												</table>
												<font color='#888888'></font>
											</td>
										</tr>
									</tbody>
								</table>
								<font color='#888888'></font>
							</td>
						</tr>
					</tbody>
				</table>
				<font color='#888888'></font>
			</td>
		</tr>
	</tbody>
</table>
<font color='#888888'></font>
</div>";
		
		$quotation = array(
			'full_name'	=>	$full_name,
			'mobile_no'	=>	$mobile_no,
			'email'		=>	$email,
			'location'	=>	$location,
			'company_name'	=>	$company_name,
			'message'	=>	$mess,
			'product_name'	=>	$product_name,
			'date'		=>	date("d-m-Y h:i:s A")
		);
		
		$result=$this->fetch->insert_data('quotation',$quotation);
				
		$config = array(
							  'mailtype' => 'html',
							  'charset'  => 'utf-8',
							  'priority' => '1'
						   );

			$this->load->library('email',$config);
			$this->email->from($email,$full_name);
			$this->email->to('enquiry@atlantasys.com');
			$this->email->subject("$full_name has inquired for a Quotation of $product_name");
			$this->email->message($message);
			$this->email->set_newline("\r\n");
			
			if( $this->email->send() )
			{
				echo "<script>
					alert('Your Quotation Has Been Received. Our Representative Contact You Soon')
				  </script>";
			}
			else
			{
				echo "<script>
					alert('Your Quotation Has Been Received. Our Representative Contact You Soon')
				  </script>";
			}
			$id = $_POST['pro_id'];
			$cat_num = $this->fetch->counts("product_categories");
			$asc = ceil($cat_num/2);
			$desc = floor($cat_num/2);
			$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
			$cat_des = $this->fetch->latest_cond("DESC","status","1",$desc,"product_categories");
			$career = $this->fetch->fetch_details('career','id',$id);
			$product = $this->fetch->fetch_details('product','id',$id);
			$all = $this->fetch->fetch_all("product_categories");
			$this->load->view("public/product",['careers'=>$career,"pro"=>$product,"cat"=>$all,"catasc"=>$cat_asc,"catdesc"=>$cat_des]);
	}
	
		
	public function fetch_data()
	{
		sleep(2);
		$connectivity = $this->input->post('connectivity');
		$interface = $this->input->post('interface');
		$power = $this->input->post('power');
		$bluetooth = $this->input->post('bluetooth');
		$connector = $this->input->post('connector');
		$sim = $this->input->post('sim');
		$ingress = $this->input->post('ingress');
		$battery = $this->input->post('battery');
		$antenna = $this->input->post('antenna');
		$memory = $this->input->post('memory');
		$defaultt = $this->input->post('defaultt');
		
		$this->load->library("pagination");
		
		$config = array();
		$config["base_url"] = "#";
		$config["total_rows"] = $this->fetch->count_all($connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory,$defaultt);
		$config["per_page"] = 50;
		$config["uri_segment"] = 3;
		$config["use_page_numbers"] = TRUE;
		$config["full_tag_open"] = '<ul class="pagination">';
		$config["full_tag_close"] = '</ul>';
		$config["first_tag_open"] = '<li>';
		$config["first_tag_close"] = '</li>';
		$config["last_tag_open"] = '<li>';
		$config["last_tag_close"] = '</li>';
		$config['next_link'] = '&gt;';
		$config["next_tag_open"] = '<li>';
		$config["next_tag_close"] = '</li>';
		$config["prev_link"] = "&lt;";
		$config["prev_tag_open"] = "<li>";
		$config["prev_tag_close"] = "</li>";
		$config["cur_tag_open"] = "<li class='active'><a href='#'>";
		$config["cur_tag_close"] = "</a></li>";
		$config["num_tag_open"] = "<li>";
		$config["num_tag_close"] = "</li>";
		$config["num_links"] = 3;
		$this->pagination->initialize($config);
		$page = $this->uri->segment('3');
		$start = ($page - 1) * $config["per_page"];
		
		$output = array(
			'pagination_link'		=>	$this->pagination->create_links(),
			'product_list'			=>	$this->fetch->fetch_data($config["per_page"], $start, $connectivity, $interface, $power, $bluetooth, $connector, $sim, $ingress, $battery, $antenna, $memory, $defaultt)
		);
		echo json_encode($output);
	}
	
	public function set_cookie(){
				
				$ch=curl_init();
				curl_setopt($ch,CURLOPT_URL,"http://ip-api.com/json");
				curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
				$result=curl_exec($ch);
				$result=json_decode($result);

				if($result->status=='success'){
				
				$data = [
					'country'		=> $result->country,
					'regionName'	=> $result->regionName,
					'city'			=> $result->city,
					'ip'			=> $result->query,
					'row_created'	=> date("d/m/Y h:i:sa")
				];

				$this->fetch->insert_data('cookie_consent',$data);

				//return redirect("home/index");	

			}
	}
	
}



