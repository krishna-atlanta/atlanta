<?php
class MY_Controller extends CI_Controller {
    protected $data = [];

    public function __construct() {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper('url');

        // Create session id if not exists
        if (!$this->session->userdata('session_id')) {
            $this->session->set_userdata('session_id', session_id());
        }

        // Pass analytics data to all views
        $this->data['session_id']  = $this->session->userdata('session_id');
        $this->data['track_url']   = site_url('analytics/track');
        $this->data['current_url'] = current_url();
    }

    protected function render($view, $view_data = []) {
        // Merge default data with view-specific data
        $data = array_merge($this->data, $view_data);

        // Load your layout (header + content + footer)
        $this->load->view('header', $data);
        $this->load->view($view, $data);
        $this->load->view('footer', $data);
    }
}
