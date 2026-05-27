<?php
ini_set('max_execution_time', 0);
set_time_limit(0);

include ('../config.php');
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

$sheet->getStyle('A:P')->getAlignment()->setHorizontal('center');

foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
 }

$sheet->setCellValue('A1', 'Sr. No');
$sheet->setCellValue('B1', 'ATM ID');
$sheet->setCellValue('C1', 'State');
$sheet->setCellValue('D1', 'City');
$sheet->setCellValue('E1', 'Loc. Name');
$sheet->setCellValue('F1', 'Main Panel functional (Y/N)');
$sheet->setCellValue('G1', 'DVR (W / NW)');
$sheet->setCellValue('H1', 'Footage Start DateTime');
$sheet->setCellValue('I1', 'Footage Stop DateTime');
$sheet->setCellValue('J1', 'Footage available in days');
$sheet->setCellValue('K1', 'HDD Status');
$sheet->setCellValue('L1', 'ATM Lobby CAMera (W/ NW)');
$sheet->setCellValue('M1', 'Panic Alarm Switch (W/NW)');
$sheet->setCellValue('N1', 'Hooter (W/NW)');
$sheet->setCellValue('O1', 'Two-way Communication (W/NW)');
$sheet->setCellValue('P1', 'ATM AC 1 & 2 Removal Sensor');
$sheet->setCellValue('Q1', 'ATM Hood');
$sheet->setCellValue('R1', 'ATM Vibration');
$sheet->setCellValue('S1', 'Motion Sensor');
$sheet->setCellValue('T1', 'Chest Door Sensor');
$sheet->setCellValue('U1', 'Panel Tamper');
$sheet->setCellValue('V1', 'Speaker Mic Removal');
$sheet->setCellValue('W1', 'ATM Camera Removal');
$sheet->setCellValue('X1', 'ATM Thermal');
$sheet->setCellValue('Y1', 'Shutter Sensor');
$sheet->setCellValue('Z1', 'Ageing column');
$sheet->setCellValue('AA1', 'ETA');
$sheet->setCellValue('AB1', 'Remark');

 
$row = 2;
while ($rowarr = mysqli_fetch_array($sqry)) {
    
    $atmid = $rowarr['ATMID'];
    $state = $rowarr['State'];
    $city = $rowarr['City'];
    $bank = $rowarr['Bank'];
    $live_date = $rowarr['live_date'];
    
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

    $sheet->setCellValue('A' . $row, $row - 1); 
    $sheet->setCellValue('B' . $row, $atmid);
    $sheet->setCellValue('C' . $row, $state);
    $sheet->setCellValue('D' . $row, $city);
    $sheet->setCellValue('E' . $row, $SiteAddress);
    $sheet->setCellValue('F' . $row, ($panel_status == 0 ? 'Yes' : 'No'));
    $sheet->setCellValue('G' . $row, ($ping_status == 'Online' ? 'Working' : 'Not Working'));
    $sheet->setCellValue('H' . $row, $recordingFrom);
    $sheet->setCellValue('I' . $row, $recordingTo);
    $sheet->setCellValue('J' . $row, $difference_in_days);
    $sheet->setCellValue('K' . $row, $hdd_status);
    $sheet->setCellValue('L' . $row, ucwords($cam1));
    $sheet->setCellValue('M' . $row, $panic_switch);
    $sheet->setCellValue('N' . $row, $hooter);
    $sheet->setCellValue('O' . $row, $two_way);
    $sheet->setCellValue('P' . $row, $ac_removal_sensor);
    $sheet->setCellValue('Q' . $row, $hood);
    $sheet->setCellValue('R' . $row, $vibration);
    $sheet->setCellValue('S' . $row, $motion_sensor);
    $sheet->setCellValue('T' . $row, $chest_door_sensor);
    $sheet->setCellValue('U' . $row, $panel_tamper);
    $sheet->setCellValue('V' . $row, $speaker_mic_removal);
    $sheet->setCellValue('W' . $row, $camera_removal);
    $sheet->setCellValue('X' . $row, $thermal);
    $sheet->setCellValue('Y' . $row, $shutter_sensor);
    $sheet->setCellValue('Z' . $row, $ageing_column);
    $sheet->setCellValue('AA' . $row, $eta);
    $sheet->setCellValue('AB' . $row, $remark);
   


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


header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="CNS Health Checkup '.$datetime.'.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
