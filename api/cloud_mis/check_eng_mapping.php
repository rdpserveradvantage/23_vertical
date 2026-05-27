<?php include('./config.php');






$sql = mysqli_query($cloud_conn, "select * from mis_newsite where engineer_user_id=193");

while ($sql_result = mysqli_fetch_assoc($sql)) {

    $atmid = $sql_result['atmid'];
    $live_sql = mysqli_query($conn, "select * from all_dvr_live where atmid='" . $atmid . "'");
    if ($live_sql_result = mysqli_fetch_assoc($live_sql)) {

    } else {
        echo 'Not Found in all_dvr_live' . $atmid . '<br />';
    }

}



?>