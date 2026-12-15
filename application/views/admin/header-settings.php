<?php include('header.php'); ?>
<style>
.social_media{
    background: beige;
    padding: 10px 5px;
}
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
			<li class="breadcrumb-item active">Manage Website Setting</li>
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
				<?php if(isset($header_setting)){?>
					<div class="col-md-12">
						<form method="post" action='<?php echo base_url();?>updateHeaderInformation/<?php echo $header_setting[0]->id?>' enctype="multipart/form-data">	
						<div class="form-group row">
						    <div class="col-md-12"> 
								<img src="<?php echo base_url();?><?php echo $header_setting[0]->logo;?>" style="width: 200px" class="img-thumbnail">
							</div>
						</div>
						<div class="form-group row">
						    <div class="col-md-6"> 
						      <label class="control-label" for="description">Header Logo</label>
						      <input type="file" class="form-control" name="logo" value="<?php echo $header_setting[0]->logo;?>">
						    </div>
						    <div class="col-md-6"> 
						      <label class="control-label" for="description">Header Email</label>
						      <input type="email" class="form-control" name="email" value="<?php echo $header_setting[0]->email;?>">
						    </div>
						</div>
						<div class="form-group row">
							<div class="col-md-6"> 
						    <label class="control-label" for="heading">Header Mobile Number</label>
						      <input type="number" class="form-control" name="mobileNumber" value="<?php echo $header_setting[0]->mobileNumber;?>" min_length="10" max_length="10">
						    </div>
						    <div class="col-md-6"> 
						    	<label class="control-label" for="description">Header Helpline Number</label>
						      <input type="number" class="form-control" name="helplineNumber" value="<?php echo $header_setting[0]->helplineNumber;?>">
						    </div>
					    </div>
					    <h5 class="social_media">Social Media Settings</h5>
					    <div class="form-group row">
							<div class="col-md-6"> 
						    	<label class="control-label" for="heading">Facebook</label>
						      	<input type="url" class="form-control" name="facebook" value="<?php echo $header_setting[0]->facebook;?>">
						    </div>
						    <div class="col-md-6"> 
						    	<label class="control-label" for="description">Twitter</label>
						      	<input type="url" class="form-control" name="twitter" value="<?php echo $header_setting[0]->twitter;?>">
						    </div>
					    </div>
					    <div class="form-group row">
							<div class="col-md-6"> 
						    	<label class="control-label" for="heading">Instagram</label>
						      	<input type="url" class="form-control" name="instagram" value="<?php echo $header_setting[0]->instagram;?>">
						    </div>
						    <div class="col-md-6"> 
						    	<label class="control-label" for="description">Googgle Plus</label>
						      	<input type="url" class="form-control" name="gplus" value="<?php echo $header_setting[0]->gplus;?>">
						    </div>
					    </div>
					    <div class="form-group row">
							<div class="col-md-6"> 
						    	<label class="control-label" for="heading">LinkedIn</label>
						      	<input type="url" class="form-control" name="linkedin" value="<?php echo $header_setting[0]->linkedin;?>">
						    </div>
						    <div class="col-md-6"> 
						    	<label class="control-label" for="description">Youtube</label>
						      	<input type="url" class="form-control" name="youtube" value="<?php echo $header_setting[0]->youtube;?>">
						    </div>
					    </div>
					    
						<div class="form-group">
						    <div class="col-md-12"> 
						      <input type="hidden" name="added_image" value="<?php echo $header_setting[0]->logo;?>">
						      <input type="hidden" name="id" value="<?php echo $header_setting[0]->id;?>">
						      <input type="submit" class="btn btn-primary" value="Update Header Setting">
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
