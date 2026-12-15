<?php include('header.php'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
			Services
		</h1>
	
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a>
			</li>
			<li class="breadcrumb-item"><i class="fa fa-files-o"></i> Team Settings</li>
			<li class="breadcrumb-item active">Services Management</li>
		</ol>
	</section>
	<br>
			  
	<div class="box">

		<div class="box-header">
			<h3 class="box-title">Services Management</h3>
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
			<button class="btn btn-primary pull-right" type="button" data-target="#add_images" data-toggle="modal">Add New</button>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<div class="table-rs">
				<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
					<thead>
						<tr>
							<th>Sr. No.</th>
							<th>Services Name</th>
							<th>Description</th>
							<th>Display Image</th>
							<th>Created Date</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
					<?php 
						$i = 1;
					    if(!empty($services)){
						foreach($services as $row){?>
						<tr>
							<td><?php echo $i;?></td>
							<td><?php echo $row->service_name;?></td>
							<td><?php echo substr($row->service_description, 0,100);?>[..]</td>
							<td>
								<?php if(!empty($row->image)){?>
								<img src="<?=base_url()?><?=$row->image?>" style="width: 65px">
								<?php }?>
							</td>
							<td><?php echo $row->created_date;?></td>
							<td>
								<ul class="actions">
									<li><a href="#edit_member" data-target="#<?php echo $row->id;?>" data-toggle="modal" title="Edit member"><i class="fa fa-edit" aria-hidden="true"></i></a></li>
									<li>
										<?php if($row->status=='active'){?>
										<a href="<?php echo base_url('blockservice/'.$row->id);?>" onclick="return confirm('Are you sure?')" title="Block Member">
											<i class="fa fa-unlock" aria-hidden="true"></i>
										</a>
										<?php } else { ?>
											<a href="<?php echo base_url('activeservice/'.$row->id);?>" onclick="return confirm('Are you sure?')" title="Block Member">
											<i class="fa fa-lock" aria-hidden="true"></i>
										</a>
										<?php }?>
									</li>
									<li><a href="<?php echo base_url('delete_service/'.$row->id);?>" onclick="return confirm('Are you sure?')" title="Delete About us"><i class="fa fa-trash" aria-hidden="true"></i></a>
									</li>
								</ul>
							</td>
						</tr>
						<!----update Slider start from here----->

<div id="<?php echo $row->id;?>" class="modal fade" role="dialog">
<form method="post" action="<?=base_url()?>update_service" enctype="multipart/form-data">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Edit service</h4>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<div class="row">
						<div class="col-sm-12">
							<h5>service Name<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="text" name="service_name" class="form-control" value="<?=$row->service_name?>">
							</div>
						</div>
					</div>
				</div>
				<div class="form-group">
					<div class="row">
						<div class="col-sm-12">
							<h5>service Details<span class="text-danger">*</span></h5>
							<div class="controls">
								<textarea class="ckeditor" id="editor" name="service_description">
									<?=$row->service_description?>
								</textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="form-group">
					<div class="row">
						<div class="col-sm-12">
							<h5>Display Image<span class="text-danger">*</span></h5>
							<div class="controls">
								<input type="file" class="form-control" name="image">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer text-right">
				<input type="hidden" name="id" value="<?=$row->id?>">
				<input type="hidden" name="added_image" value="<?=$row->image?>">
				<input type="hidden" name="added_thumbnail" value="<?=$row->thumbnail?>">
				<button type="submit" class="btn btn-lg btn-info">Save</button>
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

<div id="add_images" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">

		<!-- Modal content-->
		<form method="post" action="<?=base_url()?>add_service" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Add service</h4>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>service Name<span class="text-danger">*</span></h5>
								<div class="controls">
									<input type="text" name="service_name" class="form-control" placeholder="Enter service title">
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>service Description<span class="text-danger">*</span></h5>
								<div class="controls">
									<textarea class="ckeditor" id="editor" name="service_description"></textarea>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<div class="col-sm-12">
								<h5>Display Image<span class="text-danger">* if require</span></h5>
								<div class="controls">
									<input type="file" class="form-control" name="image">
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer text-right">
					<button type="submit" class="btn btn-lg btn-info">Save</button>
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
	    </form>
	</div>
</div>
<?php include('footer.php'); ?>
