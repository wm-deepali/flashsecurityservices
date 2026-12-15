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
			<li class="breadcrumb-item active">Events Management</li>
		</ol>
	</section>
	<br>
			  
	<div class="box">

		<div class="box-header">
			<h3 class="box-title">Events Management</h3>
			<h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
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
			<button class="btn btn-primary pull-right" type="button" data-target="#add_events" data-toggle="modal">Add Events </button>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<div class="table-rs">
				<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
					<thead>
						<tr>
							<th>Sr. No.</th>
							<th>Category Name</th>
							<th>Gallery Description</th>
							<th>Gallery Image</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
					<?php 
						$i = 1;
					     if(!empty($events)){
						foreach($events as $row){ ?>
						<tr>
							<td><?php echo $i;?></td>
							<td><?php echo $row->title;?></td>
							<td><?php echo substr($row->text, 0,60);?> 
							<a href="#view" data-target="#view<?php echo $row->id;?>" data-toggle="modal" title="Edit Events">... More</a></td>
							<td><img src="<?php echo base_url().$row->image;?>" style="width: 100px;"></td>
							<td>
								<ul class="actions">
									<li><a href="#edit_gallery" data-target="#<?php echo $row->id;?>" data-toggle="modal" title="Edit Events"><i class="fa fa-edit" aria-hidden="true"></i></a></li>
									
									<li><a href="#view" data-target="#view<?php echo $row->id;?>" data-toggle="modal" title="Edit Events"><i class="fa fa-eye" aria-hidden="true"></i></a></li>

									<li>
									<?php if($row->status=='active'){?>
										<a href="<?=base_url()?>blockEvents/<?=$row->id?>" title="Block Events"><i class="fa fa-unlock" aria-hidden="true"></i></a>
									<?php }else{?>
										<a href="<?=base_url()?>activeEvents/<?=$row->id?>" title="Active Events"><i class="fa fa-lock" aria-hidden="true"></i></a>
									<?php }?>
									</li>

									<li><a href="<?php echo base_url('deleteEvents/'.$row->id);?>" onclick="return confirm('Are you sure?')" title="Delete Events"><i class="fa fa-trash" aria-hidden="true"></i></a>
									</li>
								</ul>
							</td>
						</tr>
<div id="view<?php echo $row->id;?>" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-body">
				<div class="form-group">
					<div class="row">
						<div class="col-sm-12">
							<img src="<?=base_url()?><?=$row->image?>" style="width: 100%">
							<h3><?=$row->title?></h3>
							<p><i class="fa fa-calendar"></i> <?=$row->event_date?>  &nbsp;&nbsp;&nbsp;&nbsp; <b>Place</b> : <?=$row->location?></p>
							<p><?=$row->text?></p>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer text-right">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>
						<!----update Slider start from here----->
						<div id="<?php echo $row->id;?>" class="modal fade" role="dialog">
							<form method="post" action="<?php echo base_url('updateEvents/'.$row->id);?>" enctype="multipart/form-data">
							<div class="modal-dialog modal-lg">
								<!-- Modal content-->
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h4 class="modal-title">Edit Category</h4>
									</div>
									<div class="modal-body">
										<div class="form-group">
											<div class="row">
												<div class="col-sm-12">
													<h5>Events Title<span class="text-danger">*</span></h5>
													<div class="controls">
														<input type="text" name="title" class="form-control" value="<?php echo $row->title;?>">
													</div>
												</div>
											</div>
										</div>
										<div class="form-group">
										<div class="row">
											<div class="col-sm-12">
												<h5>Events Date<span class="text-danger">*</span></h5>
												<div class="controls">
													<input type="date" name="event_date" class="form-control" value="<?php echo $row->event_date;?>">
												</div>
											</div>
										</div>
										</div>
										<div class="form-group">
											<div class="row">
												<div class="col-sm-12">
													<h5>Events Location<span class="text-danger">*</span></h5>
													<div class="controls">
														<input type="text" name="location" class="form-control" value="<?php echo $row->location;?>">
													</div>
												</div>
											</div>
										</div>
										<div class="form-group">
											<div class="row">
												<div class="col-sm-12">
													<h5>Events Description<span class="text-danger">*</span></h5>
													<div class="controls">
														<textarea type="text" name="description" class="form-control"><?php echo $row->text;?></textarea>
													</div>
												</div>
												
											
											</div>
										</div>

										<div class="form-group">
											<div class="row">
												<div class="col-sm-12">
													<h5>Events Images<span class="text-danger">*</span></h5>
													<div class="controls">
														<input type="file" name="event" class="form-control" value="<?php echo $row->image;?>">
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="modal-footer text-right">
										<input type="hidden" name="added_image" value="<?php echo $row->image;?>">
										 <input type="hidden" name="id" value="<?php echo $row->id;?>">
										<button type="submit" class="btn btn-lg btn-info">Update Events</button>
										<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
									</div>

								</div>
							</div>
						</form>
						</div>

					<?php $i++; }} ?>
					</tbody>
				</table>
			</div>

		</div>
		<!-- /.box-body -->
	</div>
</div>

<div id="add_events" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">

		<!-- Modal content-->
		<form method="post" action="<?php echo base_url();?>AddNewEvents" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Add Events</h4>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Events Title<span class="text-danger">*</span></h5>
								<div class="controls">
									<input type="text" name="title" class="form-control" placeholder="Enter Gevents Tilte here!"required="required">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Events Date<span class="text-danger">*</span></h5>
								<div class="controls">
									<input type="date" name="event_date" class="form-control" placeholder="Enter Events Description" required="required">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Events Location<span class="text-danger">*</span></h5>
								<div class="controls">
									<input type="text" name="location" class="form-control" placeholder="Enter Events Description"required="required">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Events Description<span class="text-danger">*</span></h5>
								<div class="controls">
									<textarea name="description" class="form-control" placeholder="Enter Events Description"required="required"></textarea>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Upload image<span class="text-danger">*</span></h5>
								<div class="controls">
									<input type="file" name="event" class="form-control" required="required">
								</div>
							</div>
						</div>
					</div>
				    </div>
				<div class="modal-footer text-right">
					<button type="submit" class="btn btn-lg btn-info">Add Events</button>
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
	    </form>
	</div>
</div>
<?php include('footer.php'); ?>
