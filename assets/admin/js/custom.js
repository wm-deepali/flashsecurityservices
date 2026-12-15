// JavaScript Document
$("#show").change(function(){
   if($(this).val()=="1")
   {    
       $("#fullpayment").show();
   }
    else
    {
        $("#fullpayment").hide();
    }
});
$("#show").change(function(){
   if($(this).val()=="2")
   {    
       $("#partpayment").show();
   }
    else
    {
        $("#partpayment").hide();
    }
});

$("#sms").change(function(){
   if($(this).val()=="6")
   {    
       $("#package").show();
   }
    else
    {
        $("#package").hide();
    }
});
$("#sms").change(function(){
   if($(this).val()=="7")
   {    
       $("#individual").show();
   }
    else
    {
        $("#individual").hide();
    }
});

$('#master_subcat').change(function(){
if($(this).val()=='1'){
  $('.colour_code').show();
}
else {
  $('.colour_code').hide();
}
});
$('#master_subcategory').change(function(){
if($(this).val()=='1'){
  $('.color_code').show();
}
else {
  $('.color_code').hide();
}
});
$('.master_subcategory').change(function(){
if($(this).val()=='1'){
  $('.color_code').show();
}
else {
  $('.color_code').hide();
}
});

$('#stock_manage').change(function(){
if($(this).val()=='Yes'){
  $('#stock_manage_yes').show();
}
else {
  $('#stock_manage_yes').hide();
}
});