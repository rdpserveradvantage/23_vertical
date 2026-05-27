<?php include('../header.php'); ?>

<div class="page-content">
    <?php

    $customer = 'AXIS_Bank';
    $atmid = '';


    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);


    // Check if form submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Retrieve form data
        $atmid = isset($_POST['atmid']) ? $_POST['atmid'] : '';
    }
    ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />


    <?php


    $page = isset($_REQUEST['Page']) && is_numeric($_REQUEST['Page']) ? $_REQUEST['Page'] : 1;
    $records_per_page = isset($_REQUEST['perpg']) && in_array($_REQUEST['perpg'], [25, 50, 75, 100]) ? $_REQUEST['perpg'] : 10;
    $offset = ($page - 1) * $records_per_page;



    $abc = "
  SELECT
  ds.CTSLocalBranch,
  ds.ATMID_2,
  ds.ATMID_3,
  ds.ATMID_4,
  ds.old_atmid,
  CASE
    WHEN (s.live_date IS NOT NULL) THEN s.live_date
    WHEN (ds.liveDate IS NOT NULL) THEN ds.liveDate
    ELSE o.`Live Date`
  END AS live_date,

  s.NewPanelID,
  s.Panel_Make,
  CASE
    WHEN (s.ATMID IS NOT NULL) THEN s.ATMID
    WHEN (ds.ATMID IS NOT NULL) THEN ds.ATMID
    WHEN (d.atmid IS NOT NULL) THEN d.atmid

    ELSE o.ATMID
  END AS ATMID,
  CASE
    WHEN (s.Bank IS NOT NULL) THEN s.Bank
    WHEN (ds.Bank IS NOT NULL) THEN ds.Bank
    ELSE o.Bank
  END AS Bank,
  CASE
    WHEN (s.Customer IS NOT NULL) THEN s.Customer
    WHEN (ds.Customer IS NOT NULL) THEN ds.Customer
    ELSE o.Customer
  END AS Customer,
  CASE
    WHEN (s.City IS NOT NULL) THEN s.City
    WHEN (ds.City IS NOT NULL) THEN ds.City
    ELSE o.city
  END AS City,
  CASE
      WHEN (s.State IS NOT NULL) THEN s.State
      WHEN (ds.State IS NOT NULL) THEN ds.State
      ELSE o.State
      END AS State,
  CASE
    WHEN (s.Zone IS NOT NULL) THEN s.Zone
    WHEN (ds.Zone IS NOT NULL) THEN ds.Zone
    ELSE o.zone
  END AS Zone,    
  CASE
    WHEN (s.SiteAddress IS NOT NULL) THEN s.SiteAddress
    WHEN (ds.SiteAddress IS NOT NULL) THEN ds.SiteAddress
    ELSE o.Address
  END AS SiteAddress,
  CASE
    WHEN (s.project IS NOT NULL) THEN s.project
    WHEN (ds.project IS NOT NULL) THEN ds.project
    ELSE o.project
  END AS 'Project',


  d.IPAddress as 'IP Address',
  d.dvrname as 'DVR Name',
  

(CASE
  WHEN d.status = 1 THEN 'Online'
  ELSE 'Offline'
END) AS ping_status,
DATE_FORMAT(d.last_communication, '%Y-%m-%d %H:%i:%s') AS last_communication,

  CASE
        WHEN DATE(d.cdate) = CURDATE() AND (d.login_status = 0) THEN 'Online'
        ELSE 'Offline'
  END AS 'Network Status',
  CASE
  WHEN DATE(d.cdate) = CURDATE() AND d.login_status = 0 THEN
      CASE
          WHEN d.latency = '' THEN '-'
          WHEN d.latency IS NULL THEN '-'
          ELSE d.latency
      END
  ELSE '-'
