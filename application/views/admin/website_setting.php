<?php include('header.php'); ?>
<style type="text/css">
	.block_op label{
		line-height: 18px;
    	font-size: 16px;
    	font-weight: 400;
    }
    .block_op {padding-top: 10px;}
</style>
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Website Setting
		</h1>
	
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a>
			</li>
			<li class="breadcrumb-item"><i class="fa fa-files-o"></i> Website Setting</li>
			<li class="breadcrumb-item active">Website Setting</li>
		</ol>
	</section> 
	<div class="box">
		<div class="box-header">
<?php if((validation_errors())){?>
<div class="alert">
<div class="alert alert-danger alert-dismissible" role="alert">
<button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">×</span>
</button>
<?php echo validation_errors(); ?>
</div>
</div>
<?php }?>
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
	<div class="container">
		<form class="form-horizontal" method="post" action="<?php echo base_url();?>updateWebsiteSetting" enctype="multipart/form-data">
			<div class="row">
				<div class="col-sm-4">
					<h5>Mobile<span class="text-danger">*</h5>
					<div class="controls">
						<input type="text" class="form-control" name="mobile" value="<?=$web_setting[0]->mobile?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Mobile(Optional)<span class="text-danger">*</h5>
					<div class="controls">
						<input type="text" class="form-control" name="phone" value="<?=$web_setting[0]->phone?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Email <span class="text-danger">*</h5>
					<div class="controls">
						<input type="Email" class="form-control" name="email" value="<?=$web_setting[0]->email?>">
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-8">
					<h5>Address <span class="text-danger">*</h5>
					<div class="controls">
						<textarea class="form-control" rows="6" name="address"><?=$web_setting[0]->address?></textarea>
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Logo <span class="text-danger">*</h5>
					<div class="controls">
						<input type="file" class="form-control" name="logo">
						<img src="<?=base_url()?><?=$web_setting[0]->logo_thumb?>">
					</div>
				</div>
				<hr>
				<div class="col-sm-4">
					<h5>Facebook <span class="text-danger">*</h5>
					<div class="controls">
						<input type="url" class="form-control" name="fb" value="<?=$web_setting[0]->fb?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Google Plus <span class="text-danger">*</h5>
					<div class="controls">
						<input type="url" class="form-control" name="gp" value="<?=$web_setting[0]->gp?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Twitter <span class="text-danger">*</h5>
					<div class="controls">
						<input type="url" class="form-control" name="tw" value="<?=$web_setting[0]->tw?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Linkedin <span class="text-danger">*</h5>
					<div class="controls">
						<input type="url" class="form-control" name="ld" value="<?=$web_setting[0]->ld?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>RSS Feed <span class="text-danger">*</h5>
					<div class="controls">
						<input type="url" class="form-control" name="rss" value="<?=$web_setting[0]->rss?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Instagram <span class="text-danger">*</h5>
					<div class="controls">
						<input type="url" class="form-control" name="insta" value="<?=$web_setting[0]->insta?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Footer <span class="text-danger">*</h5>
					<div class="controls">
						<input type="text" class="form-control" name="footer" value="<?=$web_setting[0]->footer?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Developer Website <span class="text-danger">*</h5>
					<div class="controls">
						<input type="url" class="form-control"  name="developer_url" value="<?=$web_setting[0]->developer_url?>">
					</div>
				</div>
				<div class="col-sm-4">
					<h5>Developer Website <span class="text-danger">*</h5>
					<div class="controls">
						<input type="text" class="form-control"  name="developer_company" value="<?=$web_setting[0]->developer_company?>">
					</div>
				</div>
				<div class="col-sm-12" style="padding: 50px 14px; text-align: center">
					<input type="hidden" name="id" value="<?=$web_setting[0]->id?>">
					<input type="hidden" name="added_logo" value="<?=$web_setting[0]->logo?>">
					<input type="hidden" name="added_thumb" value="<?=$web_setting[0]->logo_thumb?>">
					<input type="submit" name="submit" value="Save Changes" class="btn btn-info">
				</div>
			</div>
		</form>
	</div>
<?php include('footer.php'); ?>