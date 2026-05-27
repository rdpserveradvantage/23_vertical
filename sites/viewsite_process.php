<?php include('../config.php');

$arr = explode(",", $_SESSION['permission']);
$project = $_REQUEST['project'];

$page = isset($_POST['Page']) && is_numeric($_POST['Page']) ? $_POST['Page'] : 1;
$records_per_page = isset($_POST['perpg']) && in_array($_POST['perpg'], [25, 50, 75, 100]) ? $_POST['perpg'] : 10;
$offset = ($page - 1) * $records_per_page;

$statement = "SELECT s.* FROM sites s WHERE 1 ";

// Apply filters
if (!empty($_REQUEST['cust'])) {
    $customer = $_REQUEST['cust'];
    $statement .= "AND s.Customer LIKE '%$customer%' ";
}
if (!empty($_REQUEST['bank'])) {
    $bank = $_REQUEST['bank'];
    $statement .= "AND s.Bank LIKE '%$bank%' ";
}
if (!empty($_REQUEST['lstatus']) && $_REQUEST['lstatus'] != 'PL') {
    $lstatus = $_REQUEST['lstatus'];
    $statement .= "AND s.live LIKE '%$lstatus%' ";
}
if (!empty($_REQUEST['lstatus']) && $_REQUEST['lstatus'] == 'PL') {
    $lstatus = $_REQUEST['lstatus'];
    $statement .= "AND s.live LIKE 'Y' and partial_live='1' ";
}
if (!empty($_REQUEST['cities'])) {
    $cities = $_REQUEST['cities'];
    $statement .= "AND s.City LIKE '%$cities%' ";
}
if (!empty($_REQUEST['DVRIP'])) {
    $DVRIP = $_REQUEST['DVRIP'];
    $statement .= "AND s.DVRIP LIKE '%$DVRIP%' ";
}
if (!empty($_REQUEST['atmid'])) {
    $atmid = $_REQUEST['atmid'];
    $statement .= "AND (s.ATMID LIKE '%$atmid%' or s.ATMID_2 LIKE '%$atmid%') ";
}
if (!empty($_REQUEST['track'])) {
    $track = $_REQUEST['track'];
    $statement .= "AND s.TrackerNo LIKE '%$track%' ";
}
if (!empty($_REQUEST['F_date']) && !empty($_REQUEST['T_date'])) {
    $fromdt = $_REQUEST['F_date'];
    $todt = $_REQUEST['T_date'];
    $statement .= "AND (s.live_date BETWEEN '$fromdt' AND '$todt') ";
} else if (!empty($_REQUEST['F_date'])) {
    $fromdt = $_REQUEST['F_date'];
    $statement .= "AND s.live_date LIKE '$fromdt'";
} else if (!empty($_REQUEST['T_date'])) {
    $todt = $_REQUEST['T_date'];
    $statement .= "AND s.live_date LIKE '$todt'";
}

$withoutLimitsql = $statement;
$sqlCount = mysqli_query($con, $statement);
$total_records = mysqli_num_rows($sqlCount);

//$statement .= "LIMIT $offset, $records_per_page";
$result = mysqli_query($con, $statement);

?>

<div class="total_n_export" style="display: flex; justify-content: space-between;">
    <h6 class="mb-0 text-uppercase">Total Records: <?php echo $total_records; ?></h6>
    <!-- <form action="./exportrecordsrms.php">
        <input type="hidden" name="exportsql" value="<?php echo $withoutLimitsql; ?>">
        <button type="submit" class="btn btn-outline-info px-5 radius-30">
            <i class="bx bx-cloud-download mr-1"></i>Export
        </button>
    </form> -->
</div>

