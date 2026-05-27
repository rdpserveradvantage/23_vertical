<?php  //set_time_limit(100);
ini_set('memory_limit', '4G');


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config.php';
	
	//echo '<pre>';print_r($_POST);echo '</pre>';die;

    $viewalert = $_POST['viewalert'];
    $panelid = $_POST['panelid'];
    $ATMID = $_POST['ATMID'];
    $DVRIP = $_POST['DVRIP'];
    $compy = $_POST['compy'];

    $panelmk = $_POST['panelmak'];
    $from = $_POST['from'];
    $to = $_POST['to'];
    $strPage = $_POST['Page'];
    $fix = 670;

    function endsWith($haystack, $needle)
    {
        $length = strlen($needle);

        return $length === 0 ||
        (substr($haystack, -$length) === $needle);
    }

    if ($from != "") {
        //$newDate = date_format($date,"y/m/d H:i:s");
        $fromdt = date("Y-m-d", strtotime($from));
    } else {
        $fromdt = "";
    }
    if ($to != "") {
        $todt = date("Y-m-d", strtotime($to));
    } else {
        $todt = "";
    }

    $sr = 1;


    if ($viewalert == "" || $viewalert == 3) {

        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and b.status='C'";
    } else if ($viewalert == 1) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)";

    } else if ($viewalert == 2) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and b.status='O' ";

    } else if ($viewalert == 4) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='014' and a.panel_make='smart -i') or (b.zone='015' and a.panel_make='rass') or (b.zone='008' and a.panel_make='sec')) ";

    } else if ($viewalert == 5) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='001' and a.panel_make='smart -i') or (b.zone='029' and a.panel_make='rass') or (b.zone='027' and a.panel_make='sec') )  ";
        //echo $abc; 
    } else if ($viewalert == 6) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='008' and a.panel_make='smart -i') or (b.zone='023' and a.panel_make='rass') or (b.zone='021' and a.panel_make='sec') )   ";

    } else if ($viewalert == 7) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='007' and a.panel_make='smart -i') or (b.zone='003' and a.panel_make='rass') or (b.zone='003' and a.panel_make='sec') )   ";
        //echo $abc; 
    } else if ($viewalert == 8) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='002' and a.panel_make='smart -i') or (b.zone='030' and a.panel_make='rass') or (b.zone='028' and a.panel_make='sec') )   ";
        //echo $abc; 
    } else if ($viewalert == 9) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='998' and a.panel_make='rass'))   ";
        //echo $abc; 
    }
    //$result=pg_query($conn,$abc);
    else if ($viewalert == 10) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='004' and a.panel_make='rass') or (b.zone='004' and a.panel_make='sec') or (b.zone='015' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    } else if ($viewalert == 11) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='024' or b.zone='026' and a.panel_make='rass') or (b.zone='022' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    } else if ($viewalert == 12) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='025' and a.panel_make='rass') or (b.zone='013' and a.panel_make='sec') or (b.zone='017' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    } else if ($viewalert == 13) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='006' and a.panel_make='rass') or (b.zone='006' and a.panel_make='sec') or (b.zone='011' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    } else if ($viewalert == 14) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='013' and a.panel_make='rass') or (b.zone='007' and a.panel_make='sec') or (b.zone='013' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    } else if ($viewalert == 15) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='009' and a.panel_make='rass') or (b.zone='005' and a.panel_make='sec') or (b.zone='012' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    } else if ($viewalert == 16) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='002' and a.panel_make='rass') or (b.zone='002' and a.panel_make='sec') or (b.zone='010' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    } else if ($viewalert == 17) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='001' and a.panel_make='rass') or (b.zone='001' and a.panel_make='sec') or (b.zone='009' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    } else if ($viewalert == 18) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='004' and a.panel_make='smart -i') or (b.zone='100' and a.panel_make='sec') )  ";
        //echo $abc; 
    } else if ($viewalert == 19) {
        $abc = "SELECT  a.customer,a.bank, a.atmid, a.atmshortname, a.siteaddress, a.dvrip, a.panel_make, a.zone as zon,a.city, a.state, b.id, b.panelid, b.createtime, b.receivedtime, b.comment, b.zone, b.alarm, b.closedby, b.closedtime, b.sendip FROM sites a,tmp_alerts b WHERE (a.oldpanelid = b.panelid OR a.newpanelid = b.panelid)and ((b.zone='011' and a.panel_make='rass') or (b.zone='041' and a.panel_make='sec') or (b.zone='059' and a.panel_make='smart -i'))  ";
        //echo $abc; 
    }
    ?>
    <?php
    if ($panelid != "") {
        $abc .= " and b.panelid='" . $panelid . "'";
    }

    if ($ATMID != "") {
        $abc .= " and a.atmid='" . $ATMID . "'";
    }

    if ($DVRIP != "") {
        $abc .= " and a.dvrip='" . $DVRIP . "'";
    }
    if ($compy != "") {
        $abc .= " and a.customer='" . $compy . "'";
    }
    if ($panelmk != "") {
        $abc .= " and a.panel_make='" . $panelmk . "'";
    }

    $abc .= " and sendtoclient='S'";


    if ($fromdt != "" && $todt != "") {
        $abc .= " and b.receivedtime between '" . $fromdt . " 00:00:00' and '" . $todt . " 23:59:59' order by receivedtime desc ";
        //echo $abc;
    } else if ($fromdt != "") {
        $abc .= " and b.receivedtime='" . $fromdt . "'";
    } else if ($todt != "") {
        $abc .= " and receivedtime='" . $todt . "'";
    } else {
        $fromdt = date('Y-m-d 00:00:00');
        $todt = date('Y-m-d 23:59:59');

        $abc .= " and b.receivedtime between '" . $fromdt . "' and '" . $todt . "'";
    }


    
    $offset = $_REQUEST['offset'] ? $_REQUEST['offset'] : 0; // Default to 0 if not set
    $limit = $_REQUEST['limit'] ? $_REQUEST['limit'] : 5000; // Set a limit for the number of records to fetch
    // $abc .= " limit $limit offset $offset";
    
    
   echo $abc;
    // die;
    $result = pg_query($conn, $abc);

    $Num_Rows = pg_num_rows($result);
    $qr22 = $abc;
    
    ?>

    <html>

    <style>
        table {
            width: 100%;
        }

        td {
            padding: 10px;
            font-size: 12px;
            font-weight: bold;
            color: #000;
            white-space: nowrap;
        }

        tr:hover {
            background-color: #eee !important;
        }

        tr,
        th {
            padding: 10px;
            background-color: #8cb77e;
            color: #fff;
            font-size: 12px;
        }
    </style>

    <input type="hidden" name="expqry" id="expqry" value="<?php echo $abc; ?>">
    <button id="myButtonControlID" onClick="expfunc();">Export Table data into Excel</button>

    <div align="center">total records:<?php echo $Num_Rows ?></div>
    <table border=1 style="margin-top:30px">
        <tr>
            <!--<th>sr</th>-->
            <th>Client Name</th>
            <th> Incident Number</th>
            <th>Region</th>
            <th>ATMID</th>
            <th>Address</th>
            <th>City</th>
            <th>State</th>
            <th>Zone</th>
            <th>Alarm</th>

            <th>Incident Category</th>
            <th>Alarm Message</th>
            <th>Incident Date Time</th>
            <th>Alarm Received Date Time</th>
            <th> Close Date Time</th>
            <th>DVRIP</th>
            <th>Panel_make</th>
            <th>panelid</th>


            <th>Bank</th>
            <!--<th>comment</th>-->
            <th>Reactive</th>
            <th>Closed By</th>
            <th>Closed Date</th>
            <th>Aging</th>
            <th>Remark</th>
            <th>Send Ip</th>
            <th>TestingByServiceTeam</th>
            <th>Testing Remark</th>


        </tr>

        <?php while ($row = pg_fetch_array($result)) {

            $incident_query = pg_query($conn, "select testingbyservice,remark from testing_alertdetails where incident_id='" . $row["id"] . "' ");
            $incident_fetch = pg_fetch_array($incident_query);





            ?>

            <tr style="background-color:#cfe8c7">
                <!--<td><?php echo $sr; ?></td>-->
                <td><?php echo $row["customer"]; ?></td>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["zon"]; ?></td>
                <!-- <td><?php echo $row["city"] . "," . $row["state"]; ?></td>
     <td><?php echo $row["atmshortname"]; ?></td>-->
                <td><?php echo $row["atmid"]; ?></td>
                <td><?php echo $row["siteaddress"]; ?></td>
                <td><?php echo $row["city"]; ?></td>
                <td><?php echo $row["state"]; ?></td>
                <td><?php echo $row["zone"]; ?></td>
                <td><?php echo $row["alarm"]; ?></td>

                <?php
                $dtconvt = $row["receivedtime"];
                $timestamp = strtotime($dtconvt);
                $newDate = date('d-F-Y', $timestamp);
                //echo $newDate; //outputs 02-March-2011
        

                /*
                if(strpos($row["panel_make"], 'SMART') !== FALSE)
                    {
                    
                $sql1="select Description,Camera from smartialarms where (zone='".$row["zone"]."')";

                    }
                    else if(strpos($row["Panel_make"], 'SEC') !== FALSE)
                    {
                    
                $sql1="select sensorname as description,camera from securico where (zone='".$row["zone"]."')";

                    }
                    
                     else
                    {
                         $sql1="select Description,Camera from zonecameras where (ZoneNo='".$row["zone"]."')"; 
                    }
                    $result1=pg_query($conn,$sql1);
                    $row1 = pg_fetch_array($result1);
                    
                    */

                if ($row["panel_make"] == "SMART -I") {
                    $sql1 = "select sensorname as description,camera from smarti where (zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["panel_make"] == "SMART-IN") {
                    $sql1 = "select sensorname as description,camera from smartinew where (zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["panel_make"] == "SEC") {
                    $sql1 = "select sensorname as description,camera from securico where (zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["panel_make"] == "sec_sbi") {
                    $sql1 = "select sensorname as description,camera from sec_sbi where (zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["panel_make"] == "RASS") {
                    $sql1 = "select sensorname as description,camera from rass where (zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["panel_make"] == "rass_sbi") {
                    $sql1 = "select sensorname as description,camera from rass_sbi where (zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["panel_make"] == "rass_pnb") {
                    $sql1 = "select sensorname as description,camera from rass_pnb where (zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["panel_make"] == "rass_cloud") {
                    $sql1 = "select sensorname as description,camera from rass_cloud where (zone='" . $row["zone"] . "' and SCODE='" . $row['alarm'] . "')";
                } else if ($row["panel_make"] == "Raxx") {
                    $sql1 = "select SensorsName as Description,Camera from raxx where zonenumber='" . $row["zone"] . "' ";
                } else if ($row["panel_make"] == "securico_gx4816") {
                    $sql1 = "select sensorname as description,camera from securico_gx4816 where zone='" . $row["zone"] . "' ";
                } else if ($row["panel_make"] == "smarti_hdfc32") {
                    $sql1 = "select sensorname as description,camera from smarti_hdfc32 where zone='" . $row["zone"] . "' ";
                }
				else if ($row["panel_make"] == "comfort") {
                    $sql1 = "select sensorname as description,camera from comfort where zone='" . $row["zone"] . "' ";
                }
                else if ($row["panel_make"] == "comfort_diebold") {
                    $sql1 = "select sensorname as description,camera from comfort_diebold where zone='" . $row["zone"] . "' ";
                }
                else if ($row["panel_make"] == "comfort_hdfc") {
                    $sql1 = "select sensorname as description,camera from comfort_hdfc where zone='" . $row["zone"] . "' ";
                }
				else if ($row["panel_make"] == "comfort_sbitom2") {
                    $sql1 = "select sensorname as description,camera from comfort_sbitom2 where zone='" . $row["zone"] . "' ";
                }

                /*
                   if(strpos($row["panel_make"], 'SMART') !== FALSE)
                   {
                   
                    $sql1="select sensorname as description,camera from smarti where (zone='".$row["zone"]."' and SCODE='".$row['alarm']."')";

                   }
                   else if(strpos($row["panel_make"], 'SEC') !== FALSE)
                   {
                   
                    $sql1="select sensorname as description,camera from securico where (zone='".$row["zone"]."')";

                   }
                   
                    else
                   {
                       
                        $sql1="select sensorname as description,camera from rass where (zone='".$row["zone"]."' and SCODE='".$row['alarm']."')"; 
                   }*/
                $result1 = pg_query($conn, $sql1);
                $row1 = pg_fetch_array($result1);
                ?>



                <td><?php echo $row1["description"]; ?></td>
                <td><?php if (endsWith($row["alarm"], "R"))
                    echo $row1["description"] . ' Restoral';
                else
                    echo $row1["description"]; ?>
                </td>
                <td><?php echo $row["createtime"]; ?></td>
                <td><?php echo $row["receivedtime"]; ?></td>
                <td><?php echo $newDate; ?></td>
                <td><?php echo $row["dvrip"]; ?></td>
                <td><?php echo $row["panel_make"]; ?></td>
                <td><?php echo $row["panelid"]; ?></td>
                <td><?php echo $row["bank"]; ?></td>
                <!--<td><?php echo $row["comment"]; ?></td>-->
                <td><?php if (endsWith($row["alarm"], "R"))
                    echo 'Non-Reactive';
                else
                    echo 'Reactive'; ?></td>
                <td><?php echo $row["closedby"]; ?></td>
                <td><?php echo $row["closedtime"]; ?></td>


                <?php 
if($row["closedtime"]){
	$closed = new DateTime($row["closedtime"]);
	$received = new DateTime($row["receivedtime"]);
	$interval = $received->diff($closed); // difference = closed - received
	
	// Convert the interval to total seconds, then format it
	$seconds = ($interval->days * 24 * 60 * 60) +
			   ($interval->h * 60 * 60) +
			   ($interval->i * 60) +
			   $interval->s;
	
	// Calculate hours, minutes, and seconds
	$hours = floor($seconds / 3600);
	$minutes = floor(($seconds % 3600) / 60);
	$seconds = $seconds % 60;
	
	echo "<td>{$hours}h {$minutes}m {$seconds}s</td>";
	
}else{
	echo "<td>-</td>";

}
	
?>
	


                <td><?php echo $row["comment"]; ?></td>
                <td><?php echo $row["sendip"]; ?></td>
                <td><?php echo $incident_fetch["testingbyservice"]; ?></td>
                <td><?php echo $incident_fetch["remark"]; ?></td>
            </tr>

            <?php $sr++;
        } ?>



    </table>

    </form>

    <?php
    /*
   if($Prev_Page) 
   {
       echo " <center><a href=\"JavaScript:a('$Prev_Page','perpg')\"> << Back></center></a> ";
   }

   if($Page!=$Num_Pages)
   {
       echo " <center><a href=\"JavaScript:a('$Next_Page','perpg')\">Next >></center></a> ";
   }
   */
    ?>
    <!--<form name="frm" method="post" action="exportram.php" target="_new">
<input type="hidden" name="qr" value="<?php echo $qr22; ?>" readonly>
<input type="submit" name="cmdsub" value="Export" ></span>
</form>-->

    </div>
    </body>

    </html>

  