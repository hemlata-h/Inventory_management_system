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

$(document).on('click','.prd-action-btn',function(){
   var action_type = $(this).data('type'); // 1-> edit 2->delete
   var product_id = $(this).closest("tr").find("input[name='product_id']").val();
  //  console.log(product_id);
   if(typeof action_type !== 'undefined' && action_type === 1){
    // console.log("edit");
    $.ajax({
      type:'post',
      url: MGMT_URL + '/products/product_bcknd.php',
      data: {
        action : 'get_prod_detail',
        product_id : product_id
      },
      success : function(data){
          if(typeof data == 'object'){
            if(data.status == 1){
              $('#edit_prod .modal-body').html(data.html);
              $('#edit_prod').modal('show');
            }
          else{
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

   }else if(typeof action_type !== 'undefined' && action_type === 2){
    // console.log("delete");
     UIkit.modal.confirm("Are you sure you want to delete this product ?",{
      labels : {
        cancel : 'No',
        ok : 'Yes'
      }
     }).then(function(){
        $.ajax({
          type: 'post',
          url: MGMT_URL + '/products/product_bcknd.php',
          data: {
            action: 'delete_prod',
            product_id: product_id
          },
          success: function(data){
            console.log(data);
             if(typeof data == 'object'){
              if(data.status == 1){
                UIkit.notification("Product deleted successfully","success");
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

        });
     });
   }

});


$(document).on('click','.close_modal',function(){
     $('#edit_prod').modal('hide');
});

});