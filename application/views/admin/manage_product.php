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
    <li class="breadcrumb-item"><a href="#"><i class="fa fa-files-o"></i> Product</a></li>
    <li class="breadcrumb-item active">Edit Product</li>
  </ol>
  
           
 
</section>
<br>
<div class="box">
  <form method="post" action="<?=base_url()?>update-common-data">
      <h6 class="box-subtitle">
      </h6>
      <div class="form-group">
        <div class="row">
          <div class="col-sm-12">
            <h5>Product Description<span class="text-danger">*</span></h5>
            <div class="controls">
              <textarea class="ckeditor" id="editor1" rows="4" name="description"><?=$short_description[0]->description?></textarea>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <div class="row">
          <div class="col-sm-12">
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
    <button class="btn btn-primary pull-right" data-target="#add_serv" data-toggle="modal">Add Product</button>
  </div>
  <!-- /.box-header -->
  <div class="box-body">
   <div class="table-rs">
    <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
      <thead>
       <tr>
        <th>Sr. No.</th>
        <th>Product Name</th>
        <th>Description</th>
        <th>Banner</th>
        <th>Date</th>
        <th>Action</th>
      </tr>

    </thead>
    <tbody>
      <?php $i = 1; 
      if(!empty($manage_product)){
      foreach($manage_product as $new) { ?>
     <tr>
      <td><?php echo $i?></td>
      <td><?php echo $new->product_name; ?></td>
      <td><?php echo substr($new->text,0,150); ?>[...]
      <td><img src="<?=base_url()?><?=$new->thumbnail?>" style="width: 100px"></td>
      <a href="#" data-target="#view<?php echo $new->id;?>" data-toggle="modal" title="Edit">..More</a></td>
      <td><?php echo $new->date; ?></td>
      <td>
        <ul class="actions">
          <li><a href="#" data-target="#<?php echo $new->id;?>" data-toggle="modal" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a></li>

          <li><a href="#" data-target="#view<?php echo $new->id;?>" data-toggle="modal" title="Edit"><i class="fa fa-eye" aria-hidden="true"></i></a></li>
          <li>
            <?php if($new->status=='active'){?>
              <a href="<?=base_url()?>blockProduct/<?=$new->id?>" title="Block News"><i class="fa fa-unlock" aria-hidden="true"></i></a>
            <?php }else{?>
              <a href="<?=base_url()?>activeProduct/<?=$new->id?>" title="Active News"><i class="fa fa-lock" aria-hidden="true"></i></a>
            <?php }?>
            </li>

         <li><a href="<?php echo base_url('deleteProduct/'.$new->id);?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a></li>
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
                <h5><?=$new->product_name;?></h5>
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
      <form action="<?php echo base_url();?>updateProduct/<?=$new->id;?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
         <div class="form-group">
           <div class="row">
              <div class="col-sm-12">
                <h5>Product Name<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="product_name" class="form-control" value="<?php echo $new->product_name; ?>"> </div>
                </div>
                <div class="col-sm-12">
                  <h5>Description <span class="text-danger">*</span></h5>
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
             <button type="submit" class="btn btn-primary">Sae Changes</button>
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
    <th>Product Name</th>
    <th>Description</th>
    <th>Banner</th>
    <th>Date</th>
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
        <form action="<?=base_url()?>AddProduct" method="post" enctype="multipart/form-data">
          <div class="modal-body">
           <div class="form-group">
             <div class="row">
                <div class="col-sm-12">
                 <h5>Product Name<span class="text-danger">*</span></h5>
                <div class="controls">
                  <input type="text" name="product_name" class="form-control" placeholder="Enter Product Name"> </div>
                </div>
                
                <div class="col-sm-12">
                  <h5>Description <span class="text-danger">*</span></h5>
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
             <button type="submit" name="cat" id="cat" class="btn btn-primary">Add Product</button>
             <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </div>
         </form>
       </div>
     </div>
   </div>
   <?php include('footer.php'); ?>
   
   

