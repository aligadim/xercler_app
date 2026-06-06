<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Category_model');
    }

    // Səhifə
    public function index() {
        $data = ['title' => 'Kateqoriyalar', 'active' => 'categories'];
        $this->load->view('templates/header', $data);
        $this->load->view('categories/index');
        $this->load->view('templates/footer');
    }

    // AJAX: əlavə et
    public function create() {
        $name = trim($this->input->post('name'));
        if ($name === '') {
            return $this->json(['status' => 'error', 'message' => 'Kateqoriya adı boş ola bilməz.']);
        }
        $this->Category_model->insert(['name' => $name]);
        $this->json(['status' => 'success', 'message' => 'Kateqoriya əlavə edildi.']);
    }

    // AJAX: siyahı
    public function list_data() {
        $this->json(['data' => $this->Category_model->get_all()]);
    }

    private function json($d) {
        $this->output->set_content_type('application/json')->set_output(json_encode($d));
    }
}
