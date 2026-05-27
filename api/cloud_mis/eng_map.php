<?php include('./config.php');



if(isset($_REQUEST['atmid']) && isset($_REQUEST['engineer_user_id'])){
    $atmid = $_REQUEST['atmid'];
    $engineer_user_id = $_REQUEST['engineer_user_id'];
    
    
    $update = "update all_dvr_live set engineer_user_id='".$engineer_user_id."' where atmid = '".$atmid."'" ; 
    
    mysqli_query($conn,$update);
        
}



?>