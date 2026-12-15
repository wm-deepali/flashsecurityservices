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
			<li class="breadcrumb-item active">Manage Counter Setting</li>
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
				<?php if(isset($counter)){?>
					<div class="col-md-12">
						<form method="post" action='<?php echo base_url();?>updateCounter/<?php echo $counter[0]->id?>' enctype="multipart/form-data">	
						<div class="form-group row">
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Icon</label>
						      <input type="text" class="form-control" name="counter_icon1" value="<?php echo $counter[0]->counter_icon1;?>">
						       <?php echo form_error('counter_icon1', '<div class="error">', '</div>');?>
						    </div>
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Number</label>
						      <input type="number" class="text-capitalize form-control" name="counter_number1" value="<?php echo $counter[0]->counter_number1;?>">
						      <?php echo form_error('counter_number1', '<div class="error">', '</div>');?>
						    </div>
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Heading</label>
						      <input type="text" class="text-capitalize form-control" name="counter_heading1" value="<?php echo $counter[0]->counter_heading1;?>">
						      <?php echo form_error('counter_heading1', '<div class="error">', '</div>');?>
						    </div>
						</div>

						<div class="form-group row">
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Icon</label>
						      <input type="text" class="form-control" name="counter_icon2" value="<?php echo $counter[0]->counter_icon2;?>">
						       <?php echo form_error('counter_icon2', '<div class="error">', '</div>');?>
						    </div>
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Number</label>
						      <input type="number" class="text-capitalize form-control" name="counter_number2" value="<?php echo $counter[0]->counter_number2;?>">
						      <?php echo form_error('counter_number2', '<div class="error">', '</div>');?>
						    </div>
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Heading</label>
						      <input type="text" class="text-capitalize form-control" name="counter_heading2" value="<?php echo $counter[0]->counter_heading2;?>">
						      <?php echo form_error('counter_heading2', '<div class="error">', '</div>');?>
						    </div>
						</div>
						<div class="form-group row">
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Icon</label>
						      <input type="text" class="form-control" name="counter_icon3" value="<?php echo $counter[0]->counter_icon3;?>">
						       <?php echo form_error('counter_icon3', '<div class="error">', '</div>');?>
						    </div>
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Number</label>
						      <input type="number" class="text-capitalize form-control" name="counter_number3" value="<?php echo $counter[0]->counter_number3;?>">
						      <?php echo form_error('counter_number3', '<div class="error">', '</div>');?>
						    </div>
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Heading</label>
						      <input type="text" class="text-capitalize form-control" name="counter_heading3" value="<?php echo $counter[0]->counter_heading3;?>">
						      <?php echo form_error('counter_heading3', '<div class="error">', '</div>');?>
						    </div>
						</div>
						<div class="form-group row">
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Icon</label>
						      <input type="text" class="form-control" name="counter_icon4" value="<?php echo $counter[0]->counter_icon4;?>">
						       <?php echo form_error('counter_icon4', '<div class="error">', '</div>');?>
						    </div>
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Number</label>
						      <input type="number" class="text-capitalize form-control" name="counter_number4" value="<?php echo $counter[0]->counter_number4;?>">
						      <?php echo form_error('counter_number4', '<div class="error">', '</div>');?>
						    </div>
						    <div class="col-md-4"> 
						      <label class="control-label" for="description">Counter Heading</label>
						      <input type="text" class="text-capitalize form-control" name="counter_heading4" value="<?php echo $counter[0]->counter_heading4;?>">
						      <?php echo form_error('counter_heading4', '<div class="error">', '</div>');?>
						    </div>
						</div>
						<div class="form-group">
						    <div class="col-md-12"> 
						      <input type="hidden" name="id" value="<?php echo $counter[0]->id;?>">
						      <input type="submit" class="btn btn-primary" value="Update Counter Setting">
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
