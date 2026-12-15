<?php include('header.php'); ?>

<section class="breadcrumb_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h1>Latest Article</h1>
            </div>
            <div class="col-sm-6">
                <ul class="breadcrumb">
                    <li><a href="<?=base_url()?>">Home</a></li>
                    <li>Latest Article</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="inner-article-section">
    <div class="container">
        <div class="row">
            <?php if(!empty($article_list)){ foreach($article_list as $list){?>
                <?php 
                    $date_day = date('d',strtotime($list->date));
                    $date_month = date('M',strtotime($list->date));
                    $date_year= date('Y',strtotime($list->date));
                    $time = date('h:i A',strtotime($list->date));
                ?>
            <div class="col-sm-4">
                <div class="card">
                    <img src="<?=base_url()?><?=$list->thumbnail?>" class="card-img-top img-fluid" alt="...">
                    <div class="upper-text">
                        <div class="date">
                            <h6><?=$date_day?></h6>
                            <p><?=$date_month?></p>
                        </div>
                        <div class="time">
                            <h6><?=$time?></h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><a href="<?=base_url()?>article_details/<?=$list->slug?>"> <?=substr($list->title,0,30);?></a></h5>
                        <h5><i class="fas fa-user-shield"></i> <?=$list->article_by?><span class="admin"></span><i class="fas fa-map-marker-alt"></i> <?=$list->location?></h5>
                        <hr>
                        <p class="card-text"><?=substr($list->text,0,120);?></p>
                        <a href="<?=base_url()?>article_details/<?=$list->slug?>" class="btn btn-secondary">view details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <?php }}?>
            
        </div>
    </div>
</section>

<?php include('footer.php'); ?>