<?php

include('../config.php');

$sql = mysqli_query($con, "select * from sites where ATMID not in(select atmid from panel_health)");
while ($sql_result = mysqli_fetch_assoc($sql)) {



    $udate = '0000-00-00 00:00:00';
    $panelName = $sql_result['Panel_Make'];
    $ip = $sql_result['DVRIP'];
    $panelid = $sql_result['NewPanelID'];
    $status = 0;
    $atmid = $sql_result['ATMID'];

    // echo "INSERT INTO panel_health(udate,panelName,ip,panelid,status,atmid) 
    // VALUES('".$datetime."','".$panelName."','".$ip."','".$panelid."','".$status."','".$atmid."')
    // " ;

    // mysqli_query($con,"INSERT INTO panel_health(udate,panelName,ip,panelid,status,atmid) 
    // VALUES('".$datetime."','".$panelName."','".$ip."','".$panelid."','".$status."','".$atmid."')
    // ");

}

?>