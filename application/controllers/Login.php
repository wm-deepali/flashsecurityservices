<?php
   defined('BASEPATH') OR exit('No direct script access allowed');
  class Login extends CI_Controller {
          
    public function __construct(){
     parent::__construct();
     $this->load->helper(array('form','url'));
     $this->load->library('session');
   }
   
  public function index()
  {
    $this->load->view('login');   
  }
 
  public function login_user()
  {
    if($this->input->post('btn_login'))
    {
      $this->form_validation->set_rules('password', 'Password', 'required');
      $this->form_validation->set_rules('username', 'Username', 'required');
      if ($this->form_validation->run())
      {
        $username= $this->input->post('username');
        $pass= $this->input->post('password');
        $where=array('username'=>$username,'password'=>md5($pass), 'status'=>'active');
        $admin_details = $this->Login_model->getWhere('authentication',$where);
        if(count($admin_details)>0)
        {
          $this->session->set_userdata('WmadminLoggedinId',$admin_details[0]->id); 
          $this->session->set_userdata('Wmadminemail',$admin_details[0]->username); 
          $this->session->set_flashdata('success','Login Successfully !!');
          redirect('Admin/index');
        }
        else
        {
          $this->session->set_flashdata('error','Either Email or Password is incorrect');
          redirect('Login/index');
        }
      }
      else
      {
        $this->session->set_flashdata('error','Please Enter Required Fields');
        redirect('Login/index');
      }
    }
  }

  public function logout()
  {       
    $this->session->unset_userdata('WmadminLoggedinId');      
    $this->session->unset_userdata('Wmadminemail');     
    $this->session->sess_destroy();
    redirect('Login/index');
  }

  
   

  
    

}