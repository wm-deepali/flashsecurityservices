<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title><?=$title?></title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
	<link href="https://raw.githubusercontent.com/daneden/animate.css/master/animate.css" rel="stylesheet">
  	<link rel="stylesheet" href="http://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css">
	<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
	<link rel="stylesheet" href="<?=base_url()?>assets/css/style.css">
	<link rel="stylesheet" href="<?=base_url()?>assets/css/responsive.css">
</head>
<body>

<section class="header_top" id="main_header">
	<div class="container">
		<div class="row">
			<div class="col-sm-3">
				<a href="<?=base_url()?>">
					<?php if(!empty($header_information[0]->logo)){ ?>
					<img class="img-fluid logo" src="<?=base_url()?><?=$header_information[0]->logo?>">
					<?php }?>
				</a>
				
			</div>
			<div class="col-sm-9">
				<div class="row bg_green">
					<div class="col-sm-7">
						<ul class="nav top_menu">
							<li class="nav-item"><a class="nav-link" href="mailto:flashservices111@gmail.com" title="Email Us"><i class="fas fa-envelope"></i> &nbsp;<?php if(!empty($header_information[0]->email)){ echo $header_information[0]->email;}?></a></li>
							<li class="nav-item"><a class="nav-link" href="tel:+919260989864" title="Call Us"><i class="fas fa-phone"></i> &nbsp;+91-<?php if(!empty($header_information[0]->mobileNumber)){ echo $header_information[0]->mobileNumber;}?></a></li>
						</ul>	
					</div>
					<div class="col-sm-5">
						<ul class="nav top_menu">
						<li class="nav-item"><a class="nav-link icon" href="<?php if(!empty($header_information[0]->facebook)){ echo $header_information[0]->facebook;}?>" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
						<li class="nav-item"><a class="nav-link icon" href="<?php if(!empty($header_information[0]->twitter)){ echo $header_information[0]->twitter;}?>" title="Twitter" target="_blank"><i class="fab fa-twitter"></i></a></li>
						<li class="nav-item"><a class="nav-link icon" href="<?php if(!empty($header_information[0]->gplus)){ echo $header_information[0]->gplus;}?>" title="Google Plus" target="_blank"><i class="fab fa-google-plus"></i></a></li>
						<li class="nav-item"><a class="nav-link icon" href="<?php if(!empty($header_information[0]->linkedin)){ echo $header_information[0]->linkedin;}?>" title="Linkedin" target="_blank"><i class="fab fa-linkedin"></i></a></li>
						</ul>	
					</div>
					<!--<div class="col-sm-2">
						<ul class="nav top_menu">
							<li class="nav-item"><a class="nav-link icon" href="login.php" title="Login"><i class="fas fa-user-lock"></i></a></li>
							<li class="nav-item"><a class="nav-link icon" href="register.php" title="Register"><i class="fas fa-user-edit"></i></a></li>
						</ul>	
					</div>-->
				</div>
				<div class="row">
					<div class="col-sm-12">
						<nav class="navbar navbar-expand-md navbar-dark bottom_menu">
  							<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    							<span class="fas fa-bars"></span>
  							</button>
  							<div class="collapse navbar-collapse" id="collapsibleNavbar">
  								<ul class="navbar-nav">
    								<li class="nav-item"><a class="nav-link" href="<?=base_url()?>">Home</a></li>
    								<li class="nav-item"><a class="nav-link" href="<?=base_url()?>about-us">About Us</a></li>
									<li class="nav-item dropdown">
    									<a class="nav-link" href="#" id="navbardrop" data-toggle="dropdown">Services &nbsp;<i class="fas fa-chevron-down"></i></a>
  										<div class="dropdown-menu">
  									<?php if(!empty($sercvice_nav)){ foreach($sercvice_nav as $service){?>
        									<a class="dropdown-item drop_link" href="<?=base_url()?>services/<?=$service->slug?>"><?=$service->service_name?></a>
        							<?php }}?>
      									</div>
    								</li>
									<li class="nav-item"><a class="nav-link" href="<?=base_url()?>product">Products</a></li>
    								<li class="nav-item"><a class="nav-link" href="#" data-toggle="modal" data-target="#myEnquiry">Send Enquiry</a></li>
									<li class="nav-item dropdown">
    									<a class="nav-link" href="#" id="navbardrop" data-toggle="dropdown">Contact Us &nbsp;<i class="fas fa-chevron-down"></i></a>
  										<div class="dropdown-menu">
        									<a class="dropdown-item drop_link" href="<?=base_url()?>contact-us">Get In Touch</a>
        									<a class="dropdown-item drop_link" href="#" data-toggle="modal" data-target="#myFeedback">Share Feedback</a>
        									<a class="dropdown-item drop_link" href="<?=base_url()?>locate-us">Locate Us</a>
      									</div>
    								</li>
    								<li class="nav-item"><a class="nav-link" style="background:black;color:#fff" href="https://flashsecurityservices.com/Flash%20Security%20Services%20(product%20catalogue).pdf" >Download Catalogue</a></li>
  								</ul>
  							</div>  
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sticky_header" id="scroll_header">
	<div class="container">
		<div class="row">
			<div class="col-sm-3">
				<?php if(!empty($header_information[0]->logo)){ ?>
					<img class="img-fluid logo" src="<?=base_url()?><?=$header_information[0]->logo?>">
					<?php }?>
			</div>
			<div class="col-sm-9">
				<div class="row">
					<div class="col-sm-12">
						<nav class="navbar navbar-expand-md navbar-dark scroller">
  							<button class="navbar-toggler scroll_button" type="button" data-toggle="collapse" data-target="#collapsibleNavbarscroll">
    							<span class="fas fa-bars scroll_menu"></span>
  							</button>
  							<div class="collapse navbar-collapse" id="collapsibleNavbarscroll">
  								<ul class="navbar-nav">
    								<li class="nav-item"><a class="nav-link" href="<?=base_url()?>">Home</a></li>
    								<li class="nav-item"><a class="nav-link" href="<?=base_url()?>about-us">About Us</a></li>
    								<li class="nav-item dropdown">
    									<a class="nav-link" href="#" id="navbardrop" data-toggle="dropdown">Services &nbsp;<i class="fas fa-chevron-down"></i></a>
  										<div class="dropdown-menu drop_menu">
        									<?php if(!empty($sercvice_nav)){ foreach($sercvice_nav as $service){ ?>
        									<a class="dropdown-item drop_link" href="<?=base_url()?>services/<?=$service->slug?>"><?=$service->service_name?></a>
        									<?php }}?>
        									
      									</div>
    								</li>
									<li class="nav-item"><a class="nav-link" href="<?=base_url()?>product">Products</a></li>
    								<li class="nav-item"><a class="nav-link" href="#" data-toggle="modal" data-target="#myEnquiry">Send Enquiry</a></li>
									<li class="nav-item dropdown">
    									<a class="nav-link" href="#" id="navbardrop" data-toggle="dropdown">Contact Us &nbsp;<i class="fas fa-chevron-down"></i></a>
  										<div class="dropdown-menu drop_menu">
        									<a class="dropdown-item drop_link" href="<?=base_url()?>contact-us">Get In Touch</a>
        									<a class="dropdown-item drop_link" href="#" data-toggle="modal" data-target="#myFeedback">Share Feedback</a>
        									<a class="dropdown-item drop_link" href="<?=base_url()?>locate-us">Locate Us</a>
      									</div>
    								</li>
  								</ul>
  							</div>  
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

