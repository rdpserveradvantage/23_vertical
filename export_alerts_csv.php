<?php
include 'config.php';
ini_set('memory_limit', '8G');
set_time_limit(0);
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create log file
$log_file = 'export_log_'.date('Y-m-d_His').'.txt';
function log_message($message) {
    global $log_file;
    file_put_contents($log_file, date('Y-m-d H:i:s') . ": {$message}\n", FILE_APPEND);
}

// Helper function for checking R suffix - moved outside of loop
function endsWith($haystack, $needle) {
    return $haystack ? substr_compare($haystack, $needle, -strlen($needle)) === 0 : false;
}

try {
    log_message("Export started");
    
    // Get query from POST
    $query = $_POST['query'];
    log_message("Query received");
    
    // Execute query
    $result = pg_query($conn, $query);
    if (!$result) {
        throw new Exception("Query failed: " . pg_last_error($conn));
    }

    $total_rows = pg_num_rows($result);
    log_message("Total rows to export: " . $total_rows);

    if ($total_rows == 0) {
        throw new Exception("No records found to export");
    }

// Clean any existing output
if (ob_get_level()) ob_end_clean();

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="alerts_export_' . date('Y-m-d_His') . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');

// Create output stream
$output = fopen('php://output', 'w');
if ($output === false) {
    log_message("Failed to open output stream");
    throw new Exception("Failed to open output stream");
}

// Add BOM for Excel
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add headers
fputcsv($output, array(
    'Client Name',
    'Incident Number',
    'Region',
    'ATMID',
    'Address',
    'City',
    'State',
    'Zone',
    'Alarm',
    'Incident Category',
    'Alarm Message',
    'Incident Date Time',
    'Alarm Received Date Time',
    'Close Date Time',
    'DVRIP',
    'Panel_make',
    'panelid',
    'Bank',
    'Reactive',
    'Closed By',
    'Closed Date',
    'Aging',
    'Remark',
    'Send Ip',
    'TestingByServiceTeam',
    'Testing Remark'
));

// Process rows
$processed = 0;
log_message("Starting row processing");

while ($row = pg_fetch_assoc($result)) {
    try {
        $processed++;
        if ($processed % 100 == 0) {  // Changed to log more frequently
            log_message("Processed {$processed} of {$total_rows} rows");
            flush(); // Flush the output buffer
        }
        
        log_message("Processing row ID: " . (isset($row['id']) ? $row['id'] : 'unknown'));

        // Get incident details with error handling
        $incident_fetch = array('testingbyservice' => '', 'remark' => '');
        $incident_query = pg_query($conn, "SELECT testingbyservice, remark FROM testing_alertdetails WHERE incident_id = '" . addslashes($row["id"]) . "'");
        if ($incident_query) {
            $incident_fetch = pg_fetch_array($incident_query) ?: $incident_fetch;
        }

    // Get sensor details based on panel make with error handling
    $sql1 = "";
    $row1 = array('description' => '', 'camera' => '');
    
    switch(trim(strtoupper($row["panel_make"]))) {
        case "SMART -I":
            $sql1 = "SELECT sensorname as description, camera FROM smarti WHERE zone = '" . addslashes($row["zone"]) . "' AND SCODE = '" . addslashes($row['alarm']) . "'";
            break;
        case "SMART-IN":
            $sql1 = "SELECT sensorname as description, camera FROM smartinew WHERE zone = '" . pg_escape_string($row["zone"]) . "' AND SCODE = '" . pg_escape_string($row['alarm']) . "'";
            break;
        case "SEC":
            $sql1 = "SELECT sensorname as description, camera FROM securico WHERE zone = '" . pg_escape_string($row["zone"]) . "' AND SCODE = '" . pg_escape_string($row['alarm']) . "'";
            break;
        case "SEC_SBI":
            $sql1 = "SELECT sensorname as description, camera FROM sec_sbi WHERE zone = '" . pg_escape_string($row["zone"]) . "' AND SCODE = '" . pg_escape_string($row['alarm']) . "'";
            break;
        case "RASS":
            $sql1 = "SELECT sensorname as description, camera FROM rass WHERE zone = '" . pg_escape_string($row["zone"]) . "' AND SCODE = '" . pg_escape_string($row['alarm']) . "'";
            break;
        case "RASS_SBI":
            $sql1 = "SELECT sensorname as description, camera FROM rass_sbi WHERE zone = '" . pg_escape_string($row["zone"]) . "' AND SCODE = '" . pg_escape_string($row['alarm']) . "'";
            break;
        case "RASS_PNB":
            $sql1 = "SELECT sensorname as description, camera FROM rass_pnb WHERE zone = '" . pg_escape_string($row["zone"]) . "' AND SCODE = '" . pg_escape_string($row['alarm']) . "'";
            break;
        case "RASS_CLOUD":
            $sql1 = "SELECT sensorname as description, camera FROM rass_cloud WHERE zone = '" . pg_escape_string($row["zone"]) . "' AND SCODE = '" . pg_escape_string($row['alarm']) . "'";
            break;
        case "RAXX":
            $sql1 = "SELECT SensorsName as Description, Camera FROM raxx WHERE zonenumber = '" . pg_escape_string($row["zone"]) . "'";
            break;
        case "SECURICO_GX4816":
            $sql1 = "SELECT sensorname as description, camera FROM securico_gx4816 WHERE zone = '" . pg_escape_string($row["zone"]) . "'";
            break;
        case "SMARTI_HDFC32":
            $sql1 = "SELECT sensorname as description, camera FROM smarti_hdfc32 WHERE zone = '" . pg_escape_string($row["zone"]) . "'";
            break;
        case "COMFORT":
            $sql1 = "SELECT sensorname as description, camera FROM comfort WHERE zone = '" . pg_escape_string($row["zone"]) . "'";
            break;
        case "COMFORT_DIEBOLD":
            $sql1 = "SELECT sensorname as description, camera FROM comfort_diebold WHERE zone = '" . pg_escape_string($row["zone"]) . "'";
            break;
        case "COMFORT_HDFC":
            $sql1 = "SELECT sensorname as description, camera FROM comfort_hdfc WHERE zone = '" . pg_escape_string($row["zone"]) . "'";
            break;
        case "COMFORT_SBITOM2":
            $sql1 = "SELECT sensorname as description, camera FROM comfort_sbitom2 WHERE zone = '" . pg_escape_string($row["zone"]) . "'";
            break;
        default:
            log_message("Unknown panel make: " . $row["panel_make"]);
            $sql1 = "";
    }
    
    if ($sql1) {
        $result1 = pg_query($conn, $sql1);
        if ($result1) {
            $row1 = pg_fetch_array($result1) ?: array('description' => '', 'camera' => '');
            pg_free_result($result1);
        } else {
            log_message("Failed to execute sensor query for ID " . $row['id']);
            $row1 = array('description' => '', 'camera' => '');
        }
    }

    // Calculate aging with error handling
    $aging = '-';
    if (!empty($row["closedtime"]) && !empty($row["receivedtime"])) {
        try {
            $closed = new DateTime($row["closedtime"]);
            $received = new DateTime($row["receivedtime"]);
            $interval = $received->diff($closed);
            $seconds = ($interval->days * 24 * 60 * 60) +
                ($interval->h * 60 * 60) +
                ($interval->i * 60) +
                $interval->s;
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            $seconds = $seconds % 60;
            $aging = "{$hours}h {$minutes}m {$seconds}s";
        } catch (Exception $e) {
            log_message("DateTime error for ID " . $row['id'] . ": " . $e->getMessage());
        }
    }

            // Write row with error handling
            $success = fputcsv($output, array(
                isset($row["customer"]) ? $row["customer"] : '',
                isset($row["id"]) ? $row["id"] : '',
                isset($row["zon"]) ? $row["zon"] : '',
                isset($row["atmid"]) ? $row["atmid"] : '',
                isset($row["siteaddress"]) ? $row["siteaddress"] : '',
                isset($row["city"]) ? $row["city"] : '',
                isset($row["state"]) ? $row["state"] : '',
                isset($row["zone"]) ? $row["zone"] : '',
                isset($row["alarm"]) ? $row["alarm"] : '',
                isset($row1["description"]) ? $row1["description"] : '',
                endsWith(isset($row["alarm"]) ? $row["alarm"] : '', "R") ? (isset($row1["description"]) ? $row1["description"] : '') . ' Restoral' : (isset($row1["description"]) ? $row1["description"] : ''),
                isset($row["createtime"]) ? $row["createtime"] : '',
                isset($row["receivedtime"]) ? $row["receivedtime"] : '',
                isset($row["closedtime"]) ? $row["closedtime"] : '',
                isset($row["dvrip"]) ? $row["dvrip"] : '',
                isset($row["panel_make"]) ? $row["panel_make"] : '',
                isset($row["panelid"]) ? $row["panelid"] : '',
                isset($row["bank"]) ? $row["bank"] : '',
                endsWith(isset($row["alarm"]) ? $row["alarm"] : '', "R") ? 'Non-Reactive' : 'Reactive',
                isset($row["closedby"]) ? $row["closedby"] : '',
                isset($row["closedtime"]) ? $row["closedtime"] : '',
                $aging,
                isset($row["comment"]) ? $row["comment"] : '',
                isset($row["sendip"]) ? $row["sendip"] : '',
                isset($incident_fetch["testingbyservice"]) ? $incident_fetch["testingbyservice"] : '',
                isset($incident_fetch["remark"]) ? $incident_fetch["remark"] : ''
            ));

            if (!$success) {
                log_message("Failed to write row {$processed}");
            }

        } catch (Exception $e) {
            log_message("Error processing row {$processed}: " . $e->getMessage());
            continue;
        }
    }

    log_message("Export completed successfully. Total rows processed: {$processed}");
    pg_free_result($result);
    fclose($output);

} catch (Exception $e) {
    log_message("ERROR: " . $e->getMessage());
    header('Content-Type: text/plain');
    die("Export failed: " . $e->getMessage() . "\nCheck " . $log_file . " for details.");
}