END AS 'Latency',
  
  CASE
  WHEN DATE(d.cdate) = CURDATE() AND d.login_status = 0 THEN
        CASE
            WHEN d.status = 1 THEN 'Online'
            ELSE 'Offline'
        END
      ELSE 'Offline'
  END AS 'DVR Status',


  DATE_FORMAT(d.cdate, '%d-%m-%Y %H:%i:%s') AS 'Current Date',
  CASE
      WHEN d.dvr_time = '' OR d.dvr_time IS NULL THEN '00-00-0000 00:00:00'
      ELSE DATE_FORMAT(d.dvr_time, '%d-%m-%Y %H:%i:%s')
  END AS 'DVR Time',

    CASE 
    WHEN d.dvr_time IS NOT NULL THEN 
        CASE 
            WHEN d.cdate >= d.dvr_time THEN
                CONCAT(
                    FLOOR(TIMESTAMPDIFF(SECOND, d.dvr_time, d.cdate) / 3600), ':',
                    LPAD(FLOOR(TIMESTAMPDIFF(SECOND, d.dvr_time, d.cdate) % 3600 / 60), 2, '0'), ':',
                    LPAD(TIMESTAMPDIFF(SECOND, d.dvr_time, d.cdate) % 60, 2, '0')
                )
            ELSE
                CONCAT(
                    '-', FLOOR(TIMESTAMPDIFF(SECOND, d.cdate, d.dvr_time) / 3600), ':',
                    LPAD(FLOOR(TIMESTAMPDIFF(SECOND, d.cdate, d.dvr_time) % 3600 / 60), 2, '0'), ':',
                    LPAD(TIMESTAMPDIFF(SECOND, d.cdate, d.dvr_time) % 60, 2, '0')
                )
        END
    ELSE '00:00:00'
END AS 'Time Difference' ,
  
  CASE
  WHEN d.dvr_time = '' OR d.dvr_time IS NULL THEN 'Not Working'
  WHEN (d.cam1 = '') THEN 'Not Working'
  WHEN (d.cam1 IS NULL) THEN 'Not Working'
  WHEN (d.login_status = 1) THEN 'Not Working'
  ELSE  d.cam1 
  END AS cam1,
  
    CASE
  WHEN d.dvr_time = '' OR d.dvr_time IS NULL THEN 'Not Working'
  WHEN (d.cam2 = '') THEN 'Not Working'
  WHEN (d.cam2 IS NULL) THEN 'Not Working'
  WHEN (d.login_status = 1) THEN 'Not Working'
  ELSE  d.cam2 
  END AS cam2,

    CASE
  WHEN d.dvr_time = '' OR d.dvr_time IS NULL THEN 'Not Working'
  WHEN (d.cam3 = '') THEN 'Not Working'
  WHEN (d.cam3 IS NULL) THEN 'Not Working'
  WHEN (d.login_status = 1) THEN 'Not Working'
  ELSE  d.cam3 
  END AS cam3,



  CASE
  WHEN d.dvr_time = '' OR d.dvr_time IS NULL THEN '-'
  WHEN (d.cam4 = '') THEN 'Not Available'
  WHEN (d.cam4 IS NULL) THEN 'Not Available'
  WHEN (d.login_status = 1) THEN 'Not Available'
  ELSE  d.cam4
  END AS cam4
  ,
    
 
CASE
WHEN d.hdd IN('Yes','Normal','ok') THEN 'Working'
ELSE 'Not Working'
END AS 'HDD Status'
,


CASE
WHEN d.dvr_time = '' OR d.dvr_time IS NULL THEN '-'
WHEN COALESCE(d.recording_from, '') = '' THEN '-'
WHEN d.recording_from LIKE '%T%Z' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_from,
            '%Y-%m-%dT%H:%i:%sZ'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
    WHEN d.recording_from REGEXP '^[0-9]{4}-[0-9]{1,2}-[0-9]{1,2} [0-9]{1,2}:[0-9]{1,2}:[0-9]{1,2}$' THEN
    DATE_FORMAT(
      STR_TO_DATE(
          d.recording_from,
          '%Y-%m-%d %H:%i:%s'
      ),
      '%d-%m-%Y %H:%i:%s'
  )
WHEN d.recording_from REGEXP '^[0-9]{4}- [0-9]{1,2}-[0-9]{1,2}$' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_from,
            '%Y- %m-%d'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
    WHEN d.recording_from REGEXP '^[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}$' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_from,
            '%Y-%m-%d'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
WHEN d.recording_from REGEXP '^[0-9]{1,2} - [0-9]{1,2} - [0-9]{4}$' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_from,
            '%d - %m - %Y'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
WHEN d.recording_from REGEXP '^[0-9]{1,2}-[0-9]{1,2}-[0-9]{4}$' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_from,
            '%d-%m-%Y'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
ELSE '-'
END AS 'Recording From',

