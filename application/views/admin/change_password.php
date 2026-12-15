<?php include('header.php'); ?>
<style type="text/css">
	.block_op label{
		line-height: 18px;
    	font-size: 16px;
    	font-weight: 400;
    }
    .block_op {padding-top: 10px;}
    .img{
    height: 260px;
    margin-top: 40px;
}
.box {
    position: relative;
    border-top: 0;
    margin-bottom: 20px;
    width: 100%;
    background: #ecf0f5;
    webkit-box-shadow:none;
    -moz-box-shadow: 0 3px 5px rgba(0, 0, 0, .2);
    box-shadow:none;
    border-radius: 0;
    padding: 5px;
}
.change-password{
    background: #fff;
    padding: 22px 20px;
}
</style>
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Change Password Setting
		</h1>
	
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a>
			</li>
			<li class="breadcrumb-item"><i class="fa fa-files-o"></i> Change Password Settings</li>
			<li class="breadcrumb-item active">Change Password</li>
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
if($this->session->flashdata('error')!=''){ ?><div class="alert alert-danger alert-dismissible">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<?php echo $this->session->flashdata('error'); ?>
</div><?php } 
if($this->session->flashdata('deactivate')!=''){?>
<div class="alert alert-danger alert-dismissible">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<?php echo $this->session->flashdata('deactivate'); ?>
</div><?php } if($this->session->flashdata('success')!=''){ ?>
<div class="alert alert-success">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<?php echo $this->session->flashdata('success'); ?>
</div><?php } 
if($this->session->flashdata('delete')!=''){ ?>
<div class="alert alert-danger">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<?php echo $this->session->flashdata('delete'); ?>
</div><?php } 
?>
			<div class="container">
				<div class="row">
					<div class="col-sm-4 change-password">
						<form class="form-horizontal" method="post" action="<?php echo base_url();?>update-password/<?php echo $old_password[0]->id;?>" enctype="multipart/form-data">
							<h5>Old Password<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="password" class="form-control" name="current_pass" placeholder="Enter Current Password">
							</div>
							<h5>New Password<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="password" class="form-control" name="pass" placeholder="Enter New Password">
							</div>
							<h5>Confirm New Password<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="password" class="form-control" name="cpass" placeholder="Enter Confirm New Password">
							</div>
							<h5></h5>
							<div class="controls">
								<input type="hidden" name="id" value="<?=$old_password[0]->id?>">
								<input type="hidden" name="old_pass" value="<?=$old_password[0]->password?>">
								<input type="submit" name="submit" value="Update Password" class="btn btn-info">
							</div>
						</form>
						
							
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include('footer.php'); ?>