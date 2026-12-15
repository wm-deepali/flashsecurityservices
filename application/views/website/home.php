<?php include('header.php'); ?>

<section class="slider_section">
    <?php 
if($this->session->flashdata('error')!='')
{
?>
<div class="alert alert-danger alert-dismissible">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<?php echo $this->session->flashdata('error'); ?>
</div><?php
} 
if($this->session->flashdata('success')!='')
{ ?>
<div class="alert alert-info">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<?php echo $this->session->flashdata('success'); ?>
</div><?php } 
?>
<?php if((validation_errors())){?>
<div class="alert">
<div class="alert alert-danger alert-dismissible" role="alert">
<button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">×</span>
</button>
<?php echo validation_errors(); ?>
</div>
</div>
<?php }?>
    <div id="myCarousel" class="carousel slide carousel-fade" data-ride="carousel">
        <div class="carousel-inner">
        <?php $n=1; if(!empty($sliders)){ foreach($sliders as $slide){?>
            <div class="carousel-item <?php if($n==1){echo 'active';}?>" style="background-image:url(<?=base_url()?><?=$slide->slide_thumb?>)">
                <div class="mask flex-center item<?=$n?>">
                    <div class="row align-items-center">
                        <div class="col-md-7 col-12 order-md-1 order-2">
                            <h4><?=$slide->title?></h4>
                            <p><?=$slide->description?></p>
                        </div>
                        <div class="col-md-5 col-12 order-md-2 order-1">
                            <?php if(!empty($slide->slide_image)){ ?>
                            <img src="<?=base_url()?><?=$slide->slide_image?>" class="mx-auto"
                                alt="slide">
                            <?php }?>
                            </div>
                    </div>
                </div>
            </div>
        <?php $n++;}}?>
        </div>
        <div class="arrow_icon">
            <a class="carousel-control-prev" href="#myCarousel" data-slide="prev">&#10508;</a>
            <a class="carousel-control-next" href="#myCarousel" data-slide="next">&#10509;</a>
        </div>
    </div>
</section>

<section class="about_section">
    <div class="container">
        <?php if(!empty($about_us)){?>
        <div class="row">
            <div class="col-lg-6 d-flex">
                <div class="content-block my-auto">
                    <div class="title-block">
                        <span class="tag-line"><?=$about_us[0]->heading_1?></span>
                        <h2><?=$about_us[0]->heading_2?></h2>
                    </div>
                    <p><?=substr($about_us[0]->Description,0,500);?></p>
                    <a href="<?=base_url()?>about-us" class="more-btn mt-3">Read More</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="image_block">
                    <img src="<?=base_url()?><?=$about_us[0]->thumbnail?>" alt="Image">
                </div>
            </div>
        </div>
    <?php }?>
    </div>
</section>

<section class="service_section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 d-flex">
                <div class="content-block my-auto">
                    <div class="title-block">
                        <span class="tag-line">Services</span>
                        <h2>Services We Provide</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 d-flex">
                <div id="services" class="owl-carousel service_carousel"> 
                    <?php if(!empty($sercvice_nav)){ foreach($sercvice_nav as $service){ ?>
                    <div class="card service_card">
                        <div class="service_img">
                            <img class="img-fluid" src="<?=base_url()?><?=$service->thumbnail?>" alt="Card image">
                        </div>
                        <div class="card-body">
                            <div class="heading"><h3 class="card-title service_head"><?=$service->service_name?></h3></div>
                            <div class="paragraph"><p class="card-text service_para"><?=substr($service->service_description,0,100);?></p></div>
                            <div class="button"><a href="services/<?=$service->slug?>" class="btn more-btn">Read More</a></div>
                        </div>
                    </div>  
                <?php }} ?>
                    <div class="card service_card">
                        <div class="service_img">
                            <img class="img-fluid" src="<?=base_url()?>assets/images/amc.jpg" alt="Card image">
                        </div>
                        <div class="card-body">
                            <div class="heading"><h3 class="card-title service_head">AMC</h3></div>
                            <div class="paragraph"><p class="card-text service_para">Annual Maintenance Charges</p></div>
                            <div class="button"><a href="#myEnquiry" data-target="#myEnquiry" data-toggle="modal" class="btn more-btn">Enquiry Now</a></div>
                        </div>
                    </div>  
      		    </div>
            </div>
        </div>
    </div>
