<?php include('./config.php');


$sql = "SELECT IPAddress FROM `all_dvr_live` ORDER BY `live` ASC";
$result = $conn->query($sql);

// Initialize curl multi handle
$multiCurl = curl_multi_init();
$curlHandles = [];
$ipAddresses = [];

// Function to create a curl handle for a specific IP and port
function createCurlHandle($ip, $port) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://$ip:$port");
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 2); // Timeout in seconds
    return $ch;
}

// Add curl handles for each IP and port
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $ip = $row['IPAddress'];
        $ipAddresses[] = $ip;

        $handle80 = createCurlHandle($ip, 80);
        $handle81 = createCurlHandle($ip, 81);

        curl_multi_add_handle($multiCurl, $handle80);
        curl_multi_add_handle($multiCurl, $handle81);

        $curlHandles[$ip]['80'] = $handle80;
        $curlHandles[$ip]['81'] = $handle81;
    }
} else {
    echo "0 results";
}

// Execute curl multi
$running = null;
do {
    curl_multi_exec($multiCurl, $running);
    usleep(100000); // Sleep for 100ms
} while ($running > 0);

// Retrieve results
foreach ($curlHandles as $ip => $handles) {
    $port80Status = curl_getinfo($handles['80'], CURLINFO_HTTP_CODE) === 200 ? 'Open' : 'Closed';
    $port81Status = curl_getinfo($handles['81'], CURLINFO_HTTP_CODE) === 200 ? 'Open' : 'Closed';

    echo "IP Address: $ip\n";
    echo "Port 80: $port80Status\n";
    echo "Port 81: $port81Status\n";
    echo '<br />';

    curl_multi_remove_handle($multiCurl, $handles['80']);
    curl_multi_remove_handle($multiCurl, $handles['81']);
    curl_close($handles['80']);
    curl_close($handles['81']);
}

// Close multi curl handle
curl_multi_close($multiCurl);

// Close connection
$conn->close();
// Query to get IP addresses
$sql = "SELECT IPAddress FROM `all_dvr_live` ORDER BY `live` ASC";
$result = $conn->query($sql);

// Function to check port status
function checkPort($ip, $port) {
    $connection = @fsockopen($ip, $port, $errno, $errstr, 2);
    if (is_resource($connection)) {
        fclose($connection);
        return true;
    } else {
        return false;
    }
}

// Check each IP address
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $ip = $row['IPAddress'];
        $port80Status = checkPort($ip, 80) ? 'Open' : 'Closed';
        $port81Status = checkPort($ip, 81) ? 'Open' : 'Closed';

        echo "IP Address: $ip\n";
        echo "Port 80: $port80Status\n";
        echo "Port 81: $port81Status\n";
        echo "----------------------\n";
    }
} else {
    echo "0 results";
}

// Close connection
$conn->close();

return ; 

$sql = mysqli_query($con,"select * from dvrsite");
while ($row = mysqli_fetch_array($sql)) {
    $username = $row["UserName"];
    $password = $row["Password"];
    $DVRName = $row["DVRName"];
    $DVRIP = $row["DVRIP"];
    $Customer = $row["Customer"];
    $ATMID = $row["ATMID"];
    $live = $row["live"];
    $port = $row['port'];
    // $port = 80;
echo
    $insert = "insert into all_dvr_live(UserName,Password,dvrname,IPAddress,port,customer,live,atmid) 
    VALUES('".$username."','".$password."','".$DVRName."','".$DVRIP."','".$port."','".$Customer."','".$live."','".$ATMID."')" ;

echo '<br />';
    mysqli_query($con, $insert);



}




// For Panel
return ; 
$sql = mysqli_query($con,"select * from sites where NewPanelID <> '-'");

