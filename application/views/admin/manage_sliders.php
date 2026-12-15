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
			<li class="breadcrumb-item active">Slider Management</li>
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
			<h3 class="box-title">Sliders Management</h3>
			<h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
			<!-- Alert message here -->
			<button class="btn btn-primary pull-right" type="button" data-target="#add_slider" data-toggle="modal">Add Slider</button>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<div class="table-rs">
				<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
					<thead>
						<tr>
							<th>Sr. No.</th>
							<th>Slider Title</th>
							<th>Slider Description</th>
							<th>Slide Uppar Image</th>
							<th>Slide Image</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
					<?php 
						$i = 1;
					     if(!empty($slider)){
						foreach($slider as $slide){?>
						<tr>
							<td><?php echo $i;?></td>
							<td><?php echo $slide->title;?></td>
							<td class="truncate"><?php echo $slide->description;?></td>
							<td><img src="<?php echo base_url();?><?php echo $slide->slide_image;?>" width="100">
							</td>
							<td><img src="<?php echo base_url();?><?php echo $slide->slide;?>" width="100">
							</td>
							<td>
								<ul class="actions">
									<li><a href="#edit_slider" data-target="#<?php echo $slide->id;?>" data-toggle="modal" title="Edit Slider"><i class="fa fa-edit" aria-hidden="true"></i></a>
									</li>
									<li>
										<?php if($slide->status=='active'){?>
										<a href="<?=base_url()?>blockslides/<?=$slide->id?>" title="Block Slider"><i class="fa fa-unlock" aria-hidden="true"></i></a>
									<?php }else{?>
										<a href="<?=base_url()?>activeSlides/<?=$slide->id?>" title="Active Slider"><i class="fa fa-lock" aria-hidden="true"></i></a>
									<?php }?>
									</li>
									<li><a href="<?php echo base_url('delete_slides/'.$slide->id);?>" onclick="return confirm('Are you sure?')" title="Delete Slider"><i class="fa fa-trash" aria-hidden="true"></i></a>
									</li> 
								</ul>
							</td>
						</tr>
						<!----update Slider start from here----->
						<div id="<?php echo $slide->id;?>" class="modal fade" role="dialog">
							<form method="post" action="<?php echo base_url('updateSlide/'.$slide->id);?>" enctype="multipart/form-data">
							<div class="modal-dialog modal-lg">
								<!-- Modal content-->
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h4 class="modal-title">Edit Slider</h4>
									</div>
									<div class="modal-body">
											<div class="form-group">
												<div class="row">
													<div class="col-sm-12">
														<h5>Slider Title<span class="text-danger">*</span></h5>
														<div class="controls">
															<input type="text" name="title" class="form-control" value="<?php echo $slide->title;?>">
														</div>
													</div>
													<div class="col-sm-12">
														<h5>Slider Description<span class="text-danger">*</span></h5>
														<div class="controls">
															<textarea class="form-control" name="description" rows="4"><?php echo $slide->description;?></textarea>
														</div>
													</div>
													<div class="col-sm-12">
														<h5>Slider Upper Image<span class="text-danger">*</span></h5>
														<div class="controls">
															<input type="file" name="slide_image" class="form-control">
														</div>
													</div>
													<div class="col-sm-12">
														<h5>Slider Image<span class="text-danger">*</span></h5>
														<div class="controls">
															<input type="file" name="slides" class="form-control">
														</div>
													</div>

												</div>
											</div>
									   </div>
									<div class="modal-footer text-right">
										 <input type="hidden" name="id" value="<?php echo $slide->id;?>">
										 <input type="hidden" name="added_slider" value="<?php echo $slide->slide;?>">
										 <input type="hidden" name="added_thumbnail" value="<?php echo $slide->slide_thumb;?>">
										 <input type="hidden" name="added_slide_image" value="<?php echo $slide->slide_image;?>">
										 <input type="hidden" name="added_slide_thumbnail" value="<?php echo $slide->thumbnail;?>">
										<button type="submit" class="btn btn-lg btn-info">Update Slider</button>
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

<div id="add_slider" class="modal fade" role="dialog">
	<div class="modal-dialog">

		<!-- Modal content-->
		<form method="post" action="<?php echo base_url();?>saveSlide" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Add Slider</h4>
				</div>
				<div class="modal-body">
						<div class="form-group">
							<div class="row">
								<div class="col-sm-12">
									<h5>Slider Title<span class="text-danger">*</span></h5>
									<div class="controls">
										<input type="text" name="title" class="form-control" placeholder="Please Enter slider heading or title">
									</div>
								</div>
								<div class="col-sm-12">
									<h5>Slider Description<span class="text-danger">*</span></h5>
									<div class="controls">
										<textarea name="description" rows="4" class="form-control" placeholder="Please Enter slde description"></textarea>
									</div>
								</div>
								<div class="col-sm-12">
									<h5>Slider Upper Image<span class="text-danger">*</span></h5>
									<div class="controls">
										<input type="file" name="slide_image" class="form-control">
									</div>
								</div>
								<div class="col-sm-12">
									<h5>Slider Image<span class="text-danger">*</span></h5>
									<div class="controls">
										<input type="file" name="slides" class="form-control" required id="profile-img">
										<img src="" id="profile-img-tag" width="100%" />
									</div>
								</div>
							</div>
						</div>
				</div>
				<div class="modal-footer text-right">
					<button type="submit" class="btn btn-lg btn-info">Add Slider</button>
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
	    </form>
	</div>
</div>
<?php include('footer.php'); ?>