</section>

<section class="counter_section">
    <div class="container">
        <?php if(!empty($counter_setting)&&(isset($counter_setting))){?>
        <div class="row">
	        <div class="col-sm-3">
	            <div class="counter text-center">
                    <div class="icon"><i class="<?=$counter_setting[0]->counter_icon1?>"></i></div>
                    <div class="text">
                        <h3 class="timer count-title count-number" data-to="<?=$counter_setting[0]->counter_number1?>" data-speed="1500"></h3>
                        <p class="count-text"><?=$counter_setting[0]->counter_heading1?></p>
                    </div>
                </div>
	        </div>
            <div class="col-sm-3">
               <div class="counter text-center">
                    <div class="icon"><i class="<?=$counter_setting[0]->counter_icon2?>"></i></div>
                    <div class="text">
                        <h3 class="timer count-title count-number" data-to="<?=$counter_setting[0]->counter_number2?>" data-speed="1500"></h3>
                        <p class="count-text"><?=$counter_setting[0]->counter_heading2?></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="counter text-center">
                    <div class="icon"><i class="<?=$counter_setting[0]->counter_icon3?>"></i></div>
                    <div class="text">
                        <h3 class="timer count-title count-number" data-to="<?=$counter_setting[0]->counter_number3?>" data-speed="1500"></h3>
                        <p class="count-text"><?=$counter_setting[0]->counter_heading3?></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="counter text-center">
                    <div class="icon"><i class="<?=$counter_setting[0]->counter_icon4?>"></i></div>
                    <div class="text">
                        <h3 class="timer count-title count-number" data-to="<?=$counter_setting[0]->counter_number4?>" data-speed="1500"></h3>
                        <p class="count-text"><?=$counter_setting[0]->counter_heading4?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php }?>
    </div>
</section>

<section class="feature_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="large_card">
                    <?php if(!empty($our_features)){?>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="content-block my-auto">
                                <div class="title-block">
                                    <span class="tag-line"><?=$our_features[0]->heading_1?></span>
                                    <h2><?=$our_features[0]->heading_2?></h2>
                                </div>
                            </div>
	                        <div class="text">
                                <div class="feat_icon"><i class="<?=$our_features[0]->fa_icon_1?>"></i></div>
                                <div class="feat_text">
                                    <h3 class="feat_head"><?=$our_features[0]->list_heading_1?></h3>
                                    <p class="feat_para"><?=$our_features[0]->list_description_1?></p>
                                </div>
                            </div>
	                        <div class="text">
                                <div class="feat_icon"><i class="<?=$our_features[0]->fa_icon_2?>"></i></div>
                                <div class="feat_text">
                                    <h3 class="feat_head"><?=$our_features[0]->list_heading_2?></h3>
                                    <p class="feat_para"><?=$our_features[0]->list_description_2?></p>
                                </div>
                            </div>
	                        <div class="text">
                                <div class="feat_icon"><i class="<?=$our_features[0]->fa_icon_3?>"></i></div>
                                <div class="feat_text">
                                    <h3 class="feat_head"><?=$our_features[0]->list_heading_3?></h3>
                                    <p class="feat_para"><?=$our_features[0]->list_description_3?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <img src="<?=base_url()?><?=$our_features[0]->thumbnail?>" class="img-fluid">
                        </div>
                    </div>
                <?php }?>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="testimonial_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="content-block">
                    <div class="title-block">
                        <span class="tag-line">Testimonials</span>
                        <h2>What Client Say <a class="more-btn" data-toggle="modal" data-target="#myFeedback">Share Feedback</a></h2>
                    </div>
                </div>
                <div id="testimonial" class="owl-carousel owl-theme testimonial_carousel"> 
                    <?php if(!empty($testimonial)){ foreach($testimonial as $row){ ?>
                    <div class="test_item text-center">
                        <div class="image">
                            <img src="<?=base_url()?><?=$row->thumbnail?>" class="img-fluid rounded-circle">
                        </div>
                        <div class="content">
                            <p><?=$row->message?></p>
                        </div>
                        <div class="identity">
                            <h4><?=$row->name?></h4>
                            <h6><?=$row->designation?></h6>
                        </div>
                    </div> 
                <?php }} ?>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="process_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="content-block text-center">
                    <div class="title-block">
                        <span class="tag-line">Proccess</span>
                        <h2><?php if(!empty($work_process)){ echo $work_process[0]->heading_1;}?></h2>
                    </div>
                </div>
                <div class="working-process-wrap">
                    <?php if(!empty($work_process)){?>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="single-working-process-one wow fadeInUp animated" data-wow-duration="1300ms" data-wow-delay="0ms" style="visibility: visible; animation-duration: 100ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                <div class="count-block">01</div>
                                <h3><?=$work_process[0]->list_heading_1?></h3>
                                <p><?=$work_process[0]->list_description_1?></p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="single-working-process-one wow fadeInUp animated" data-wow-duration="1300ms" data-wow-delay="0ms" style="visibility: visible; animation-duration: 1000ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                <div class="count-block">02</div>
                                <h3><?=$work_process[0]->list_heading_2?></h3>
                                <p><?=$work_process[0]->list_description_2?></p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="single-working-process-one wow fadeInUp animated" data-wow-duration="1300ms" data-wow-delay="0ms" style="visibility: visible; animation-duration: 2000ms; animation-delay: 0ms; animation-name: fadeInUp;">
                                <div class="count-block">03</div>
                                <h3><?=$work_process[0]->list_heading_3?></h3>
                                <p><?=$work_process[0]->list_description_3?></p>
                            </div>
                        </div> 
                    </div> 
                <?php }?>
                </div>
            </div>
        </div>
    </div>
