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
</style>
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Profile Setting
		</h1>
	
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a>
			</li>
			<li class="breadcrumb-item"><i class="fa fa-files-o"></i> Profile Settings</li>
			<li class="breadcrumb-item active">Profile</li>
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
			<div class="container">
				<form class="form-horizontal" method="post" action="<?php echo base_url();?>update-profile/<?php echo $profile_setting[0]->id;?>" enctype="multipart/form-data">
					<div class="row">
						<div class="col-sm-4">
							<h5>Name<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="text" class="form-control" name="name" value="<?=$profile_setting[0]->name?>">
							</div>
							<h5>Email<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="email" class="form-control" name="email" value="<?=$profile_setting[0]->username?>">
							</div>
							<h5>Mobile<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="text" class="form-control" name="mobile" value="<?=$profile_setting[0]->mobile?>">
							</div>
							<h5>Profile Picture<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="file" class="form-control" name="image" >
							</div>
						</div>
						<div class="col-sm-3">
							<img src="<?php echo base_url()?><?=$profile_setting[0]->image_thumb?>" class="img img-thumbnail">
						</div>
						<div class="col-sm-12">
							<h5></h5>
							<div class="controls">
								<input type="hidden" name="id" value="<?=$profile_setting[0]->id?>">
								<input type="hidden" name="added_image" value="<?=$profile_setting[0]->image?>">
								<input type="hidden" name="added_thumbnail" value="<?=$profile_setting[0]->image_thumb?>">
								<input type="submit" name="submit" value="Update Profile" class="btn btn-info">
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<?php include('footer.php'); ?>