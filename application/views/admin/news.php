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
    <li class="breadcrumb-item"><a href="#"><i class="fa fa-files-o"></i> Article</a></li>
    <li class="breadcrumb-item active">Edit Article</li>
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
    <h3 class="box-title">Report Data</h3>
    <h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
    <button class="btn btn-primary pull-right" data-target="#add_serv" data-toggle="modal">Add Article</button>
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
        <th>Posted By</th>
        <th>Location</th>
        <th>Banner</th>
        <th>Date</th>
        <th>Action</th>
      </tr>

    </thead>
    <tbody>
      <?php $i = 1; 
      if(!empty($news)){
      foreach($news as $new) { ?>
     <tr>
      <td><?php echo $i?></td>
      <td><?php echo $new->title; ?></td>
      <td><?php echo substr($new->text,0,150); ?>[...]
        <td><?php echo $new->article_by; ?></td>
        <td><?php echo $new->location; ?></td>
      <td><img src="<?=base_url()?><?=$new->thumbnail?>" style="width: 100px"></td>
      <a href="#" data-target="#view<?php echo $new->id;?>" data-toggle="modal" title="Edit">..More</a></td>
      <td><?php echo $new->date; ?></td>
      <td>
        <ul class="actions">
          <li><a href="#" data-target="#<?php echo $new->id;?>" data-toggle="modal" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a></li>

          <li><a href="#" data-target="#view<?php echo $new->id;?>" data-toggle="modal" title="Edit"><i class="fa fa-eye" aria-hidden="true"></i></a></li>
          <li>
            <?php if($new->status=='active'){?>
              <a href="<?=base_url()?>blockNews/<?=$new->id?>" title="Block News"><i class="fa fa-unlock" aria-hidden="true"></i></a>
            <?php }else{?>
              <a href="<?=base_url()?>activeNews/<?=$new->id?>" title="Active News"><i class="fa fa-lock" aria-hidden="true"></i></a>
            <?php }?>
            </li>

         <li><a href="<?php echo base_url('deleteNews/'.$new->id);?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a></li>
       </ul>
     </td>
   </tr>

   <div id="view<?php echo $new->id;?>" class="modal fade" role="dialog">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-body">
         <div class="form-group">
           <div class="row">
              <div class="col-sm-12">
                <img src="<?=base_url()?><?=$new->image?>" style="width: 100%">
                <h5><?=$new->title;?></h5>
                <div class="controls">
                 <?=$new->text;?>
                 </div>
                </div>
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

   <div id="<?php echo $new->id;?>" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Edit News</h4>
      </div>
      <form action="<?php echo base_url();?>updateNews/<?=$new->id;?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
         <div class="form-group">
           <div class="row">
              <div class="col-sm-12">
                <h5>News Title<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="title" class="form-control" value="<?php echo $new->title; ?>"> </div>
                </div>
                <div class="col-sm-12">
                <h5>News Date<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="date" name="news_date" class="form-control" value="<?php echo $new->news_date; ?>"> </div>
                </div>
                <div class="col-sm-12">
                <h5>Artcle By<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="article_by" class="form-control" value="<?php echo $new->article_by; ?>"> </div>
                </div>
                <div class="col-sm-12">
                <h5>Location<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="location" class="form-control" value="<?php echo $new->location; ?>"> </div>
                </div>
                <div class="col-sm-12">
                  <h5>News Description <span class="text-danger">*</span></h5>
                  <div class="controls">
                    <textarea name="text" class="ckeditor" id="editor1" cols="15" rows="6" ><?php echo $new->text; ?></textarea>
                  </div>
                </div>
                <div class="col-sm-12">
                  <h5>Image <span class="text-danger">*</span></h5>
                  <div class="controls">
                     <input type="file" name="image" class="form-control">
                  </div>
                </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
             <input type="hidden" name="id" value="<?php echo $new->id; ?>">
             <input type="hidden" name="added_image" value="<?php echo $new->image; ?>">
             <input type="hidden" name="added_thumbnail" value="<?php echo $new->thumbnail; ?>">
             <button type="submit" class="btn btn-primary">Update News</button>
             <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
         </form>
       </div>
     </div>
   </div>
   <?php $i++;} }?>
 </tbody>         
 <tfoot>
   <tr>
    <th>Sr. No.</th>
    <th>Heading</th>
    <th>News Description</th>
    <th>News Date</th>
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
          <h4 class="modal-title">Add News</h4>
        </div>
        <form action="<?=base_url()?>AddNews" method="post" enctype="multipart/form-data">
          <div class="modal-body">
           <div class="form-group">
             <div class="row">
                <div class="col-sm-12">
                 <h5>News Title<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="title" class="form-control" placeholder="Enter News Title"> </div>
                </div>
                <div class="col-sm-12">
                 <h5>News Date<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="date" name="news_date" class="form-control"> </div>
                </div>
                <div class="col-sm-12">
                <h5>Artcle By<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="article_by" class="form-control" > </div>
                </div>
                <div class="col-sm-12">
                <h5>Location<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="location" class="form-control"> </div>
                </div>
                <div class="col-sm-12">
                  <h5>News Description <span class="text-danger">*</span></h5>
                  <div class="controls">
                    <textarea name="text" class="ckeditor" id="editor1" cols="15" rows="6" ></textarea>
                  </div>
                </div>
                <div class="col-sm-12">
                  <h5>Picture <span class="text-danger">*</span></h5>
                  <div class="controls">
                    <input type="file" name="image" class="form-control">
                  </div>
                </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
             <button type="submit" name="cat" id="cat" class="btn btn-primary">Add News</button>
             <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
         </form>
       </div>
     </div>
   </div>
   <?php include('footer.php'); ?>
   
   

