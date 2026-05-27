<div class="row">
    <div class="col">
        <?php
        echo '<h6 class="mb-0 text-uppercase">Site Wise Alert Count</h6><hr>';

        echo '
            <table id="example" class="table table-striped table-hover  js-exportable no-footer" style="width:100%">
        <thead>
        <tr>
        <th>Sr No</th>
        <th>Site Code</th>
        <th>Total Alerts</th>
        <th>Open Alerts</th>
        <th>Closed Alerts</th>
        </tr>
        </thead>
        <tbody>';

        // SQL query to get total, open, and closed alert counts
        $sitealertsql = mysqli_query($con, "
            SELECT 
                b.ATMID,
                COUNT(*) AS totalAlert,
                SUM(CASE WHEN a.status = 'O' THEN 1 ELSE 0 END) AS openAlert,
                SUM(CASE WHEN a.status = 'C' THEN 1 ELSE 0 END) AS closedAlert
            FROM alerts a
            INNER JOIN sites b ON a.panelid = b.NewPanelID
            WHERE b.live = 'Y' 
              AND a.receivedtime >= DATE_SUB(NOW(), INTERVAL 12 HOUR) 
              AND a.sendtoclient = 'S'
            GROUP BY b.ATMID
            ORDER BY totalAlert DESC
        ");

        $i = 1;
        $thistotalAlert = 0;
        $thisopenAlert = 0;
        $thisclosedAlert = 0;

        while ($sitealertsql_result = mysqli_fetch_assoc($sitealertsql)) {
            $thisATMID = $sitealertsql_result['ATMID'];
            $totalAlert = $sitealertsql_result['totalAlert'];
            $openAlert = $sitealertsql_result['openAlert'];
            $closedAlert = $sitealertsql_result['closedAlert'];

            echo '<tr>
            <td>' . $i . '</td>
            <td>' . $thisATMID . '</td>
            <td>' . $totalAlert . '</td>
            <td>' . $openAlert . '</td>
            <td>' . $closedAlert . '</td>
            </tr>';

            $thistotalAlert += $totalAlert;
            $thisopenAlert += $openAlert;
            $thisclosedAlert += $closedAlert;
            $i++;
        }

        echo '
        
        </tbody>
        <tfoot>
        <tr>
        <th></th>
        <th>Total</th>
        <th>' . $thistotalAlert . '</th>
        <th>' . $thisopenAlert . '</th>
        <th>' . $thisclosedAlert . '</th>
        </tr>

        </tfoot>
        </table>';
        ?>
    </div>
</div>



<script src="datatable/jquery.dataTables.js"></script>
<script src="datatable/dataTables.bootstrap.js"></script>
<script src="datatable/dataTables.buttons.min.js"></script>
<script src="datatable/buttons.flash.min.js"></script>
<script src="datatable/jszip.min.js"></script>

<script src="datatable/pdfmake.min.js"></script>
<script src="datatable/vfs_fonts.js"></script>
<script src="datatable/buttons.html5.min.js"></script>
<script src="datatable/buttons.print.min.js"></script>
<script src="datatable/jquery-datatable.js"></script>