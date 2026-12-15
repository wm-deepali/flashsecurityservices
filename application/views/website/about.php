<?php include('header.php'); ?>

<section class="breadcrumb_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h1>About To Know</h1>
            </div>
            <div class="col-sm-6">
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li>About Us</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="about_section">
    <div class="container">
        <div class="row">
            <?php if(!empty($about_us)){?>
            <div class="col-lg-6 d-flex">
                <div class="content-block my-auto">
                    <div class="title-block">
                        <span class="tag-line"><?=$about_us[0]->heading_1?></span>
                        <h2><?=$about_us[0]->heading_2?></h2>
                    </div>
                    <p><?=$about_us[0]->Description?></p>
                </div>
            </div>
            <?php }?>
            <div class="col-lg-6">
                <div class="image_block">
                    <img src="<?=base_url()?><?=$about_us[0]->thumbnail?>" alt="Image">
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

<?php include('footer.php'); ?>