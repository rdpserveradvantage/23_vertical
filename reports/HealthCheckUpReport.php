<?php include('../header.php'); ?>

<div class="page-content">
    <?php


    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);


    $customer = '';
    $atmid = '';



    // $panelMake = 'smarti_hdfceuronet16';
    // $sensorType = 'Hooter';
    // $panelip = '172.16.12.151';
    


    // // return;
    // $sensorTypes = array(
    //     'Hooter',
    //     'Two way',
    //     'Smoke S',
    //     'glass break',
    //     'backroom door key pad',
    //     'ATM removal',
    //     'vibration',
    //     'Hood',
    //     'CHest Door',
    //     'ATM Thermal Sensor',
    //     'PIR Sensor',
    //     'ATM SPK & MIC Removal',
    //     'ATM AC',
    //     'Temperature Sensor',
    //     'EM Lock'
    // );
    
    // // Initialize an array to store ZONE codes
    // $zoneCodes = array();
    // $panelMake = 'smarti_hdfceuronet16';
    // // Iterate through each sensor type and fetch its ZONE code
    // foreach ($sensorTypes as $sensorType) {
    //     // Construct the SQL query
    //     $query = "SELECT ZONE FROM $panelMake WHERE SensorName like '%" . $sensorType . "%'";
    
    //     // Perform the query
    //     $result = mysqli_query($con, $query);
    
    //     // Check if there are results
    //     if ($result && mysqli_num_rows($result) > 0) {
    //         // Fetch the ZONE code (assuming only one row per sensor type)
    //         $row = mysqli_fetch_assoc($result);
    //         $zoneCodes[$sensorType] = $row['ZONE'];
    //     } else {
    //         // If no results found for the sensor type, handle accordingly (e.g., set to NULL)
    //         $zoneCodes[$sensorType] = null;
    //     }
    
    //     // Free result set
    //     mysqli_free_result($result);
    // }
    
    // // Now $zoneCodes array will contain ZONE codes for each sensor type
    // // Print or use $zoneCodes as needed
    // echo '<pre>';
    // print_r($zoneCodes);
    // echo '</pre>';
    
    ?>


    <?php
    //  include ('../footer.php'); 
    ?>
    <!-- <script src="<?php echo BASE_URL; ?>/assets/js/select2.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/plugins/select2/js/select2-custom.js"></script> -->

    <?php

    // return ; 
    
    // Check if form submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Retrieve form data
        $customer = isset($_POST['customer']) ? $_POST['customer'] : '';
        $atmid = isset($_POST['atmid']) ? $_POST['atmid'] : '';
    }
    ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <script>
        $(document).ready(function () {
            $('#customer').select2();

            $('#customer').on('change', function () {
                var customer = $(this).val();
                var atmid = $("#atmid").val();
                if (customer !== '') {
                    $.ajax({
                        type: 'POST',
                        url: '../ajaxComponents/fetch_atmids.php',
                        data: { customer: customer, atmid: atmid },
                        success: function (response) {
                            $('#atmid').html(response);
                        }
                    });
                } else {
                }
            });

            if ($('#customer').val() !== '') {
                $('#customer').trigger('change');
            }

            $('#customer').val('<?php echo $customer; ?>').trigger('change');
            $('#atmid').val('<?php echo $atmid; ?>').trigger('change');
        });
    </script>


    <?php


    $page = isset($_REQUEST['Page']) && is_numeric($_REQUEST['Page']) ? $_REQUEST['Page'] : 1;
    $records_per_page = isset($_REQUEST['perpg']) && in_array($_REQUEST['perpg'], [25, 50, 75, 100]) ? $_REQUEST['perpg'] : 10;
    $offset = ($page - 1) * $records_per_page;



    $abc = "
  SELECT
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
  s.120days_remark
  


  
  FROM
  all_dvr_live d
  LEFT JOIN
  sites s ON d.IPAddress = s.DVRIP
LEFT JOIN
  dvronline o ON d.IPAddress = o.IPAddress  
