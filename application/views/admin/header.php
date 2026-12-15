<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="<?php echo base_url();?>assets/admin/images/favicon.ico">

    <title></title>
    
	<!-- Bootstrap 4.0-->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_components/bootstrap/dist/css/bootstrap.css">
  <!-- 
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"> -->
	
	<!-- Bootstrap 4.0-->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_components/bootstrap/dist/css/bootstrap-extend.css">
	
	<!-- font awesome -->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_components/font-awesome/css/font-awesome.css">
	
	<!-- ionicons -->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_components/Ionicons/css/ionicons.css">
	
	<!-- theme style -->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/css/master_style.css">
	
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/css/skins/_all-skins.css">
	
	<!-- weather weather -->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_components/weather-icons/weather-icons.css">
	
	<!-- jvectormap -->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_components/jvectormap/jquery-jvectormap.css">
	
	<!-- date picker -->
	<link rel="stylesheet" href="assets/vendor_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.css">
	
	<!-- daterange picker -->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_components/bootstrap-daterangepicker/daterangepicker.css">
	
	<!-- bootstrap wysihtml5 - text editor -->
	<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.css">

	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets/admin/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.css">

     
  </head>

<body class="hold-transition skin-blue sidebar-mini sidebar-collapse">
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="index.php" class="logo">
      
    </a>
    
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">		  
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <?php if(!empty($profile_setting[0]->image_thumb)){?>
              <img src="<?php echo base_url();?><?=$profile_setting[0]->image_thumb?>" class="user-image rounded-circle" alt="Image">
              <?php } else{?>
              <img src="<?php echo base_url();?>assets/admin/images/avatar.png" class="user-image rounded-circle" alt="Image">
              <?php }?>
            </a>
            <ul class="dropdown-menu scale-up">
              <li class="user-footer">
                <div class="pull-left">
                  <a href="<?php echo base_url();?>profile-setting" class="btn btn-block btn-primary">My Account</a>
                </div>
                <div class="pull-right">
                  <a href="<?php echo base_url();?>logout" class="btn btn-block btn-danger">Log out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <aside class="main-sidebar">
    <section class="sidebar">
      <div class="user-panel">
        <div class="image float-left">
          <?php if(!empty($profile_setting[0]->image_thumb)){?>
              <img src="<?php echo base_url();?><?=$profile_setting[0]->image_thumb?>" class= "rounded" alt="Image">
              <?php } else{?>
              <img src="<?php echo base_url();?>assets/admin/images/avatar.png" class="rounded" alt="Image">
              <?php }?>
        </div>
        <div class="info float-left">
          <p>Admin</p>
        </div>

      </div>
 
      <ul class="sidebar-menu" data-widget="tree">        
        <li class="header">Main Menu</li>
        <li class="active">
          <a href="<?php echo base_url();?>dashboard">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>
        <li  class="treeview">
          <a href="#">
            <i class="fa fa-cogs"></i>
            <span>Website Setting</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="<?php echo base_url();?>header-setting">
                <i class="fa fa-circle-o"></i> Header Setting
              </a>
            </li>
            <li>
              <a href="<?php echo base_url();?>footer-setting">
                <i class="fa fa-circle-o"></i> Footer Setting
              </a>
            </li>
            <li>
              <a href="<?php echo base_url();?>slider-settings">
                <i class="fa fa-circle-o"></i> slider Setting
              </a>
            </li>
            <li>
              <a href="<?php echo base_url();?>counterSettings">
                <i class="fa fa-circle-o"></i> Counter Setting
              </a>
            </li>
          </ul>
        </li>
        <li  class="treeview">
          <a href="#">
            <i class="fa fa-pencil-square-o"></i>
            <span>Content Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="<?php echo base_url();?>aboutDataus">
                <i class="fa fa-circle-o"></i> About Us
              </a>
            </li>
           
            <li>
              <a href="<?php echo base_url();?>manage_our_feature">
                <i class="fa fa-circle-o"></i> Our Features
              </a>
            </li>
            <li>
              <a href="<?php echo base_url();?>manage_work_process">
                <i class="fa fa-circle-o"></i> Work Process
              </a>
            </li>
          </ul>
        </li>

        <li  class="treeview">
          <a href="#">
            <i class="fa fa-list"></i>
            <span>Service Setting</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="<?php echo base_url();?>manage-service">
                <i class="fa fa-circle-o"></i> Manage Services
              </a>
            </li>
          </ul>
        </li>

        <li  class="treeview">
          <a href="#">
            <i class="fa fa-product-hunt"></i>
            <span>Product Setting</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="<?php echo base_url();?>manage_product">
                <i class="fa fa-circle-o"></i> Manage Products
              </a>
            </li>
          </ul>
        </li><!--
        <li  class="treeview">
          <a href="#">
            <i class="fa fa-newspaper-o"></i>
            <span>Latest News</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="<?php echo base_url();?>manage-news">
                <i class="fa fa-circle-o"></i> Manage Article
              </a>
            </li>
          </ul>
        </li>-->
        
        <li  class="treeview">
          <a href="#">
            <i class="fa fa-quote-left"></i>
            <span>Testimonial Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="<?php echo base_url();?>FeedbackDetails">
                <i class="fa fa-circle-o"></i> Received Feedback
              </a>
            </li>
            <li>
              <a href="<?php echo base_url();?>ManageTestimonial">
                <i class="fa fa-circle-o"></i> Add Testimonial
              </a>
            </li>
          </ul>
        </li>
        <li  class="treeview">
          <a href="#">
            <i class="fa fa-map-marker"></i>
            <span>Contact Us Details</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
              <a href="<?php echo base_url();?>manage_contact_us">
                <i class="fa fa-circle-o"></i> Received Contact
              </a>
            </li>
          </ul>
        </li>
        
        <li  class="treeview">
          <a href="#">
            <i class="fa fa-user-circle-o"></i>
            <span>My Account </span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url();?>profile-setting"><i class="fa fa-circle-o"></i> Profile</a></li>
            <li><a href="<?php echo base_url();?>change-password"><i class="fa fa-circle-o"></i> Change Password</a></li>
          </ul>
        </li>
      </ul>
    </section>
	</aside>
