<?php /*defined('BASEPATH') OR exit('No direct script access allowed');

class Captcha extends CI_Controller {

	public function index()
	{
		$this->load->helper('captcha');
		$vals = array(
				//'word'          => 'Random word',
				'img_path'      => './captcha-images/',
				'img_url'       => base_url().'captcha-images/',
				'font_path'     => base_url().'captcha-images/OpenSans.ttf',
				'img_width'     => '150',
				'img_height'    => 30,
				'expiration'    => 7200,
				'word_length'   => 8,
				'font_size'     => '24',
				'img_id'        => 'Imageid',
				'pool'          => '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',

				// White background and border, black text and red grid
				'colors'        => array(
						'background' => array(0, 104, 122),
						'border' => array(1, 4, 43),
						'text' => array(255,255,255),
						'grid' => array(1, 4, 43)
				)
		);

		$cap = create_captcha($vals);
		//print_r($cap); exit;
		$image= $cap['image'];
		//$image= 'hello';
		$captchaword=$cap['word'];
		$this->session->set_userdata('captchaword',$captchaword);
		$this->load->view('public/captchaform',['captcha_image'=>$image]);
	}
	
	public function registerSubmit(){
		$captcha=$this->input->post('captchaa');
		$captcha_answer=$this->session->userdata('captchaword');
			//echo $captcha_answer; exit;
		if($captcha==$captcha_answer){
			$this->session->set_flashdata('error','<div class="alert alert-success">Captcha is matched</div>');
			redirect('captcha/index');
		}
		else{
			$this->session->set_flashdata('error','<div class="alert alert-danger">Captcha does not matched</div>');
			redirect('captcha/index');
		}
	}

}
*/
?>


<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Captcha extends CI_Controller
{
    function __construct() {
        parent::__construct();
        
        // Load session library
        $this->load->library('session');
        
        // Load the captcha helper
        $this->load->helper('captcha');
    }
    
    public function index(){
        // If captcha form is submitted
        if($this->input->post('submit')){
            $inputCaptcha = $this->input->post('captcha');
            $sessCaptcha = $this->session->userdata('captchaCode');
            if($inputCaptcha === $sessCaptcha){
                echo 'Captcha code matched.';
            }else{
                echo 'Captcha code does not match, please try again.';
            }
        }
        
        // Captcha configuration
        $config = array(
			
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
        $captcha = create_captcha($config);
        
        // Unset previous captcha and set new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode', $captcha['word']);
        
        // Pass captcha image to view
        $data['captchaImg'] = $captcha['image'];
        
        // Load the view
        $this->load->view('public/captchaform', $data);
    }
    
    public function refresh(){
		
		//echo "abcd"; exit;
		
        // Captcha configuration
        $config = array(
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
        $captcha = create_captcha($config);
        
        // Unset previous captcha and set new captcha word
        $this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
        
        // Display captcha image
        echo $captcha['image'];
    }
}