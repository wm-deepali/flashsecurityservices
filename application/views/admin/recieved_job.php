<?php 
include("header.php"); ?>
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
</section>
<br>
<div class="box">
  <div class="box-header">
    <h3 class="box-title">Report Data</h3>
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
        <th>Mobile</th>
        <th>Expertise</th>
        <th>Qualification</th>
        <th>Designation</th>
        <th>Resume</th>
        <!-- <th>Action</th> -->
      </tr>

    </thead>
    <tbody>
      <?php $i = 1; 
      foreach($candidatesApplication as $job) { ?>
     <tr>
      <td><?php echo $i?></td>
      <td><?php echo $job->name; ?></td>
      <td><?php echo $job->mobile; ?></td>
      <td><?php echo $job->expertise; ?></td>
      <td><?php echo $job->qualification; ?></td>
      <td>
        <?php 
            $this->db->select('designation'); $this->db->from('vacancies'); $this->db->where('id',$job->applied_post); $query=$this->db->get(); if($query->num_rows()>0){ foreach($query->result() as $designation){
            echo $designation->designation; 
          }}?>    
      </td>
      <td><a href="<?php echo base_url();?><?php echo $job->userfile; ?>" target="_blank">Resume of <?php echo $job->name; ?></a></td>
      <!-- <td>
        <ul class="actions">
         <li><a href="<?php echo base_url('index.php/admin/delete_job_form/'.$job->id);?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a></li>
       </ul>
     </td> -->
   </tr>
   <?php $i++;}?>
 </tbody>         
 <tfoot>
   <tr>
    <th>Sr. No.</th>
        <th>Name</th>
        <th>Email</th>
        <th>Mobile</th>
        <th>Qualification</th>
        <th>Designation</th>
        <th>Resume</th>
        <!-- <th>Action</th> -->
  </tr>
</tfoot>
</table>
</div>
</div>
<?php //} ?>
<!-- /.box-body -->
</div>
</div>

   <?php include('footer.php'); ?>
   
   

