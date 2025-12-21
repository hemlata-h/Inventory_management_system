$(document).ready(function () {
    
$(document).on('submit','#login_form', function(e){
    e.preventDefault();
    if($(this).validationEngine("validate")){
    var form_values = $(this).serialize();
    $.ajax({
        type : 'post',
        url : AUTH_URL + '/login/login_ajax.php',
        data : form_values,
        success : function(data){
         if(typeof data == 'object'){
           if(data.status == 1){
              UIkit.notification("Loging in..","success");
              setTimeout(function(){
                window.location.href= SITE_URL + "/management/dashboard.php";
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

});