<?php include('header.php'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			General Settings
		</h1>
	
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a>
			</li>
			<li class="breadcrumb-item"><i class="fa fa-files-o"></i> General Settings</li>
			<li class="breadcrumb-item active">Facilities Management</li>
		</ol>
	</section>
	<br>
			  
	<div class="box">

		<div class="box-header">
			<h3 class="box-title">Facilities Management</h3>
			<form method="post" action="<?=base_url()?>update-common-data">
			<h6 class="box-subtitle">
			</h6>
			<div class="form-group">
				<div class="row">
					<div class="col-sm-8">
						<h5>Short Description<span class="text-danger">*</span></h5>
						<div class="controls">
							<textarea class="form-control" rows="6" name="description"><?=$short_description[0]->description?></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="form-group">
				<div class="row">
					<div class="col-sm-8">
							<h5>Do you want to Publish ? &nbsp;
							<select name="publish">
								<option value="active" <?php if($short_description[0]->status=='active') echo 'selected';?>>Yes</option>
								<option value="block" <?php if($short_description[0]->status=='block') echo 'selected';?>>No</option>
							</select>
						</h5>
					</div>
				</div>
			</div>
			<div class="form-group">
				<div class="row">
					<div class="col-sm-8">
						<input type="hidden" name="id" value="<?=$short_description[0]->id?>">
						<button type="submit" class="btn btn-lg btn-info">Save Changes</button>
					</div>
				</div>
			</div>
			</form>
			<hr>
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
			<button class="btn btn-primary pull-right" type="button" data-target="#add_facilities" data-toggle="modal">Add Facilities </button>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<div class="table-rs">
				<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
					<thead>
						<tr>
							<th>Sr. No.</th>
							<th>Heading</th>
							<th>Description</th>
							<th>Image</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
					<?php 
						$i = 1;
					     if(!empty($facilities)){
						foreach($facilities as $row){ ?>
						<tr>
							<td><?php echo $i;?></td>
							<td><?php echo $row->title;?></td>
							<td><?php echo $row->description;?></td>
							<td><img src="<?php echo base_url().$row->image;?>" style="width: 100px;"></td>
							<td><?php echo $row->status;?></td>
							<td>
								<ul class="actions">
									<li><a href="#edit_gallery" data-target="#<?php echo $row->id;?>" data-toggle="modal" title="Edit Facilities"><i class="fa fa-edit" aria-hidden="true"></i></a></li>
									<li>
									<?php if($row->status=='active'){?>
										<a href="<?=base_url()?>blockFacilities/<?=$row->id?>" title="Block Facilities"><i class="fa fa-unlock" aria-hidden="true"></i></a>
									<?php }else{?>
										<a href="<?=base_url()?>activeFacilities/<?=$row->id?>" title="Active Facilities"><i class="fa fa-lock" aria-hidden="true"></i></a>
									<?php }?>
									</li>
									<li><a href="<?php echo base_url('deleteFacilities/'.$row->id);?>" onclick="return confirm('Kya dikkat hai isme, Sah to hai?')" title="Delete Events"><i class="fa fa-trash" aria-hidden="true"></i></a>
									</li>
								</ul>
							</td>
						</tr>
						<!----update Slider start from here----->
						<div id="<?php echo $row->id;?>" class="modal fade" role="dialog">
							<form method="post" action="<?php echo base_url('updateFacilities/'.$row->id);?>" enctype="multipart/form-data">
							<div class="modal-dialog">
								<!-- Modal content-->
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h4 class="modal-title">Edit Facilities</h4>
									</div>
									<div class="modal-body">
										<div class="form-group">
											<div class="row">
												<div class="col-sm-12">
													<h5>Heading<span class="text-danger">*</span></h5>
													<div class="controls">
														<input type="text" name="heading" class="form-control" value="<?php echo $row->title;?>">
													</div>
												</div>
											</div>
										</div>
										
										<div class="form-group">
											<div class="row">
												<div class="col-sm-12">
													<h5>Description<span class="text-danger">*</span></h5>
													<div class="controls">
														<textarea type="text" name="description" class="form-control" rows="4"><?php echo $row->description;?></textarea>
													</div>
												</div>
												
											
											</div>
										</div>

										<div class="form-group">
											<div class="row">
												<div class="col-sm-12">
													<h5>Icon Images<span class="text-danger">*</span></h5>
													<div class="controls">
														<input type="file" name="image" class="form-control">
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="modal-footer text-right">
										<input type="hidden" name="added_image" value="<?php echo $row->image;?>">
										 <input type="hidden" name="id" value="<?php echo $row->id;?>">
										<button type="submit" class="btn btn-lg btn-info">Save Changes</button>
										<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
									</div>

								</div>
							</div>
						</form>
						</div>

						<!----update Slider end here---->

					<?php $i++; }} ?>
					</tbody>
				</table>
			</div>

		</div>
		<!-- /.box-body -->
	</div>
</div>

<div id="add_facilities" class="modal fade" role="dialog">
	<div class="modal-dialog">

		<!-- Modal content-->
		<form method="post" action="<?=base_url()?>AddFacilities" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Add Facilities</h4>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Heading<span class="text-danger">*</span></h5>
								<div class="controls">
									<input type="text" name="heading" class="form-control" placeholder="Enter Heading  here!"required="required">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Description<span class="text-danger">*</span></h5>
								<div class="controls">
									<textarea name="description" class="form-control" placeholder="Enter Message"required="required"></textarea>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Icon image<span class="text-danger">*</span></h5>
								<div class="controls">
									<input type="file" name="image" class="form-control" required="required">
								</div>
							</div>
						</div>
					</div>
				    </div>
				<div class="modal-footer text-right">
					<button type="submit" class="btn btn-lg btn-info">Add Facilities</button>
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
	    </form>
	</div>
</div>
<?php include('footer.php'); ?>
