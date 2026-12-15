<?php
    class Web_model extends CI_Model{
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

  public function get_services_details_by_slug($slug)
  {
     $this->db->select('*');
     $this->db->from('services');
     $this->db->where('slug',$slug);
     $query = $this->db->get();
     return $query->result_array();
  }

  public function get_article_details_by_slug($slug)
  {
      $this->db->select('*');
      $this->db->from('news');
      $this->db->where('slug',$slug);
      $query = $this->db->get();
      return $query->result_array();
  }
	

	public function email_exists($email)
	{
		 $sql = "select * from user_registration where email = '" . $email . "' and status = 'active'";
         $query = $this->db->query($sql);
         return $query->num_rows();

	}

	public function updateData($tbl,$data,$id)
	{
		$this->db->where('id', $id);
        $this->db->update($tbl, $data);
	}
  
  function check_user_details($tbl,$user_id)
  {
    $this->db->where('user_id',$user_id);
    $query = $this->db->get($tbl);
    if($query->num_rows()>0)
    {
      return 1;
    }
    else
    {
      return 2;
    }
  }

	public function insertData($tbl,$data)
	{
        $this->db->insert($tbl, $data);
		$lid=$this->db->insert_id();
		return $lid;
	}
	
	public function deleteData($tbl,$where)
	{
		$this->db->delete($tbl,$where); 
	}
	public function countData($tbl)
	{
		$this->db->from($tbl);
		$data = $this->db->get();
		return $data->num_rows();
		
	}
	public function countWhere($tbl,$where)
	{
		$this->db->where($where);
		$this->db->from($tbl);
		$data = $this->db->get();
		return $data->num_rows();
	}
	public function blockStatusByUser($tbl,$id){
	    $data = array('status' =>'block');
	    $this->db->where('id', $id);
	    if($this->db->update($tbl,$data));
	    {
	      return 1;
	    }
  	}
  	public function activeStatusByUser($tbl,$id){
	    $data = array('status' =>'active');
	    $this->db->where('id', $id);
	    if($this->db->update($tbl,$data));
	    {
	      return 1;
	    }
  	}


 // public function search($keyword)
 // {
 //     $this->db->like('p_name', $keyword);
 //     $this->db->or_like('p_meta_title', $keyword);
 //     $this->db->or_like('p_tag', $keyword);
 //     $this->db->join('product_meta_tag_and_description','product_basice_details.product_code = product_meta_tag_and_description.product_code');
 //     $this->db->join('product_sub_cat_and_price_details','product_basice_details.product_code=product_sub_cat_and_price_details.product_code');
 //     $query = $this->db->get('product_basice_details');
 //     return $query->result();
 // }

 // public function search_order_status($keyword)
 // {
 //     $this->db->like('order_id', $keyword);
 //     $query = $this->db->get('order_items');
 //     return $query->result();
 // }


 


  public function check_duplicate_reviews($product_code,$user_id)
  {
    $this->db->select('*');
    $this->db->from('product_review');
    $this->db->where('product_code',$product_code);
    $this->db->where_in('user_id',$user_id);
    $query=$this->db->get();
    if($query->num_rows()>0)
    {
        return 1;
    }
    else
    {
        return 2;
    }
  }

  public function check_email_unique($email,$id)
  {
  $this->db->select('*');
      $this->db->from('user_registration');
      $this->db->where('email',$email);
      $this->db->where_not_in('id',$id);
      $query=$this->db->get();
      if($query->num_rows()>0)
      {
          return 1;
      }
      else
      {
          return 2;
      }
  }

  public function update_users_profile($tbl,$updateArray,$id){
    $this->db->where('id', $id);
    if($this->db->update($tbl,$updateArray));
      {
        return 1;
      }
    }








}