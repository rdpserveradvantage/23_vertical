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

$headerStyle = [
    'font' => [
        'size' => 10,
        'bold' => true,
        'color' => ['argb' => 'FFFFFFFF'],
    ],
    'alignment' => [
        'horizontal' => Style\Alignment::HORIZONTAL_CENTER,
        'vertical' => Style\Alignment::VERTICAL_CENTER,
    ],
    'fill' => [
        'fillType' => Style\Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FF4287f5'],
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Style\Border::BORDER_THIN,
        ],
    ],
];
// $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);

$sheet->getColumnDimension('A')->setAutoSize(true);
$sheet->getColumnDimension('B')->setAutoSize(true);

$sheet->getStyle('A:AZ')->getAlignment()->setHorizontal('center');

foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}
// Set headers in the first row
$sheet->setCellValue('A1', 'Sr.No');
$sheet->setCellValue('B1', 'SITE ID');
$sheet->setCellValue('C1', 'Bank');
$sheet->setCellValue('D1', 'ATM ID 1');
$sheet->setCellValue('E1', 'ATM ID 2');
$sheet->setCellValue('F1', 'ATM ID 3');
$sheet->setCellValue('G1', 'ATM ID 4');
$sheet->setCellValue('H1', 'OLD ATM ID');
$sheet->setCellValue('I1', 'SOL ID');
$sheet->setCellValue('J1', 'Site Type');
$sheet->setCellValue('K1', 'Address');
$sheet->setCellValue('L1', 'City');
$sheet->setCellValue('M1', 'State');
$sheet->setCellValue('N1', 'Zone');
$sheet->setCellValue('O1', 'No of ATM Machine');
$sheet->setCellValue('P1', 'No of Cameras Installed');
$sheet->setCellValue('Q1', 'Lobby Camera Status');
$sheet->setCellValue('R1', 'Backroom Camera Status');
$sheet->setCellValue('S1', 'Outdoor Camera Status');
$sheet->setCellValue('T1', 'Pinhole Camera Status');
$sheet->setCellValue('U1', 'Other Camera/Any if');
$sheet->setCellValue('V1', 'Network Health(Last Connected Date and Time)');
$sheet->setCellValue('W1', 'DVR Health');
$sheet->setCellValue('X1', 'HDD Health');
$sheet->setCellValue('Y1', 'Footage Start Date and Time(Lobby Camera)');
$sheet->setCellValue('Z1', 'Footage Stop Date and Time(Lobby Camera)');
$sheet->setCellValue('AA1', '2Way Audio Systems Status(Last checked Date)');
$sheet->setCellValue('AB1', 'Hooter Working (Last checked Date)');
$sheet->setCellValue('AC1', 'PIR Sensor Working (Last alert Date)');
$sheet->setCellValue('AD1', 'UPS Sensor (Last alert Date)');
$sheet->setCellValue('AE1', 'Camera Removal');
$sheet->setCellValue('AF1', 'Smoke Detector');
$sheet->setCellValue('AG1', 'Main Entry Shutter Sensor');
$sheet->setCellValue('AH1', 'ATM Removal Sensor Installed');
$sheet->setCellValue('AI1', 'ATM Thermal sensor');
$sheet->setCellValue('AJ1', 'ATM vibration sensor');
$sheet->setCellValue('AK1', 'ATM Chest sensor');
$sheet->setCellValue('AL1', 'Glass Door Sensor');
$sheet->setCellValue('AM1', 'Backroom Door Key pad');
$sheet->setCellValue('AN1', 'EML Lock');
$sheet->setCellValue('AO1', 'Temperature sensor');
$sheet->setCellValue('AP1', 'Hood Door Sensor');
$sheet->setCellValue('AQ1', 'AC Removal Sensor');
$sheet->setCellValue('AR1', 'Hardware related issue');
$sheet->setCellValue('AS1', 'Over-all Sensor System of the Site working');
$sheet->setCellValue('AT1', '90 days Video Footage');
$sheet->setCellValue('AU1', 'Site up/Down/Closed');
$sheet->setCellValue('AV1', 'MSP dependency');
$sheet->setCellValue('AW1', 'Date');
$sheet->setCellValue('AX1', 'Ageing');
$sheet->setCellValue('AY1', 'Bucket');
$sheet->setCellValue('AZ1', 'Remarks');

