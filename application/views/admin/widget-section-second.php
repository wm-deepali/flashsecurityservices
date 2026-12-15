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
			<li class="breadcrumb-item active">Manage Widget Setting</li>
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
				<?php if(isset($widget_section_second)){?>
					<div class="col-md-8">
						<form method="post" action='<?php echo base_url();?>update_widget_section_second' enctype="multipart/form-data">	
						
						<div class="form-group row">
						    <div class="col-md-6">
						    	<label class="control-label" for="heading">Heading</label>
						      	<input type="text" class="form-control" name="heading" value="<?php echo $widget_section_second[0]->heading;?>">
						    </div>
						     <div class="col-md-6">
						     <label class="control-label" for="heading">Heading 2</label> 
						      	<input type="text" class="form-control" name="heading_2" value="<?php echo $widget_section_second[0]->heading_2;?>">
						    </div>
						</div>
						<div class="form-group row">
						    <div class="col-md-6">
						    	<label class="control-label" for="heading">Button Heading</label>
						      	<input type="text" class="form-control" name="button_title" value="<?php echo $widget_section_second[0]->button_title;?>">
						    </div>
						     <div class="col-md-6">
						     <label class="control-label" for="heading">Related URL Link</label> 
						      	<input type="url" class="form-control" name="button_url" value="<?php echo $widget_section_second[0]->button_url;?>">
						    </div>
						</div>
						<div class="form-group row">
						    <div class="col-md-6">
						    	<label class="control-label" for="heading">Button Heading</label>
						      	<input type="text" class="form-control" name="video_tour_title" value="<?php echo $widget_section_second[0]->video_tour_title;?>">
						    </div>
						     <div class="col-md-6"> 
						     	<label class="control-label" for="heading">Related URL Link</label>
						      	<input type="url" class="form-control" name="tour_link" value="<?php echo $widget_section_second[0]->tour_link;?>">
						    </div>
						</div>
						
						<div class="form-group row">
							<div class="col-md-12"> 
							    <label class="control-label" for="heading">Description</label>
							      <textarea class="form-control" rows="4" name="description"><?php echo $widget_section_second[0]->description;?></textarea>
						    </div>
					    </div>
					    <div class="form-group row">
							<div class="col-md-12"> 
							    <label class="control-label" for="heading">Upload Display Picture</label>
							      <input type="file" class="form-control" name="image">
						    </div>
					    </div>
						<div class="form-group">
						    <div class="col-md-12"> 
						      <input type="hidden" name="id" value="<?php echo $widget_section_second[0]->id;?>">
						      <input type="hidden" name="added_image" value="<?php echo $widget_section_second[0]->image;?>">
						      <input type="hidden" name="added_thumbnail" value="<?php echo $widget_section_second[0]->thumbnail;?>">
						      <input type="submit" class="btn btn-primary" value="Save Changes">
						    </div>
						</div>
					</form>
				</div>
				<div class="col-md-4">
					<img src="<?=base_url()?><?=$widget_section_second[0]->thumbnail?>" style="width: 100%">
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