CASE
WHEN d.dvr_time = '' OR d.dvr_time IS NULL THEN '-'
WHEN COALESCE(d.recording_to, '') = '' THEN '-'
WHEN d.recording_to LIKE '%T%Z' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_to,
            '%Y-%m-%dT%H:%i:%sZ'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
    WHEN d.recording_to REGEXP '^[0-9]{4}-[0-9]{1,2}-[0-9]{1,2} [0-9]{1,2}:[0-9]{1,2}:[0-9]{1,2}$' THEN
    DATE_FORMAT(
      STR_TO_DATE(
          d.recording_to,
          '%Y-%m-%d %H:%i:%s'
      ),
      '%d-%m-%Y %H:%i:%s'
  )

WHEN d.recording_to REGEXP '^[0-9]{1,2} - [0-9]{1,2} - [0-9]{4}$' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_to,
            '%d - %m - %Y'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
WHEN d.recording_to REGEXP '^[0-9]{4}- [0-9]{1,2}-[0-9]{1,2}$' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_to,
            '%Y- %m-%d'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
    WHEN d.recording_to REGEXP '^[0-9]{4}-[0-9]{1,2}-[0-9]{1,2}$' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_to,
            '%Y-%m-%d'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
WHEN d.recording_to REGEXP '^[0-9]{1,2}-[0-9]{1,2}-[0-9]{4}$' THEN
    DATE_FORMAT(
        STR_TO_DATE(
            d.recording_to,
            '%d-%m-%Y'
        ),
        '%d-%m-%Y %H:%i:%s'
    )
ELSE '-'
END AS 'Recording To',

  CASE
  WHEN d.dvr_time = '' OR d.dvr_time IS NULL THEN 'Stop'
    WHEN (
      STR_TO_DATE(d.recording_to, '%d - %m - %Y') = CURDATE() 
      OR DATE_FORMAT(d.recording_to, '%Y-%m-%d') = CURDATE()
      OR STR_TO_DATE(d.recording_to, '%Y- %m- %d') = CURDATE()
    ) 
     THEN 'Running'
    ELSE 'Stop'
  END AS 'Recording To Status',
  
  ds.siteType,
  ds.noOfAtmInstalled,
    ds.noOfCamerasInstalled
  


  
  FROM
  all_dvr_live d
  LEFT JOIN
  sites s ON d.IPAddress = s.DVRIP AND s.live='Y'
LEFT JOIN
  dvronline o ON d.IPAddress = o.IPAddress  
