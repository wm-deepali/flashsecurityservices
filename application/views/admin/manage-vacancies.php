<?php 
include("header.php"); ?>
<style type="text/css">
  .heading{
    background: #e2e2e294;
    padding: 5px 10px;
    color: #000;
    border: 1px solid #ccc;
    border-radius: 1px;
    font-weight: 600;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
     Content Management
   </h1>
   <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="breadcrumb-item"><a href="#"><i class="fa fa-files-o"></i> Job Vacancy</a></li>
    <li class="breadcrumb-item active">Edit Vacancy</li>
  </ol>
  
           
  <!--<div class="alert alert-danger alert-dismissable">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
  </div>-->
</section>
<br>
<div class="box">
  <div class="box-header">
    <h3 class="box-title">Report Data</h3>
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
    <button class="btn btn-primary pull-right" data-target="#add_serv" data-toggle="modal">Add New Job</button>
  </div>
  <!-- /.box-header -->
  <div class="box-body">
   <div class="table-rs">
    <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
      <thead>
       <tr>
        <th>Sr. No.</th>
        <th>Designation</th>
        <th>No Of Vacancies</th>
        <th>Location</th>
        <th>Description</th>
        <th>Action</th>
      </tr>

    </thead>
    <tbody>
      <?php $i = 1; 
      if(!empty($vacancies)&&(isset($vacancies))){
      foreach($vacancies as $service) { ?>
     <tr>
      <td><?php echo $i?></td>
      <td><?php echo $service->designation; ?></td>
      <td><?php echo $service->no_of_post; ?></td>
      <td><?php echo $service->location; ?></td>
      <td>
        <?php echo substr($service->description,0,100); ?>
        <a href="#">....More</a>
      </td>
      <td>
        <ul class="actions">
          <li><a href="#" data-target="#<?php echo $service->id;?>" data-toggle="modal" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a></li>

          <li><a href="#" data-target="#view<?php echo $service->id;?>" data-toggle="modal" title="Edit"><i class="fa fa-eye" aria-hidden="true"></i></a></li>

          <li>
              <?php if($service->status=='active'){?>
              <a href="<?=base_url()?>blockvacancy/<?=$service->id?>" title="Block Slider"><i class="fa fa-unlock" aria-hidden="true"></i></a>
            <?php }else{?>
              <a href="<?=base_url()?>activevacancy/<?=$service->id?>" title="Active Slider"><i class="fa fa-lock" aria-hidden="true"></i></a>
            <?php }?>
            </li>
           
         <li><a href="<?php echo base_url('deleteVacancies/'.$service->id);?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a></li>
       </ul>
     </td>
   </tr>
   <div id="<?php echo $service->id;?>" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Edit Vacancies</h4>
      </div>
      <form action="<?=base_url()?>updateVacancies/<?=$service->id?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
         <div class="form-group">
           <div class="row">
              <div class="col-sm-12">
                <h5>Designation<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="designation" class="form-control" value="<?php echo $service->designation; ?>"> </div>
                </div>
                <div class="col-sm-12">
                  <h5>No of Vacancy <span class="text-danger">*</span></h5>
                  <div class="controls">
                    <input type="text" name="no_of_post" class="form-control" value="<?php echo $service->no_of_post; ?>">
                  </div>
                </div>
                <div class="col-sm-12">
                  <h5>Location<span class="text-danger">*</span></h5>
                  <div class="controls">
                    <input type="text" name="location" class="form-control" value="<?php echo $service->location; ?>">
                  </div>
                </div>
                <div class="col-sm-12">
                  <h5>Location<span class="text-danger">*</span></h5>
                  <div class="controls">
                    <textarea name="description" class="ckeditor" id="editor1" cols="15" rows="6" ><?php echo $service->description; ?></textarea>
                  </div>
                </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <input type="hidden" name="id" value="<?php echo $service->id; ?>">
             <button type="submit" class="btn btn-primary">Update Vacancy</button>
             <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
         </form>
       </div>
     </div>
   </div>
   <div id="view<?php echo $service->id;?>" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Vacancy</h4>
      </div>
        <div class="modal-body">
         <div class="form-group">
           <div class="row">
              <div class="col-sm-12">
                  <p class="heading"><i class="fa fa-handshake-o"></i> <?php echo $service->designation; ?> : <?php echo $service->no_of_post; ?>
                   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-map-pin"></i> Location : <?php echo $service->location; ?></p>
                   <p><?php echo $service->description; ?></p>
                </div>
              </div>
            </div>
            <div class="modal-footer">
             <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
         </form>
       </div>
     </div>
   </div>
   <?php $i++;}}?>
 </tbody>         
 <tfoot>
   <tr>
    <th>Sr. No.</th>
    <th>Image</th>
    <th>Service Name</th>
    <th>Content</th>
    <th>Action</th>
  </tr>
</tfoot>
</table>
</div>
</div>
<?php //} ?>
<!-- /.box-body -->
</div>
</div>
<!-- Modal -->
   <div id="add_serv" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New Service</h4>
        </div>
        <form action="<?php echo base_url('addNewVacancy');?>" method="post" enctype="multipart/form-data">
          <div class="modal-body">
           <div class="form-group">
             <div class="row">
              <div class="col-sm-12">
                <h5>Designation<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="designation" class="form-control" placeholder="Enter Designation Name"> </div>
                </div>
                <div class="col-sm-12">
                  <h5>No of Vacancy <span class="text-danger">*</span></h5>
                  <div class="controls">
                    <input type="text" name="no_of_post" class="form-control" placeholder="Enter Number of Vacancy">
                  </div>
                </div>
                <div class="col-sm-12">
                  <h5>Location<span class="text-danger">*</span></h5>
                  <div class="controls">
                    <input type="text" name="location" class="form-control" placeholder="Enter Job Location">
                  </div>
                </div>
                <div class="col-sm-12">
                  <h5>Description<span class="text-danger">*</span></h5>
                  <div class="controls">
                    <textarea name="description" class="ckeditor" id="editor1" cols="15" rows="6"  ></textarea>
                  </div>
                </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
             <button type="submit" name="cat" id="cat" class="btn btn-primary">Add New Job</button>
             <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
         </form>
       </div>
     </div>
   </div>
   <?php include('footer.php'); ?>
   
   