while ($row = mysqli_fetch_array($sql)) {

    $panel_id = $row["NewPanelID"];
    $panelName = $row["Panel_Make"];
    $ip = $row["PanelIP"];
    $atmid = $row["ATMID"];
    $random_number = rand(0, 1);


echo "INSERT INTO panel_health(panelName,ip,panelid,atmid,status) 
    values('".$panelName."','".$ip."','".$panel_id."','".$atmid."','".$random_number."')" ; 

    $insert = mysqli_query($con,"INSERT INTO panel_health(panelName,ip,panelid,atmid,status) 
    values('".$panelName."','".$ip."','".$panel_id."','".$atmid."','".$random_number."')");


echo '<br />';



}


return ; 


// $sql = mysqli_query($con,"select * from dvrsite");
// while ($row = mysqli_fetch_array($sql)) {
//     $username = $row["UserName"];
//     $password = $row["Password"];
//     $DVRName = $row["DVRName"];
//     $DVRIP = $row["DVRIP"];
//     $Customer = $row["Customer"];
//     $ATMID = $row["ATMID"];
//     $live = $row["live"];
//     $port = $row['port'];
//     // $port = 80;
// echo
//     $insert = "insert into all_dvr_live(UserName,Password,dvrname,IPAddress,port,customer,live,atmid) 
//     VALUES('".$username."','".$password."','".$DVRName."','".$DVRIP."','".$port."','".$Customer."','".$live."','".$ATMID."')" ;

// echo '<br />';
//     mysqli_query($con, $insert);



// }







// return ; 


// return;
// http://192.168.0.27:8080/vertical/demo.php
// $sql = mysqli_query($con,"select * from hitachi_cash");
// while ($row = mysqli_fetch_array($sql)) {
//     $username = $row["UserName"];
//     $password = $row["Password"];
//     $DVRName = $row["DVRName"];
//     $DVRIP = $row["DVRIP"];
//     $Customer = $row["Customer"];
//     $ATMID = $row["ATMID"];
//     $live = 'Y';
//     $port = $row['port'];
//     // $port = 80;
// echo
//     $insert = "insert into all_dvr_live(UserName,Password,dvrname,IPAddress,port,customer,live,atmid) 
//     VALUES('".$username."','".$password."','".$DVRName."','".$DVRIP."','".$port."','".$Customer."','".$live."','".$atmid."')" ;

// echo '<br />';
//     // mysqli_query($con, $insert);



// }
// return ; 


// $sql = mysqli_query($con,"select * from dvronline");
// while ($row = mysqli_fetch_array($sql)) {
//     $username = $row["UserName"];
//     $password = $row["Password"];
//     $DVRName = $row["dvrname"];
//     $DVRIP = $row["IPAddress"];
//     $Customer = $row["customer"];
//     $ATMID = $row["ATMID"];
//     $live = 'Y';
//     // $port = $row['dvr_port'];
//     $port = 80;
// echo
//     $insert = "insert into all_dvr_live(UserName,Password,dvrname,IPAddress,port,customer,live,atmid) 
//     VALUES('".$username."','".$password."','".$DVRName."','".$DVRIP."','".$port."','".$Customer."','".$live."','".$atmid."')" ;

// echo '<br />';
//     mysqli_query($con, $insert);



// }





// return ; 
$sql = mysqli_query($con,"select * from sites ");

while ($row = mysqli_fetch_array($sql)) {


    $username = $row["UserName"];
    $password = $row["Password"];
    $DVRName = $row["DVRName"];
    $DVRIP = $row["DVRIP"];
    $Customer = $row["Customer"];
    $ATMID = $row["ATMID"];
    $live = $row["live"];
    $port = $row['dvr_port'];
echo
    $insert = "insert into all_dvr_live(UserName,Password,dvrname,IPAddress,port,customer,live,atmid) 
    VALUES('".$username."','".$password."','".$DVRName."','".$DVRIP."','".$port."','".$Customer."','".$live."','".$ATMID."')" ;

echo '<br />';
    mysqli_query($con, $insert);



}

?>