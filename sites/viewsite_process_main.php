<?php include('../config.php');

$page = isset($_POST['Page']) && is_numeric($_POST['Page']) ? $_POST['Page'] : 1;
$records_per_page = isset($_POST['perpg']) && in_array($_POST['perpg'], [25, 50, 75, 100]) ? $_POST['perpg'] : 10;
$offset = ($page - 1) * $records_per_page;

$statement = "SELECT s.* ,
e.TwoWayNumber, e.atm_officer_name, e.atm_officer_number, e.EMail_ID
FROM sites s
LEFT JOIN esurvsites e ON s.ATMID = e.ATM_ID
WHERE 1 ";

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
$sql = mysqli_query($con, $statement);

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
                        <th>Client</th>
                        <th>Status</th>
                        <th>Site Name</th>
                        <th>Branch Code</th>
                        <th>Address</th>
                        <th>Branch Two Way Number</th>
                        <th>State</th>
                        <th>Zone</th>
                        <th>City</th>
                        <th>ATM Two Way Number</th>
                        <th>Contact Person</th>
                        <th>Contact No.</th>
                        <th>DVR Model</th>
                        <th>DVR UserName</th>
                        <th>DVR Password</th>
                        <th>DVR Port</th>
                        <th>DVR IP</th>
                        <th>Panel ID</th>
                        <th>Email</th>
                        <th>Pincode</th>
                        <th>Panel Type</th>
                        <th>Panel Port</th>
                        <th>Panel Model</th>
                        <th>Site Id</th>
                        <th>CRA Company</th>
                        <th>HK Company</th>
                        <th>ATM 1 ID</th>
                        <th>ATM 2 ID</th>
                        <th>Router Name</th>
                        <th>Router Serial Number</th>
                        <th>DVR Serial Number</th>
                        <th>Router Connection Number</th>
                        <th>Router SIM Name</th>
                        <th>Router SIM ICCID Number</th>
                        <th>Customer LiveDate</th>
                        <th>Remark</th>
                        <th>SiteID2</th>
                        <th>AccountNumber</th>
                    </tr>
                </thead>
                <tbody>
                        <?php
                    $i = 1 + $offset; // Adjust index based on current page and offset
                    while ($row = mysqli_fetch_array($sql)) {
                        $site_id = $row['SN'];
                        // $sql1 = "SELECT * FROM esurvsites WHERE ATM_ID='" . $row["ATMID"] . "'";
                        // $result1 = mysqli_query($conn, $sql1);
                        // $row1 = mysqli_fetch_array($result1);

                        $sql2 = "SELECT files FROM site_attachment WHERE site_id='" . $row[0] . "' ORDER BY id DESC";
                        $result2 = mysqli_query($conn, $sql2);
                        $row2 = mysqli_fetch_array($result2);

                        $sql3 = "SELECT * FROM sites_siminfo WHERE atmid='" . $row["ATMID"] . "' ORDER BY id DESC LIMIT 1";
                        $result3 = mysqli_query($conn, $sql3);
                        $row3 = mysqli_fetch_array($result3);

                        if ($row["live"] == 'Y') {
                            $status = 'Live';
                        } else if ($row["live"] == 'T') {
                            $status = 'Testing';
                        } else if ($row["live"] == 'P') {
                            $status = 'Pending';
                        } else if ($row["live"] == 'N') {
                            $status = 'In Active';
                        } else if ($row["live"] == 'PL') {
                            $status = 'Partial Live';
                        }
                    ?>
                        <tr style="background-color:#cfe8c7">
                            <td><?php echo $i; ?></td>
                            <td><?php echo !empty($row["Customer"]) ? $row["Customer"] : '-'; ?></td>
                            <td><?php echo $status; ?></td>
                            <td><?php echo !empty($row["ATMShortName"]) ? $row["ATMShortName"] : '-'; ?></td>
                            <td><?php echo !empty($row["CTS_LocalBranch"]) ? $row["CTS_LocalBranch"] : '-'; ?></td>
                            <td><?php echo !empty($row["SiteAddress"]) ? $row["SiteAddress"] : '-'; ?></td>
                            <td><?php echo !empty($row["Branch2wayNumber"]) ? $row["Branch2wayNumber"] : '-'; ?></td>
                            <td><?php echo !empty($row["State"]) ? $row["State"] : '-'; ?></td>
                            <td><?php echo !empty($row["Zone"]) ? $row["Zone"] : '-'; ?></td>
                            <td><?php echo !empty($row["City"]) ? $row["City"] : '-'; ?></td>
                            <td><?php echo !empty($row["TwoWayNumber"]) ? $row["TwoWayNumber"] : '-'; ?></td>
                            <td><?php echo !empty($row["atm_officer_name"]) ? $row["atm_officer_name"] : '-'; ?></td>
                            <td><?php echo !empty($row["atm_officer_number"]) ? $row["atm_officer_number"] : '-'; ?></td>
                            <td><?php echo !empty($row['DVRName']) ? $row['DVRName'] : '-'; ?></td>
                            <td><?php echo !empty($row['UserName']) ? $row['UserName'] : '-'; ?></td>
                            <td><?php echo !empty($row['Password']) ? $row['Password'] : '-'; ?></td>
                            <td><?php echo !empty($row['dvr_port']) ? $row['dvr_port'] : '-'; ?></td>
                            <td><?php echo !empty($row['DVRIP']) ? $row['DVRIP'] : '-'; ?></td>
                            <td><?php echo !empty($row['NewPanelID']) ? $row['NewPanelID'] : '-'; ?></td>
                            <td><?php echo !empty($row['EMail_ID']) ? $row['EMail_ID'] : '-'; ?></td>
                            <td><?php echo !empty($row['Pincode']) ? $row['Pincode'] : '-'; ?></td>
                            <td><?php echo !empty($row['Panel_Make']) ? $row['Panel_Make'] : '-'; ?></td>
                            <td><?php echo !empty($row['panel_port']) ? $row['panel_port'] : '-'; ?></td>
                            <td><?php echo !empty($row['Panel_Make']) ? $row['Panel_Make'] : '-'; ?></td>
                            <td><?php echo !empty($row["ATMID"]) ? $row["ATMID"] : '-'; ?></td>
                            <td><?php echo !empty($row['CRA_Company']) ? $row['CRA_Company'] : '-'; ?></td>
                            <td><?php echo !empty($row['Housekeeping_Company']) ? $row['Housekeeping_Company'] : '-'; ?></td>
                            <td><?php echo !empty($row["ATMID"]) ? $row["ATMID"] : '-'; ?></td>
                            <td><?php echo !empty($row["ATMID_2"]) ? $row["ATMID_2"] : '-'; ?></td>
                            <td><?php echo !empty($row['Router_Model_num']) ? $row['Router_Model_num'] : '-'; ?></td>
                            <td><?php echo !empty($row['Router_Serial_Number']) ? $row['Router_Serial_Number'] : '-'; ?></td>
                            <td><?php echo !empty($row['DVR_Serial_Number']) ? $row['DVR_Serial_Number'] : '-'; ?></td>
                            <td><?php echo !empty($row['Router_Connection_Number']) ? $row['Router_Connection_Number'] : '-'; ?></td>
                            <td><?php echo !empty($row3['simname']) ? $row3['simname'] : '-'; ?></td>
                            <td><?php echo !empty($row3['simnnumber']) ? $row3['simnnumber'] : '-'; ?></td>
                            <td><?php echo !empty($row['live_date']) ? $row['live_date'] : '-'; ?></td>
                            <td><?php echo !empty($row['site_remark']) ? $row['site_remark'] : '-'; ?></td>
                            <td><?php echo !empty($row["ATMID_2"]) ? $row["ATMID_2"] : '-'; ?></td>
                            <td><?php echo !empty($row['AccountNumber']) ? $row['AccountNumber'] : '-'; ?></td>
                        </tr>
                    <?php
                        $i++;
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Sr No</th>
                        <th>Client</th>
                        <th>Status</th>
                        <th>Site Name</th>
                        <th>Branch Code</th>
                        <th>Address</th>
                        <th>Branch Two Way Number</th>
                        <th>State</th>
                        <th>Zone</th>
                        <th>City</th>
                        <th>ATM Two Way Number</th>
                        <th>Contact Person</th>
                        <th>Contact No.</th>
                        <th>DVR Model</th>
                        <th>DVR UserName</th>
                        <th>DVR Password</th>
                        <th>DVR Port</th>
                        <th>DVR IP</th>
                        <th>Panel ID</th>
                        <th>Email</th>
                        <th>Pincode</th>
                        <th>Panel Type</th>
                        <th>Panel Port</th>
                        <th>Panel Model</th>
                        <th>Site Id</th>
                        <th>CRA Company</th>
                        <th>HK Company</th>
                        <th>ATM 1 ID</th>
                        <th>ATM 2 ID</th>
                        <th>Router Name</th>
                        <th>Router Serial Number</th>
                        <th>DVR Serial Number</th>
                        <th>Router Connection Number</th>
                        <th>Router SIM Name</th>
                        <th>Router SIM ICCID Number</th>
                        <th>Customer LiveDate</th>
                        <th>Remark</th>
                        <th>SiteID2</th>
                        <th>AccountNumber</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div> 
