<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
		$this->load->library('phpmailer_lib');
        $this->load->library(['email', 'form_validation']);
        $this->load->model('Fetch_datas','fetch');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			
			date_default_timezone_set('Asia/Kolkata');
			$date	=	date("d-m-Y h:i:s A");

			$pwd = $this->input->post('password');
			$cpwd = $this->input->post('cpassword');

			if ($pwd!==$cpwd) {
				$this->session->set_flashdata('reg_msg','Password and confirm password not match');
                 redirect('home/page/register');
            } 

            $email = $this->input->post('email');
            $user_exists = $this->fetch->get_user_by_email($email);
            if ($user_exists) {
                $this->session->set_flashdata('reg_msg','Email already registered. Please login.');
                return redirect('home/page/register');
            }

            $name = $this->input->post('fname')." ".$this->input->post('lname');

            $data = [
                'name' => $name,
                'email' => $email,
                'phone' => $this->input->post('phone'),
                'password' => password_hash($pwd, PASSWORD_BCRYPT),
                'otp' => rand(1000, 9999),
                'status' => '0',
                'created_at' => $date
            ];

            $this->fetch->register($data);
			
            // Send OTP Email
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

	        $mail->Subject = "Your OTP Verification Code";
	        $mail->isHTML(true);
									
			$message = 'Your OTP is: ' . $data['otp'];

			$mail->Body = $message;
			$mail->send();
            $this->load->view('public/verify_otp', ['email' => $email]);
        }
        else {
            $this->load->view('public/register');
        }
    }

    public function verify_otp() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($this->input->post('email'));
            $otp = trim($this->input->post('otp'));

            // Validate required fields
            if (empty($email) || empty($otp)) {
                $this->session->set_flashdata('verify_err', 'Please enter both email and OTP.');
                return $this->load->view('public/verify_otp', ['email' => $email]);
            }

            $user = $this->fetch->get_user_by_email($email);

            if (!$user) {
                $this->session->set_flashdata('verify_err', 'No account found for this email.');
                return $this->load->view('public/verify_otp', ['email' => $email]);
            }

            // Compare OTP (convert both to string to avoid type mismatch)
            if ((string)$user['otp'] === (string)$otp) {
                // Verify the user and clear OTP
                //$this->fetch->verify_user($email);

                // Optional: clear OTP field
                // $this->fetch->clear_otp($email);

                $this->fetch->update_user_status($email, [
                    'is_verified' => 1,
                    'status' => 0, // Pending approval
                    'otp' => null
                ]);

                // ✅ Send mail to authority/admin for approval
                $mail = $this->phpmailer_lib->load();
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'atlinfo@atlantasys.com';
                $mail->Password   = 'bjhe zlxl mugx vgsl';
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('atlinfo@atlantasys.com', 'Atlanta Systems');
                $mail->addAddress('krishna.designer@abcit.in'); // Authority email

                $mail->Subject = 'New User Awaiting Account Approval';
                $mail->isHTML(true);
                $mail->Body = "
                    <h3>New Account Verification Completed</h3>
                    <p>User <b>{$user['name']}</b> has verified their email successfully.</p>
                    <p><b>Email:</b> {$user['email']}</p>
                    <p>Please <a href='" . base_url('auth/approve_users') . "'>login to admin panel</a> to approve the account.</p>
                ";
                $mail->send();

                $this->session->set_flashdata('verify_msg', '✅ Account verified successfully! Awaiting admin approval.');
                return $this->load->view('public/pending_approval');
            } else {
                $this->session->set_flashdata('verify_err', '❌ Invalid OTP. Please try again.');
                return $this->load->view('public/verify_otp', ['email' => $email]);
            }
        } else {
            // If not POST, redirect or show form
            redirect('home/page/register');
        }
    }



	public function login() {
    // Prevent browser from caching the login page
    $this->output
        ->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT')
        ->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0')
        ->set_header('Pragma: no-cache')
        ->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');

    // If user is already logged in, redirect to home or last visited page
    if ($this->session->userdata('logged_in')) {
        $urll = $this->session->userdata('redirect_url');
        $reff = $this->session->userdata('ref_url');

        if ($reff == "1" || $reff == "2") {
            return redirect("home/detail/$urll", 'refresh');
        } else {
            return redirect("home", 'refresh');
        }
    }

    // If "send" button was pressed (e.g., redirected from another page)
    if (isset($_POST['send'])) {
        $val = $this->input->post('val');
        $ref = $this->input->post('ref');
        if (!empty($val) || !empty($ref)) {
            $this->session->set_userdata('redirect_url', $val);
            $this->session->set_userdata('ref_url', $ref);
        }
        return redirect("auth/login");
    }

    // Handle login submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $val = $this->input->post('val');
        $ref = $this->input->post('ref');
        if (!empty($val) || !empty($ref)) {
            $this->session->set_userdata('redirect_url', $val);
            $this->session->set_userdata('ref_url', $ref);
        }

        // Validate form inputs
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->unset_userdata('l_err');
            $this->session->set_flashdata('l_err', "Authentication failed. Ensure your username and password are correct.");
            return redirect("home/page/login");
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $user = $this->fetch->get_user_by_email($email);

            // Validate user existence
            if (!$user) {
                $this->session->set_flashdata('l_err', "No account found with this email.");
                return redirect("home/page/login");
            }

            // Check verification status
            if (!$user['is_verified']) {
                $this->session->set_flashdata('l_err', "Account not verified. Please verify your OTP.");
                return redirect("home/page/login");
            }

            // Check approval status
            if ($user['status'] == '0') { // Verified but not yet approved
                $this->session->set_userdata('pending_email', $user['email']);
                return $this->load->view('public/approval_pending', ['email' => $user['email']]);
            }

            // Validate password
            if (!password_verify($password, $user['password'])) {
                $this->session->set_flashdata('l_err', "Incorrect password.");
                return redirect("home/page/login");
            }

            // Successful login
            $this->session->set_userdata([
                'logged_in' => TRUE,
                'user_email' => $user['email'],
                'user_name' => $user['name']
            ]);

            // Redirect based on previous context
            $urll = $this->session->userdata('redirect_url');
            $reff = $this->session->userdata('ref_url');

            if ($reff == "1" || $reff == "2") {
                return redirect("home/detail/$urll", 'refresh');
            } else {
                return redirect("home", 'refresh');
            }
        }
    } else {
        // Default GET request (load login page)
        $this->session->unset_userdata('l_err');
        $this->load->view('public/login');
    }
}


    public function approve_users() {
        // Only admin should access this — implement your own admin login check
        $data['pending_users'] = $this->fetch->get_pending_users();
        $this->load->view('admin/approve_users', $data);
    }

    public function approve_user_account($email) {
        $this->fetch->update_user_status($email, ['status' => 1]);
        $this->session->set_flashdata('approve_msg', 'User approved successfully.');
        return redirect('auth/approve_users');
    }

    public function resend_approval_email() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $this->input->post('email');
        $user = $this->fetch->get_user_by_email($email);

        if (!$user) {
            $this->session->set_flashdata('resend_msg', 'User not found.');
            return redirect('home/page/login');
        }

        // Send mail to admin again
        $mail = $this->phpmailer_lib->load();
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'atlinfo@atlantasys.com';
        $mail->Password   = 'bjhe zlxl mugx vgsl';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('atlinfo@atlantasys.com', 'Atlanta Systems');
        $mail->addAddress('krishna.designer@abcit.in'); // Authority email

        $mail->Subject = 'Account Approval Reminder';
        $mail->isHTML(true);
        $mail->Body = "
            <h3>Approval Reminder</h3>
            <p>User <b>{$user['name']}</b> has requested account approval again.</p>
            <p><b>Email:</b> {$user['email']}</p>
            <p>Please <a href='" . base_url('auth/approve_users') . "'>login to the admin panel</a> to approve the account.</p>
        ";

        if ($mail->send()) {
            $this->session->set_flashdata('resend_msg', 'Approval email has been resent successfully.');
        } else {
            $this->session->set_flashdata('resend_msg', 'Failed to send approval email. Try again later.');
        }

        return $this->load->view('public/approval_pending', ['email' => $email]);
    } else {
        redirect('home/page/login');
    }
}



}