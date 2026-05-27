<?php
include('../header.php');

?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        .chart-container {
            margin: 20px 0;
        }
    </style>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fromDate = $_POST['from'];
    $toDate = $_POST['to'];
    $employee = $_POST['employee'];

    // Query for daily counts and total counts
    $queryDaily = "SELECT closedBy, DATE(closedtime) AS closedDate, COUNT(1) AS count 
                   FROM alerts 
                   WHERE status='C' AND sendtoclient='S'";

    if ($employee) {
        $queryDaily .= " AND closedBy='$employee'";
    }

    if ($fromDate && $toDate) {
        $queryDaily .= " AND DATE(closedtime) BETWEEN '$fromDate' AND '$toDate'";
    }

    $queryDaily .= " GROUP BY closedBy, closedDate
                     ORDER BY closedBy, closedDate";

    $queryTotal = "SELECT closedBy, COUNT(1) AS totalCount 
                   FROM alerts 
                   WHERE status='C' AND sendtoclient='S'";

    if ($employee) {
        $queryTotal .= " AND closedBy='$employee'";
    }

    if ($fromDate && $toDate) {
        $queryTotal .= " AND DATE(closedtime) BETWEEN '$fromDate' AND '$toDate'";
    }

    $queryTotal .= " GROUP BY closedBy
                     ORDER BY closedBy";

    // Execute queries
    $resultDaily = mysqli_query($con, $queryDaily);
    $resultTotal = mysqli_query($con, $queryTotal);

    // Fetch results
    $dataDaily = [];
    while ($row = mysqli_fetch_assoc($resultDaily)) {
        $dataDaily[] = $row;
    }

    $dataTotal = [];
    while ($row = mysqli_fetch_assoc($resultTotal)) {
        $dataTotal[$row['closedBy']] = $row['totalCount'];
    }

} else {
    $dataDaily = [];
    $dataTotal = [];
}

// Convert PHP arrays to JSON
$dataDailyJson = json_encode($dataDaily);
$dataTotalJson = json_encode($dataTotal);
?>

<div class="page-content">
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <div class="row">
            <div class="col">
                <label for="">From Date</label>
                <input type="date" name="from" class="form-control form-control-sm mb-3" value="<?php echo isset($fromDate) ? $fromDate : ''; ?>">
            </div>

            <div class="col">
                <label for="">To Date</label>
                <input type="date" name="to" class="form-control form-control-sm mb-3" value="<?php echo isset($toDate) ? $toDate : ''; ?>">
            </div>

            <div class="col">
                <label for="">Select Employee</label>
                <select name="employee" class="form-control form-control-sm mb-3">
                    <option value="">Select</option>
                    <?php
                    $empsql = mysqli_query($con, "SELECT * FROM loginusers WHERE user_status=1");
                    while ($empsql_result = mysqli_fetch_assoc($empsql)) {
                        $empName = $empsql_result['name'];
                        $selected = (isset($employee) && $employee == $empName) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $empName; ?>" <?php echo $selected; ?>><?php echo $empName; ?></option>
                        <?php
                    }
                    ?>
                </select>
            </div>
            <div class="col">
                <br>
                <input type="submit" value="Search" class="badge bg-primary" />
            </div>
        </div>
    </form>

    <!-- Display daily counts in a table -->
    <?php if (!empty($dataDaily)): ?>
        <h4>Daily Counts</h4>
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Date</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dataDaily as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['closedBy']); ?></td>
                        <td><?php echo htmlspecialchars($row['closedDate']); ?></td>
                        <td><?php echo htmlspecialchars($row['count']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Display total counts in a table -->
    <?php if (!empty($dataTotal)): ?>
        <h4>Total Counts</h4>
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Total Count</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dataTotal as $employeeName => $totalCount): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($employeeName); ?></td>
                        <td><?php echo htmlspecialchars($totalCount); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- ApexCharts for daily counts -->
    <div class="chart-container">
        <h4>Daily Counts Chart</h4>
        <div id="dailyCountsChart"></div>
    </div>

    <!-- ApexCharts for total counts -->
    <div class="chart-container">
        <h4>Total Counts Chart</h4>
        <div id="totalCountsChart"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Data for daily counts
    var dailyData = <?php echo $dataDailyJson; ?>;
    var dailySeries = [];
    var dailyCategories = [];

    dailyData.forEach(function (item) {
        if (!dailySeries[item.closedBy]) {
            dailySeries[item.closedBy] = { name: item.closedBy, data: [] };
        }
        dailySeries[item.closedBy].data.push({
            x: item.closedDate,
            y: item.count
        });
        if (!dailyCategories.includes(item.closedDate)) {
            dailyCategories.push(item.closedDate);
        }
    });

    var dailyOptions = {
        chart: {
            type: 'line',
            height: 350
        },
        series: Object.values(dailySeries),
        xaxis: {
            categories: dailyCategories
        },
        title: {
            text: 'Daily Counts by Employee',
            align: 'left'
        }
    };

    var dailyChart = new ApexCharts(document.querySelector("#dailyCountsChart"), dailyOptions);
    dailyChart.render();

    // Data for total counts
    var totalData = <?php echo $dataTotalJson; ?>;
    var totalSeries = [{
        name: 'Total Counts',
        data: Object.values(totalData)
    }];
    var totalCategories = Object.keys(totalData);

    var totalOptions = {
        chart: {
            type: 'bar',
            height: 350
        },
        series: totalSeries,
        xaxis: {
            categories: totalCategories
        },
        title: {
            text: 'Total Counts by Employee',
            align: 'left'
        }
    };

    var totalChart = new ApexCharts(document.querySelector("#totalCountsChart"), totalOptions);
    totalChart.render();
});
</script>

<?php
// Close database connection
mysqli_close($con);

include('../footer.php');
?>
