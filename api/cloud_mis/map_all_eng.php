<?php include('./config.php');



$sql = mysqli_query($cloud_conn, "select * from mis_newsite");

while ($sql_result = mysqli_fetch_assoc($sql)) {


    $atmid = $sql_result['atmid'];
    $engineer_user_id = $sql_result['engineer_user_id'];


    $update = "update all_dvr_live set engineer_user_id='" . $engineer_user_id . "' where atmid='" . $atmid . "'";

    mysqli_query($conn, $update);


}



?>