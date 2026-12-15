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
				<?php if(isset($widget_section_one)){?>
					<div class="col-md-12">
						<form method="post" action='<?php echo base_url();?>update_widget_section_first' enctype="multipart/form-data">	
						<div class="form-group row">
						    <div class="col-md-4"> 
								<img src="<?php echo base_url();?><?php echo $widget_section_one[0]->image_1;?>" style="width: 200px" class="img-thumbnail">
							</div>
							<div class="col-md-4"> 
								<img src="<?php echo base_url();?><?php echo $widget_section_one[0]->image_2;?>" style="width: 200px" class="img-thumbnail">
							</div>
							<div class="col-md-4"> 
								<img src="<?php echo base_url();?><?php echo $widget_section_one[0]->image_3;?>" style="width: 200px" class="img-thumbnail">
							</div>
						</div>
						<div class="form-group row">
						    <div class="col-md-4">
						      	<input type="file" class="form-control" name="image_1" value="<?php echo $widget_section_one[0]->image_1;?>">
						    </div>
						     <div class="col-md-4"> 
						      	<input type="file" class="form-control" name="image_2" value="<?php echo $widget_section_one[0]->image_2;?>">
						    </div>
						     <div class="col-md-4"> 
						      	<input type="file" class="form-control" name="image_3" value="<?php echo $widget_section_one[0]->image_3;?>">
						    </div>
						</div>
						<div class="form-group row">
						    <div class="col-md-4">
						      	<input type="text" class="form-control" name="title_1" value="<?php echo $widget_section_one[0]->title_1;?>" placeholder="Please Enter Title or campus name">
						    </div>
						     <div class="col-md-4"> 
						      	<input type="text" class="form-control" name="title_2" value="<?php echo $widget_section_one[0]->title_2;?>" placeholder="Please Enter Title or campus name">
						    </div>
						     <div class="col-md-4"> 
						      	<input type="text" class="form-control" name="title_3" value="<?php echo $widget_section_one[0]->title_3;?>" placeholder="Please Enter Title or campus name">
						    </div>
						</div>
						<div class="form-group row">
						    <div class="col-md-4">
						      	<input type="text" class="form-control" name="location_1" value="<?php echo $widget_section_one[0]->location_1;?>" placeholder="Please Enter Location">
						    </div>
						     <div class="col-md-4"> 
						      	<input type="text" class="form-control" name="location_2" value="<?php echo $widget_section_one[0]->location_2;?>" placeholder="Please Enter Location">
						    </div>
						     <div class="col-md-4"> 
						      	<input type="text" class="form-control" name="location_3" value="<?php echo $widget_section_one[0]->location_3;?>" placeholder="Please Enter Location">
						    </div>
						</div>
						 <div class="form-group row">
					    	<div class="col-md-12"> 
					    		<label class="control-label" for="heading">Heading</label>
						      	<input type="text" class="form-control" name="heading" value="<?php echo $widget_section_one[0]->heading;?>" placeholder="Please Enter heading">
						    </div>
					    </div>
						<div class="form-group row">
							<div class="col-md-12"> 
							    <label class="control-label" for="heading">Description</label>
							      <textarea class="ckeditor" id="editor1" name="description"><?php echo $widget_section_one[0]->description;?></textarea>
						    </div>
					    </div>
						<div class="form-group">
						    <div class="col-md-12"> 
						      <input type="hidden" name="added_image1" value="<?php echo $widget_section_one[0]->image_1;?>">
						      <input type="hidden" name="added_image2" value="<?php echo $widget_section_one[0]->image_2;?>">
						      <input type="hidden" name="added_image3" value="<?php echo $widget_section_one[0]->image_3;?>">
						      <input type="hidden" name="added_thumbnail1" value="<?php echo $widget_section_one[0]->thumbnail_1;?>">
						      <input type="hidden" name="added_thumbnail2" value="<?php echo $widget_section_one[0]->thumbnail_2;?>">
						      <input type="hidden" name="added_thumbnail3" value="<?php echo $widget_section_one[0]->thumbnail_3;?>">
						      <input type="hidden" name="id" value="<?php echo $widget_section_one[0]->id;?>">
						      <input type="submit" class="btn btn-primary" value="Save Changes">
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
