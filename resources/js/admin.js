$(document).ready(function () {
    
$(document).on('submit','#login_form', function(e){
    e.preventDefault();
    if($(this).validationEngine("validate")){
    var form_values = $(this).serialize();
    $.ajax({
        type : 'post',
        url : AUTH_URL + '/login/login_bcknd.php',
        data : form_values,
        success : function(data){
          // console.log(data);
         if(typeof data == 'object'){
           if(data.status == 1){
              UIkit.notification("Loging in..","success");
              setTimeout(function(){
                window.location.href= MGMT_URL + "/dashboard.php";
              },1000);
               
           }else{
               var error_msg = "<ul style='list-style:none; padding-left:0; margin:0;'>";
               $.each(data.errors,function(index,error){
                   error_msg += "<li>" + error + "</li>";
               });
               error_msg += "</ul>";
              UIkit.notification(error_msg,"danger");

           }
         }else{
            UIkit.notification(data,"danger");
         }
        }
    });
}
 return false;   
});


$(document).on('submit','#add_product_form',function(){
  if($(this).validationEngine("validate")){
    var form_val = $(this).serialize();
    $.ajax({
      type: 'post',
      data: form_val,
      url: MGMT_URL + '/products/product_bcknd.php',
      success: function(data){
        if(typeof data == 'object'){
          if(data.status == 1){
               UIkit.notification("Product Added Successfully.","success");
               setTimeout(function(){
                window.location = location.href;
               },1000);
          }else{
             var error_msg = "<ul style='list-style:none; padding-left:0; margin:0;'>";
               $.each(data.errors,function(index,error){
                   error_msg += "<li>" + error + "</li>";
               });
               error_msg += "</ul>";
              UIkit.notification(error_msg,"danger");

          }
        }else{
            UIkit.notification(data,"danger");
         }
      }
    })
  }
  return false;
});

});