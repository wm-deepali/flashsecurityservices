<section class="footer_main">

    <div class="container">

        <div class="row">

            <div class="col-sm-4">

                <div class="about_content">

                    <?php if(!empty($footer_information[0]->logo)){ ?>

                        <div class="logo">

                            <img src="<?=base_url()?><?=$footer_information[0]->logo?>" class="img-fluid">

                        </div>

                    <?php }?>

                    <div class="text">

                        <p><?php if(!empty($about_us)){ echo substr($about_us[0]->Description,0,100);}?></p>

                    </div>

                    <div class="social">

			    		<ul class="nav">

		    				<li class="nav-item"><a class="nav-link icon" href="<?php if(!empty($header_information[0]->facebook)){ echo $header_information[0]->facebook;}?>" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a></li>

                        <li class="nav-item"><a class="nav-link icon" href="<?php if(!empty($header_information[0]->twitter)){ echo $header_information[0]->twitter;}?>" title="Twitter" target="_blank"><i class="fab fa-twitter"></i></a></li>

                        <li class="nav-item"><a class="nav-link icon" href="<?php if(!empty($header_information[0]->gplus)){ echo $header_information[0]->gplus;}?>" title="Google Plus" target="_blank"><i class="fab fa-google-plus"></i></a></li>

                        <li class="nav-item"><a class="nav-link icon" href="<?php if(!empty($header_information[0]->linkedin)){ echo $header_information[0]->linkedin;}?>" title="Linkedin" target="_blank"><i class="fab fa-linkedin"></i></a></li>

					    </ul>

                    </div>

                </div>

            </div>

            <div class="col-sm-3">

                <h3>Quick Links</h3>

				<ul class="nav flex-column">

					<li class="nav-item"><a class="nav-link menu_bottom" href="<?=base_url()?>"><i class="fas fa-chevron-right"></i> &nbsp;Home</a></li>

					<li class="nav-item"><a class="nav-link menu_bottom" href="<?=base_url()?>about-us"><i class="fas fa-chevron-right"></i> &nbsp;About Us</a></li>

					<li class="nav-item"><a class="nav-link menu_bottom" href="<?=base_url()?>product"><i class="fas fa-chevron-right"></i> &nbsp;Product</a></li>

					<li class="nav-item"><a class="nav-link menu_bottom" href="#" data-toggle="modal" data-target="#myFeedback"><i class="fas fa-chevron-right"></i> &nbsp;Feedback Us</a></li>

					<li class="nav-item"><a class="nav-link menu_bottom" href="#" data-toggle="modal" data-target="#myEnquiry"><i class="fas fa-chevron-right"></i> &nbsp;Send Enquiry</a></li>

					<li class="nav-item"><a class="nav-link menu_bottom" href="<?=base_url()?>contact-us"><i class="fas fa-chevron-right"></i> &nbsp;Contact Us</a></li>

                </ul>

            </div>

            <div class="col-sm-5">

                <?php if(!empty($footer_information[0]->google_map)){ ?>

                <div class="map">

                    <iframe width="100%" height="100%" src="<?=$footer_information[0]->google_map?>" frameborder="0" style="border:0;" allowfullscreen=""></iframe>

                </div>

                <?php }?>

            </div>

        </div>

    </div>

</section>



<section class="footer_section">

    <div class="container">

        <div class="row">

            <div class="col-sm-12 text-center"><p><?=$footer_information[0]->copy_rights?> <a href="<?=$footer_information[0]->developer_url?>"><?=$footer_information[0]->developer_company?></p></div>

        </div>

    </div>

</section>



<div class="phone">

    <a title="Call Now" href="tel:9260989864"><i class="fas fa-phone-volume"></i></a>

</div>
<div class="call_now">

    <a title="Send Enquiry" href="#" data-toggle="modal" data-target="#myEnquiry"><i class="far fa-envelope-open"></i></a>

</div>

<div class="whatsapp bg-success">

    <a href="https://wa.me/919260989864" title="Whatsapp Us" target="_blank"><i class="fab fa-whatsapp"></i></a>

</div>


<!-- The Feedback Modal -->

