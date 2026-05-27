<?php 

 $dbhost = "192.168.100.38";
 $dbuser = "dvrhealth";
 $dbpass = "dvrhealth";
 $db = "esurv";
 $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
 


//  ini_set('display_errors', 1);
//  ini_set('display_startup_errors', 1);
//  error_reporting(E_ALL);
 
 $cloud_dbhost = "193.203.184.192";
 $cloud_dbuser = "u444388293_cncindia";
 $cloud_dbpass = "CNCIndia2024#";
 $cloud_db = "u444388293_cncindia";
 $cloud_conn = new mysqli($cloud_dbhost, $cloud_dbuser, $cloud_dbpass, $cloud_db);
 
 
 // Check connection
 if ($cloud_conn->connect_error) {
     die("Cloud Connection failed: " . $cloud_conn->connect_error);
 } else {
    //  echo "Connected succesfull";
 
 }
 
 



 ?>