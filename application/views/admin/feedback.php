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

			<li class="breadcrumb-item active">Gallery Management</li>

		</ol>

	</section>

	<br>

			  

	<div class="box">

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

		<div class="box-header">

			<h3 class="box-title">Gallery Management</h3>

			<h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>

		</div>

		<!-- /.box-header -->

		<div class="box-body">

			<div class="table-rs">

				<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">

					<thead>

						<tr>

							<th>Sr. No.</th>

							<th>Name</th>

							<th>Email</th>

							<th>Mobile</th>

							<th>Feedback</th>

							<th>Image/File</th>

							<th>Action</th>

						</tr>

					</thead>

					<tbody>

					<?php 

						$i = 1;

					     if(!empty($feedback)){

						foreach($feedback as $row){ ?>

						<tr>

							<td><?php echo $i;?></td>

							<td><?php echo $row->name;?></td>

							<td><?php echo $row->email;?></td>

							<td><?php echo $row->mobile;?></td>

							<td><?php echo $row->message;?></td>

							<td><img src="<?=base_url()?><?php echo $row->image;?>" style="width:100px"></td>

							<td>

								<ul class="actions">

									<li><a href="<?php echo base_url('delete_feedback/'.$row->id);?>" onclick="return confirm('Are you sure?')" title="Delete Gallery"><i class="fa fa-trash" aria-hidden="true"></i></a>

									</li>

								</ul>

							</td>

						</tr>



					<?php $i++; }} ?>

					</tbody>

				</table>

			</div>



		</div>

		<!-- /.box-body -->

	</div>

</div>





<?php include('footer.php'); ?>

