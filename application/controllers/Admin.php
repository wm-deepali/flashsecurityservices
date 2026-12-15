<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Admin extends CI_Controller {

	public function __construct()

    {

       parent::__construct();

	   if($this->session->userdata('Wmadminemail')=='')

		{

		  	redirect('Login/index');

		}

    }

	public function index()

	{

		$data['profile_setting']  = $this->Admin_model->getData('authentication');

		$this->load->view('admin/dashboard',$data);

	}



	public function manage_about_us()

	{

		$data['about_us']=$this->Admin_model->getData('about_us_data');

		$this->load->view('admin/manage-about-us',$data);

	}



	public function header_settings()

	{

		$tbl = 'header_information';

		$data['header_setting'] = $this->Admin_model->getdata($tbl);

		$this->load->view('admin/header-settings',$data);

	}

	public function updateHeaderInformation()

	{

		$this->form_validation->set_message('helplineNumber', 'Please enter valid mobile number or Helpline Number');

		$this->form_validation->set_rules('email', 'Header Email', 'required');

		$this->form_validation->set_rules('mobileNumber', 'Header Mobile Number', 'required|numeric|max_length[10]');

		$this->form_validation->set_rules('helplineNumber', 'Header Healpline Number', 'required|numeric|max_length[11]');

		$this->form_validation->set_rules('facebook', 'Facebook Url', 'required');

		$this->form_validation->set_rules('twitter', 'Twitter Url', 'required');

		$this->form_validation->set_rules('gplus', 'Google Plus', 'required');

		$this->form_validation->set_rules('linkedin', 'LinkedIn', 'required');

		$this->form_validation->set_rules('youtube', 'YouTube', 'required');

		$this->form_validation->set_rules('instagram', 'instagram', 'required');

		if($this->form_validation->run())

		{

			$id = $this->input->post('id');

			$email  = $this->input->post('email');

			$mobileNumber  = $this->input->post('mobileNumber');

			$helplineNumber  = $this->input->post('helplineNumber');

			$facebook  = $this->input->post('facebook');

			$twitter  = $this->input->post('twitter');

			$gplus  = $this->input->post('gplus');

			$linkedin  = $this->input->post('linkedin');

			$youtube  = $this->input->post('youtube');

			$instagram  = $this->input->post('instagram');

			$updateArray  =  array('email'=>$email,'mobileNumber'=>$mobileNumber,'helplineNumber'=>$helplineNumber,'facebook'=>$facebook,'twitter'=>$twitter,'gplus'=>$gplus,'youtube'=>$youtube,'linkedin'=>$linkedin,'instagram'=>$instagram);

			if(!empty($_FILES['logo']['name']))

    		{

	    		if($this->input->post("added_image"))

	    		{

	    			unlink($this->input->post("added_image"));

	    		}

			 		$path='uploads/';

					$new_name= 'image'.time().$_FILES['logo']['name'];

					$_FILES['file']['name']     = $new_name;

		            $_FILES['file']['type']     = $_FILES['logo']['type'];

		            $_FILES['file']['tmp_name'] = $_FILES['logo']['tmp_name'];

		            $_FILES['file']['error']     = $_FILES['logo']['error'];

		            $_FILES['file']['size']     = $_FILES['logo']['size'];

		            $config['upload_path'] = $path;

		            $config['allowed_types'] = 'jpg|jpeg|png|gif';

		            $this->load->library('upload', $config);

		            $this->upload->initialize($config);

		            if($this->upload->do_upload('file'))

		            {

		            	$updateArray['logo'] = $path.$new_name;

		            }

					else

					{

						$updateArray['imageError'] =  $this->upload->display_errors();

						$this->sesstion->set_flashdata('error',$this->upload->display_errors());

					}

	    	}

	    	$updateArray  = $this->security->xss_clean($updateArray);

	    	$this->Admin_model->updateData('header_information',$updateArray,$id);

	    	$this->session->set_flashdata('success','Header Information Updated');

	    	redirect('Admin/header_settings');

		}

		else

		{

			$this->session->set_flashdata('error','Please Enter correct Information');

			$this->header_settings();

		}

	}



	public function footer_settings()

	{

		$tbl = 'footer_information';

		$data['footer_information'] = $this->Admin_model->getdata($tbl);

		$this->load->view('admin/footer-settings',$data);

	}

	public function updateFooterSettings($email='')

	{

		$this->form_validation->set_message('pincode', 'Pincode should be only 6 digit');

		$this->form_validation->set_rules('email','Footer Email', 'required');

		$this->form_validation->set_rules('mobile','Footer Mobile', 'required|numeric|max_length[10]');

		$this->form_validation->set_rules('copy_rights','Footer copy rights heading', 'required');

		$this->form_validation->set_rules('developer_company','Developer Company Name', 'required');

		$this->form_validation->set_rules('developer_url','Developer Comapny Website', 'required');

		$this->form_validation->set_rules('pincode','Footer Pincode', 'required|numeric|max_length[6]');

		$this->form_validation->set_rules('address','Footer Address', 'required');

		if($this->form_validation->run())

		{

			$tbl = 'footer_information';

			$id = $this->input->post('id');

			$email  = $this->input->post('email');

			$mobile =  $this->input->post('mobile');

			$copy_rights= $this->input->post('copy_rights');

			$developer_company = $this->input->post('developer_company');

			$developer_url = $this->input->post('developer_url');

			$pincode = $this->input->post('pincode');

			$address = $this->input->post('address');

			$google_map =$this->input->post('google_map');

			$updateArray = array('email'=>$email,'mobile'=>$mobile,'copy_rights'=>$copy_rights,'developer_company'=>$developer_company,'developer_url'=>$developer_url,'pincode'=>$pincode,'address'=>$address,'google_map'=>$google_map);

			if(!empty($_FILES['logo']['name']))

    		{

	    		if($this->input->post("added_image"))

	    		{

	    			unlink($this->input->post("added_image"));

	    			unlink($this->input->post("added_thumbnail"));

	    		}

			 		$path='uploads/';

					$new_name= 'image'.time().$_FILES['logo']['name'];

					$_FILES['file']['name']     = $new_name;

		            $_FILES['file']['type']     = $_FILES['logo']['type'];

		            $_FILES['file']['tmp_name'] = $_FILES['logo']['tmp_name'];

		            $_FILES['file']['error']     = $_FILES['logo']['error'];

		            $_FILES['file']['size']     = $_FILES['logo']['size'];

		            $config['upload_path'] = $path;

		            $config['allowed_types'] = 'jpg|jpeg|png|gif';

		            $this->load->library('upload', $config);

		            $this->upload->initialize($config);

		            if($this->upload->do_upload('file'))

		            {

		            	$updateArray['logo'] = $path.$new_name;

		            }

					else

					{

						$updateArray['imageError'] =  $this->upload->display_errors();

						$this->sesstion->set_flashdata('error',$this->upload->display_errors());

					}

	    	}

			$updateArray = $this->security->xss_clean($updateArray);

			$this->Admin_model->updateData($tbl,$updateArray,$id);

			$this->session->set_flashdata('success','footer Settings Updated');

			redirect('Admin/footer_settings');

		}

		else

		{

			$this->session->set_flashdata('error');

			$this->footer_settings();

		}

	}



	public function slider_settings()

	{

		$data['slider'] = $this->Admin_model->getData('slider_settings');

		$this->load->view('admin/manage_sliders',$data);

	}



	public function saveSlide()

	{



        $tbl ='slider_settings';

		$title  = $this->input->post('title');

		$description  = $this->input->post('description');

		if(isset($_FILES["slides"]["name"]))  

         {  

            $config['upload_path'] = 'sliders/';  

            $config['allowed_types'] = 'jpg|jpeg|png|gif';  

            $this->load->library('upload', $config);  

            if(!$this->upload->do_upload('slides'))  

            {  

                $this->upload->display_errors(); 

                $this->session->set_flashdata('error',$this->upload->display_errors());

                redirect('slider-settings'); 

            }  

            else  

            {  

                 $data = $this->upload->data();  

                 $config['image_library'] = 'gd2';  

                 $config['source_image'] = 'sliders/'.$data["file_name"];  

                 $config['create_thumb'] = FALSE;  

                 $config['maintain_ratio'] = FALSE;  

                 $config['quality'] = '90%';  

                 $config['width'] = 1400;  

                 $config['height'] = 600;  

                 $config['new_image'] = 'sliders/thumbnail/'.$data["file_name"];  

                 $this->load->library('image_lib', $config);  

                 $this->image_lib->resize();     

            }  

         }

        if(!empty($_FILES['slide_image']['name']))

	    {

	      

	        $path='sliders/';

	        $new_name= 'slides'.time().$_FILES['slide_image']['name'];

	        $_FILES['file']['name']     = $new_name;

	        $_FILES['file']['type']     = $_FILES['slide_image']['type'];

	        $_FILES['file']['tmp_name'] = $_FILES['slide_image']['tmp_name'];

	        $_FILES['file']['error']     = $_FILES['slide_image']['error'];

	        $_FILES['file']['size']     = $_FILES['slide_image']['size'];

	        $config['upload_path'] = $path;

	        $config['allowed_types'] = 'jpg|jpeg|png|gif';

	        $this->load->library('upload', $config);

	        $this->upload->initialize($config);

	        if(!$this->upload->do_upload('slide_image'))  

	            {  

	               $this->upload->display_errors(); 

	               $this->session->set_flashdata('error',$this->upload->display_errors());

	               redirect('slider-settings');

	            }  

	            else  

	            {  

	               $data = $this->upload->data();  

	               $config['image_library'] = 'gd2';  

	               $config['source_image1'] = 'sliders/'.$data["file_name"];  

	               $config['create_thumb'] = FALSE;  

	               $config['maintain_ratio'] = FALSE;  

	               $config['quality'] = '90%';  

	               $config['width'] = 300;  

	               $config['height'] = 320;  

	               $config['new_image1'] = 'sliders/thumbnail/'.$data["file_name"];  

	               $this->load->library('image_lib', $config);  

	               $this->image_lib->resize();  

			    }

	       }

       		$inArray   = array('title'=>$this->input->post('title'),'description'=>$this->input->post('description'),'slide'=>$config['source_image'],'slide_thumb'=>$config['new_image'],'slide_image'=>$config['source_image1'],'thumbnail'=>$config['new_image1']);

             $slide_id=$this->Admin_model->insertData($tbl,$inArray);

             if($slide_id!="")

			 {

                 $this->session->set_flashdata('success','Slides Added Successfylly');

                 redirect('slider-settings'); 

         	}

         	else

         	{

         		$this->session->set_flashdata('error', 'Failed Slides not upload!');

         		redirect('slider-settings');

         	}



	}



	public function updateSlide()

	{

	    $tbl ='slider_settings';

      	$id  = $this->input->post('id');

	  	$title = $this->input->post('title');

	    $description=$this->input->post('description');

	    if(!empty($_FILES['slides']['name']))

	    {

	      if($this->input->post("added_slider"))

	        {

	          unlink($this->input->post("added_slider"));

	          unlink($this->input->post("added_thumbnail"));

	        }

	        $path='sliders/';

	        $new_name= 'slides'.time().$_FILES['slides']['name'];

	        $_FILES['file']['name']     = $new_name;

	        $_FILES['file']['type']     = $_FILES['slides']['type'];

	        $_FILES['file']['tmp_name'] = $_FILES['slides']['tmp_name'];

	        $_FILES['file']['error']     = $_FILES['slides']['error'];

	        $_FILES['file']['size']     = $_FILES['slides']['size'];

	        $config['upload_path'] = $path;

	        $config['allowed_types'] = 'jpg|jpeg|png|gif';

	        $this->load->library('upload', $config);

	        $this->upload->initialize($config);

	        if(!$this->upload->do_upload('slides'))  

	            {  

	               $this->upload->display_errors(); 

	               $this->session->set_flashdata('error',$this->upload->display_errors());

	               redirect('slider-settings');

	            }  

	            else  

	            {  

	               $data = $this->upload->data();  

	               $config['image_library'] = 'gd2';  

	               $config['source_image'] = 'sliders/'.$data["file_name"];  

	               $config['create_thumb'] = FALSE;  

	               $config['maintain_ratio'] = FALSE;  

	               $config['quality'] = '90%';  

	               $config['width'] = 1400;  

	               $config['height'] = 600;  

	               $config['new_image'] = 'sliders/thumbnail/'.$data["file_name"];  

	               $this->load->library('image_lib', $config);  

	               $this->image_lib->resize();  

	               $updateArray = array('slide'=>$config['source_image'],'slide_thumb'=>$config['new_image']);

	               $this->Admin_model->updateData($tbl,$updateArray,$id);

				   $this->session->set_flashdata("success","Slide Updated");

			       redirect('slider-settings');

			    }

	       }



	       // second image

	    if(!empty($_FILES['slide_image']['name']))

	    {

	      if($this->input->post("added_slider"))

	        {

	          unlink($this->input->post("added_image"));

	        }

	        $path='sliders/';

	        $new_name= 'slides'.time().$_FILES['slide_image']['name'];

	        $_FILES['file']['name']     = $new_name;

	        $_FILES['file']['type']     = $_FILES['slide_image']['type'];

	        $_FILES['file']['tmp_name'] = $_FILES['slide_image']['tmp_name'];

	        $_FILES['file']['error']     = $_FILES['slide_image']['error'];

	        $_FILES['file']['size']     = $_FILES['slide_image']['size'];

	        $config['upload_path'] = $path;

	        $config['allowed_types'] = 'jpg|jpeg|png|gif';

	        $this->load->library('upload', $config);

	        $this->upload->initialize($config);

	        if(!$this->upload->do_upload('slide_image'))  

	            {  

	               $this->upload->display_errors(); 

	               $this->session->set_flashdata('error',$this->upload->display_errors());

	               redirect('slider-settings');

	            }  

	            else  

	            {  

	               $data = $this->upload->data();  

	               $config['image_library'] = 'gd2';  

	               $config['source_image'] = 'sliders/'.$data["file_name"];  

	               $config['create_thumb'] = FALSE;  

	               $config['maintain_ratio'] = FALSE;  

	               $config['quality'] = '90%';  

	               $config['width'] = 300;  

	               $config['height'] = 320;  

	               $config['new_image'] = 'sliders/thumbnail/'.$data["file_name"];  

	               $this->load->library('image_lib', $config);  

	               $this->image_lib->resize();  

	               $updateArray = array('slide_image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

	               $this->Admin_model->updateData($tbl,$updateArray,$id);

				   $this->session->set_flashdata("success","Slide Updated");

			       redirect('slider-settings');

			    }

	       }

	       $updateArray   = array('title'=>$title,'description'=>$description); 

		   $this->Admin_model->updateData($tbl,$updateArray,$id);

		   $this->session->set_flashdata("success","Slide Updated");

	       redirect('slider-settings');

	  	



    }



    public function blockslides($id){

	 	$tbl = 'slider_settings';

        $return = $this->Admin_model->blockSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("deactivate","Slider Deactivate Successfully");

          redirect('slider-settings'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('slider-settings'); 

        }

      }

      public function activeSlides($id){

      	$tbl = 'slider_settings';

        $return = $this->Admin_model->activeSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("success","Slider Activate Successfully");

          redirect('slider-settings'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('slider-settings'); 

        }

    }

    public function delete_slides($id)

	{

	    $this->session->set_flashdata('delete','Slide deleted');

	    $query  = $this->db->query("select * from slider_settings where id = '{$id}'");

	    foreach($query->result() as $row){

	      unlink($row->slide);

	      unlink($row->slide_image);

	      unlink($row->slide_thumb);

	      unlink($row->thumbnail);

	    }

	    $this->db->where('id',$id);

	    $this->db->delete('slider_settings');

	    redirect('slider-settings'); 

	}

	public function aboutDataus()

	{

		$tbl = 'about_sti';

		$data['about_sti'] = $this->Admin_model->getdata($tbl);

		$this->load->view('admin/about_us',$data);

	}

	public function updateAboutUs()

	{

		$tbl ='about_sti'; 

		$id = $this->input->post('id');

		$this->form_validation->set_rules('heading_1','Heading','required');

		$this->form_validation->set_rules('heading_2','Main Heading','required');

		$this->form_validation->set_rules('description','Description','required');

		if($this->form_validation->run())

		{

			$heading_1 = $this->input->post('heading_1');

			$heading_2 = $this->input->post('heading_2');

			$description = $this->input->post('description');

			if(!empty($_FILES['image']['name']))

	        {

	          if($this->input->post("added_image"))

	            {

	              unlink($this->input->post("added_image"));

	            }

	            $path='uploads/';

	            $new_name= 'image1'.time().$_FILES['image']['name'];

	            $_FILES['file']['name']     = $new_name;

	            $_FILES['file']['type']     = $_FILES['image']['type'];

	            $_FILES['file']['tmp_name'] = $_FILES['image']['tmp_name'];

	            $_FILES['file']['error']     = $_FILES['image']['error'];

	            $_FILES['file']['size']     = $_FILES['image']['size'];

	            $config['upload_path'] = $path;

	            $config['allowed_types'] = 'jpg|jpeg|png|gif';

	            $this->load->library('upload', $config);

	            $this->upload->initialize($config);

	            if(!$this->upload->do_upload('image'))  

                {  

                   $this->upload->display_errors(); 

                   $this->session->set_flashdata('error',$this->upload->display_errors());

                   redirect('aboutDataus');

                }  

                else  

                {  

                   $data = $this->upload->data();  

                   $config['image_library'] = 'gd2';  

                   $config['source_image'] = 'uploads/'.$data["file_name"];  

                   $config['create_thumb'] = FALSE;  

                   $config['maintain_ratio'] = FALSE;  

                   $config['quality'] = '90%';  

                   $config['width'] = 645;  

                   $config['height'] = 511;  

                   $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

                   $this->load->library('image_lib', $config);  

                   $this->image_lib->resize();  

                   $updateArray = array('image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

                   $this->Admin_model->updateData($tbl,$updateArray,$id);

					$this->session->set_flashdata('success','Data Updated Successfully');

					redirect('aboutDataus');

			    }

           	}

           	

           	$updateArray   = array('heading_1'=>$heading_1,'heading_2'=>$heading_2,'Description'=>$description);

		    $this->Admin_model->updateData($tbl,$updateArray,$id);

			$this->session->set_flashdata('success','Data Updated Successfully');

			redirect('aboutDataus');

		}

		else

		{

			$this->session->set_flashdata('error','Please enter correct information');

			$this->aboutDataus();

		}

	}



	public function manage_service()

	{

		$data['services'] = $this->Admin_model->getData('services');

		$this->load->view('admin/manage-service',$data);

	}



	public function add_service()

	{

		$tbl = 'services';

		$inArray = array('service_name'=>$this->input->post('service_name'),'service_description'=>$this->input->post('service_description'),'slug'=>str_replace(" ", "-",$this->input->post('service_name')));



			$config['upload_path'] = 'uploads/';  

	        $config['allowed_types'] = 'jpg|jpeg|png|gif';  

	        $this->load->library('upload', $config);  

	        if($this->upload->do_upload('image'))  

	        {  

				$data = $this->upload->data();  

				$config['image_library'] = 'gd2';  

				$config['source_image'] = 'uploads/'.$data["file_name"];  

				$config['create_thumb'] = FALSE;  

				$config['maintain_ratio'] = FALSE;  

				$config['quality'] = '90%';  

				$config['width'] = 585;  

				$config['height'] = 345;  

				$config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

				$this->load->library('image_lib', $config);  

				$this->image_lib->resize(); 

				$inArray['image']   = $config['source_image'];

				$inArray['thumbnail'] = $config['new_image'];

	        }

		$course_id = $this->Admin_model->insertData($tbl,$inArray);

		if($course_id!='')

		{

			$this->session->set_flashdata('success','entered data saved!');

			redirect('manage-service');

		}

		else

		{

			$this->session->set_flashdata('error','entered data not saved!');

			redirect('manage-service');

		}



	}



	public function delete_service($id)

	{

	    $this->session->set_flashdata('delete','Service deleted');

	    $query  = $this->db->query("select * from services where id = '{$id}'");

	    foreach($query->result() as $row){

	      unlink($row->image);

	      unlink($row->thumbnail);

	    }

	    $this->db->where('id',$id);

	    $this->db->delete('services');

	    redirect('manage-service'); 

	}



	public function blockservice($id){

	 	$tbl = 'services';

        $return = $this->Admin_model->blockSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("deactivate","Service Deactivate Successfully");

          redirect('manage-service'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('manage-service'); 

        }

      }

      public function activeservice($id){

      	$tbl = 'services';

        $return = $this->Admin_model->activeSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("success","Service Activate Successfully");

          redirect('manage-service'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('manage-service'); 

        }

    }



    public function update_service()

    {

    	$id = $this->input->post('id');

		if(!empty($_FILES['image']['name']))

    	{

	        if($this->input->post("added_image"))

			{

			  unlink($this->input->post("added_image"));

			  unlink($this->input->post("added_thumbnail"));

			}

	        $config['upload_path'] = 'uploads/';  

	        $config['allowed_types'] = 'jpg|jpeg|png|gif';  

	        $this->load->library('upload', $config);

	        if($this->upload->do_upload('image'))  

        	{

				$data = $this->upload->data();  

				$config['image_library'] = 'gd2';  

				$config['source_image'] = 'uploads/'.$data["file_name"];  

				$config['create_thumb'] = FALSE;  

				$config['maintain_ratio'] = FALSE;  

				$config['quality'] = '90%';  

				$config['width'] = 585;  

				$config['height'] = 345;  

				$config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

				$this->load->library('image_lib', $config);  

				$this->image_lib->resize();

				$updateArray = array('image'=>$config['source_image'],'thumbnail'=>$config['new_image']); 

				$this->Admin_model->updateData('services',$updateArray,$id);

		    	$this->session->set_flashdata('success','Data Changed');

		    	redirect('manage-service');

	        }

	    }

        $updateArray = array('service_name'=>$this->input->post('service_name'),'service_description'=>$this->input->post('service_description'),'slug'=>str_replace(" ", "-",$this->input->post('service_name')));

	    $this->Admin_model->updateData('services',$updateArray,$id);

    	$this->session->set_flashdata('success','Data Changed');

		redirect('manage-service');

		

    }



    public function counterSettings()

	{

		$data['counter'] = $this->Admin_model->getData('counter_setting');

		$this->load->view('admin/counter-setting',$data);

	}



	public function updateCounter()

	{

		$id = $this->input->post('id');

		$this->form_validation->set_rules('counter_icon1','Counter Icon1','required');

		$this->form_validation->set_rules('counter_heading1','Counter Heading','required');

		$this->form_validation->set_rules('counter_number1','Counter Number','required');

		$this->form_validation->set_rules('counter_icon2','Counter Icon','required');

		$this->form_validation->set_rules('counter_heading2','Counter Heading','required');

		$this->form_validation->set_rules('counter_number2','Counter Number','required');

		$this->form_validation->set_rules('counter_icon3','Counter Icon','required');

		$this->form_validation->set_rules('counter_heading3','Counter Heading','required');

		$this->form_validation->set_rules('counter_number3','Counter Number','required');

		$this->form_validation->set_rules('counter_icon4','Counter Icon','required');

		$this->form_validation->set_rules('counter_heading4','Counter Heading','required');

		$this->form_validation->set_rules('counter_number4','Counter Number','required');

		if($this->form_validation->run())

		{

			$counter_icon1 = $this->input->post('counter_icon1');

			$counter_number1 = $this->input->post('counter_number1');

			$counter_heading1 = $this->input->post('counter_heading1');

			$counter_icon2 = $this->input->post('counter_icon2');

			$counter_number2 = $this->input->post('counter_number2');

			$counter_heading2 = $this->input->post('counter_heading2');

			$counter_icon3 = $this->input->post('counter_icon3');

			$counter_number3 = $this->input->post('counter_number3');

			$counter_heading3 = $this->input->post('counter_heading3');

			$counter_icon4 = $this->input->post('counter_icon4');

			$counter_number4 = $this->input->post('counter_number4');

			$counter_heading4 = $this->input->post('counter_heading4');

			$updateArray = array('counter_icon1'=>$counter_icon1,'counter_number1'=>$counter_number1,'counter_heading1'=>$counter_heading1,'counter_icon2'=>$counter_icon2,'counter_number2'=>$counter_number2,'counter_heading2'=>$counter_heading2,'counter_icon3'=>$counter_icon3,'counter_number3'=>$counter_number3,'counter_heading3'=>$counter_heading3,'counter_icon4'=>$counter_icon4,'counter_number4'=>$counter_number4,'counter_heading4'=>$counter_heading4);

			$updateArray = $this->security->xss_clean($updateArray);

			$counter_id =$this->Admin_model->updateData('counter_setting',$updateArray,$id);

			$this->session->set_flashdata('success','Your Counter Setting Updated');

			redirect('counterSettings');

		}

		else

		{

			$this->session->set_flashdata('error','Something wents Wrong');

			$this->counterSettings();

		}

	}





	// Testimonial

	public function ManageTestimonial()

	{

		$data['testimonial'] = $this->Admin_model->getData('testimonial');

		$this->load->view('admin/testimonial',$data);

	}



	public function AddTestimonial()

	{



		$tbl ='testimonial';

		$this->form_validation->set_rules('name','name','required');

		$this->form_validation->set_rules('designation','designation','required');

		$this->form_validation->set_rules('message','message','required');

		if($this->form_validation->run())

		{

	        $name = $this->input->post('name');

	        $designation = $this->input->post('designation');

	        $message = $this->input->post('message');

	        if(isset($_FILES["image"]["name"]))  

			{  

				$config['upload_path'] = 'uploads/';  

				$config['allowed_types'] = 'jpg|jpeg|png|gif';  

				$this->load->library('upload', $config);  

				if(!$this->upload->do_upload('image'))  

				{  

				    $this->upload->display_errors(); 

				    $this->session->set_flashdata('error',$this->upload->display_errors());

				    redirect('ManageTestimonial'); 

				}  

				else  

				{  

				     $data = $this->upload->data();  

				     $config['image_library'] = 'gd2';  

				     $config['source_image'] = 'uploads/'.$data["file_name"];  

				     $config['create_thumb'] = FALSE;  

				     $config['maintain_ratio'] = FALSE;  

				     $config['quality'] = '90%';  

				     $config['width'] = 555;  

				     $config['height'] = 458;  

				     $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

				     $this->load->library('image_lib', $config);  

				     $this->image_lib->resize(); 

				     $inArray  = array('name'=>$name,'designation'=>$designation,'message'=>$message,'image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

				     $news_id = $this->Admin_model->insertData($tbl,$inArray);

				     if($news_id!="")

					 {

				         $this->session->set_flashdata('success','News Added Successfylly');

				         redirect('ManageTestimonial'); 

				 	}

				 	else

				 	{

				 		$this->session->set_flashdata('error', 'Failed News not upload!');

				 		redirect('ManageTestimonial');

				 	}    

				}  

			}

	    }

		else

		{

			$this->session->set_flashdata('error', 'Something wents Wrong!');

            $this->ManageTestimonial();

		}

	}

	public function updateTestimonial()

	{

     	$id  = $this->input->post('id');

      	$tbl ='testimonial';

		$this->form_validation->set_rules('name','name','required');

		$this->form_validation->set_rules('designation','designation','required');

		$this->form_validation->set_rules('message','message','required');

		if($this->form_validation->run())

		{

	        $name = $this->input->post('name');

	        $designation = $this->input->post('designation');

	        $message = $this->input->post('message');

	        if(!empty($_FILES['image']['name']))

	        {

	          if($this->input->post("added_image"))

	            {

	              unlink($this->input->post("added_image"));

	            }

	            $path='uploads/';

	            $new_name= 'event'.time().$_FILES['image']['name'];

	            $_FILES['file']['name']     = $new_name;

	            $_FILES['file']['type']     = $_FILES['image']['type'];

	            $_FILES['file']['tmp_name'] = $_FILES['image']['tmp_name'];

	            $_FILES['file']['error']     = $_FILES['image']['error'];

	            $_FILES['file']['size']     = $_FILES['image']['size'];

	            $config['upload_path'] = $path;

	            $config['allowed_types'] = 'jpg|jpeg|png|gif';

	            $this->load->library('upload', $config);

	            $this->upload->initialize($config);

	            if(!$this->upload->do_upload('image'))  

	                {  

	                   $this->upload->display_errors(); 

	                   $this->session->set_flashdata('error',$this->upload->display_errors());

	                   redirect('ManageTestimonial');

	                }  

	                else  

	                {  

	                   $data = $this->upload->data();  

	                   $config['image_library'] = 'gd2';  

	                   $config['source_image'] = 'uploads/'.$data["file_name"];  

	                   $config['create_thumb'] = FALSE;  

	                   $config['maintain_ratio'] = FALSE;  

	                   $config['quality'] = '90%';  

	                   $config['width'] = 555;  

	                   $config['height'] = 458;  

	                   $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

	                   $this->load->library('image_lib', $config);  

	                   $this->image_lib->resize();  

	                   $updateArray = array('image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

	                   $this->Admin_model->updateData($tbl,$updateArray,$id);

					   $this->session->set_flashdata("success","Testimonial Updated");

				       redirect('ManageTestimonial');

				    }

	           }

	           $updateArray   = array('name'=>$name,'designation'=>$designation,'message'=>$message);

		              

			   $this->Admin_model->updateData($tbl,$updateArray,$id);

			   $this->session->set_flashdata("success","Testimonial Updated");

		       redirect('ManageTestimonial');

	      	}

	      	else

	      	{

		        $this->session->set_flashdata("error","Update Failed");

		        redirect('ManageTestimonial');

	      	}



    }



	public function deleteTestimonial($id)

	{

	    $this->session->set_flashdata('delete','Testimonial deleted');

	    $query  = $this->db->query("select * from testimonial where id = '{$id}'");

	    $this->db->where('id',$id);

	    $this->db->delete('testimonial');

	    redirect('ManageTestimonial'); 

	}



	public function blockTestimonial($id){

	 	$tbl = 'testimonial';

        $return = $this->Admin_model->blockSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("deactivate","Testimonial Deactivate Successfully");

          redirect('ManageTestimonial'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('ManageTestimonial'); 

        }

      }

      public function activeTestimonial($id){

      	$tbl = 'testimonial';

        $return = $this->Admin_model->activeSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("success","Testimonial Activate Successfully");

          redirect('ManageTestimonial'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('ManageTestimonial'); 

        }

    }



   

    public function manage_contact_us()

    {

    	$data['enquiry_by_visitor'] = $this->Admin_model->getData('enquiry_by_visitor');

		$this->load->view('admin/contact',$data);

    }



    public function FeedbackDetails()

	{

		$data['feedback'] = $this->Admin_model->getData('feedback');

		$this->load->view('admin/feedback',$data);

	}



	public function delete_feedback($id)

	{

	    $this->session->set_flashdata('delete','Feedback deleted');

	    $query  = $this->db->query("select * from feedback where id = '{$id}'");

	   

	    $this->db->where('id',$id);

	    $this->db->delete('feedback');

	    redirect('FeedbackDetails'); 

	}



	public function manage_our_feature()

	{

		$tbl = 'our_features';

		$data['our_features'] = $this->Admin_model->getdata($tbl);

		$this->load->view('admin/manage_our_feature',$data);

	}

	// 

	public function updateOurFeature()

	{

		$tbl ='our_features'; 

		$id = $this->input->post('id');

		$this->form_validation->set_rules('heading_1','Heading','required');

		$this->form_validation->set_rules('heading_2','Main Heading','required');

		$this->form_validation->set_rules('list_heading_1','List Heading 1','required');

		$this->form_validation->set_rules('list_heading_2','List Heading 2','required');

		$this->form_validation->set_rules('list_heading_3','List Heading 3','required');



		$this->form_validation->set_rules('list_description_1','List description 1','required');

		$this->form_validation->set_rules('list_description_2','List description 2','required');

		$this->form_validation->set_rules('list_description_3','List Heading 3','required');



		$this->form_validation->set_rules('fa_icon_1','fa icon 1','required');

		$this->form_validation->set_rules('fa_icon_2','fa icon 2','required');

		$this->form_validation->set_rules('fa_icon_3','fa icon 3','required');

		if($this->form_validation->run())

		{

			$heading_1 = $this->input->post('heading_1');

			$heading_2 = $this->input->post('heading_2');

			$list_heading_1 = $this->input->post('list_heading_1');

			$list_heading_2 = $this->input->post('list_heading_2');

			$list_heading_3 = $this->input->post('list_heading_3');

			$list_description_1 = $this->input->post('list_description_1');

			$list_description_2 = $this->input->post('list_description_2');

			$list_description_3 = $this->input->post('list_description_3');

			$fa_icon_1 = $this->input->post('fa_icon_1');

			$fa_icon_2 = $this->input->post('fa_icon_2');

			$fa_icon_3 = $this->input->post('fa_icon_3');

			if(!empty($_FILES['image']['name']))

	        {

	          if($this->input->post("added_image"))

	            {

	              unlink($this->input->post("added_image"));

	            }

	            $path='uploads/';

	            $new_name= 'image1'.time().$_FILES['image']['name'];

	            $_FILES['file']['name']     = $new_name;

	            $_FILES['file']['type']     = $_FILES['image']['type'];

	            $_FILES['file']['tmp_name'] = $_FILES['image']['tmp_name'];

	            $_FILES['file']['error']     = $_FILES['image']['error'];

	            $_FILES['file']['size']     = $_FILES['image']['size'];

	            $config['upload_path'] = $path;

	            $config['allowed_types'] = 'jpg|jpeg|png|gif';

	            $this->load->library('upload', $config);

	            $this->upload->initialize($config);

	            if(!$this->upload->do_upload('image'))  

                {  

                   $this->upload->display_errors(); 

                   $this->session->set_flashdata('error',$this->upload->display_errors());

                   redirect('manage_our_feature');

                }  

                else  

                {  

                   $data = $this->upload->data();  

                   $config['image_library'] = 'gd2';  

                   $config['source_image'] = 'uploads/'.$data["file_name"];  

                   $config['create_thumb'] = FALSE;  

                   $config['maintain_ratio'] = FALSE;  

                   $config['quality'] = '90%';  

                   $config['width'] = 900;  

                   $config['height'] = 900;  

                   $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

                   $this->load->library('image_lib', $config);  

                   $this->image_lib->resize();  

                   $updateArray = array('image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

                   $this->Admin_model->updateData($tbl,$updateArray,$id);

					$this->session->set_flashdata('success','Data Updated Successfully');

					redirect('manage_our_feature');

			    }

           	}

           	

           	$updateArray   = array('heading_1'=>$heading_1,'heading_2'=>$heading_2,'list_heading_1'=>$list_heading_1,'list_heading_2'=>$list_heading_2,'list_heading_3'=>$list_heading_3,'list_description_1'=>$list_description_1,'list_description_2'=>$list_description_2,'list_description_3'=>$list_description_3,'fa_icon_1'=>$fa_icon_1,'fa_icon_2'=>$fa_icon_2,'fa_icon_3'=>$fa_icon_3);

		    $this->Admin_model->updateData($tbl,$updateArray,$id);

			$this->session->set_flashdata('success','Data Updated Successfully');

			redirect('manage_our_feature');

		}

		else

		{

			$this->session->set_flashdata('error','Please enter correct information');

			$this->manage_our_feature();

		}

	}



	public function manage_work_process()

	{

		$data['work_process'] = $this->Admin_model->getdata('work_process');

		$this->load->view('admin/manage_work_process',$data);

	}



	public function update_work_process()

	{

		$tbl ='work_process'; 

		$id = $this->input->post('id');

		

		$heading_1 = $this->input->post('heading_1');

		$list_heading_1 = $this->input->post('list_heading_1');

		$list_heading_2 = $this->input->post('list_heading_2');

		$list_heading_3 = $this->input->post('list_heading_3');

		$list_description_1 = $this->input->post('list_description_1');

		$list_description_2 = $this->input->post('list_description_2');

		$list_description_3 = $this->input->post('list_description_3');

       	

       	$updateArray   = array('heading_1'=>$heading_1,'list_heading_1'=>$list_heading_1,'list_heading_2'=>$list_heading_2,'list_heading_3'=>$list_heading_3,'list_description_1'=>$list_description_1,'list_description_2'=>$list_description_2,'list_description_3'=>$list_description_3);

	    $this->Admin_model->updateData($tbl,$updateArray,$id);

		$this->session->set_flashdata('success','Data Updated Successfully');

		redirect('manage_work_process');

	}







	// News 

	public function ManageNews()

	{

		$data['news'] = $this->Admin_model->getData('news');

		$this->load->view('admin/news',$data);

	}



	public function AddNews()

	{



		$tbl ='news';

		$this->form_validation->set_rules('title','title','required');

		$this->form_validation->set_rules('news_date','news_date','required');

		$this->form_validation->set_rules('text','text','required');

		if($this->form_validation->run())

		{

	        $title = $this->input->post('title');

	        $news_date = $this->input->post('news_date');

	        $text = $this->input->post('text');

	        if(isset($_FILES["image"]["name"]))  

			{  

				$config['upload_path'] = 'uploads/';  

				$config['allowed_types'] = 'jpg|jpeg|png|gif';  

				$this->load->library('upload', $config);  

				if(!$this->upload->do_upload('image'))  

				{  

				    $this->upload->display_errors(); 

				    $this->session->set_flashdata('error',$this->upload->display_errors());

				    redirect('manage-news'); 

				}  

				else  

				{  

				     $data = $this->upload->data();  

				     $config['image_library'] = 'gd2';  

				     $config['source_image'] = 'uploads/'.$data["file_name"];  

				     $config['create_thumb'] = FALSE;  

				     $config['maintain_ratio'] = FALSE;  

				     $config['quality'] = '90%';  

				     $config['width'] = 503;  

				     $config['height'] = 321;  

				     $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

				     $this->load->library('image_lib', $config);  

				     $this->image_lib->resize(); 

				     $inArray  = array('title'=>$title,'news_date'=>$news_date,'text'=>$text,'article_by'=>$this->input->post('article_by'),'location'=>$this->input->post('location'),'image'=>$config['source_image'],'thumbnail'=>$config['new_image'],'slug'=>str_replace(" ", "-",$title));

				     $news_id = $this->Admin_model->insertData($tbl,$inArray);

				     if($news_id!="")

					 {

				         $this->session->set_flashdata('success','News Added Successfylly');

				         redirect('manage-news'); 

				 	}

				 	else

				 	{

				 		$this->session->set_flashdata('error', 'Failed News not upload!');

				 		redirect('manage-news');

				 	}    

				}  

			}

	    }

		else

		{

			$this->session->set_flashdata('error', 'Something wents Wrong!');

            $this->ManageNews();

		}

	}

	public function updateNews()

	{

		$tbl ='events'; 

     	$id  = $this->input->post('id');

      	$tbl ='news';

		$this->form_validation->set_rules('title','title','required');

		$this->form_validation->set_rules('news_date','news_date','required');

		$this->form_validation->set_rules('text','text','required');

		if($this->form_validation->run())

		{

	        $title = $this->input->post('title');

	        $news_date = $this->input->post('news_date');

	        $text = $this->input->post('text');

	        if(!empty($_FILES['image']['name']))

	        {

	          if($this->input->post("added_image"))

	            {

	              unlink($this->input->post("added_image"));

	            }

	            $path='uploads/';

	            $new_name= 'event'.time().$_FILES['image']['name'];

	            $_FILES['file']['name']     = $new_name;

	            $_FILES['file']['type']     = $_FILES['image']['type'];

	            $_FILES['file']['tmp_name'] = $_FILES['image']['tmp_name'];

	            $_FILES['file']['error']     = $_FILES['image']['error'];

	            $_FILES['file']['size']     = $_FILES['image']['size'];

	            $config['upload_path'] = $path;

	            $config['allowed_types'] = 'jpg|jpeg|png|gif';

	            $this->load->library('upload', $config);

	            $this->upload->initialize($config);

	            if(!$this->upload->do_upload('image'))  

	                {  

	                   $this->upload->display_errors(); 

	                   $this->session->set_flashdata('error',$this->upload->display_errors());

	                   redirect('manage-news');

	                }  

	                else  

	                {  

	                   $data = $this->upload->data();  

	                   $config['image_library'] = 'gd2';  

	                   $config['source_image'] = 'uploads/'.$data["file_name"];  

	                   $config['create_thumb'] = FALSE;  

	                   $config['maintain_ratio'] = FALSE;  

	                   $config['quality'] = '90%';  

	                   $config['width'] = 503;  

	                   $config['height'] = 321;  

	                   $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

	                   $this->load->library('image_lib', $config);  

	                   $this->image_lib->resize();  

	                   $updateArray = array('image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

	                   $this->Admin_model->updateData($tbl,$updateArray,$id);

					   $this->session->set_flashdata("success","News Updated");

				       redirect('manage-news');

				    }

	           }

	           $updateArray   = array('title'=>$title,'news_date'=>$news_date,'text'=>$text,'article_by'=>$this->input->post('article_by'),'location'=>$this->input->post('location'),'slug'=>str_replace(" ", "-",$title));

		              

			   $this->Admin_model->updateData($tbl,$updateArray,$id);

			   $this->session->set_flashdata("success","Events Updated");

		       redirect('manage-news');

	      	}

	      	else

	      	{

		        $this->session->set_flashdata("error","Update Failed");

		        redirect('manage-news');

	      	}



    }



	public function deleteNews($id)

	{

	    $this->session->set_flashdata('delete','News deleted');

	    $query  = $this->db->query("select * from news where id = '{$id}'");

	    $this->db->where('id',$id);

	    $this->db->delete('news');

	    redirect('manage-news'); 

	}



	public function blockNews($id){

	 	$tbl = 'news';

        $return = $this->Admin_model->blockSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("deactivate","News Deactivate Successfully");

          redirect('manage-news'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('manage-news'); 

        }

      }

      public function activeNews($id){

      	$tbl = 'news';

        $return = $this->Admin_model->activeSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("success","News Activate Successfully");

          redirect('manage-news'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('manage-news'); 

        }

    }





    // manage product

    public function manage_product()

	{

		$data['manage_product'] = $this->Admin_model->getData('product');

		$data['short_description'] = $this->Admin_model->getData('extra_data_table');

		$this->load->view('admin/manage_product',$data);

	}



	public function AddProduct()

	{



		$tbl ='product';

		$this->form_validation->set_rules('product_name','Product Name','required');

		$this->form_validation->set_rules('text','text','required');

		if($this->form_validation->run())

		{

	        $product_name = $this->input->post('product_name');

	        $text = $this->input->post('text');

	        if(isset($_FILES["image"]["name"]))  

			{  

				$config['upload_path'] = 'uploads/';  

				$config['allowed_types'] = 'jpg|jpeg|png|gif';  

				$this->load->library('upload', $config);  

				if(!$this->upload->do_upload('image'))  

				{  

				    $this->upload->display_errors(); 

				    $this->session->set_flashdata('error',$this->upload->display_errors());

				    redirect('manage_product'); 

				}  

				else  

				{  

				     $data = $this->upload->data();  

				     $config['image_library'] = 'gd2';  

				     $config['source_image'] = 'uploads/'.$data["file_name"];  

				     $config['create_thumb'] = FALSE;  

				     $config['maintain_ratio'] = FALSE;  

				     $config['quality'] = '90%';  

				     $config['width'] = 600;  

				     $config['height'] = 440;  

				     $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

				     $this->load->library('image_lib', $config);  

				     $this->image_lib->resize(); 

				     $inArray  = array('product_name'=>$product_name,'text'=>$text,'image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

				     $news_id = $this->Admin_model->insertData($tbl,$inArray);

				     if($news_id!="")

					 {

				         $this->session->set_flashdata('success','Product Added Successfylly');

				         redirect('manage_product'); 

				 	}

				 	else

				 	{

				 		$this->session->set_flashdata('error', 'Failed News not upload!');

				 		redirect('manage_product');

				 	}    

				}  

			}

	    }

		else

		{

			$this->session->set_flashdata('error', 'Something wents Wrong!');

            $this->ManageProduct();

		}

	}

	public function updateProduct()

	{

		$tbl ='product'; 

     	$id  = $this->input->post('id');

		$this->form_validation->set_rules('product_name','product_name','required');

		$this->form_validation->set_rules('text','text','required');

		if($this->form_validation->run())

		{

	        $product_name = $this->input->post('product_name');

	        $text = $this->input->post('text');

	        if(!empty($_FILES['image']['name']))

	        {

	          if($this->input->post("added_image"))

	            {

	              unlink($this->input->post("added_image"));

	            }

	            $path='uploads/';

	            $new_name= 'event'.time().$_FILES['image']['name'];

	            $_FILES['file']['name']     = $new_name;

	            $_FILES['file']['type']     = $_FILES['image']['type'];

	            $_FILES['file']['tmp_name'] = $_FILES['image']['tmp_name'];

	            $_FILES['file']['error']     = $_FILES['image']['error'];

	            $_FILES['file']['size']     = $_FILES['image']['size'];

	            $config['upload_path'] = $path;

	            $config['allowed_types'] = 'jpg|jpeg|png|gif';

	            $this->load->library('upload', $config);

	            $this->upload->initialize($config);

	            if(!$this->upload->do_upload('image'))  

	                {  

	                   $this->upload->display_errors(); 

	                   $this->session->set_flashdata('error',$this->upload->display_errors());

	                   redirect('manage_product');

	                }  

	                else  

	                {  

	                   $data = $this->upload->data();  

	                   $config['image_library'] = 'gd2';  

	                   $config['source_image'] = 'uploads/'.$data["file_name"];  

	                   $config['create_thumb'] = FALSE;  

	                   $config['maintain_ratio'] = FALSE;  

	                   $config['quality'] = '90%';  

	                   $config['width'] = 600;  

	                   $config['height'] = 440;  

	                   $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

	                   $this->load->library('image_lib', $config);  

	                   $this->image_lib->resize();  

	                   $updateArray = array('image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

	                   $this->Admin_model->updateData($tbl,$updateArray,$id);

					   $this->session->set_flashdata("success","News Updated");

				       redirect('manage_product');

				    }

	           }

	           $updateArray   = array('product_name'=>$product_name,'text'=>$text);

		              

			   $this->Admin_model->updateData($tbl,$updateArray,$id);

			   $this->session->set_flashdata("success","Product Updated");

		       redirect('manage_product');

	      	}

	      	else

	      	{

		        $this->session->set_flashdata("error","Update Failed");

		        redirect('manage_product');

	      	}



    }



	public function deleteProduct($id)

	{

	    $this->session->set_flashdata('delete','Product deleted');

	    $query  = $this->db->query("select * from product where id = '{$id}'");

	    $this->db->where('id',$id);

	    $this->db->delete('product');

	    redirect('manage_product'); 

	}



	public function blockProduct($id){

	 	$tbl = 'product';

        $return = $this->Admin_model->blockSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("deactivate","Product Deactivate Successfully");

          redirect('manage_product'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('manage_product'); 

        }

      }

      public function activeProduct($id){

      	$tbl = 'product';

        $return = $this->Admin_model->activeSlideById($tbl,$id);

        if($return==1)

        {

          $this->session->set_flashdata("success","Product Activate Successfully");

          redirect('manage_product'); 

        }

        else

        {

          $this->session->set_flashdata("error","Update Failed");

          redirect('manage_product'); 

        }

    }





	





















    // account

    public function profile_setting()

	{

		$data['profile_setting']  = $this->Admin_model->getData('authentication');

		$this->load->view('admin/profile_setting',$data);

	}

	public function update_profile()

	{

		$id = $this->input->post('id');

		$this->form_validation->set_rules('name','Name','required');

		$this->form_validation->set_rules('email','Email','required');

		$this->form_validation->set_rules('mobile','Mobile','required');

		if($this->form_validation->run())

		{

			if(!empty($_FILES['image']['name']))

			{

				if($this->input->post('added_image'))

				{

					unlink($this->input->post('added_image'));

					unlink($this->input->post("added_thumbnail"));

				}

				$config['upload_path'] = 'uploads/';  

                $config['allowed_types'] = 'jpg|jpeg|png|gif';  

                $this->load->library('upload', $config);  

	            if(!$this->upload->do_upload('image'))  

                {  

                   $this->upload->display_errors(); 

                   $this->session->set_flashdata('error',$this->upload->display_errors());

                   redirect('profile-setting');

                }  

                else  

                {  

                   	$data = $this->upload->data();  

	                 $config['image_library'] = 'gd2';  

	                 $config['source_image'] = 'uploads/'.$data["file_name"];  

	                 $config['create_thumb'] = FALSE;  

	                 $config['maintain_ratio'] = FALSE;  

	                 $config['quality'] = '90%';  

	                 $config['width'] = 400;  

	                 $config['height'] = 400;  

	                 $config['new_image'] = 'uploads/thumbnail/'.$data["file_name"];  

                   $this->load->library('image_lib', $config);  

                   $this->image_lib->resize();

                   $updateArray = array('image'=>$config['source_image'],'image_thumb'=>$config['new_image']);

			    }

			    $updateArray = array('name'=>$this->input->post('name'),'username'=>$this->input->post('email'),'mobile'=>$this->input->post('mobile'),'image'=>$config['source_image'],'image_thumb'=>$config['new_image']);

				$updateArray = $this->security->xss_clean($updateArray);

				$this->Admin_model->updateData('authentication',$updateArray,$id);

				$this->session->set_flashdata('success','Profile Updated successfully');

				redirect('Admin/profile_setting');

			}

			else

			{

				$updateArray = array('name'=>$this->input->post('name'),'username'=>$this->input->post('email'),'mobile'=>$this->input->post('mobile'));

				$updateArray = $this->security->xss_clean($updateArray);

				$this->Admin_model->updateData('authentication',$updateArray,$id);

				$this->session->set_flashdata('success','Profile Updated successfully');

				redirect('Admin/profile_setting');

			}

		}

		else

		{

			$this->profile_setting();

		}

	}



	public function change_password()

	{

		$data['profile_setting']  = $this->Admin_model->getData('authentication');

		$data['old_password']  = $this->Admin_model->getData('authentication');

		$this->load->view('admin/change_password',$data);

	}

	public function update_password()

	{

		$id = $this->input->post('id');

		$this->form_validation->set_rules('pass','Password','required');

		$this->form_validation->set_rules('cpass', 'Confirm Password', 'required|matches[pass]');

		if($this->form_validation->run())

		{

			$old_password =  $this->input->post('old_pass');

			$current_pass = md5($this->input->post('current_pass'));

			$new_password = md5($this->input->post('pass'));

			if($old_password == $current_pass)

			{

				$updateArray = array('password'=>$new_password);

				$this->Admin_model->updateData('authentication',$updateArray,$id);

				$this->session->set_flashdata('success','Password has been changed');

				redirect('change-password');

			}

			else

			{

				$this->session->set_flashdata('error','Current Password does not match to old password, Please contact Administrator');

				redirect('change-password');

			}

			

		}

		else

		{

			$this->change_password();

		}

	}



	public function update_common_data()

    {

    	$id = $this->input->post('id');

    	$description = $this->input->post('description');

    	$publish = $this->input->post('publish');

    	$updateArray = array('description'=>$description,'status'=>$publish);

    	$this->Admin_model->updateData('extra_data_table',$updateArray,$id);

		$this->session->set_flashdata('success','Your short Description Updated');

		redirect('manage_product');

    }
}