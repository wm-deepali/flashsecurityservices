<?php include('header.php'); ?>
<style type="text/css">
	.part-2 {
    padding-top: 8px;
    padding-left: 30px;
}
.error {
    color: salmon;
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
			<li class="breadcrumb-item active">Manage About Us</li>
		</ol>
	</section>
	<br>
			  
	<div class="box">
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
		<div class="box-header">
			<div class="row">
				<?php if(isset($about_sti)){ ?>
					<div class="col-md-8">
						<form method="post" action="<?=base_url();?>updateAboutUs" enctype="multipart/form-data">	
						<div class="form-group">
						    <label class="control-label col-md-2" for="heading">Heading</label>
						    <div class="col-md-12"> 
						      <input type="text" class="text-capitalize form-control" name="heading_1" value="<?php echo $about_sti[0]->heading_1;?>">
						      <?php echo form_error('heading_1', '<div class="error">', '</div>');?>
						    </div>
						</div>
						<div class="form-group">
						    <label class="control-label col-md-12" for="heading">Main Heading</label>
						    <div class="col-md-12"> 
						      <input type="text" class="text-capitalize form-control" name="heading_2" value="<?php echo $about_sti[0]->heading_2;?>">
						      <?php echo form_error('heading_2', '<div class="error">', '</div>');?>
						    </div>
						</div>
						<div class="form-group">
						    <label class="control-label col-md-2" for="description">Description</label>
						    <div class="col-md-12"> 
						      <textarea class="ckeditor" id="editor1" name="description" style="height: 220px"><?php echo $about_sti[0]->Description;?></textarea>
						      <?php echo form_error('description', '<div class="error">', '</div>');?>
						    </div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
								    <label class="control-label col-md-12" for="title">Image</label>
								    <div class="col-md-12"> 
								      <input type="file" class="text-capitalize form-control" name="image">
								    </div>
							    </div>
							</div>
						</div>
						
						<div class="form-group">
						    <div class="col-md-12"> 
						    	<input type="hidden" name="id" value="<?php echo $about_sti[0]->id;?>">
						      <input type="hidden" name="added_image" value="<?php echo $about_sti[0]->image;?>">
						      <input type="submit" class="btn btn-primary" value="Update About Us">
						    </div>
						</div>
					</form>
				</div>
				<div class="col-md-4">
					<img src="<?php echo base_url();?><?php echo $about_sti[0]->image;?>" style="width: 100%">
					<p class="text-center">Picture</p>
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
