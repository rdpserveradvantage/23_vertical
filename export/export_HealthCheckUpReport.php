<?php
ini_set('max_execution_time', 0);
set_time_limit(0);

include('../config.php');
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style;

$statement = $_REQUEST['exportsql'];
$sqry = mysqli_query($con, $statement);
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getDefaultStyle()->getFont()->setSize(10);

// Set the header row
$headers = [
    'Sr No', 'ATM ID', 'ATM ID 2', 'State', 'City', 'Loc. Name', 'Main Panel functional (Y/N)',
    'DVR (W / NW)', 'Hard Disk status(W/NW)', 'Footage Start DateTime', 'Footage Stop DateTime',
    'Footage available in days', 'ATM Lobby Camera (W/ NW)', 'Back Room Camera (W/ NW)',
    'Out Side Camera (W/ NW)', 'All Sensors (W/ NW)', 'Panic Alarm Switch (W/NW)', 'Hooter (W/NW)',
    'Two-way Communication (W/NW)', 'Smoke detector (w/NW)', 'Glass Break Sensor (W/NW)',
    'Backroom Door Key pad (W/NW)', 'ATM Removal Sensor (W/NW)', 'Vibration Sensor(W/NW)',
    'ATM Thermal Sensor(W/NW)', 'PIR Sensor(Pet Immune)(W/NW)', 'Speaker Mic Removal Sensor(W/NW)',
    'AC removal (W/NW)', 'Lobby temperature sensor', 'EM Lock(W/NW)', '120 Days footage not available Remarks',
    'Site Live Date', 'Ageing', 'Vendor', 'Bank'
];

$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '1', $header);
    $col++;
}

// Fetch and write data to the sheet
$row = 2;
$serialNo = 1;

while ($rowarr = mysqli_fetch_array($sqry)) {
    $recordingFrom = isset($rowarr['Recording From']) ? $rowarr['Recording From'] : '';
    $recordingTo = isset($rowarr['Recording To']) ? $rowarr['Recording To'] : '';

    $formattedDifference = '-';
    $difference_in_days = '-';

    if (!empty($recordingFrom) && !empty($recordingTo)) {
        try {
            // Calculate day difference 
            $from_timestamp = strtotime($recordingFrom);
            $to_timestamp = strtotime($recordingTo);
            $difference_in_seconds = $to_timestamp - $from_timestamp;
            $difference_in_days = round($difference_in_seconds / 86400);

            // Calculate the difference between two DateTime objects
            $datetime1 = new DateTime($recordingFrom);
            $datetime2 = new DateTime($recordingTo);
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
            // Handle any DateTime parsing exceptions here
        }
    }

    $panelStatus = $rowarr['status'] == 0 ? 'Yes' : 'No';
    $pingStatus = $rowarr['ping_status'] == 'Online' ? 'Working' : 'Not Working';
    $hddStatus = !empty($rowarr['HDD Status']) ? $rowarr['HDD Status'] : '-';
    $cam1 = !empty($rowarr['cam1']) ? ucwords($rowarr['cam1']) : '-';
    $cam2 = !empty($rowarr['cam2']) ? ucwords($rowarr['cam2']) : '-';
    $cam3 = !empty($rowarr['cam3']) ? ucwords($rowarr['cam3']) : '-';

    // Get Panel Data
    $ip = $rowarr['IP Address'];
    $panelsql = mysqli_query($con, "SELECT * FROM panel_health WHERE ip='$ip'");
    $panelsql_result = mysqli_fetch_assoc($panelsql);
    $panelMake = $panelsql_result['panelName'];

    $rowData = [
        $serialNo,
        $rowarr['ATMID'],        
        !empty($rowarr['ATMID_2']) ? $rowarr['ATMID_2'] : '-',
        $rowarr['State'],
        $rowarr['City'],
        $rowarr['SiteAddress'],
        $panelStatus,
        $pingStatus,
        $hddStatus,
        $recordingFrom,
        $recordingTo,
        $difference_in_days,
        $cam1,
        $cam2,
        $cam3,
        'Working', // All Sensors
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'Hooter')) == 0 ? 'Working' : 'Not Working',
        'Working', // Two-way Communication
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'Smoke S')) == 0 ? 'Working' : 'Not Working',
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'glass break')) == 0 ? 'Working' : 'Not Working',
        'Working', // Backroom Door Key pad
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'ATM removal')) == 0 ? 'Working' : 'Not Working',
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'vibration')) == 0 ? 'Working' : 'Not Working',
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'motion')) == 0 ? 'Working' : 'Not Working',
        'Working', // ATM Thermal Sensor
        'Working', // PIR Sensor
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'ATM SPK & MIC Removal')) == 0 ? 'Working' : 'Not Working',
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'ATM AC')) == 0 ? 'Working' : 'Not Working',
        getPanelZoneStatus($ip, getPanelZone($panelMake, 'Temperature Sensor')) == 0 ? 'Working' : 'Not Working',
        'Working', // EM Lock
        $rowarr['120days_remark'],
        convertDateFormat($rowarr['live_date']),
        '-', // Ageing
        'CAPITALSOFTS', // Vendor
        $rowarr['Bank']
    ];

    $col = 'A';
    foreach ($rowData as $data) {
        $sheet->setCellValue($col . $row, $data);
        $col++;
    }

    $row++;
    $serialNo++;
}

// Auto-size columns
foreach ($sheet->getColumnIterator() as $column) {
    $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
}

// Apply borders to all cells
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Style\Border::BORDER_THIN,
        ],
    ],
];
$highestRow = $sheet->getHighestRow();
$highestColumn = $sheet->getHighestColumn();
$sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray($styleArray);

// Set headers for download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Health Check Up Report.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
?>