</section>
<!--
<section class="article_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="content-block">
                    <div class="title-block">
                        <span class="tag-line">News</span>
                        <h2>Latest Articles <a class="more-btn" href="<?=base_url()?>article-list">View All</a></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <?php $this->db->select('*'); $this->db->from('news'); $this->db->where('status','active'); $this->db->limit(1); $query =  $this->db->get(); if($query->num_rows()>0){ foreach($query->result() as $article){?>
                <div class="card article_card">
                    <div class="article_img">
                        <img class="img-fluid" src="<?=base_url()?><?=$article->thumbnail?>" alt="Card image">
                    </div>
                    <div class="card-body">
                        <div class="heading"><h3 class="card-title article_head"><?=substr($article->title, 0,80);?></h3></div>
                        <div class="paragraph"><p class="card-text article_para"><?=substr($article->text, 0,270)?></p></div>
                        <div class="others">
                            <ul class="nav">
                                <li class="nav-item"><i class="far fa-user"></i> &nbsp;<?=$article->article_by?></li>
                                <li class="nav-item"><i class="far fa-calendar-alt"></i> &nbsp;<?php $date_day = date('d M Y',strtotime($article->news_date)); echo $date_day?></li>
                            </ul>
                            <a href="<?=base_url()?>article_details/<?=$article->slug?>" class="btn more-btn">Read More</a>
                        </div>
                    </div>
                </div>
            <?php }}?>
            </div>
            <div class="col-sm-6">
            <?php $this->db->select('*'); $this->db->from('news'); $this->db->where('status','active'); $this->db->limit(2); $query =  $this->db->get(); if($query->num_rows()>0){ foreach($query->result() as $article){?>
                <div class="card side_article_card">
                    <div class="side_article_img">
                        <img class="img-fluid" src="<?=base_url()?><?=$article->thumbnail?>" alt="Card image">
                    </div>
                    <div class="side_article_body">
                        <div class="heading"><h3 class="card-title side_article_head"><?=substr($article->title, 0,40);?></h3></div>
                        <div class="paragraph"><p class="card-text side_article_para"><?=substr($article->text, 0,100)?></p></div>
                        <div class="others">
                            <a href="<?=base_url()?>article_details/<?=$article->slug?>" class="btn more-btn">Read More</a>
                        </div>
                    </div>
                </div>
            <?php }}?>
            </div>
        </div>
    </div>
</section>-->
<!--<section class="contact_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="contact_box text-center wow fadeInUp animated" data-wow-duration="1300ms" data-wow-delay="0ms" style="visibility: visible; animation-duration: 1500ms; animation-delay: 0ms; animation-name: fadeInUp;">
                    <div class="row">
                        <div class="col-sm-8">
                            <h2>CONTACT NOW AND GET SPECIAL DEALS</h2>
                        </div>
                        <div class="col-sm-4">
                            <a href="contact.php" class="btn more_btn">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>-->
<?php include('footer.php'); ?>