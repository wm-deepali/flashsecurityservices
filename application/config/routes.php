<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Website';
$route['404_override'] = 'Website/not_found';
$route['translate_uri_dashes'] = FALSE;

$route['profile-setting'] = 'Admin/profile_setting';
$route['update-profile/(:any)'] = 'Admin/update_profile/$1';
$route['change-password'] = 'Admin/change_password';
$route['update-password/(:any)'] = 'Admin/update_password/$1';

$route['dashboard']  ='Admin/index';
$route['login-user'] ='Login/login_user';
$route['logout'] = 'Login/logout';

$route['about-us']  = 'Website/about_us';
$route['locate-us']  = 'Website/locate_us';
$route['contact-us']  = 'Website/contact_us';
$route['product']  = 'Website/product';


$route['aboutDataus'] = 'Admin/aboutDataus';
$route['header-setting'] = 'Admin/header_settings';
$route['updateHeaderInformation/(:any)']  = 'Admin/updateHeaderInformation/$1';
$route['footer-setting']  = 'Admin/footer_settings';
$route['updateFooterSettings/(:any)']  = 'Admin/updateFooterSettings/$1';
$route['slider-settings']  = 'Admin/slider_settings';
$route['saveSlide']  = 'Admin/saveSlide'; 
$route['updateSlide/(:any)'] = 'Admin/updateSlide/$1';
$route['blockslides/(:any)'] = 'Admin/blockslides/$1';
$route['activeSlides/(:any)'] = 'Admin/activeSlides/$1'; 
$route['delete_slides/(:any)'] = 'Admin/delete_slides/$1';
$route['slider_information'] = 'Admin/slider_information';

$route['counterSettings']  = 'Admin/counterSettings';
$route['updateCounter/(:any)'] = 'Admin/updateCounter/$1';

$route['manage-news'] 			= 'Admin/ManageNews';
$route['AddNews']   			= 'Admin/AddNews';
$route['updateNews/(:any)']   	= 'Admin/updateNews/$1';
$route['deleteNews/(:any)']  	=  'Admin/deleteNews/$1'; 
$route['blockNews/(:any)'] = 'Admin/blockNews/$1';
$route['activeNews/(:any)'] = 'Admin/activeNews/$1';

$route['article_details/(:any)'] = 'Website/article_details/$1';
$route['article-list'] = 'Website/article_list';

$route['manage-service'] = 'Admin/manage_service';
$route['add_service'] = 'Admin/add_service';
$route['activeservice/(:any)'] = 'Admin/activeservice/$1';
$route['blockservice/(:any)'] = 'Admin/blockservice/$1';
$route['delete_service/(:any)'] = 'Admin/delete_service/$1';
$route['update_service'] = 'Admin/update_service';

$route['services/(:any)'] = 'Website/services/$1/$2/$3/$4';

$route['updateAboutUs'] = 'Admin/updateAboutUs';

$route['manage_our_feature'] = 'Admin/manage_our_feature';

$route['updateOurFeature'] = 'Admin/updateOurFeature';
$route['manage_work_process'] = 'Admin/manage_work_process';
$route['update_work_process'] = 'Admin/update_work_process';

$route['manage_product'] = 'Admin/manage_product';
$route['AddProduct']   			= 'Admin/AddProduct';
$route['updateProduct/(:any)']   	= 'Admin/updateProduct/$1';
$route['deleteProduct/(:any)']  	=  'Admin/deleteProduct/$1'; 
$route['blockProduct/(:any)'] = 'Admin/blockProduct/$1';
$route['activeProduct/(:any)'] = 'Admin/activeProduct/$1';

$route['ManageTestimonial'] 			= 'Admin/ManageTestimonial';
$route['AddTestimonial']   			= 'Admin/AddTestimonial';
$route['updateTestimonial/(:any)']   	= 'Admin/updateTestimonial/$1';
$route['deleteTestimonial/(:any)']  	=  'Admin/deleteTestimonial/$1'; 
$route['blockTestimonial/(:any)'] = 'Admin/blockTestimonial/$1';
$route['activeTestimonial/(:any)'] = 'Admin/activeTestimonial/$1';
$route['enquiry_by_visitor'] = 'Website/enquiry_by_visitor';

$route['manage_contact_us']  = 'Admin/manage_contact_us';

$route['sendFeedback'] = 'Website/sendFeedback';

$route['FeedbackDetails'] = 'Admin/FeedbackDetails';

$route['delete_feedback/(:any)'] = 'Admin/delete_feedback/$1';

$route['update-common-data'] = 'Admin/update_common_data';



