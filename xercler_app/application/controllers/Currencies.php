<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Currencies extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Currency_model');
    }

    public function index() {
        $data = ['title' => 'Valyutalar', 'active' => 'currencies'];
        $this->load->view('templates/header', $data);
        $this->load->view('currencies/index');
        $this->load->view('templates/footer');
    }

    public function create() {
        $name = trim($this->input->post('name'));
        if ($name === '') {
            return $this->json(['status' => 'error', 'message' => 'Valyuta adı boş ola bilməz.']);
        }
        $this->Currency_model->insert(['name' => $name]);
        $this->json(['status' => 'success', 'message' => 'Valyuta əlavə edildi.']);
    }

    public function list_data() {
        $this->json(['data' => $this->Currency_model->get_all()]);
    }

    private function json($d) {
        $this->output->set_content_type('application/json')->set_output(json_encode($d));
    }
}
