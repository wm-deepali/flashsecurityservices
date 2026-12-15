<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Website extends CI_Controller {



	/**

	 * Index Page for this controller.

	 *

	 * Maps to the following URL

	 * 		http://example.com/index.php/welcome

	 *	- or -

	 * 		http://example.com/index.php/welcome/index

	 *	- or -

	 * Since this controller is set as the default controller in

	 * config/routes.php, it's displayed at http://example.com/

	 *

	 * So any other public methods not prefixed with an underscore will

	 * map to /index.php/welcome/<method_name>

	 * @see https://codeigniter.com/user_guide/general/urls.html

	 */

	public function index()

	{

		$data['title'] = 'Welcome to Flash Security Services';

		$where = array('status'=>'active');

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$data['counter_setting']  = $this->Web_model->getData('counter_setting');

		$data['sliders'] = $this->Web_model->getWhere('slider_settings',$where);

		$data['testimonial'] = $this->Web_model->getWhere('testimonial',$where);

		$data['about_us'] = $this->Web_model->getData('about_sti');

		$data['our_features'] = $this->Web_model->getData('our_features');

		$data['work_process'] = $this->Web_model->getData('work_process');

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$this->load->view('website/home',$data);

	}



	public function article_list()

	{

		$data['title'] = 'Article List - Flash Security Services';

		$where = array('status'=>'active');

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$data['our_features'] = $this->Web_model->getData('our_features');

		$data['work_process'] = $this->Web_model->getData('work_process');

		$data['article_list'] = $this->Web_model->getWhere('news',$where);

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$this->load->view('website/articles',$data);

	}



	public function article_details($slug)

	{

		

		$data['title'] = $slug;

		$where = array('status'=>'active');

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$data['counter_setting']  = $this->Web_model->getData('counter_setting');

		$data['sliders'] = $this->Web_model->getWhere('slider_settings',$where);

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$data['article_list'] = $this->Web_model->getWhere('news',$where);

		$data['article_details'] = $this->Web_model->get_article_details_by_slug($slug);

		$this->load->view('website/inner-article-details',$data);

		

	}



	public function not_found($slug='')

	{

		$data['title'] = 'Page Not Found';

		$where = array('status'=>'active');

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$data['counter_setting']  = $this->Web_model->getData('counter_setting');

		$data['about_us'] = $this->Web_model->getData('about_sti');

		$data['sliders'] = $this->Web_model->getWhere('slider_settings',$where);

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$this->load->view('website/not_found',$data);

	}



	public function about_us()

	{

		$data['title'] = 'About us | Flash Security Services';

		$where = array('status'=>'active');

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$data['about_us'] = $this->Web_model->getData('about_sti');

		$data['our_features'] = $this->Admin_model->getdata('our_features');

		$data['counter_setting']  = $this->Web_model->getData('counter_setting');

		$data['work_process'] = $this->Web_model->getData('work_process');

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$this->load->view('website/about',$data);

	}



	public function contact_us()

	{

		$data['title'] = 'Contact us | Flash Security Services';

		$where = array('status'=>'active');

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['about_us'] = $this->Web_model->getData('about_sti');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$this->load->view('website/contact',$data);

	}



	public function locate_us()

	{

		$data['title'] = 'Locate us | Flash Security Services';

		$where = array('status'=>'active');

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['about_us'] = $this->Web_model->getData('about_sti');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$this->load->view('website/locate',$data);

	}

	public function product()

	{

		$data['title'] = 'Our Product | Flash Security Services';

		$where = array('status'=>'active');

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['about_us'] = $this->Web_model->getData('about_sti');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$data['product_list'] = $this->Web_model->getWhere('product',$where);

		$data['short_description'] = $this->Admin_model->getWhere('extra_data_table',$where);

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$this->load->view('website/products',$data);

	}



	public function services($slug)

	{

		$data['title'] = $slug. '- Flash Security Services';

		$where = array('status'=>'active');

		$data['sercvice_nav'] = $this->Web_model->getWhere('services',$where);

		$data['sercvice_details'] = $this->Web_model->get_services_details_by_slug($slug);

		$data['about_us'] = $this->Web_model->getData('about_sti');

		$data['footer_information']  = $this->Web_model->getData('footer_information');

		$data['header_information']  = $this->Web_model->getData('header_information');

		$this->load->view('website/service-1',$data);



	}



	public function enquiry_by_visitor()

	{

		$this->form_validation->set_message('mobile', 'Please enter 10 Number mobile number');

		$this->form_validation->set_rules('name', 'name', 'required');

		$this->form_validation->set_rules('email', 'email', 'required');

		$this->form_validation->set_rules('mobile', 'mobile', 'required|numeric|min_length[10]|max_length[10]');

		$this->form_validation->set_rules('subject', 'subject', 'required');

		$this->form_validation->set_rules('query', 'query', 'required');

		if($this->form_validation->run())

		{

			$name  =  $this->input->post('name');

			$email  =  $this->input->post('email');

			$mobile  =  $this->input->post('mobile');

			$subject  =  $this->input->post('subject');

			$query  =  $this->input->post('query');

			$inArray = array('name'=>$name,'email'=>$email,'mobile'=>$mobile,'subject'=>$subject,'message'  =>  $query);

			$inArray = $this->security->xss_clean($inArray);

			$vacancy_id = $this->Admin_model->insertData('enquiry_by_visitor',$inArray);

			if($vacancy_id!='')

			{

				$this->session->set_flashdata('success','Your Query Added, Our Operator will contact you shortly!');

				 ######### Email function

				$this->load->library('email');

				$this->email->to('uttam@webmingo.in');

				$this->email->from($email, $name);

				$this->email->subject('Enquiry Form');

				$msg = "\n Name : ".$name . "\n Email :". $email . "\n Mobile : ".$mobile . "\n Message :". $query ;

				$this->email->message($msg);

				$this->email->send();

				redirect('Website/');

			}

			else

			{

				$this->session->set_flashdata('error','Your Query Not Added, Please contact to administrator');

				redirect('Website/');

			}

		}

		else

		{

			$this->index();

		}

	}







	public function sendFeedback()

	{



		$tbl ='feedback';

		$this->form_validation->set_message('mobile', 'Please enter 10 Number mobile number');

		$this->form_validation->set_rules('name','name','required');

		$this->form_validation->set_rules('email','email','required');

		$this->form_validation->set_rules('mobile', 'mobile', 'required|numeric|min_length[10]|max_length[10]');

		$this->form_validation->set_rules('text','text','required');

		if($this->form_validation->run())

		{

			$name  =  $this->input->post('name');

			$email  =  $this->input->post('email');

			$mobile  =  $this->input->post('mobile');

			$text  =  $this->input->post('text');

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

					$inArray  = array('name'=>$this->input->post('name'),'email'=>$this->input->post('email'),'mobile'=>$this->input->post('mobile'),'message'=>$this->input->post('text'),'image'=>$config['source_image'],'thumbnail'=>$config['new_image']);

					$news_id = $this->Admin_model->insertData($tbl,$inArray);

					if($news_id!="")

					{

						$this->session->set_flashdata('success','Your Feedback Added Successfully, Our operator respond you soon!');

				          ######### Email function

						

						$this->load->library('email');

						$this->email->to('uttam@webmingo.in');

						$this->email->from($email, $name);

						$this->email->subject('Feedback Form');

						$msg = "\n Name : ".$name . "\n Email :". $email . "\n Mobile : ".$mobile . "\n Message :". $text ;

						$this->email->attach(base_url().$config['new_image']);

						$this->email->message($msg);

						$this->email->send();

						redirect('Website/index'); 

					}

					else

					{

						$this->session->set_flashdata('error', 'Failed News not upload!');

						redirect('Website/index');

					}    

				}  

			}

		}

		else

		{

			$this->index();

		}

	}



}

