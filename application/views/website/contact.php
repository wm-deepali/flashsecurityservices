<?php include('header.php'); ?>

<section class="breadcrumb_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h1>Contact Us</h1>
            </div>
            <div class="col-sm-6">
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php if(!empty($footer_information)){?>
<section class="contact_page">
    <div class="container">
        <div class="row">
            <div class="col-sm-4">
                <div class="single-working-process-one wow fadeInUp animated" data-wow-duration="1300ms" data-wow-delay="0ms" style="visibility: visible; animation-duration: 100ms; animation-delay: 0ms; animation-name: fadeInUp;">
                    <div class="count-block text-center"><i class="fas fa-map-marked-alt"></i></div>
                    <h3 class="text-center">Visit Us At</h3>
                    <p class="text-center"><?=$footer_information[0]->address?></p>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="single-working-process-one wow fadeInUp animated" data-wow-duration="1300ms" data-wow-delay="0ms" style="visibility: visible; animation-duration: 1000ms; animation-delay: 0ms; animation-name: fadeInUp;">
                    <div class="count-block text-center"><i class="fas fa-envelope"></i></div>
                    <h3 class="text-center">Mail Us At</h3>
                    <p class="text-center"><?=$footer_information[0]->email?></p>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="single-working-process-one wow fadeInUp animated" data-wow-duration="1300ms" data-wow-delay="0ms" style="visibility: visible; animation-duration: 2000ms; animation-delay: 0ms; animation-name: fadeInUp;">
                    <div class="count-block text-center"><i class="fas fa-phone-volume"></i></div>
                    <h3 class="text-center">Call Us At</h3>
                    <p class="text-center"><?=$footer_information[0]->mobile?></p>
                </div>
            </div> 
        </div>
    </div>
    <div class="contact_map">
        <iframe width="100%" height="300" src="<?=$footer_information[0]->google_map?>" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
    </div>
</section>
<?php }?>
<?php include('footer.php'); ?>