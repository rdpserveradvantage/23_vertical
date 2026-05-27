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

$sheet->getStyle('A:I')->getAlignment()->setHorizontal('center');

foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}


// Example usage of setCellValue
$sheet->setCellValue('A1', 'Sr No');
$sheet->setCellValue('B1', 'ATM ID');
$sheet->setCellValue('C1', 'Bank');
$sheet->setCellValue('D1', 'Customer');
$sheet->setCellValue('E1', 'DVR Status');

$sheet->setCellValue('F1', 'ATM Lobby Camera (W/ NW)');
$sheet->setCellValue('G1', 'Aging Cam1');
$sheet->setCellValue('H1', 'Back Room Camera (W/ NW)');
$sheet->setCellValue('I1', 'Aging Cam2');
$sheet->setCellValue('J1', 'Out Side Camera (W/ NW)');
$sheet->setCellValue('K1', 'Aging Cam3');
$sheet->setCellValue('L1', 'Camera 4 (W/ NW)');
$sheet->setCellValue('M1', 'Aging Cam4');

$row = 2;
while ($rowarr = mysqli_fetch_array($sqry)) {

    $atmid = $rowarr['ATMID'];
    $state = $rowarr['State'];
    $city = $rowarr['City'];
    $bank = $rowarr['Bank'];
    $live_date = $rowarr['live_date'];
    $customer - $rowarr['Customer'];
    $dvr_status = $rowarr['DVR Status'];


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

    // Get dvr history data

    // if($cam1 == 'working' && $cam2 == 'working' && $cam3 == 'working' && $cam4 == 'working'){
    if ($cam1 != 'working') {
        $cam1_aging = mysqli_fetch_assoc(mysqli_query($con, "SELECT cdate FROM `dvr_history` where ip='" . $ip . "' and cam1<>'working' ORDER BY `id` DESC"));
    } else {
        $cam1_aging = '-';
    }

    if ($cam2 != 'working') {
        $cam2_aging = mysqli_fetch_assoc(mysqli_query($con, "SELECT cdate FROM `dvr_history` where ip='" . $ip . "' and cam2<>'working' ORDER BY `id` DESC"));
    } else {
        $cam2_aging = '-';
    }

    if ($cam3 != 'working') {
        $cam3_aging = mysqli_fetch_assoc(mysqli_query($con, "SELECT cdate FROM `dvr_history` where ip='" . $ip . "' and cam3<>'working' ORDER BY `id` DESC"));
    } else {
        $cam3_aging = '-';
    }

    if ($cam4 != 'working') {
        $cam4_aging = mysqli_fetch_assoc(mysqli_query($con, "SELECT cdate FROM `dvr_history` where ip='" . $ip . "' and cam4<>'working' ORDER BY `id` DESC"));
    } else {
        $cam4_aging = '-';
    }

    $sheet->setCellValue('A' . $row, $row - 1); // Assuming $row is your current row index
    $sheet->setCellValue('B' . $row, $atmid);
    $sheet->setCellValue('C' . $row, $bank);
    $sheet->setCellValue('D' . $row, $customer);
    $sheet->setCellValue('E' . $row, $$dvr_status);

    $sheet->setCellValue('F' . $row, ucwords($cam1)); // ATM Lobby Camera (W/ NW)
    $sheet->setCellValue('G' . $row, ucwords($cam1_aging)); // ATM Lobby Camera (W/ NW)

    $sheet->setCellValue('H' . $row, ucwords($cam2)); // Back Room Camera (W/ NW)
    $sheet->setCellValue('I' . $row, ucwords($cam2_aging)); // ATM Lobby Camera (W/ NW)

    $sheet->setCellValue('J' . $row, ucwords($cam3)); // Out Side Camera (W/ NW)
    $sheet->setCellValue('K' . $row, ucwords($cam3_aging)); // ATM Lobby Camera (W/ NW)

    $sheet->setCellValue('L' . $row, ucwords($cam4)); // Out Side Camera (W/ NW)
    $sheet->setCellValue('M' . $row, ucwords($cam4_aging)); // ATM Lobby Camera (W/ NW)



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
header('Content-Disposition: attachment;filename="Health Check Up Report.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
