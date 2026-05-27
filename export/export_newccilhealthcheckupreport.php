<?php
ini_set('max_execution_time', 0);
set_time_limit(0);

include('../config.php');
require '../vendor/autoload.php';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style;


$statement = $_REQUEST['exportsql'];
$sqry = mysqli_query($con, $statement);
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getDefaultStyle()->getFont()->setSize(10);





// var_dump($_REQUEST) ; 


// return ; 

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

$sheet->getStyle('A:Q')->getAlignment()->setHorizontal('center');

foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}
// Set headers in the first row
$sheet->setCellValue('A1', 'Sr. No');
$sheet->setCellValue('B1', 'ATM ID');
$sheet->setCellValue('C1', 'State');
$sheet->setCellValue('D1', 'City');
$sheet->setCellValue('E1', 'Loc. Name');
$sheet->setCellValue('F1', 'Main Panel functional (Y/N)');
$sheet->setCellValue('G1', 'Panic Alarm Switch (W/NW)');
$sheet->setCellValue('H1', 'Hooter (W/NW)');
$sheet->setCellValue('I1', 'Two-way Communication (W/NW)');
$sheet->setCellValue('J1', 'Shutter sensor (W/NW)');
$sheet->setCellValue('K1', 'Cash Vault Vibration sensor (W/NW)');
$sheet->setCellValue('L1', 'Cash Vault magnetic contact (W/NW)');
$sheet->setCellValue('M1', 'Glass Door Sensor magnetic contact (W/NW)');
$sheet->setCellValue('N1', 'Motion Sensor');
$sheet->setCellValue('O1', 'Ageing column');
$sheet->setCellValue('P1', 'ETA');
$sheet->setCellValue('Q1', 'Remark');



$row = 2;
while ($rowarr = mysqli_fetch_array($sqry)) {

  

    $recordingFrom = null;
    $recordingTo = null;



    $atmid = $rowarr['ATMID'];
    $state = $rowarr['State'];
    $city = $rowarr['City'];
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

    $bank = $rowarr['Bank'];
    $live_date = $rowarr['live_date'];



    $SiteAddress = $rowarr['SiteAddress'];
    $ip = $rowarr['IP Address'];
    $ping_status = $rowarr['ping_status'];
    $hdd_status = $rowarr['HDD Status'];

    $cam1 = $rowarr['cam1'];
    $cam2 = $rowarr['cam2'];
    $cam3 = $rowarr['cam3'];
    $cam4 = $rowarr['cam4'];


    // Get Panel Data
    $panelsql = mysqli_query($con, "select * from panel_health where ip='" . $ip . "'");
    $panelsql_result = mysqli_fetch_assoc($panelsql);

    // var_dump($panelsql_result);
    $panel_status = $panelsql_result['status'];
    $panelMake = $panelsql_result['panelName'];







    $sheet->setCellValue('A' . $row, $row - 1); // Sr. No
    $sheet->setCellValue('B' . $row, $atmid); // ATM ID
    $sheet->setCellValue('C' . $row, $state); // State
    $sheet->setCellValue('D' . $row, $city); // City
    $sheet->setCellValue('E' . $row, $rowarr['ATMShortName']); // Loc. Name
    $sheet->setCellValue('F' . $row, ($panel_status == 0 ? 'Yes' : 'No')); // Main Panel functional (Y/N)
    $sheet->setCellValue('G' . $row, getPanelZoneStatus($ip, getPanelZone($panelMake, 'panic')) == 0 ? 'Working' : 'Not Working'); // Panic Alarm Switch (W/NW)
    $sheet->setCellValue('H' . $row, getPanelZoneStatus($ip, getPanelZone($panelMake, 'Hooter')) == 0 ? 'Working' : 'Not Working'); // Hooter (W/NW)
    $sheet->setCellValue('I' . $row, getPanelZoneStatus($ip, getPanelZone($panelMake, 'Hooter')) == 0 ? 'Working' : 'Not Working'); // Two-way Communication (W/NW)
    $sheet->setCellValue('J' . $row, getPanelZoneStatus($ip, getPanelZone($panelMake, 'shutter')) == 0 ? 'Working' : 'Not Working'); // Shutter sensor (W/NW)
    $sheet->setCellValue('K' . $row, getPanelZoneStatus($ip, getPanelZone($panelMake, 'vibration')) == 0 ? 'Working' : 'Not Working'); // Cash Vault Vibration sensor (W/NW)
    $sheet->setCellValue('L' . $row, getPanelZoneStatus($ip, getPanelZone($panelMake, 'magnetic contact')) == 0 ? 'Working' : 'Not Working'); // Cash Vault magnetic contact (W/NW)
    $sheet->setCellValue('M' . $row, getPanelZoneStatus($ip, getPanelZone($panelMake, 'glass break')) == 0 ? 'Working' : 'Not Working'); // Glass Door Sensor magnetic contact (W/NW)
    $sheet->setCellValue('N' . $row, getPanelZoneStatus($ip, getPanelZone($panelMake, 'motion')) == 0 ? 'Working' : 'Not Working'); // Motion Sensor
    $sheet->setCellValue('O' . $row, '-'); // Ageing column
    $sheet->setCellValue('P' . $row, '-'); // ETA
    $sheet->setCellValue('Q' . $row, '-'); // Remark
    



    $row++;

}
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
header('Content-Disposition: attachment;filename="CCIL Health Check Up Report'.$datetime.'.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
