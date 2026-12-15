<?php
    class Login_model extends CI_Model{
    public function __construct(){
      parent::__construct();
      $this->load->database();
    }
    /*  ================================   insert enquiry   =============================================== */
    public function getWhere($tbl,$where)
    {
      $query = $this->db->get_where($tbl,$where);
      return $query->result();
    }
  }