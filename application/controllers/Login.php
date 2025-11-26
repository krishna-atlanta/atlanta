<?php
defined('BASEPATH') OR exit('No direct script access allowed');

	class Login extends CI_Controller {
		
		public function __construct()
		{
			parent::__construct();
			$this->load->library('upload');
			$this->load->model('Fetch_datas','fetch'); 

		}
		
		public function index()
		{
			if( $this->session->userdata('user_id') ){
				return redirect('admin/home');
			}
			else{
				$this->load->view('admin/index'); 
			}
		}
		
		public function validation($success,$sucessmessage,$failuremessage){
			if( $success )
			{
				$this->session->set_flashdata('feedback',$successmessage);
				$this->session->set_flashdata('feedback_class','alert-success');
			}

			else
			{
				$this->session->set_flashdata('feedback',$failuremessage);
				$this->session->set_flashdata('feedback_class','alert-danger');
			}
			
			return redirect('admin/home');
		}
		
		
		
		public function admin_login()
		{
			if( $this->form_validation->run('login') )
			{
				$username	=	$this->input->post('username');
				$password	=	$this->input->post('password');
				
				$login_id = $this->fetch->validate_user('admin',$username,$password);
				
				if( $login_id )
				{

					$this->session->set_userdata('user_id',$login_id);

					return redirect('admin/home');
				}
				
				else
				{
					$this->session->set_flashdata('login_failed','Invalid Username/Password.!!!! Please try Again');
					return redirect('login/admin_login');
				}
			}
			
			else
			{
				$this->load->view('admin/index');
			}
		}
		
		
		public function logout()
		{
			
			$this->session->unset_userdata('user_id');
			return redirect('login/index');	
		}
		
		
		public function forgot_password()
		{
			$email = $this->input->post('email');
			
			$res = $this->fetch->fetch_detail('seller','email',$email);
			
			$id=$this->fetch->fetching('seller','email',$email,'id');	
			
			
			if(count($res))
			{
				$message	=	'Hello ,<br><br>
				
								You requested to forgot your password through <a href="https://www.readyformove.in">readyformove.in</a> portal.<br>
								<br>
								Please Use the link below to forgot your password.<br>
										<a href="https://www.readyformove.in/front_view/page/forgot/'.$id.'">Click Here</a> to forgot your password.<br><br>

										<b>Note:</b><br>
										This is a system generated message. Please do not reply to it directly. In case of any queries, you may reach out to us at support@readyformove.in Visit readyformove at <a href="https://www.readyformove.in/">www.readyformove.in</a><br>
										<br>
										This e-mail contains privileged and confidential information intended solely for the use of the addressee(s). If you are not the intended recipient, notify us immediately and delete the original message. Further, you are not to copy, disclose, or distribute this e-mail or its contents to any other person and any such actions are unlawful.Message
						';
				
				$config = array(
								  'mailtype' => 'html',
								  'charset'  => 'utf-8',
								  'priority' => '1'
							   );

				$this->load->library('email',$config);

				$this->email->from('info@readyformove.in','ReadyForMove');
				$this->email->to($email);
				$this->email->cc('info@readyformove.in');
				$this->email->subject('Request for reset password');
				$this->email->message($message);
				$this->email->set_newline("\r\n");
				
				if( $this->email->send() )
    				{
						$this->session->set_flashdata('feedbacks',"<script>alert('Password Link Send To Registered Mail Address. Please Check Your Mail Address')</script>");
						return redirect("login/login_here");
					}
				
				else
				{
					$this->session->set_flashdata('feedback','Some Error Occured');
					$this->session->set_flashdata('feedback_class','alert-danger');
					return redirect("login/login_here");
				}
				
			}
			
			else
			{
				$this->session->set_flashdata('feedback','Mail Address Not Found! Please Enter Correct Mail Address');
				$this->session->set_flashdata('feedback_class','alert-danger');
				return redirect("login/login_here");
			}
		}
		
		
		public function change_pwd($id)
		{
			if( $this->form_validation->run('pwd_form') )
			{
				$pwd = $this->input->post('pwd');
				
				if($this->fetch->update_pwd($id,'seller',$pwd))
				{
					$this->session->set_flashdata('feedback','Succesfully Updated ! Now You can login with this password');
					$this->session->set_flashdata('feedback_class','alert-success');
					$this->load->view('public/forgot');
				}

				else
				{
					$this->session->set_flashdata('feedback','Some Error Occured');
					$this->session->set_flashdata('feedback_class','alert-danger');
					$this->load->view('public/forgot');
				}
			}
			else
			{
				$this->load->view('public/forgot');
			}
		}
		
		
		
		
	}

?>