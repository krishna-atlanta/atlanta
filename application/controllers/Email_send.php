<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Email_send extends CI_Controller {
	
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
		$this->load->library('phpmailer_lib');
		date_default_timezone_set("Asia/Kolkata");
		// Load session library
        $this->load->library('session');
        
        // Load the captcha helper
        $this->load->helper('captcha');
	}
	public function index()
	{
		return redirect("home/index");
	}
	
	public function p($page){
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
		
		$captchaaconfig = array(
			
			'img_path'      => './captcha-images/',
			'img_url'       => base_url().'captcha-images/',
			'font_path'     => base_url().'captcha-images/OpenSans.ttf',
			'img_width'     => '150',
			'img_height'    => 30,
			'word_length'   => 8,
			'font_size'     => 24,
			'colors'        => array(
						'background' => array(0, 104, 122),
						'border' => array(1, 4, 43),
						'text' => array(255,255,255),
						'grid' => array(1, 4, 43)
				)
        );
		$captchaas = create_captcha($captchaaconfig);
		
		$this->session->unset_userdata('captchaaCodes');
        $this->session->set_userdata('captchaaCodes', $captchaas['word']);
		$valuess = $this->session->userdata('captchaaCodes');
		
		$datass = $captchaas['image'];
				
		$this->load->view("public/".$page,["careers"=>$career,"product"=>$pro,"cat"=>$all,"faqs"=>$faq,"catasc"=>$cat_asc,"catdesc"=>$cat_des,"blogsall"=>$all_blog,"cate"=>$category,"counts"=>$count,"categ"=>$catt,"captchaImg"=>$datass,"sessValue"=>$valuess]);
	}
	
	public function contact(){
		date_default_timezone_set('Asia/Kolkata');
		$name		=	$this->input->post('name');
		$phone		=	$this->input->post('contact');
		$email		=	$this->input->post('email');
		$mess		=	$this->input->post('message');
		$date		=	date("d-m-Y h:i:s A");
		$subject	=	"New Enquiry Form Submission from $name";

		$contact_recaptchaResponse = $this->input->post('g-recaptcha-response');

		if(!$contact_recaptchaResponse) {
            echo "Please verify that you are not a robot.";
            return;
        }

        $contact_secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk';
        $contact_verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$contact_secret.'&response='.$contact_recaptchaResponse);
        $contact_responseData = json_decode($contact_verifyResponse);

           
            if($contact_responseData->success){
		// PHPMailer object
		$mail = $this->phpmailer_lib->load();

		// SMTP configuration
		$mail->isSMTP();                          
		$mail->Host       = 'smtp.gmail.com';  
		$mail->SMTPAuth   = true;                
		$mail->Username   = 'atlinfo@atlantasys.com'; 
		$mail->Password   = 'bjhe zlxl mugx vgsl';  
		$mail->SMTPSecure = 'tls';              
		$mail->Port       = 587;

		$mail->setFrom('atlinfo@atlantasys.com', $name);
//		$mail->From = "test@example.com";
//		$mail->FromName = $name;
//        $mail->addReplyTo('info@example.com', 'CodexWorld');

		// Add a recipient
		$mail->addAddress('enquiry@atlantasys.com');
		//$mail->addAddress('krishna.designer@abcit.in');
		// Add cc or bcc 
		/*$mail->addCC('cc@example.com');
		$mail->addBCC('bcc@example.com');*/

		// Email subject
		$mail->Subject = $subject;

		// Set email format to HTML
		$mail->isHTML(true);
		// Email body content
		$message = '<html><body>';
		$message .= "<p><strong>Hi Team,</strong></p>
		<p>We have received a new enquiry form submission from $name. Below are the details provided:</p>
		<table style='width:100%'>
			<tr>
				<td>Full Name</td>
				<td>$name</td>
			</tr>
			<tr>
				<td>Email Address</td>
				<td>$email</td>
			</tr>
			<tr>
				<td>Phone Number</td>
				<td>$phone</td>
			</tr>
			<tr>
				<td>Query</td>
				<td>$mess</td>
			</tr>
		</table>";
		$message .= '</body></html>';

		$mail->Body = $message;

			if ($mail->send()) {
				$data = [
					'name'=>$name,
					'contact'=>$phone,
					'email'=>$email,
					'query'=>$mess,
					'datetime'=>$date,
				];

				$res = $this->fetch->insert_data('contact',$data);
				$this->session->set_flashdata('newsletter_msg','Thank you for reaching out to us! We’ll get back to you shortly.');
				return redirect("email_send/p/contact");
			}
			else{
				echo 'Message could not be sent.';
				echo 'Mailer Error: ' . $mail->ErrorInfo;
			}
		}
		else{
				$this->session->set_flashdata('newsletter_msg','Captcha did not match. Please try again.');
				redirect("email_send/p/contact");	
            }
    }
	
	public function sendCareer(){
		date_default_timezone_set('Asia/Kolkata');
		$job_position	= 	$this->input->post('job_position');
		$fname			=	$this->input->post('fname');
		$lname			=	$this->input->post('lname');
		$email			=	$this->input->post('email');
		$contact		=	$this->input->post('contact');
		$qualification	=	$this->input->post('qualification');
		$experience		=	$this->input->post('experience');
		$about			=	$this->input->post('description');
		$date			=	date("d-m-Y h:i:s A");
		$resume			=	$_FILES['resume']['name'];
		$semi_rand 		= 	md5(uniqid(time()));
		$subject 		= 	"New Career Form Submission from $fname $lname";

		$career_recaptchaResponse = $this->input->post('g-recaptcha-response');

		if(!$career_recaptchaResponse) {
            echo "Please verify that you are not a robot.";
            return;
        }

        $career_secret = '6LcmqdgrAAAAAAjPP3_cqFvHYTKjng-8YqoioRHk';
        $career_verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$career_secret.'&response='.$career_recaptchaResponse);
        $career_responseData = json_decode($career_verifyResponse);

           
            if($career_responseData->success){
				
			// PHPMailer object
		$mail = $this->phpmailer_lib->load();

		// SMTP configuration
		$mail->isSMTP();                          
		$mail->Host       = 'smtp.gmail.com';  
		$mail->SMTPAuth   = true;                
		$mail->Username   = 'atlinfo@atlantasys.com'; 
		$mail->Password   = 'bjhe zlxl mugx vgsl';  
		$mail->SMTPSecure = 'tls';              
		$mail->Port       = 587;

		$mail->setFrom('atlinfo@atlantasys.com', $fname);

		if(!empty($resume)){
				$config['upload_path'] = 'uploads/';
				$config['allowed_types'] = 'pdf|doc|docx';
				$config['file_name'] = $_FILES['resume']['name'];

				//Load upload library and initialize configuration
				$this->load->library('upload',$config);
				$this->upload->initialize($config);

				if($this->upload->do_upload('resume')){
					$uploadData = $this->upload->data();
					$document = $uploadData['file_name'];
				}else{
					$document = "";
				}
			}
			else{
				$document = "";
			}

		// Add a recipient
		$mail->addAddress('hr@atlantasys.com');
		$mail->addAttachment("uploads/".$document);

		// Email subject
		$mail->Subject = $subject;
		$mail->isHTML(true);
		$mail->CharSet = 'UTF-8';
		// Email body content
		$mailContent = "<p><strong>Hi Team,</strong></p>
		<p>We have received a new career form submission from $fname $lname for the $job_position Position, Below are the details provided:</p>
		<table style='width:100%'>
			<tr>
				<td>Full Name</td>
				<td>$fname $lname</td>
			</tr>
			<tr>
				<td>Email Address</td>
				<td>$email</td>
			</tr>
			<tr>
				<td>Phone Number</td>
				<td>$contact</td>
			</tr>
			<tr>
				<td>Qualfication</td>
				<td>$qualification</td>
			</tr>
			<tr>
				<td>Experience</td>
				<td>$experience</td>
			</tr>
			<tr>
				<td>About</td>
				<td>$about</td>
			</tr>
		</table>";

		$mail->Body = $mailContent;

		// Send email
		if ($mail->send()) {
				
				$data = [
						'job_position'=>$job_position,
						'fname'=>$fname,
						'lname'=>$lname,
						'email'=>$email,
						'contact'=>$contact,
						'qualification'=>$qualification,
						'experience'=>$experience,
						'about'=>$about,
						'date'=>$date,
						'resume'=>$document,
				];

				$res = $this->fetch->insert_data('career_form',$data);
				$this->session->set_flashdata('newsletter_msg','Thank you for applying to Atlanta Systems; we appreciate your interest and will review your application shortly!');
				redirect("email_send/p/career");
			}
			else{
				echo 'Message could not be sent.';
				echo 'Mailer Error: ' . $mail->ErrorInfo;
			}
			}
		else{
				$this->session->set_flashdata('newsletter_msg','Captcha did not match. Please try again.');
				redirect("email_send/p/career");	
            }
	}
	
	public function partner()
	{
		date_default_timezone_set('Asia/Kolkata');
		$enquiry	= 	$this->input->post('enquiry');
		$name		=	$this->input->post('name');
		$email		=	$this->input->post('email');
		$contact	=	$this->input->post('contact');
		$company	=	$this->input->post('company');
		$sub		=	$this->input->post('subject');
		$mess		=	$this->input->post('message');
		$date		=	date("d-m-Y h:i:s A");

		// PHPMailer object
		$mail = $this->phpmailer_lib->load();

		// SMTP configuration
		$mail->isSMTP();                          
		$mail->Host       = 'smtp.gmail.com';  
		$mail->SMTPAuth   = true;                
		$mail->Username   = 'atlinfo@atlantasys.com'; 
		$mail->Password   = 'info@1359@@@';  
		$mail->SMTPSecure = 'tls';              
		$mail->Port       = 587;

		$mail->setFrom('atlinfo@atlantasys.com', $name);

		// Add a recipient
		$mail->addAddress('enquiry@atlantasys.com');

		// Add cc or bcc 
		/*$mail->addCC('cc@example.com');
		$mail->addBCC('bcc@example.com');*/

		// Email subject
		$mail->Subject = 'Partnership Form Submission';

		// Set email format to HTML
		$mail->isHTML(true);
		$mail->CharSet = 'UTF-8';
		// Email body content
		$mailContent = "<p><strong>Hi Team,</strong></p>
		<p>We have received a new partnership form submission from $company ($name). The details are as follows:</p>
		<table style='width:100%'>
			<tr>
				<td>Full Name</td>
				<td>$name</td>
			</tr>
			<tr>
				<td>Email Address</td>
				<td>$email</td>
			</tr>
			<tr>
				<td>Phone Number</td>
				<td>$contact</td>
			</tr>
			<tr>
				<td>Type of Enquiry</td>
				<td>$enquiry</td>
			</tr>
			<tr>
				<td>Company Name</td>
				<td>$company</td>
			</tr>
			<tr>
				<td>Subject Line</td>
				<td>$sub</td>
			</tr>
			<tr>
				<td>Message</td>
				<td>$mess</td>
			</tr>
		</table><br>
		<p>Please review the attached form and follow up as needed to initiate the partnership process.</p>
		";

		$mail->Body = $mailContent;

		// Send email
		foreach ($this->blacklistedPatterns as $pattern) {
			if (preg_match($pattern, $message)== false || preg_match($pattern, $subject)== false) {
				$mail->send();
				$data = [
						'enquiry'=>$enquiry,
						'name'=>$name,
						'email'=>$email,
						'contact'=>$contact,
						'company'=>$company,
						'subject'=>$sub,
						'message'=>$mess,
						'datetime'=>$date,
				];

				$res = $this->fetch->insert_data('partner',$data);

				return redirect("emil_send/p/partner-with-us");
			}
			else{
				echo 'Message could not be sent.';
				echo 'Mailer Error: ' . $mail->ErrorInfo;
			}
		}
	}
	
	
	public function campaign(){
		date_default_timezone_set('Asia/Kolkata');
		$name			=	$this->input->post('name');
		$company_name	=	$this->input->post('company_name');
		$email			=	$this->input->post('email');
		$phone			=	$this->input->post('phone');
		$date		=	date("d-m-Y h:i:s A");
		$subject	=	"New Enquiry Form Submission from $name for CES2025";
		
		$mail = $this->phpmailer_lib->load();

		// SMTP configuration
		$mail->isSMTP();                          
		$mail->Host       = 'smtp.gmail.com';  
		$mail->SMTPAuth   = true;                
		$mail->Username   = 'ticket@atlantasys.com'; 
		$mail->Password   = 'Atl@135#@';  
		$mail->SMTPSecure = 'tls';              
		$mail->Port       = 587;

		$mail->setFrom('atlinfo@atlantasys.com', $name);
		
		$mail->addAddress('enquiry@atlantasys.com');
		
		$mail->Subject = $subject;

		// Email subject
		$mail->Subject = $subject;

		// Set email format to HTML
		$mail->isHTML(true);
		// Email body content
		$message = '<html><body>';
		$message .= "<p><strong>Hi Team,</strong></p>
		<p>We have received a new enquiry form submission from $name. Below are the details provided:</p>
		<table style='width:100%'>
			<tr>
				<td>Full Name</td>
				<td>$name</td>
			</tr>
			<tr>
				<td>Company Name</td>
				<td>$company_name</td>
			</tr>
			<tr>
				<td>Email Address</td>
				<td>$email</td>
			</tr>
			<tr>
				<td>Phone Number</td>
				<td>$phone</td>
			</tr>
		</table>";
		$message .= '</body></html>';

		$mail->Body = $message;

			if ($mail->send()) {
				?>
				<script>
					alert('Thank you for reaching out to us! We’ll get back to you shortly.');
					window.location="https://atlantasys.com/";
				</script>
				<?php
			}
			else{
				echo 'Message could not be sent.';
				echo 'Mailer Error: ' . $mail->ErrorInfo;
			}
    }
	
}
