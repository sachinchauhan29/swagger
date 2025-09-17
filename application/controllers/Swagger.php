<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Swagger extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function index() {
        $this->load->view('swagger_ui');
    }
    
    public function yaml() {
        header('Content-Type: application/x-yaml');
        $file_path = FCPATH . 'swagger.yaml';
        if (file_exists($file_path)) {
            readfile($file_path);
        } else {
            show_404();
        }
    }
}
