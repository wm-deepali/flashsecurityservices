<?php include('header.php'); ?>

<style type="text/css">

	.error{color: crimson;}

</style>

<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper">

	<!-- Content Header (Page header) -->

	<section class="content-header">

		<h1>

			Content Management 

		</h1>

	

		<ol class="breadcrumb">

			<li class="breadcrumb-item"><a href="<?php echo base_url();?>index.php/admin"><i class="fa fa-dashboard"></i> Home</a>

			</li>

			<li class="breadcrumb-item"><i class="fa fa-files-o"></i> Content Management</li>

			<li class="breadcrumb-item active">Manage Footer Setting</li>

		</ol>

	</section>

	<br>

	<div class="box">

		<div class="box-header">

			<?php 

		        if($this->session->flashdata('error')!='')

		        {

		          ?>

		            <div class="alert alert-danger alert-dismissible">

		                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>

		                <?php echo $this->session->flashdata('error'); ?>

		            </div><?php

		        } 

		        

		        if($this->session->flashdata('deactivate')!='')

		        {

		          ?>

		            <div class="alert alert-danger alert-dismissible">

		                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>

		                <?php echo $this->session->flashdata('deactivate'); ?>

		            </div><?php

		        } 

		        if($this->session->flashdata('success')!='')

		        { ?>

		            <div class="alert alert-success">

		                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>

		                <?php echo $this->session->flashdata('success'); ?>

		            </div><?php } 

		        if($this->session->flashdata('delete')!='')

		        { ?>

		            <div class="alert alert-danger">

		                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>

		                <?php echo $this->session->flashdata('delete'); ?>

		            </div><?php } 

		        ?>

			<div class="row">

				<?php if(isset($footer_information)){?>

					<div class="col-md-12">

						<form method="post" action='<?php echo base_url();?>updateFooterSettings/<?php echo $footer_information[0]->id?>' enctype="multipart/form-data">

						<div class="form-group row">

						    <div class="col-md-12"> 

								<img src="<?php echo base_url();?><?php echo $footer_information[0]->logo;?>" style="width: 200px" class="img-thumbnail">

							</div>

						</div>

						<div class="form-group row">

						    <div class="col-md-6"> 

						      <label class="control-label" for="description">Footer Logo</label>

						      <input type="file" class="form-control" name="logo" value="<?php echo $footer_information[0]->logo;?>">

						    </div>

						    <div class="col-md-6"> 

						      <label class="control-label" for="description">Footer Google Map</label>

						      <input type="url" class="form-control" name="google_map" value="<?php echo $footer_information[0]->google_map;?>">

						    </div>

						</div>	

						<div class="form-group row">

						    <div class="col-md-6"> 

						      <label class="control-label" for="description">Footer Email</label>

						      <input type="email" class="form-control" name="email" value="<?php echo $footer_information[0]->email;?>">

						       <?php echo form_error('email', '<div class="error">', '</div>');?>

						    </div>

						    <div class="col-md-6"> 

						      <label class="control-label" for="description">Footer Mobile Number</label>

						      <input type="number" class="form-control" name="mobile" value="<?php echo $footer_information[0]->mobile;?>">

						      <?php echo form_error('mobile', '<div class="error">', '</div>');?>

						    </div>

						</div>

						<div class="form-group row">

							<div class="col-md-6"> 

						    <label class="control-label" for="heading">Footer Copy Rights Heading</label>

						      <input type="tetx" class="form-control" name="copy_rights" value="<?php echo $footer_information[0]->copy_rights;?>">

						      <?php echo form_error('copy_rights', '<div class="error">', '</div>');?>

						    </div>

						    <div class="col-md-6"> 

						    	<label class="control-label" for="description">Developer Company Name</label>

						      <input type="text" class="form-control" name="developer_company" value="<?php echo $footer_information[0]->developer_company;?>" readonly="readonly">

						      <?php echo form_error('developer_company', '<div class="error">', '</div>');?>

						    </div>

					    </div>

					    <div class="form-group row">

							<div class="col-md-6"> 

						    <label class="control-label" for="heading">Developer Company Website</label>

						      <input type="url" class="form-control" name="developer_url" value="<?php echo $footer_information[0]->developer_url;?>">

						      <?php echo form_error('developer_url', '<div class="error">', '</div>');?>

						    </div>

						    <div class="col-md-6"> 

						    	<label class="control-label" for="description">Pincode</label>

						      <input type="number" class="form-control" name="pincode" value="<?php echo $footer_information[0]->pincode;?>">

						      <?php echo form_error('pincode', '<div class="error">', '</div>');?>

						    </div>

					    </div>

					    <div class="form-group row">

							<div class="col-md-12"> 

						    <label class="control-label" for="heading">Footer Address</label>

						      <textarea class="form-control" rows="4" name="address"><?php echo $footer_information[0]->address;?></textarea>

						      <?php echo form_error('address', '<div class="error">', '</div>');?>

						    </div>

					    </div>

						<div class="form-group">

						    <div class="col-md-12"> 

						      <input type="hidden" name="id" value="<?php echo $footer_information[0]->id;?>">

						      <input type="hidden" name="added_image" value="<?php echo $footer_information[0]->logo;?>">

						      

						      <input type="submit" class="btn btn-primary" value="Update Footer Setting">

						    </div>

						</div>

					</form>

				</div>

				<div class="col-md-4">

					

				</div>

			<?php }?>

			</div>

		</div>

		<!-- /.box-header -->

		<div class="box-body">

		

		</div>

	</div>

</div>



<?php include('footer.php'); ?>

