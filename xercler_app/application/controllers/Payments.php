<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payments extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Payment_model', 'Category_model', 'Currency_model', 'Customer_model']);
    }

    // Səhifə (form + filter + cədvəl)
    public function index() {
        $data = [
            'title'      => 'Ödənişlər',
            'active'     => 'payments',
            'categories' => $this->Category_model->get_all(),
            'currencies' => $this->Currency_model->get_all(),
            'customers'  => $this->Customer_model->get_all(),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('payments/index', $data);
        $this->load->view('templates/footer');
    }

    // AJAX: ödəniş əlavə et
    public function create() {
        $amount       = $this->input->post('amount');
        $category_id  = $this->input->post('category_id');
        $currency_id  = $this->input->post('currency_id');
        $type         = $this->input->post('type');
        $customer_id  = $this->input->post('customer_id');
        $review       = $this->input->post('review');     // boş ola bilər
        $payment_date = $this->input->post('payment_date');

        if (!$amount || !$category_id || !$currency_id || !$type || !$customer_id || !$payment_date) {
            return $this->json(['status' => 'error', 'message' => 'Rəydən başqa bütün xanaları doldurun.']);
        }
        if (!in_array($type, ['medaxil', 'mexaric'])) {
            return $this->json(['status' => 'error', 'message' => 'Növ yanlışdır.']);
        }

        $this->Payment_model->insert([
            'amount'       => $amount,
            'category_id'  => $category_id,
            'currency_id'  => $currency_id,
            'type'         => $type,
            'customer_id'  => $customer_id,
            'review'       => $review,
            'payment_date' => $payment_date,
        ]);
        $this->json(['status' => 'success', 'message' => 'Ödəniş əlavə edildi.']);
    }

    // AJAX: filterlənmiş cədvəl
    public function list_data() {
        $f = [
            'date_from'   => $this->input->post('date_from'),
            'date_to'     => $this->input->post('date_to'),
            'category_id' => $this->input->post('category_id'),
            'customer_id' => $this->input->post('customer_id'),
            'currency_id' => $this->input->post('currency_id'),
        ];
        $this->json(['data' => $this->Payment_model->get_filtered($f)]);
    }

    private function json($d) {
        $this->output->set_content_type('application/json')->set_output(json_encode($d));
    }
}
