<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model {

    public function insert($data) {
        return $this->db->insert('payments', $data);
    }

    // Filterlərə görə ödənişləri qaytarır (adlar JOIN ilə)
    public function get_filtered($f) {
        $this->db->select('p.*, c.name AS category_name, cur.name AS currency_name, cust.name AS customer_name');
        $this->db->from('payments p');
        $this->db->join('categories c',  'c.id = p.category_id');
        $this->db->join('currencies cur', 'cur.id = p.currency_id');
        $this->db->join('customers cust', 'cust.id = p.customer_id');

        if (!empty($f['date_from']))   $this->db->where('p.payment_date >=', $f['date_from']);
        if (!empty($f['date_to']))     $this->db->where('p.payment_date <=', $f['date_to']);
        if (!empty($f['category_id'])) $this->db->where('p.category_id', $f['category_id']);
        if (!empty($f['customer_id'])) $this->db->where('p.customer_id', $f['customer_id']);
        if (!empty($f['currency_id'])) $this->db->where('p.currency_id', $f['currency_id']);

        $this->db->order_by('p.payment_date', 'ASC');
        $this->db->order_by('p.id', 'ASC');
        return $this->db->get()->result();
    }

    // Müştərilər üzrə hesabat (cəmi mədaxil / məxaric)
    public function customer_report() {
        $this->db->select("cust.id, cust.name, cust.phone,
            COALESCE(SUM(CASE WHEN p.type='medaxil' THEN p.amount ELSE 0 END),0) AS total_medaxil,
            COALESCE(SUM(CASE WHEN p.type='mexaric' THEN p.amount ELSE 0 END),0) AS total_mexaric");
        $this->db->from('customers cust');
        $this->db->join('payments p', 'p.customer_id = cust.id', 'left');
        $this->db->group_by('cust.id');
        $this->db->order_by('cust.name', 'ASC');
        return $this->db->get()->result();
    }
}
