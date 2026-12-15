<?php
    class Admin_model extends CI_Model{
    public function __construct(){
      parent::__construct();
      $this->load->database();
    }

    public function getData($tbl)
    {
        $query = $this->db->get($tbl);
        return $query->result();
    }
	
	public function getWhere($tbl,$where)
	{
	  $query = $this->db->get_where($tbl,$where);
	  return $query->result();
	}
	public function updateData($tbl,$updateArray,$id)
	{
		$this->db->where('id', $id);
        $this->db->update($tbl, $updateArray);
	}
	public function insertData($tbl,$inArray)
	{
        $this->db->insert($tbl, $inArray);
		$lid=$this->db->insert_id();
		return $lid;
	}

	public function blockSlideById($tbl,$id){
    $data = array('status' =>'block');
    $this->db->where('id', $id);
    if($this->db->update($tbl,$data));
	    {
	      return 1;
	    }
  	}
  	public function activeSlideById($tbl,$id){
    $data = array('status' =>'active');
    $this->db->where('id', $id);
    if($this->db->update($tbl,$data));
	    {
	      return 1;
	    }
  	}
    
  }