<div class="modal fade main_modal" id="myFeedback">

    <div class="modal-dialog">

        <div class="modal-content modal_content">

        <!-- Modal Header -->

            <div class="modal-header modal_header">

                <h4 class="modal-title">Share Your Feedback</h4>

                <button type="button" class="close btn_cross" data-dismiss="modal">&times;</button>

            </div>

        <!-- Modal body -->

            <div class="modal-body modal_body">

                <form class="form-group" method="post" action="<?=base_url()?>sendFeedback" enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-sm-12">

                            <input type="text" name="name" class="form-control" placeholder="Your Name">

                        </div>

                        <div class="col-sm-12">

                            <input type="email" name="email" class="form-control" placeholder="Your Email Id">

                        </div>

                        <div class="col-sm-12">

                            <input type="number" name="mobile" class="form-control" placeholder="Your Contact Number">

                        </div>

                        <div class="col-sm-12">

                            <textarea type="text" name="text" class="form-control" placeholder="YourFeedback" rows="3"></textarea>

                        </div>

                        <div class="col-sm-12">

                            <div class="custom-file">

                                <input type="file" name="image" class="custom-file-input" id="customFile" name="filename">

                                <label class="custom-file-label" for="customFile">Choose file</label>

                            </div>

                        </div>

                    </div>

            </div>

        <!-- Modal footer -->

            <div class="modal-footer modal_footer">

                <button type="submit" class="btn btn_close">Send Feedback</button>

            </div>

        </form>

        </div>

    </div>

</div>



<!-- Send Enquiry Modal--->

<div class="modal fade main_modal" id="myEnquiry">

    <div class="modal-dialog">

        <div class="modal-content modal_content">

        <!-- Modal Header -->

            <div class="modal-header modal_header">

                <h4 class="modal-title">Send Enquiry</h4>

                <button type="button" class="close btn_cross" data-dismiss="modal">&times;</button>

            </div>

        <!-- Modal body -->

            <div class="modal-body modal_body">

                <form class="form-group" action="<?=base_url()?>enquiry_by_visitor" method="post">

                    <div class="row">

                        <div class="col-sm-12">

                            <input type="text" name="name" class="form-control" placeholder="Your Name">

                        </div>

                        <div class="col-sm-12">

                            <input type="email" name="email" class="form-control" placeholder="Your Email Id">

                        </div>

                        <div class="col-sm-6">

                            <input type="text" name="mobile" class="form-control" placeholder="Your Contact Number">

                        </div>

                        <div class="col-sm-6">

                            <input type="text" name="subject" class="form-control" placeholder="Your Subject" maxlength="6">

                        </div>

                        <div class="col-sm-12">

                            <textarea type="text" name="query" class="form-control" placeholder="Queries" rows="4"></textarea>

                        </div>

                    </div>

            </div>

        <!-- Modal footer -->

            <div class="modal-footer modal_footer">

                <button type="submit" class="btn btn_close">Send Enquiry </button>



                </form>

            </div>

        </div>

    </div>

</div>



<script src="<?=base_url()?>assets/js/jquery-v2.js" type="text/javascript"></script>

<script src="<?=base_url()?>assets/js/poppers.js" type="text/javascript"></script>

<script src="<?=base_url()?>assets/js/bootstrap-v4.js" type="text/javascript"></script>

<script src="http://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js"></script> 

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/owl.carousel.min.js"></script> 

<script src="<?=base_url()?>assets/js/custom.js" type="text/javascript"></script>



<script>

// Add the following code if you want the name of the file appear on select

$(".custom-file-input").on("change", function() {

  var fileName = $(this).val().split("\\").pop();

  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);

});

</script>



<script>

var acc = document.getElementsByClassName("accordion");

var i;



for (i = 0; i < acc.length; i++) {

  acc[i].addEventListener("click", function() {

    this.classList.toggle("active");

    var panel = this.nextElementSibling;

    if (panel.style.maxHeight) {

      panel.style.maxHeight = null;

    } else {

      panel.style.maxHeight = panel.scrollHeight + "px";

    } 

  });

}



// ----------------- Variables



wrapper   = $(".tabs");

tabs      = wrapper.find(".tab");

tabToggle = wrapper.find(".tab-toggle");



// ----------------- Functions



function openTab() {

	var content     = $(this).parent().next(".content"),

		activeItems = wrapper.find(".active");

	

	if(!$(this).hasClass('active')) {

		$(this).add(content).add(activeItems).toggleClass('active');

		wrapper.css('min-height', content.outerHeight());

	}

};



// ----------------- Interactions



tabToggle.on('click', openTab);



// ----------------- Constructor functions



$(window).load(function(){

  tabToggle.first().trigger('click');  

});



</script>



</body>

</html>