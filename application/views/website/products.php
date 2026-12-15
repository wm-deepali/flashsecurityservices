<?php include('header.php'); ?>

<section class="breadcrumb_section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h1>Products</h1>
            </div>
            <div class="col-sm-6">
                <ul class="breadcrumb">
                    <li><a href="<?=base_url()?>">Home</a></li>
                    <li>Products</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="products-page">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="title">
                    <?php if(!empty($short_description[0]->description)){ echo $short_description[0]->description;}?>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if(!empty($product_list)){ foreach($product_list as $list){?>
            <div class="col-sm-4 mt-4 mb-4">
                <div class="products-card">
                    <div class="card">
                        <img class="card-img img-fluid" src="<?=base_url()?><?=$list->image?>" alt="Card image">
                        <div class="card-body">
                            <h5 class="card-title"><a href="#" data-toggle="modal" data-target="#products<?=$list->id?>"><?=$list->product_name?></a></h5>
                            <p class="card-text"><?=substr($list->text,0,100);?></p>
                            <a href="#" class="view-details" data-toggle="modal" data-target="#products<?=$list->id?>">View details <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal" id="products<?=$list->id?>">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">Product Details</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <!-- Modal body -->
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="modal-img">
                                        <img src="<?=base_url()?><?=$list->image?>" class="img-fluid">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="sub-text">
                                        <h2><?=$list->product_name?></h2>
                                        <p><?=$list->text?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
            <?php }}?>
        </div>
    </div>
</section>
<!-----------Modal-fanction------->
<!-- The Modal -->

  
<!-----------end-modal------------>

<?php include('footer.php'); ?>