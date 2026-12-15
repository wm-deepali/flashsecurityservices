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
			<li class="breadcrumb-item active">Fee Structure Management</li>
		</ol>
	</section>
	<br>
			  
	<div class="box">

		<div class="box-header">
			<h3 class="box-title">Fee Structure Management</h3>
			<h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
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
		<!-- /.box-header -->
		<div class="box-body">
			<div class="table-rs">
				<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
					<thead>
						<tr>
							<th>Sr. No.</th>
							<th>PDF File</th>
							<th>Last Uploaded Date</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
					<?php 
						$i = 1;
					     if(!empty($fee_structure)){
						foreach($fee_structure as $row){ ?>
						<tr>
							<td><?php echo $i;?></td>
							<td><a href="<?=base_url().'pdf/'.$row->pdf_file;?>"><?=$row->pdf_file?></a></td>
							<td><?php echo $row->update_date;?></td>
							<td>
								<ul class="actions">
									<li><a href="#edit_gallery" data-target="#<?php echo $row->id;?>" data-toggle="modal" title="Edit Activities"><i class="fa fa-edit" aria-hidden="true"></i></a></li>
								</ul>
							</td>
						</tr>
						<!----update Slider start from here----->
						<div id="<?php echo $row->id;?>" class="modal fade" role="dialog">
							<form method="post" action="<?php echo base_url('update_fee_structure');?>" enctype="multipart/form-data">
							<div class="modal-dialog">
								<!-- Modal content-->
								<div class="modal-content">
									<div class="modal-header">
										<h4 class="modal-title">Edit Activities</h4>
									</div>
									<div class="form-group">
										<div class="row">
											<div class="col-sm-12">
												<h5>Upload PDF File<span class="text-danger">*</span></h5>
												<div class="controls">
													<input type="file" name="pdf_file" class="form-control">
												</div>
											</div>
										</div>
									</div>
									<div class="modal-footer text-right">
										<input type="hidden" name="added_pdf_file" value="<?php echo $row->pdf_file;?>">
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
	</div>
</div>
</div>

<?php include('footer.php'); ?>
