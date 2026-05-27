<?php include('../header.php'); ?>

<div class="page-content">

    <style>
        td,
        th {
            text-align: center;
            white-space: nowrap;
        }

        /* Loader styles */
        .loader {
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid #3498db;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
            display: none;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 999;
            display: none;
        }
    </style>

    <div class="overlay" id="overlay"></div>
    <div class="loader" id="loader"></div>

    <?php

    $page = isset($_REQUEST['Page']) && is_numeric($_REQUEST['Page']) ? $_REQUEST['Page'] : 1;
    $records_per_page = isset($_REQUEST['perpg']) && in_array($_REQUEST['perpg'], [25, 50, 75, 100]) ? $_REQUEST['perpg'] : 10;
    $offset = ($page - 1) * $records_per_page;

    $abc = "
    select s.ATMID,s.Bank,s.NewPanelID,s.Customer,s.ATMShortName,
    s.DVRIP,s.SiteAddress,s.City,s.State,p.status,p.udate,s.Panel_Make,s.Router_Model_num
    from sites s 
    INNER JOIN panel_health p ON s.DVRIP = p.ip
    where s.live = 'Y'
    ";

    if (!empty($_REQUEST['atmid'])) {
        $abc .= " AND s.atmid LIKE '%" . $_REQUEST['atmid'] . "%'";
    }
    if (!empty($_REQUEST['dvrip'])) {
        $abc .= " AND s.DVRIP LIKE '%" . $_REQUEST['dvrip'] . "%'";
    }
    if (!empty($_REQUEST['customer'])) {
        $abc .= " AND s.customer LIKE '%" . $_REQUEST['customer'] . "%'";
    }

    // Query to get total records count
    $sqlCount = mysqli_query($con, $abc);
    $total_records = mysqli_num_rows($sqlCount);

    // Add LIMIT clause for pagination
    $abc .= " GROUP BY s.DVRIP ";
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
                <label for="">ATMID</label>
                <input type="text" name="atmid" class="form-control form-control-sm mb-3"
                    value="<?php echo isset($_REQUEST['atmid']) ? $_REQUEST['atmid'] : ''; ?>" />
            </div>
            <div class="col">
                <label for="">Customer:</label>
                <select name="customer" class="form-control form-control-sm mb-3" id="customer">
                    <option value="">Select Customer Name</option>
                    <?php
                    $xyzz = "SELECT name FROM customer WHERE status = 1";
                    $runxyzz = mysqli_query($con, $xyzz);
                    while ($xyzfetchcus = mysqli_fetch_array($runxyzz)) {
                        $selected = '';
                        if (isset($_REQUEST['customer']) && $_REQUEST['customer'] == $xyzfetchcus['name']) {
                            $selected = 'selected';
                        }
                        echo '<option value="' . $xyzfetchcus['name'] . '" ' . $selected . '>' . $xyzfetchcus['name'] . '</option>';
                    }
                    ?>
                </select>

            </div>
            <div class="col">
                <label for="">DVRIP</label>
                <input type="text" name="dvrip" class="form-control form-control-sm mb-3"
                    value="<?php echo isset($_REQUEST['dvrip']) ? $_REQUEST['dvrip'] : ''; ?>" />
            </div>
        </div>
        <input type="hidden" name="Page" id="currentPage" value="<?php echo $page; ?>">
        <input type="hidden" name="perpg" id="perPage" value="<?php echo $records_per_page; ?>">
        <input type="button" onclick="submitForm(<?php echo $page; ?>, <?php echo $records_per_page; ?>);"
            class="badge bg-primary" value="Search This ">
    </form>

    <hr>

    <div class="card">
        <div class="card-body" style="overflow:auto;">
            <div class="total_n_export" id="tabletop" style="display: flex; justify-content: space-between;">
                <h6 class="mb-0 text-uppercase">Total Records : <?php echo $total_records; ?></h6>
                <form action="../export/export_siteUpDownReport.php" method="POST">
                    <input type="hidden" name="exportsql" value="<?php echo $withoutLimitsql; ?>">
                    <button type="submit" class="btn btn-outline-info btn-sm px-5 radius-30"><i
                            class="bx bx-cloud-download mr-1"></i>Export</button>
                </form>
            </div>

            <hr />

            <table id="alldvrtable" class="table1 table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>SRNO</th>
                        <th>PANEL NUMBER</th>
                        <th>CLIENT</th>
                        <th>ATM ID</th>
                        <th>SITE IP</th>
                        <th>SITE NAME</th>
                        <th>ADDRESS</th>
                        <th>CITY</th>
                        <th>STATE</th>
                        <th>STATUS</th>
                        <th>LAST SCAN DATETIME</th>
                        <th>PANELMAKE</th>
                        <th>LAST ONLINE DATETIME</th>
                        <th>Router Name</th>
                        <th>Aging(In days)</th>
                        <th>Aging</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = ($page - 1) * $records_per_page + 1;

                    $currentDate = $datetime;
                    while ($row = mysqli_fetch_array($result)) {

                        $panelStatus = $row['status'] == 0 ? $status = 'Online' : $status = 'Offline';
                        $ip = $row['DVRIP'];
                        $difference = '-';
                        $ping_status = $row['status'];
                        if ($panelStatus == 'Offline') {

                            $hissql = "SELECT * FROM `panel_history` WHERE `ip` LIKE '" . $ip . "' and status=1 order by 
                            udate desc limit 1";
                            if($oldestofflineDate = mysqli_fetch_assoc(mysqli_query($con, $hissql))){

                                $lastofflineRecord = $oldestofflineDate['udate'];
                                $oldestTimestamp = strtotime($lastofflineRecord);
                                $currentTimestamp = strtotime($currentDate);
    
                                // Calculate difference in seconds
                                $difference = $currentTimestamp - $oldestTimestamp;
    
                                // Convert difference to days, hours, and minutes
                                $days = floor($difference / (60 * 60 * 24));
                                $hours = floor(($difference - ($days * 60 * 60 * 24)) / (60 * 60));
                                $minutes = floor(($difference - ($days * 60 * 60 * 24) - ($hours * 60 * 60)) / 60);
    
                                // Output the difference
                                $difference = "$days days, $hours hours, $minutes minutes";
    
                            } else{
                                $lastofflineRecord = 'No Record Found';
                                $difference = 'No Record Found';
                                $days = 'No Record Found' ;
                            }
                            
                        } else {
                            $lastofflineRecord = '-';
                            $difference = '-';
                            $days = '-';
                        }
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $row['NewPanelID']; ?></td>
                            <td><?php echo $row['Customer']; ?></td>
                            <td><?php echo $row['ATMID']; ?></td>
                            <td><?php echo $ip; ?></td>
                            <td><?php echo $row['ATMShortName']; ?></td>
                            <td><?php echo $row['SiteAddress']; ?></td>
                            <td><?php echo $row['City']; ?></td>
                            <td><?php echo $row['State']; ?></td>
                            <td><?php echo $panelStatus; ?></td>
                            <td><?php echo $row['udate']; ?></td>
                            <td><?php echo $row['Panel_Make']; ?></td>
                            <td><?php echo $lastofflineRecord; ?></td>
                            <td><?php echo $row['Router_Model_num']; ?></td>
                            <td><?php echo $difference; ?></td>
                            <td><?php echo $days; ?></td>
                        </tr>
                        <?php
                        $i++;
                    }
                    ?>
                </tbody>
            </table>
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

        // Show loader on form submit
        document.getElementById('searchForm').addEventListener('submit', function() {
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('loader').style.display = 'block';
        });

        // Hide loader when page is fully loaded
        window.addEventListener('load', function() {
            document.getElementById('overlay').style.display = 'none';
            document.getElementById('loader').style.display = 'none';
        });
    </script>

</div>

<?php include('../footer.php'); ?>