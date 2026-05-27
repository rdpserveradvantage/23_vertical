<?php include ('./header.php'); ?>

<div class="container mt-5">
    <h2>SECURICO GX4816 Panel Status Tool</h2>

    <h2>Get Live Panel Status</h2>
    <form action="" method="post" class="mb-5">
        <div class="form-group">
            <label for="panelIP">Panel IP:</label>
            <input type="text" id="panelIP" name="panelIP" class="form-control" value="">
        </div>
        <button type="submit" name="getStatus" class="btn btn-primary">Get Status</button>
    </form>

    <?php
    if (isset($_POST['getStatus'])) {
        $panelIP = $_POST['panelIP'];

        // Example URL to get the status from the panel
        $url = "http://$panelIP/api/getStatus";

        // Send request to the panel
        $response = file_get_contents($url);

        if ($response !== false) {
            // Parse the response (assuming JSON format)
            $statusData = json_decode($response, true);

            if ($statusData !== null) {
                // Zone status codes explanation
                $statusCodes = [
                    '0' => 'Normal',
                    '1' => 'Alert',
                    '2' => 'Not connected',
                    '3' => 'Short',
                    '4' => 'Long open',
                    '5' => 'Hooter Ack',
                    '6' => 'Low',
                    '7' => 'High',
                    '8' => 'Close',
                    '9' => 'Open',
                    'A' => 'Zone disable'
                ];

                echo '<h3>Live Zone Statuses:</h3>';
                echo '<table class="table table-bordered">';
                echo '<thead><tr><th>Zone</th><th>Status</th></tr></thead>';
                echo '<tbody>';
                foreach ($statusData['zones'] as $zone) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($zone['name']) . '</td>';
                    echo '<td>' . (isset($statusCodes[$zone['status']]) ? $statusCodes[$zone['status']] : 'Unknown') . '</td>';
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<div class="alert alert-danger">Failed to parse the response from the panel.</div>';
            }
        } else {
            echo '<div class="alert alert-danger">Failed to get the status from the panel.</div>';
        }
    }
    ?>
</div>

<?php include ('./footer.php'); ?>