$row = 2;
while ($rowarr = mysqli_fetch_array($sqry)) {

    $atmid = $rowarr['ATMID'];
    $state = $rowarr['State'];
    $city = $rowarr['City'];
    $bank = $rowarr['Bank'];
    $live_date = $rowarr['live_date'];
    $zone = $rowarr['Zone'];


    $recordingFrom = $rowarr['Recording From'];
    $recordingTo = $rowarr['Recording To'];
    // $datetime1 = new DateTime($recordingFrom);
    // $datetime2 = new DateTime($recordingTo);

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
            $difference_in_days = $difference_in_seconds / 86400;
            $difference_in_days = round($difference_in_days);

        } catch (Exception $e) {
            // echo 'Error: ' . $e->getMessage(); // Handle any DateTime parsing exceptions here
        }
    }

    $SiteAddress = $rowarr['SiteAddress'];
    $ip = $rowarr['IP Address'];
    $ping_status = $rowarr['ping_status'];
    $hdd_status = $rowarr['HDD Status'];

    $CTSLocalBranch = $rowarr['CTSLocalBranch'];
    $ATMID_2 = $rowarr['ATMID_2'];
    $ATMID_3 = $rowarr['ATMID_3'];
    $ATMID_4 = $rowarr['ATMID_4'];
    $old_atmid = $rowarr['old_atmid'];

    $cam1 = $rowarr['cam1'];
    $cam2 = $rowarr['cam2'];
    $cam3 = $rowarr['cam3'];
    $cam4 = $rowarr['cam4'];
    $last_communication = $rowarr['last_communication'];

    // Get Panel Data
    $panelsql = mysqli_query($con, "select * from panel_health where ip='" . $ip . "'");
    $panelsql_result = mysqli_fetch_assoc($panelsql);

    // var_dump($panelsql_result);
    $panel_status = $panelsql_result['status'];
    $panelMake = $panelsql_result['panelName'];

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



    $sheet->setCellValue('A' . $row, $row - 1); // Assuming $row is your current row index
    $sheet->setCellValue('B' . $row, $CTSLocalBranch);
    $sheet->setCellValue('C' . $row, $bank);
    $sheet->setCellValue('D' . $row, $atmid);
    $sheet->setCellValue('E' . $row, $ATMID_2);
    $sheet->setCellValue('F' . $row, $ATMID_3);
    $sheet->setCellValue('G' . $row, $ATMID_4);
    $sheet->setCellValue('H' . $row, $old_atmid);
    $sheet->setCellValue('I' . $row, ''); // SOL ID
    $sheet->setCellValue('J' . $row, 'Offsite');
    $sheet->setCellValue('K' . $row, $SiteAddress);
    $sheet->setCellValue('L' . $row, $city);
    $sheet->setCellValue('M' . $row, $state);
    $sheet->setCellValue('N' . $row, $zone);
    $sheet->setCellValue('O' . $row, 1);
    $sheet->setCellValue('P' . $row, 1);
    $sheet->setCellValue('Q' . $row, ucwords($cam1));
    $sheet->setCellValue('R' . $row, '');
    $sheet->setCellValue('S' . $row, '');
    $sheet->setCellValue('T' . $row, '');
    $sheet->setCellValue('U' . $row, ''); // Other Camera
    $sheet->setCellValue('V' . $row, $last_communication);
    $sheet->setCellValue('W' . $row, ''); // DVR Health
    $sheet->setCellValue('X' . $row, $hdd_status);
    $sheet->setCellValue('Y' . $row, $recordingFrom);
    $sheet->setCellValue('Z' . $row, $recordingTo);
    $sheet->setCellValue('AA' . $row, ''); // 2Way Audio Systems Status
    $sheet->setCellValue('AB' . $row, ''); // Hooter Working
    $sheet->setCellValue('AC' . $row, ''); // PIR Sensor Working
    $sheet->setCellValue('AD' . $row, ''); // UPS Sensor
    $sheet->setCellValue('AE' . $row, ''); // Camera Removal
    $sheet->setCellValue('AF' . $row, ''); // Smoke Detector
    $sheet->setCellValue('AG' . $row, ''); // Main Entry Shutter Sensor
    $sheet->setCellValue('AH' . $row, ''); // ATM Removal Sensor Installed
    $sheet->setCellValue('AI' . $row, ''); // ATM Thermal sensor
    $sheet->setCellValue('AJ' . $row, ''); // ATM Vibration sensor
    $sheet->setCellValue('AK' . $row, ''); // ATM Chest sensor
    $sheet->setCellValue('AL' . $row, ''); // Glass Door Sensor
    $sheet->setCellValue('AM' . $row, ''); // Backroom Door Key pad
    $sheet->setCellValue('AN' . $row, ''); // EML Lock
    $sheet->setCellValue('AO' . $row, ''); // Temperature sensor
    $sheet->setCellValue('AP' . $row, ''); // Hood Door Sensor
    $sheet->setCellValue('AQ' . $row, ''); // AC Removal Sensor
    $sheet->setCellValue('AR' . $row, ''); // Hardware related issue
    $sheet->setCellValue('AS' . $row, ''); // Over-all Sensor System
    $sheet->setCellValue('AT' . $row, $footage_ninetydaysStatus);
    $sheet->setCellValue('AU' . $row, ($ping_status == 'Online' ? 'Up' : 'Down'));
    $sheet->setCellValue('AV' . $row, ''); // MSP dependency
    $sheet->setCellValue('AW' . $row, ''); // Date
    $sheet->setCellValue('AX' . $row, ''); // Ageing
    $sheet->setCellValue('AY' . $row, ''); // Bucket
    $sheet->setCellValue('AZ' . $row, ''); // Remarks
    $row++;

}
foreach ($sheet->getColumnIterator() as $column) {
    $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
}


// foreach (range('A', $sheet->getHighestColumn()) as $col) {
//    $sheet->getColumnDimension($col)->setAutoSize(true);
// }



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

// // Set auto width for all columns
// foreach (range('A', $highestColumn) as $column) {
//     $sheet->getColumnDimension($column)->setAutoSize(true);
// }


// return ; 
// Set headers for download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Axis Health Check Up Report' . $datetime . '.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
