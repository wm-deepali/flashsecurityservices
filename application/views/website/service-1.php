<?php include('header.php'); ?>

<section class="breadcrumb_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h1>Our Services</h1>
            </div>
            <div class="col-sm-6">
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><?php if(!empty($sercvice_details[0]['service_name'])){ echo $sercvice_details[0]['service_name'];}?></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="service-item">
    <div class="container">
        <div class="row">
            <?php if(!empty($sercvice_details)){ ?>
            <div class="col-sm-8">
                <div class="service-title">
                    <h2><?=$sercvice_details[0]['service_name']?></h2>
                    <?php $date_day = date('d M Y',strtotime($sercvice_details[0]['created_date']));?>
                    <p><?=$date_day?></p>
                </div>
                <div class="service-img">
                    <img src="<?=base_url()?><?=$sercvice_details[0]['image']?>" class="img-fluid">
                </div>
                <div class="sub-title">
                    <p><?=$sercvice_details[0]['service_description']?></p>
                </div>
            </div>
        <?php }?>
            <div class="col-sm-4">
                <div class="latest-service">
                    <h2>Latest Service</h2>
                    <?php if(!empty($sercvice_nav)){ foreach($sercvice_nav as $service){ ?>
                    <div class="post">
                        <div class="post-img">
                            <img src="<?=base_url()?><?=$service->thumbnail?>" class="img-fluid">
                        </div>
                        <div class="post-text">
                            <h6><a href="<?=base_url()?>services/<?=$service->slug?>"><?=$service->service_name?>.</a></h6>
                            <p class="mt-2"><?=substr($sercvice_details[0]['service_description'], 0,80)?></p></p>
                        </div>
                    </div>
                    <?php }}?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include('footer.php'); ?>