LEFT JOIN
  dvrsite ds ON d.IPAddress = ds.DVRIP AND ds.live='Y'
  WHERE
    d.live = 'Y' 

    ";

    if (!empty($_REQUEST['atmid'])) {
        $abc .= " AND d.atmid LIKE '%" . $_REQUEST['atmid'] . "%'";
    }
    $abc .= " AND d.customer='AXIS_Bank'";


    // Query to get total records count
    $sqlCount = mysqli_query($con, $abc);
    $total_records = mysqli_num_rows($sqlCount);

    // Add LIMIT clause for pagination
    $abc .= " GROUP BY d.IPAddress ";
    $withoutLimitsql = $abc;

    $abc .= " LIMIT $offset, $records_per_page";
    $result = mysqli_query($con, $abc);

    // Function to generate pagination HTML
    function generatePagination($page, $total_pages, $records_per_page)
    {
        $html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
        if ($page > 1) {
            $html .= '<li class="page-item"><a class="page-link" href="#alldvrtable" onclick="submitForm(1, ' . $records_per_page . ');">First</a></li>';
            $html .= '<li class="page-item"><a class="page-link" href="#alldvrtable" onclick="submitForm(' . ($page - 1) . ', ' . $records_per_page . ');">Previous</a></li>';
        }
        $start = max(1, $page - 2);
        $end = min($total_pages, $page + 2);
        for ($i = $start; $i <= $end; $i++) {
            $html .= '<li class="page-item ' . ($page == $i ? 'active' : '') . '"><a class="page-link" href="#alldvrtable" onclick="submitForm(' . $i . ', ' . $records_per_page . ');">' . $i . '</a></li>';
        }
        if ($page < $total_pages) {
            $html .= '<li class="page-item"><a class="page-link" href="#alldvrtable" onclick="submitForm(' . ($page + 1) . ', ' . $records_per_page . ');">Next</a></li>';
            $html .= '<li class="page-item"><a class="page-link" href="#alldvrtable" onclick="submitForm(' . $total_pages . ', ' . $records_per_page . ');">Last</a></li>';
        }
        $html .= '</ul></nav>';
        return $html;
    }

    ?>

    <form id="searchForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <div class="row">
            <div class="col">
                <label for="customer">Customer:</label>
                <select name="customer" class="form-control form-control-sm mb-3" id="customer">
                    <?php
                    $xyzz = "SELECT name FROM customer WHERE status = 1 and name='AXIS_Bank'";
                    $runxyzz = mysqli_query($con, $xyzz);
                    while ($xyzfetchcus = mysqli_fetch_array($runxyzz)) {
                        echo '<option value="' . $xyzfetchcus['name'] . '">' . $xyzfetchcus['name'] . '</option>';
                    }
                    ?>
                </select>


            </div>
            <div class="col">
                <label for="atmid">ATMID</label>
                <input type="text" id="atmid" class="form-control form-control-sm mb-3" list="atmidOptions" name="atmid"
                    required placeholder="ATMID ...."
                    value="<?php echo isset($_REQUEST['atmid']) ? htmlspecialchars($_REQUEST['atmid']) : ''; ?>" />

                <datalist id="atmidOptions"></datalist>
            </div>

            <div class="col">
                <input type="hidden" name="Page" id="currentPage" value="<?php echo $page; ?>">
                <input type="hidden" name="perpg" id="perPage" value="<?php echo $records_per_page; ?>">
                <input type="button" onclick="submitForm(<?php echo $page; ?>, <?php echo $records_per_page; ?>);"
                    class="" value="Search">
                <!-- <br>
                <button type="button" class="badge bg-primary" id="submitForm" name="submit" onclick="submitForm()"
                    value="search">Search</button> -->
            </div>
        </div>

    </form>


    <br>
    <br>
    <br>
    <div class="card">
        <div class="card-body" style="overflow:auto;">

            <div class="total_n_export" id="tabletop" style="display: flex;
    justify-content: space-between;">


                <h6 class="mb-0 text-uppercase">Total Records : <?php echo $total_records; ?></h6>
                <form action="../export/export_newaxishealthcheckupreport.php" method="POST">
                    <input type="hidden" name="exportsql" value="<?php echo $withoutLimitsql; ?>">
                    <button type="submit" class="btn btn-outline-info btn-sm px-5 radius-30"><i
                            class="bx bx-cloud-download mr-1"></i>Export</button>
                </form>
            </div>



            <hr />


            <table id="alldvrtable" class="table1 table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>Sr.No</th>
                        <th>SITE ID</th>
                        <th>Bank</th>
                        <th>ATM ID 1</th>
                        <th>ATM ID 2</th>
                        <th>ATM ID 3</th>
                        <th>ATM ID 4</th>
                        <th>OLD ATM ID</th>
                        <th>SOL ID</th>
                        <th>Site Type</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>State</th>
                        <th>Zone</th>
                        <th>No of ATM Machine</th>
                        <th>No of Cameras Installed</th>
                        <th>Lobby Camera Status</th>
                        <th>Backroom Camera Status</th>
                        <th>Outdoor Camera Status</th>
                        <th>Pinhole Camera Status</th>
                        <th>Other Camera/Any if</th>
                        <th>Network Health(Last Connected Date and Time)</th>
                        <th>DVR Health</th>
                        <th>HDD Health</th>
                        <th>Footage Start Date and Time(Lobby Camera)</th>
                        <th>Footage Stop Date and Time(Lobby Camera)</th>
                        <th>2Way Audio Systems Status(Last checked Date)</th>
                        <th>Hooter Working (Last checked Date)</th>
                        <th>PIR Sensor Working (Last alert Date)</th>
                        <th>UPS Sensor (Last alert Date)</th>
                        <th>Camera Removal</th>
                        <th>Smoke Detector</th>
                        <th>Main Entry Shutter Sensor</th>
                        <th>ATM Removal Sensor Installed</th>
                        <th>ATM Thermal sensor</th>
                        <th>ATM vibration sensor</th>
                        <th>ATM Chest sensor</th>
                        <th>Glass Door Sensor</th>
                        <th>Backroom Door Key pad</th>
                        <th>EML Lock</th>
                        <th>Temperature sensor</th>
                        <th>Hood Door Sensor</th>
                        <th>AC Removal Sensor</th>
                        <th>Hardware related issue</th>
                        <th>Over-all Sensor System of the Site working</th>
                        <th>90 days Video Footage</th>
                        <th>Site up/Down/Closed</th>
                        <th>MSP dependency</th>
                        <th>Date</th>
                        <th>Ageing</th>
                        <th>Bucket</th>
                        <th>Remarks</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = ($page - 1) * $records_per_page + 1;
                    while ($row = mysqli_fetch_assoc($result)) {

                        $recordingFrom = null;
                        $recordingTo = null;



                        $atmid = $row['ATMID'];
                        $state = $row['State'];
                        $city = $row['City'];
                        $recordingFrom = isset($row['Recording From']) ? $row['Recording From'] : '';
                        $recordingTo = isset($row['Recording To']) ? $row['Recording To'] : '';
                        $CTSLocalBranch = $row['CTSLocalBranch'];
                        $ATMID_2 = $row['ATMID_2'];
                        $ATMID_3 = $row['ATMID_3'];
                        $ATMID_4 = $row['ATMID_4'];
                        $old_atmid = $row['old_atmid'];
                        $zone = $row['Zone'];


                        $siteType = $row['siteType'];
                        $noOfAtmInstalled = $row['noOfAtmInstalled'];
                        $noOfCamerasInstalled = $row['noOfCamerasInstalled'];


                        $formattedDifference = '-';
                        $difference_in_days = '-';

                        $recordingToTimestamp = strtotime($recordingTo);
                        $currentDatetimeTimestamp = strtotime($datetime);
                        $differenceInSeconds = $recordingToTimestamp - $currentDatetimeTimestamp;
                        $differenceInDays = $differenceInSeconds / (60 * 60 * 24);
                        // Check if the difference is 90 days or more
                        if ($differenceInDays >= 90) {
                            $footage_ninetydaysStatus = "Yes";
                        } else {
                            $footage_ninetydaysStatus = "No";
                        }



                        if (!empty($recordingFrom) && !empty($recordingTo)) {
                            try {
                                // Calculate day difference 
                                $from_timestamp = strtotime($recordingFrom);
                                $to_timestamp = strtotime($recordingTo);
                                $difference_in_seconds = $to_timestamp - $from_timestamp;
                                $difference_in_days = $difference_in_seconds / 86400;
                                $difference_in_days = round($difference_in_days);
                                // End
                                $datetime1 = new DateTime($recordingFrom);
                                $datetime2 = new DateTime($recordingTo);

                                // Calculate the difference between two DateTime objects
                                $difference = $datetime1->diff($datetime2);

                                // Format the difference into days, hours, and optionally minutes
                                $days = $difference->days;
                                $hours = $difference->h;
                                $minutes = $difference->i;

                                // Build the formatted string
                                if ($days > 0) {
                                    $formattedDifference = "$days days ";
                                }
                                if ($hours > 0) {
                                    $formattedDifference .= "$hours hours ";
                                }
                                if ($minutes > 0) {
                                    $formattedDifference .= "$minutes minutes";
                                }
                            } catch (Exception $e) {
                                // echo 'Error: ' . $e->getMessage(); // Handle any DateTime parsing exceptions here
                            }
                        } else {
                            echo 'something in else';
                        }

                        $bank = $row['Bank'];
                        $live_date = $row['live_date'];



                        $SiteAddress = $row['SiteAddress'];
                        $ip = $row['IP Address'];
                        $ping_status = $row['ping_status'];
                        $hdd_status = $row['HDD Status'];

                        $cam1 = $row['cam1'];
                        $cam2 = $row['cam2'];
                        $cam3 = $row['cam3'];
                        $cam4 = $row['cam4'];
                        $last_communication = $row['last_communication'];


                        // Get Panel Data
                        $panelsql = mysqli_query($con, "select * from panel_health where ip='" . $ip . "'");
                        $panelsql_result = mysqli_fetch_assoc($panelsql);

                        // var_dump($panelsql_result);
                        $panel_status = $panelsql_result['status'];
                        $panelMake = $panelsql_result['panelName'];


                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $CTSLocalBranch; ?></td>
                            <td><?php echo $bank; ?></td>
                            <td><?php echo $atmid; ?></td>
                            <td><?php echo $ATMID_2; ?></td>
                            <td><?php echo $ATMID_3; ?></td>
                            <td><?php echo $ATMID_4; ?></td>
                            <td><?php echo $old_atmid; ?></td>
                            <td><?php '';// sol id ?></td>
                            <td><?php echo $siteType; ?></td>
                            <td><?php echo $SiteAddress; ?></td>
                            <td><?php echo $city; ?></td>
                            <td><?php echo $state; ?></td>
                            <td><?php echo $zone; ?></td>
                            <td><?php echo $noOfAtmInstalled; ?></td>
                            <td><?php echo $noOfCamerasInstalled; ?></td>
                            <td><?php echo ucwords($cam1); ?></td>
                            <td><?php echo ''; ?></td>
                            <td><?php echo ''; ?></td>
                            <td><?php echo ''; ?></td>

                            <!-- Other Camera -->
                            <td><?php echo ''; ?></td>
                            <td><?php echo $last_communication; ?></td>

                            <!-- dvr health -->
                            <td><?php echo ''; ?></td>
                            <td><?php echo ''; ?></td>
                            <td><?php echo $recordingFrom; ?></td>
                            <td><?php echo $recordingTo; ?></td>

                            <!-- 2Way Audio Systems Status(Last checked Date) -->
                            <td><?php echo ''; ?></td>

                            <!-- Hooter Working (Last checked Date) -->
                            <td><?php echo ''; ?></td>

                            <!-- PIR Sensor Working (Last alert Date) -->
                            <td><?php echo ''; ?></td>

                            <!-- UPS Sensor (Last alert Date) -->
                            <td><?php echo ''; ?></td>

                            <!-- Camera Removal -->
                            <td><?php echo ''; ?></td>

                            <!-- Smoke Detector -->
                            <td><?php echo ''; ?></td>

                            <!-- Main Entry Shutter Sensor -->
                            <td><?php echo ''; ?></td>

                            <!-- ATM Removal Sensor Installed -->
                            <td><?php echo ''; ?></td>

                            <!-- ATM Thermal sensor -->
                            <td><?php echo ''; ?></td>

                            <!-- ATM vibration sensor -->
                            <td><?php echo ''; ?></td>

                            <!-- ATM Chest sensor -->
                            <td><?php echo ''; ?></td>

                            <!-- Glass Door Sensor -->
                            <td><?php echo ''; ?></td>

                            <!-- Backroom Door Key pad -->
                            <td><?php echo ''; ?></td>

                            <!-- EML Lock -->
                            <td><?php echo ''; ?></td>

                            <!-- Temperature sensor -->
                            <td><?php echo ''; ?></td>

                            <!-- Hood Door Sensor -->
                            <td><?php echo ''; ?></td>

                            <!-- AC Removal Sensor -->
                            <td><?php echo ''; ?></td>

                            <!-- Hardware related issue -->
                            <td><?php echo ''; ?></td>

                            <!-- Over-all Sensor System of the Site working -->
                            <td><?php echo ''; ?></td>
                            <td><?php echo $footage_ninetydaysStatus; ?></td>
                            <td><?php echo ($ping_status == 'Online' ? 'Up' : 'Down'); ?></td>

                            <!-- MSP dependency -->
                            <?php echo ''; ?>

                            <!-- Date -->
                            <?php echo ''; ?>
                            <!-- Ageing -->
                            <?php echo ''; ?>
                            <!-- Bucket -->
                            <?php echo ''; ?>
                            <!-- Remarks -->
                            <?php echo ''; ?>

                        </tr>
                        <?php
                        $i++;
                    }

                    ?>
                </tbody>
            </table>


        </div>
    </div>



    <?php
    // Calculate total pages
    $total_pages = ceil($total_records / $records_per_page);
    // Output pagination controls
    echo generatePagination($page, $total_pages, $records_per_page);
    ?>
</div>
</div>

<script>
    $("#atmid").on('input', function () {
        var input = $(this).val();

        $.ajax({
            type: "POST",
            url: '../ajaxComponents/getdvrsiteatmid_suggestions.php',
            data: {
                input: input
            },
            success: function (response) {
                console.log(response)
                var datalist = $("#atmidOptions");
                datalist.empty();

                var suggestions = JSON.parse(response);

                suggestions.forEach(function (suggestion) {
                    datalist.append($("<option>").attr('value', suggestion).text(suggestion));
                });
            }
        });
    });



    function submitForm(page, perPage) {
        document.getElementById('currentPage').value = page;
        document.getElementById('perPage').value = perPage;
        document.getElementById('searchForm').submit();
    }
</script>

</div>
<?php include('../footer.php'); ?>
<script src="<?php echo BASE_URL; ?>/assets/js/select2.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/select2/js/select2-custom.js"></script>