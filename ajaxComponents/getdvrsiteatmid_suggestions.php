<?php
include('../config.php') ;

if (isset($_POST['input'])) {
    $input = $_POST['input'];

     $query = "SELECT ATMID FROM dvrsite
              WHERE ATMID like '%" . mysqli_real_escape_string($con, $input) . "%' 
              ";
    

    
    // $query = "SELECT atmid FROM sites WHERE atmid LIKE '%" . mysqli_real_escape_string($con, $input) . "%'";
    $result = mysqli_query($con, $query);

    $suggestions = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $suggestions[] = $row['ATMID']  ;
    }

    echo json_encode($suggestions);
}
?>

