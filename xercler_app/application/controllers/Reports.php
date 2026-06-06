<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Payment_model');
    }

    public function index() {
        $data = [
            'title'  => 'Hesabat',
            'active' => 'reports',
            'rows'   => $this->Payment_model->customer_report(),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('reports/index', $data);
        $this->load->view('templates/footer');
    }
}
