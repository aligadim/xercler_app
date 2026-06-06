<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function get_all() {
        return $this->db->order_by('id', 'DESC')->get('categories')->result();
    }

    public function insert($data) {
        return $this->db->insert('categories', $data);
    }
}
?>