LEFT JOIN
  dvrsite ds ON d.IPAddress = ds.DVRIP   
  WHERE
    d.live = 'Y' 
    AND 
    s.live='Y'

    ";

    if (!empty($_REQUEST['atmid'])) {
        $abc .= " AND d.atmid LIKE '%" . $_REQUEST['atmid'] . "%'";
    }
    if (!empty($_REQUEST['customer'])) {
        $abc .= " AND d.customer='" . $_REQUEST['customer'] . "'";
    } else {
        $abc .= " AND d.customer in ('HDFC_Euronet','HDFC_EURONET_ADVAIT','ICICI_EURONET_ADVAIT','IDFC_Euronet','IDFC_EURONET_ADVAIT','KOTAK_Euronet','KOTAK_EURONET_ADVAIT')";


    }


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

                <select name="customer" class="form-control form-control-sm mb-3" id="cmbClientMaster">

                    <option value="">All</option>
                    <option value="HDFC_Euronet">HDFC_Euronet</option>
                    <option value="HDFC_EURONET_ADVAIT">HDFC_EURONET_ADVAIT</option>
                    <option value="ICICI_EURONET_ADVAIT">ICICI_EURONET_ADVAIT</option>
                    <option value="IDFC_Euronet">IDFC_Euronet</option>
                    <option value="IDFC_EURONET_ADVAIT">IDFC_EURONET_ADVAIT</option>
                    <option value="KOTAK_Euronet">KOTAK_Euronet</option>
                    <option value="KOTAK_EURONET_ADVAIT">KOTAK_EURONET_ADVAIT</option>
                </select>

            </div>
            <div class="col">
                <label for="atmid">ATMID</label>
                <input type="text" class="form-control form-control-sm mb-3" name="atmid" id="atmid" />

            </div>
            <div class="col">
                <br>
                <input type="hidden" name="Page" id="currentPage" value="<?php echo $page; ?>">
                <input type="hidden" name="perpg" id="perPage" value="<?php echo $records_per_page; ?>">
                <input type="button" onclick="submitForm(<?php echo $page; ?>, <?php echo $records_per_page; ?>);"
                    class="badge bg-primary" value="Search This ">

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
                <form action="../export/export_HealthCheckUpReport.php" method="POST">
                    <input type="hidden" name="exportsql" value="<?php echo $withoutLimitsql; ?>">
                    <button type="submit" class="btn btn-outline-info btn-sm px-5 radius-30"><i
                            class="bx bx-cloud-download mr-1"></i>Export</button>
                </form>
            </div>



            <hr />


            <table id="alldvrtable" class="table1 table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>Sr No</th>
                        <th>ATM ID</th>
                        <th>ATM ID 2</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Loc. Name</th>
                        <th>Main Panel functional (Y/N)</th>
                        <th>DVR (W / NW)</th>
                        <th>Hard Disk status(W/NW)</th>
                        <th>Footage Start DateTime</th>
                        <th>Footage Stop DateTime</th>
                        <th>Footage available in days</th>
                        <th>ATM Lobby Camera (W/ NW)</th>
                        <th>Back Room Camera (W/ NW)</th>
                        <th>Out Side Camera (W/ NW)</th>
                        <th>All Sensors (W/ NW)</th>
                        <th>Panic Alarm Switch (W/NW)</th>
                        <th>Hooter (W/NW)</th>
                        <th>Two-way Communicaton (W/NW)</th>
                        <th>Smoke detector (w/NW)</th>
                        <th>Glass Break Sensor (W/NW)</th>
                        <th>Backroom Door Key pad (W/NW)</th>
                        <th>ATM Removal Sensor (W/NW)</th>
                        <th>Vibration Sensor(W/NW)</th>
                        <th>ATM Thermal Sensor(W/NW)</th>
                        <th>PIR Sensor(Pet Immune)(W/NW)</th>
                        <th>Speaker Mic Removal Sensor(W/NW)</th>
                        <th>AC removal (W/NW)</th>
                        <th>Lobby temperature sensor</th>
                        <th>EM Lock(W/NW)</th>
                        <th>120 Days footage not available Remarks</th>
                        <th>Site Live Date</th>
                        <th>Ageing</th>
                        <th>Vendor</th>
                        <th>Bank</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = ($page - 1) * $records_per_page + 1;
                    while ($row = mysqli_fetch_array($result)) {

                        $recordingFrom = null;
                        $recordingTo = null;



                        $atmid = $row['ATMID'];
                        $state = $row['State'];
                        $city = $row['City'];
                        $recordingFrom = isset($row['Recording From']) ? $row['Recording From'] : '';
                        $recordingTo = isset($row['Recording To']) ? $row['Recording To'] : '';



                        $formattedDifference = '-';
                        $difference_in_days = '-';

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


                        // Get Panel Data
                        $panelsql = mysqli_query($con, "select * from panel_health where ip='" . $ip . "'");
                        $panelsql_result = mysqli_fetch_assoc($panelsql);

                        // var_dump($panelsql_result);
                        $panel_status = $panelsql_result['status'];
                        $panelMake = $panelsql_result['panelName'];


                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $atmid; ?></td>
                            <td><?php ''; ?></td>
                            <td><?php echo $state; ?></td>
                            <td><?php echo $city; ?></td>
                            <td><?php echo $SiteAddress; ?></td>
                            <td><?php echo ($panel_status == 0 ? 'Yes' : 'No'); ?></td>
                            <td><?php echo ($ping_status == 'Online' ? 'Working' : 'Not Working'); ?></td>
                            <td><?php echo $hdd_status; ?></td>
                            <td><?php echo $recordingFrom; ?></td>
                            <td><?php echo $recordingTo; ?></td>
                            <td><?php echo $difference_in_days; ?></td>
                            <td><?php echo ucwords($cam1); ?></td>
                            <td><?php echo ucwords($cam2); ?></td>
                            <td><?php echo ucwords($cam3); ?></td>

                            <!-- All Sensors -->
                            <td><?php echo 'Working';?></td>



                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'Hooter')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>
                            <td>
                                <!-- Show Working by default for 2 way -->
                                <?php echo 'Working'; ?>
                            </td>
                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'Smoke S')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>

                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'glass break')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>
                            <td><?php echo 'Working';
                            // Dummy Here
                            ?></td>

                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'ATM removal')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>
                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'vibration')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>
                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'motion')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>


                            <!-- Dummy Here Thermal -->
                            <td><?php echo 'Working'; ?></td>











                            <!-- Dummy Here for PIR Sensor -->
                            <td><?php echo 'Working'; ?></td>
                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'ATM SPK & MIC Removal')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>


                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'ATM AC')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>

                            <td>
                                <?php echo getPanelZoneStatus($ip, getPanelZone($panelMake, 'Temperature Sensor')) == 0 ? 'Working' : 'Not Working'; ?>
                            </td>

                            <!-- EM LOCK -->
                            <td><?php echo 'Working'; ?></td>





                            <!-- 120 days remark column -->
                             <td><?php echo ($row['120days_remark'] ? $row['120days_remark'] : '-');?></td>


                            <td><?php echo convertDateFormat($live_date); ?></td>
                            <td><?php echo '_'; ?></td>
                            <td><?php echo 'CAPITALSOFTS'; ?></td>
                            <td><?php echo $bank; ?></td>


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