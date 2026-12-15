<?php include('header.php'); ?>

<section class="breadcrumb_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h1>Article Details</h1>
            </div>
            <div class="col-sm-6">
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><?php if(!empty($article_details)){ echo $article_details[0]['title'];}?></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="details-section">
    <div class="container">
        <div class="row">
            <?php if(!empty($article_details)&&(isset($article_details))){ 
                $time = date('h:i A',strtotime($article_details[0]['date']));
                $date_day = date('d',strtotime($article_details[0]['date']));
                $date_month = date('M',strtotime($article_details[0]['date']));
                ?>
            <div class="col-sm-9">
                <div class="details">
                    <div class="date-section">
                        <h5> <?=$date_day?></h5>
                        <p> <?=$date_month?></p>
                    </div>
                    <div class="text-section">
                        <h4><?=$article_details[0]['title']?></h4>
                        <span><i class="fas fa-history"></i> <?=$time?></span>
                    </div>
                </div>
                <p class="sub-text"><img src="<?=base_url()?><?=$article_details[0]['thumbnail']?>"></p>
                <p class="sub-text"><?=$article_details[0]['text']?></p>
            </div>
            <?php }?>
            <div class="col-sm-3">
                <div class="event-news">
                    <h4>Latest Event</h4>
                    <?php if(!empty($article_list)){ foreach($article_list as $list){?>
                    <div class="latest-post">
                        <div class="post-time">
                            <?php 
                                $date_day = date('d',strtotime($list->date));
                                $date_month = date('M',strtotime($list->date));
                                $date_year= date('Y',strtotime($list->date));
                                $time = date('h:i A',strtotime($list->date));
                            ?>
                            <p><?=$date_day?></p>
                            <p><?=$date_month?></p>
                            <p><?=$date_year?></p>
                        </div>
                        <div class="post-text">
                            <h6><a href="<?=base_url()?>article_details/<?=$list->slug?>"><?=substr($list->title,0,20);?></h6>
                            <p><?=substr($list->text,0,20);?></p>
                            <span class="time"><i class="fas fa-history"></i> <?=$time?></span>
                        </div>
                    </div>
                     <?php }}?>
                    
                    
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>