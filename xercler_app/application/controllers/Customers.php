<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
    }

    public function index() {
        $data = ['title' => 'Müştərilər', 'active' => 'customers'];
        $this->load->view('templates/header', $data);
        $this->load->view('customers/index');
        $this->load->view('templates/footer');
    }

    public function create() {
        $name  = trim($this->input->post('name'));
        $phone = trim($this->input->post('phone'));
        if ($name === '') {
            return $this->json(['status' => 'error', 'message' => 'Müştəri adı boş ola bilməz.']);
        }
        $this->Customer_model->insert(['name' => $name, 'phone' => $phone]);
        $this->json(['status' => 'success', 'message' => 'Müştəri əlavə edildi.']);
    }

    public function list_data() {
        $this->json(['data' => $this->Customer_model->get_all()]);
    }

    private function json($d) {
        $this->output->set_content_type('application/json')->set_output(json_encode($d));
    }
}