<hr>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="example2" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Unique ID</th>
                        <th>Customer</th>
                        <?php if ($_SESSION['id'] == "93" || $_SESSION['id'] == "46" || $_SESSION['id'] == "27" || $_SESSION['id'] == "90" || $_SESSION['id'] == "28" || $_SESSION['id'] == "74") {
                            ?>
                            <th>Live</th>
                        <?php } ?>
                        <th>Bank</th>
                        <th>Tracker No</th>
                        <th>Comfort ID</th>
                        <th>ATMID</th>
                        <th>OLD ATMID</th>
                        <th>ATMID_2</th>
                        <th>ATMID_3</th>
                        <th>ATMShortName</th>
                        <th>SiteAddress</th>
                        <th>City</th>
                        <th>State</th>
                        <th>Zone</th>
                        <th>CTS_LocalBranch</th>
                        <th>Panel_Make</th>
                        <th>OldPanelID</th>
                        <th>NewPanelID</th>
                        <th>PanelIP</th>
                        <th>DVRIP</th>
                        <th>DVRName</th>
                        <th>DVR_Model_num</th>
                        <th>Router_Model_num</th>
                        <th>UserName</th>
                        <th>Password</th>
                        <th>Live</th>
                        <th>LiveDate</th>
                        <th>Installation Engineer Name</th>
                        <th>CTS Engineer Name</th>
                        <th>CTS Engineer Number</th>
                        <th>GSM Number</th>
                        <th>CSS BM</th>
                        <th>CSS BM Number</th>
                        <th>CSS BM Email</th>
                        <th>Back Officer Name</th>
                        <th>Back Officer Number</th>
                        <th>HeadSupervisor Name</th>
                        <th>HeadSupervisor Number</th>
                        <th>Supervisor Name</th>
                        <th>Supervisor number</th>
                        <th>RA Name</th>
                        <th>RA Number</th>
                        <th>Police Station</th>
                        <th>Police number</th>
                        <th>Fire Station Name</th>
                        <th>Fire Station number</th>
                        <th>Atm Officer Name</th>
                        <th>Atm Officer Number</th>
                        <th>atm_officer_email</th>
                        <th>zonal_co_ordinator_name</th>
                        <th>zonal_co_ordinator_number</th>
                        <th>zonal_co_ordinator_email</th>
                        <th>Bank Officer Name</th>
                        <th>Bank Officer Number</th>
                        <th>Bank Officer Email ID</th>
                        <th>CO Owner Name</th>
                        <th>CO Owner Number</th>
                        <th>CO Owner Email ID</th>
                        <th>Zonal Name</th>
                        <th>Zonal Number</th>
                        <th>Zonal Email ID</th>
                        <th>Site Add Date</th>
                        <th>Site Add By</th>
                        <th>Site Edit By</th>
                        <th>Remark</th>
                        <th>RouterIp </th>
                        <th>Edit </th>
                        <th>Edit QRT DATA</th>
                        <th>Image</th>
                        <th>Update/Transfer</th>
                        <?php if ($_SESSION['id'] == 27 || $_SESSION['id'] == 24) { ?>
                            <th>Send Mail</th>
                        <?php } ?>
                        <th>Testing</th>
                        <th>Sim number</th>
                        <th>Sim Owner</th>
                        <th>Live date and time</th>
                        <th>Camera IP </th>
                        <th>Port</th>
                        <th>Ip Camera</th>
                        <th>panel_power_connection</th>

                        <th>CE Name</th>
                        <th>CE Number</th>
                        <th>CE Email</th>

                        <th>CM Name</th>
                        <th>CM Number</th>
                        <th>CM Email</th>

                        <th>SCM Name</th>
                        <th>SCM Number</th>
                        <th>SCM Email</th>


                    </tr>
                </thead>
                <tbody>
                <?php
        $srno = $offset + 1;
        while ($row = mysqli_fetch_array($result)) {
          $site_id = $row['SN'];

          $sql1 = "select * from esurvsites where ATM_ID='" . $row["ATMID"] . "'";
          $rsult1 = mysqli_query($conn, $sql1);
          $row1 = mysqli_fetch_array($rsult1);

          $ce_name = $row1['ce_name'];
          $ce_number = $row1['ce_number'];
          $ce_email = $row1['ce_email'];

          $cm_name = $row1['cm_name'];
          $cm_number = $row1['cm_number'];
          $cm_email = $row1['cm_email'];

          $scm_name = $row1['scm_name'];
          $scm_number = $row1['scm_number'];
          $scm_email = $row1['scm_email'];

          $sql2 = "select files from site_attachment where site_id='" . $row[0] . "' order by id desc";
          $result2 = mysqli_query($conn, $sql2);
          $row2 = mysqli_fetch_array($result2);

          ?>
          <tr style="background-color:#cfe8c7">
            <td>
              <?php echo $srno; ?>
            </td>

            <td>
              <?php echo $row["unique_id"]; ?>
            </td>

            <td>
              <?php echo $row["Customer"]; ?>
            </td>
            <?php if ($_SESSION['id'] == "93" || $_SESSION['id'] == "46" || $_SESSION['id'] == "27" || $_SESSION['id'] == "90" || $_SESSION['id'] == "28" || $_SESSION['id'] == "74") {
              ?>
              <td>
                <a href="updateSites.php?process=rms&id=<?php echo $row[0]; ?>">Live</a>

                <?php $rms_sql = mysqli_query($conn, "select * from rms_update where rms_id = '" . $row[0] . "'");
                if ($rms_sql_result = mysqli_fetch_assoc($rms_sql)) { ?>

                  | <a href="tcpdf/TCPDF-main/examples/report.php?id=<?php echo $row[0]; ?>" target="_blank">PDF</a>
                <?php } ?>
              </td>

            <?php } ?>
            <td>
              <?php echo $row["Bank"]; ?>
            </td>
            <td>
              <?php echo $row["TrackerNo"]; ?>
            </td>
            <td><?php echo ''; ?></td>

            <td>
              <?php echo $row["ATMID"]; ?>
            </td>
            <td>
              <?php echo $row["old_atmid"]; ?>
            </td>

            <td>
              <?php echo $row["ATMID_2"]; ?>
            </td>
            <td>
              <?php echo $row["ATMID_3"]; ?>
            </td>

            <td>
              <?php echo $row["ATMShortName"]; ?>
            </td>
            <td>
              <?php echo $row["SiteAddress"]; ?>
            </td>
            <td>
              <?php echo $row["City"]; ?>
            </td>
            <td>
              <?php echo $row["State"]; ?>
            </td>
            <td>
              <?php echo $row["Zone"]; ?>
            </td>
            <td>
              <?php echo $row1["CTS_LocalBranch"]; ?>
            </td>
            <td>
              <?php echo $row["Panel_Make"]; ?>
            </td>
            <td>
              <?php echo $row["OldPanelID"]; ?>
            </td>
            <td>
              <?php echo $row["NewPanelID"]; ?>
            </td>
            <td>
              <?php echo $row["PanelIP"]; ?>
            </td>
            <td>
              <?php echo $row["DVRIP"]; ?>
            </td>

            <td>
              <?php echo $row["DVRName"]; ?>
            </td>
            <td>
              <?php echo $row["DVR_Model_num"]; ?>
            </td>
            <td>
              <?php echo $row["Router_Model_num"]; ?>
            </td>
            <td>
              <?php echo $row["UserName"]; ?>
            </td>
            <td>
              <?php echo $row["Password"]; ?>
            </td>

            <td>
              <?php echo $row["live"]; ?>
              <br>
              <a href="view_live_history.php?id=<?php echo $site_id; ?>&table=sites" target="_blank">View History</a>
            </td>

            <td>
              <?php echo $row["live_date"]; ?>
            </td>
            <td>
              <?php echo $row["eng_name"]; ?>
            </td>
            <td>
              <?php
              echo $row1["CTS_Engineer_Name"]; ?>
            </td>
            <td>
              <?php echo $row1["CTS_Engineer_Number"]; ?>
            </td>
            <td>
              <?php echo $row1['TwoWayNumber']; ?>
            </td>
            <td>
              <?php echo $row1["CSSBM"]; ?>
            </td>
            <td>
              <?php echo $row1["CSSBMNumber"]; ?>
            </td>
            <td>
              <?php echo $row1["CSSBM_Email"]; ?>
            </td>

            <td>
              <?php echo $row1["BackofficerName"]; ?>
            </td>
            <td>
              <?php echo $row1["BackofficerNumber"]; ?>
            </td>
            <td>
              <?php echo $row1["HeadSupervisorName"]; ?>
            </td>
            <td>
              <?php echo $row1["HeadSupervisorNumber"]; ?>
            </td>
            <td>
              <?php echo $row1["SupervisorName"]; ?>
            </td>
            <td>
              <?php echo $row1["Supervisornumber"]; ?>
            </td>

            <td>
              <?php echo $row1["RA_QRT_NAME"]; ?>
            </td>
            <td>
              <?php echo $row1["RA_QRT_NUMBER"]; ?>
            </td>

            <td>
              <?php echo $row1["Policestation"]; ?>
            </td>
            <td>
              <?php echo $row1["Polstnname"]; ?>
            </td>

            <td>
              <?php echo $row1["firestation_name"]; ?>
            </td>
            <td>
              <?php echo $row1["firestation_number"]; ?>
            </td>
            <td>
              <?php echo $row1["atm_officer_name"]; ?>
            </td>
            <td>
              <?php echo $row1["atm_officer_number"]; ?>
            </td>
            <td>
              <?php echo $row1["atm_officer_email"]; ?>
            </td>
            <td>
              <?php echo $row1["zonal_co_ordinator_name"]; ?>
            </td>
            <td>
              <?php echo $row1["zonal_co_ordinator_number"]; ?>
            </td>
            <td>
              <?php echo $row1["zonal_co_ordinator_email"]; ?>
            </td>
            <td>
              <?php echo $row1["bank_officer_name"]; ?>
            </td>
            <td>
              <?php echo $row1["bank_officer_number"]; ?>
            </td>
            <td>
              <?php echo $row1['Bank_Officer_Email_ID']; ?>
            </td>
            <td>
              <?php echo $row1['CO_Owner_Name']; ?>
            </td>
            <td>
              <?php echo $row1['CO_Owner_Number']; ?>
            </td>
            <td>
              <?php echo $row1['CO_Owner_Email_ID']; ?>
            </td>
            <td>
              <?php echo $row1['Zonal_Name']; ?>
            </td>
            <td>
              <?php echo $row1['Zonal_Number']; ?>
            </td>
            <td>
              <?php echo $row1['Zonal_Email_ID']; ?>
            </td>
            <td>
              <?php echo $row["current_dt"]; ?>
            </td>
            <td>
              <?php echo $row["addedby"]; ?>
            </td>
            <td><a
                onclick="window.open('sitelogview.php?siteid=<?php echo $row[0]; ?>', '_blank', 'location=yes,height=500,width=1200,left=100,scrollbars=yes,status=yes');"
                style="color: red;">view</a></br></br>
              <?php echo $row["editby"]; ?>
            </td>
            <td>
              <?php echo $row["site_remark"]; ?>
            </td>
            <td>
              <?php echo $row["RouterIp"]; ?>
            </td>
            <td>
              <?php if (in_array(51, $arr)) { ?>
                <a href="edit2Demo.php?atmid=<?php echo $row[0]; ?>" title="Edit" class="icon-1 info-tooltip">Edit</a>
               
              <?php } ?>
            </td>
            <td>
              <?php if (in_array(109, $arr)) { ?>
                <a href="edit2QrtData.php?atmid=<?php echo $row[0]; ?>" title="Edit" class="icon-1 info-tooltip">Edit QRT Data</a>
              <?php } ?>
            </td>
            <td><a href="<?php echo $row2["files"] ?>">
                <?php
                echo
                  $row2["files"] ? '<img src="' . $row2["files"] . '" height="120" width="120" download />' : 'No files';
                ?>
              </a></td>
            <td>
              <?php if (in_array(51, $arr)) { ?><a href="editwith_update.php?atmid=<?php echo $row[5]; ?>" title="Edit"
                  class="icon-1 info-tooltip">update</a>
              <?php } ?>
              <br>
              <?php if ($row["live"] == 'Y' || $row["live"] == 'N' || $row["live"] == 'P' || $row["live"] == 'T') { ?><span
                  style="cursor:pointer;color:red;" onclick="transfer_site('<?php echo $row["SN"]; ?>')">Transfer Site
                  Data</span>
              <?php } ?>
            </td>
            <?php if (($_SESSION['id'] == 24 && $row["live"] == 'Y') || ($_SESSION['id'] == 27 && $row["live"] == 'Y')) { ?>
              <td>
                <a href="gmail_attached?ids=<?php echo $row[0]; ?>" title="send" class="icon-1 info-tooltip">Send Mail</a>
              </td>
            <?php } ?>
            <td>
              <?php if ($row["live"] != "T") { ?>
                <!-- <input type="button" value="Testing" id="testing<?php echo $row[0]; ?>" name="testing<?php echo $row[0]; ?>" onclick="TestingAction1('T','<?php echo $row[0]; ?>','<?php echo $row['ATMID']; ?>')" /> -->
              <?php } else { ?>
                <!-- <input type="button" value="Live" id="Live<?php echo $row[0]; ?>" name="Live<?php echo $row[0]; ?> onclick="TestingAction1('Y','<?php echo $row[0]; ?>','<?php echo $row['ATMID']; ?>')" /> -->
              <?php } ?>
            </td>
            <td>
              <?php echo getsiminfo($row["ATMID"], 'simnnumber'); ?>
            </td>
            <td>
              <?php echo getsiminfo($row["ATMID"], 'simowner'); ?>
            </td>
            <td><?php echo $row["live_date"]; ?></td>
            <td>
              <?php
              $data = '';
              $data = get_sites_info($row["ATMID"], 'cam_ip');
              foreach ($data as $key => $value) {
                echo $value;
                echo '<br>';
              }
              ?>
            </td>
            <td>
              <?php
              $data = '';
              $data = get_sites_info($row["ATMID"], 'port');
              foreach ($data as $key => $value) {
                echo $value;
                echo '<br>';
              }
              ?>
            </td>
            <td>
              <?php
              $data = '';
              $data = get_sites_info($row["ATMID"], 'cam_name');
              foreach ($data as $key => $value) {
                echo $value;
                echo '<br>';
              }
              ?>
            </td>
            <td><?php echo $row['panel_power_connection']; ?></td>


            
          <td><?php echo $ce_name; ?></td>
          <td><?php echo $ce_number; ?></td>
          <td><?php echo $ce_email; ?></td>

          <td><?php echo $cm_name; ?></td>
          <td><?php echo $cm_number; ?></td>
          <td><?php echo $cm_email; ?></td>
          
          <td><?php echo $scm_name; ?></td>
          <td><?php echo $scm_number; ?></td>
          <td><?php echo $scm_email; ?></td>


          </tr>
          <?php
          $srno++;
        }
        ?>
                </tbody>
                <tfoot>
                <tr>
                        <th>Sr No</th>
                        <th>Unique ID</th>
                        <th>Customer</th>
                        <?php if ($_SESSION['id'] == "93" || $_SESSION['id'] == "46" || $_SESSION['id'] == "27" || $_SESSION['id'] == "90" || $_SESSION['id'] == "28" || $_SESSION['id'] == "74") {
                            ?>
                            <th>Live</th>
                        <?php } ?>
                        <th>Bank</th>
                        <th>Tracker No</th>
                        <th>Comfort ID</th>
                        <th>ATMID</th>
                        <th>OLD ATMID</th>
                        <th>ATMID_2</th>
                        <th>ATMID_3</th>
                        <th>ATMShortName</th>
                        <th>SiteAddress</th>
                        <th>City</th>
                        <th>State</th>
                        <th>Zone</th>
                        <th>CTS_LocalBranch</th>
                        <th>Panel_Make</th>
                        <th>OldPanelID</th>
                        <th>NewPanelID</th>
                        <th>PanelIP</th>
                        <th>DVRIP</th>
                        <th>DVRName</th>
                        <th>DVR_Model_num</th>
                        <th>Router_Model_num</th>
                        <th>UserName</th>
                        <th>Password</th>
                        <th>Live</th>
                        <th>LiveDate</th>
                        <th>Installation Engineer Name</th>
                        <th>CTS Engineer Name</th>
                        <th>CTS Engineer Number</th>
                        <th>GSM Number</th>
                        <th>CSS BM</th>
                        <th>CSS BM Number</th>
                        <th>CSS BM Email</th>
                        <th>Back Officer Name</th>
                        <th>Back Officer Number</th>
                        <th>HeadSupervisor Name</th>
                        <th>HeadSupervisor Number</th>
                        <th>Supervisor Name</th>
                        <th>Supervisor number</th>
                        <th>RA Name</th>
                        <th>RA Number</th>
                        <th>Police Station</th>
                        <th>Police number</th>
                        <th>Fire Station Name</th>
                        <th>Fire Station number</th>
                        <th>Atm Officer Name</th>
                        <th>Atm Officer Number</th>
                        <th>atm_officer_email</th>
                        <th>zonal_co_ordinator_name</th>
                        <th>zonal_co_ordinator_number</th>
                        <th>zonal_co_ordinator_email</th>
                        <th>Bank Officer Name</th>
                        <th>Bank Officer Number</th>
                        <th>Bank Officer Email ID</th>
                        <th>CO Owner Name</th>
                        <th>CO Owner Number</th>
                        <th>CO Owner Email ID</th>
                        <th>Zonal Name</th>
                        <th>Zonal Number</th>
                        <th>Zonal Email ID</th>
                        <th>Site Add Date</th>
                        <th>Site Add By</th>
                        <th>Site Edit By</th>
                        <th>Remark</th>
                        <th>RouterIp </th>
                        <th>Edit </th>
                        <th>Edit QRT DATA</th>
                        <th>Image</th>
                        <th>Update/Transfer</th>
                        <?php if ($_SESSION['id'] == 27 || $_SESSION['id'] == 24) { ?>
                            <th>Send Mail</th>
                        <?php } ?>
                        <th>Testing</th>
                        <th>Sim number</th>
                        <th>Sim Owner</th>
                        <th>Live date and time</th>
                        <th>Camera IP </th>
                        <th>Port</th>
                        <th>Ip Camera</th>
                        <th>panel_power_connection</th>

                        <th>CE Name</th>
                        <th>CE Number</th>
                        <th>CE Email</th>

                        <th>CM Name</th>
                        <th>CM Number</th>
                        <th>CM Email</th>

                        <th>SCM Name</th>
                        <th>SCM Number</th>
                        <th>SCM Email</th>


                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div> 
