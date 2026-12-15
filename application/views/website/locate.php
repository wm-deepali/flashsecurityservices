<?php include('header.php'); ?>

<section class="breadcrumb_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h1>Locate Us</h1>
            </div>
            <div class="col-sm-6">
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li>Locate Us</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="contact_page">
    <div class="contact_map">
        <iframe width="100%" height="600" src="<?php if(!empty($footer_information)){ echo $footer_information[0]->google_map;}?>" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
    </div>
</section>

<?php include('footer.php'); ?>