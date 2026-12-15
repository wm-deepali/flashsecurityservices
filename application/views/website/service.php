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
                    <li>Services</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="service_page">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="tabs"> <?php for($i=1;$i<=5;$i++){ ?>
                    <div class="tab"><button class="tab-toggle">Service 1</button></div>
                    <div class="content">
                        <div class="card service_card">
                            <div class="service_img">
                                <img class="img-fluid" src="<?=base_url()?>assets/images/service.jpg" alt="Card image">
                            </div>
                            <div class="service_body">
                                <h3 class="card-title service_head">Service Name</h3>
                                <p class="card-text service_para">Excepteur sint occaecat cupidatat non proi dent, sunt in culpa qui officia deserunt mollit anim id est.</p>
                            </div>
                        </div>
                    </div> <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>