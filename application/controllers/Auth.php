<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('phpmailer_lib');
        $this->load->library(['email', 'form_validation']);
        $this->load->model('Fetch_datas','fetch');
        $this->load->library('user_agent');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            date_default_timezone_set('Asia/Kolkata');
            $date   =   date("d-m-Y h:i:s A");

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
                $this->session->set_flashdata('verify_err_class','alert-danger');
                return $this->load->view('public/verify_otp', ['email' => $email]);
            }

            $user = $this->fetch->get_user_by_email($email);

            if (!$user) {
                $this->session->set_flashdata('verify_err', 'No account found for this email.');
                $this->session->set_flashdata('verify_err_class','alert-danger');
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


    public function login()
{
    // Disable caching
    $this->output
        ->set_header("Expires: Sat, 26 Jul 1997 05:00:00 GMT")
        ->set_header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0")
        ->set_header("Cache-Control: post-check=0, pre-check=0", false)
        ->set_header("Pragma: no-cache");

    $this->load->helper('cookie');

    // Store redirect values if present (from POST)
    if ($this->input->post('val')) {
        $this->session->set_userdata('redirect_url', $this->input->post('val'));
    }
    if ($this->input->post('ref')) {
        $this->session->set_userdata('ref_url', $this->input->post('ref'));
    }

    // If already logged in -> redirect
    if ($this->session->userdata('logged_in')) {
        $url1 = $this->session->userdata('redirect_url');
        $reff = $this->session->userdata('ref_url');
        if ($reff == "1" || $reff == "2") {
            return redirect("home/detail/$url1", 'refresh');
        } else {
            return redirect("wiki", 'refresh');
        }
    }

    // ---------------------
    // OTP submission handler
    // ---------------------
    if ($this->input->post('otp_submit')) {
        $otp = trim($this->input->post('otp'));
        $stored_otp = $this->session->userdata('login_otp');
        $email = $this->session->userdata('otp_email');
        $expiry = $this->session->tempdata('otp_expiry');

        if (!$stored_otp || time() > $expiry) {
            $this->session->set_flashdata('l_err', 'OTP expired. Please login again.');
            $this->session->set_flashdata('l_err_class', 'alert-danger');
            $this->session->unset_userdata(['login_otp', 'otp_email']);
            return redirect('auth/login?ref=1');
        }

        if ($otp != $stored_otp) {
            $this->session->set_flashdata('l_err', 'Invalid OTP.');
            $this->session->set_flashdata('l_err_class', 'alert-danger');
            $this->session->set_userdata('show_otp', true);
            return redirect('auth/login?ref=1&otp=1'); // keep OTP show
        }

        // OTP verified -> set session and maybe remember device
        $user = $this->fetch->get_user_by_email($email);
        $this->session->set_userdata([
            'logged_in'  => TRUE,
            'user_email' => $user['email'],
            'user_name'  => $user['name'],
            'login_time' => time(),
        ]);

        // Remember device handling
        if ($this->input->post('remember_device')) {
            $token = bin2hex(random_bytes(16));
            set_cookie([
                'name'     => 'trusted_device',
                'value'    => $token,
                'expire'   => 60 * 60 * 24 * 7, // 7 days
                'secure'   => false,
                'httponly' => true
            ]);
            $this->fetch->save_trusted_device($email, $token);
        }

        // Cleanup
        $this->session->unset_userdata(['login_otp', 'otp_email', 'show_otp']);

        $url1 = $this->session->userdata('redirect_url');
        $reff = $this->session->userdata('ref_url');
        if ($reff == "1" || $reff == "2") {
            return redirect("home/detail/$url1", 'refresh');
        } else {
            return redirect("wiki", 'refresh');
        }
    }

    // ---------------------
    // Email/password submit
    // ---------------------
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$this->input->post('otp_submit')) {
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));

        $user = $this->fetch->get_user_by_email($email);

        if (!$user) {
            $this->session->set_flashdata('l_err', 'No account found with this email.');
            $this->session->set_flashdata('l_err_class', 'alert-danger');
            return redirect('auth/login?ref=1');
        }

        if (!$user['is_verified']) {
            $this->session->set_flashdata('l_err', 'Account not verified. Please verify your OTP.');
            $this->session->set_flashdata('l_err_class', 'alert-danger');
            return redirect('auth/login?ref=1');
        }

        if ($user['status'] == '0') {
            return $this->load->view('public/approval_pending', ['email' => $user['email']]);
        }

        if (!password_verify($password, $user['password'])) {
            $this->session->set_flashdata('l_err', 'Incorrect password.');
            $this->session->set_flashdata('l_err_class', 'alert-danger');
            return redirect('auth/login?ref=1');
        }

        // Check trusted device cookie to possibly skip OTP
        $cookie_token = get_cookie('trusted_device');
        if ($this->fetch->is_trusted_device($email, $cookie_token)) {
            // Skip OTP
            $this->session->set_userdata([
                'logged_in'  => TRUE,
                'user_email' => $user['email'],
                'user_name'  => $user['name'],
                'login_time' => time(),
            ]);

            $url1 = $this->session->userdata('redirect_url');
            $reff = $this->session->userdata('ref_url');
            if ($reff == "1" || $reff == "2") {
                return redirect("home/detail/$url1", 'refresh');
            } else {
                return redirect("wiki", 'refresh');
            }
        }

        // New/untrusted device: generate OTP, set session flags and redirect with explicit flag
        $otp = rand(100000, 999999);
        $this->session->set_userdata('login_otp', $otp);
        $this->session->set_userdata('otp_email', $email);
        $this->session->set_tempdata('otp_expiry', time() + 300, 300);
        $this->session->set_userdata('show_otp', true);

        // Send OTP mail (your PHPMailer settings)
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
        $mail->Subject = "Your Login OTP - Atlanta Wiki Portal";
        $mail->isHTML(true);
        $mail->Body = "Dear {$user['name']},<br><br>Your OTP for login is: <b>$otp</b><br>This OTP is valid for 5 minutes.<br><br>Atlanta Systems Pvt. Ltd.";

        if ($mail->send()) {
            $this->session->set_flashdata('l_err', 'OTP sent to your registered email.');
            $this->session->set_flashdata('l_err_class', 'alert-success');
        } else {
            $this->session->set_flashdata('l_err', 'Failed to send OTP. Please try again.');
            $this->session->set_flashdata('l_err_class', 'alert-danger');
        }

        // Redirect explicitly telling the GET to show OTP view
        return redirect('auth/login?ref=1&otp=1');
    }

    // ---------------------
    // GET view load
    // ---------------------
    // Show OTP if session flag is set OR explicit ?otp=1 is present
    $data['show_otp'] = $this->session->userdata('show_otp') || $this->input->get('otp') ? true : false;
    $data['otp_email'] = $this->session->userdata('otp_email');
    $this->load->view('public/login', $data);
}


    public function reset_otp()
    {
        $this->session->unset_userdata(['show_otp', 'login_otp', 'otp_email']);
        $this->session->unset_userdata(['l_err', 'l_err_class']);
        return redirect('auth/login');
    }

    
    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('user_name');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('logged_in');

        // Or destroy the entire session
        $this->session->sess_destroy();

        // Optional: set flash message
        $this->session->set_flashdata('logout_msg', 'You have been logged out successfully.');

        // Redirect to login page
        redirect('wiki');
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