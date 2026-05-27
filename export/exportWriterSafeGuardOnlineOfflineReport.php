<?php
ini_set('max_execution_time', 0);
set_time_limit(0);

include ('../config.php');
require '../vendor/autoload.php';


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style;


$statement = $_REQUEST['exportsql'];
$sqry = mysqli_query($con, $statement);
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();


$headerStyle = [
    'fill' => [
        'fillType' => Style\Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FF4287f5'],
    ],
    'font' => [
        'bold' => true,
        'color' => ['argb' => 'FFFFFFFF'],
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Style\Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('A1:H1')->applyFromArray($headerStyle);

$sheet->setCellValue('A1', 'Sr. No');
$sheet->setCellValue('B1', 'Client');
$sheet->setCellValue('C1', 'Loc. Name');
$sheet->setCellValue('D1', 'State');
$sheet->setCellValue('E1', 'City');
$sheet->setCellValue('F1', 'DVR Status');
$sheet->setCellValue('G1', 'DVR Date & Time');
$sheet->setCellValue('H1', 'Ageing');

$row = 2;
while ($rowarr = mysqli_fetch_array($sqry)) {
    $Customer = $rowarr['Customer'];
    $atmid = $rowarr['ATMID'];
    $zone = $rowarr['Zone'];
    $ATMShortName = $rowarr['ATMShortName'];
    $SiteAddress = $rowarr['SiteAddress'];   
    
    $dvrtime = $rowarr['DVR Time'];
    if ($dvrtime && $dvrtime != '00-00-0000 00:00:00') {

$dvrTimestamp = strtotime($dvrtime);
$currentTimestamp = strtotime($datetime);
$diffInSeconds = $currentTimestamp - $dvrTimestamp;
$diffInDays = round($diffInSeconds / (60 * 60 * 24));

}else{
$diffInDays = '';
}



    $receivedDatetime = $rowarr['receivedtime'];
    $receivedDate = date('Y-m-d', strtotime($receivedDatetime)); // Format 'Y-m-d'
    $receivedTime = date('H:i:s', strtotime($receivedDatetime)); // Format 'H:i:s'

    $closedDateTime = $rowarr['closedtime'];
    $closedDate = date('Y-m-d', strtotime($closedDateTime)); // Format 'Y-m-d'
    $closedTime = date('H:i:s', strtotime($closedDateTime)); // Format 'H:i:s'
    $ping_status = $rowarr['ping_status'];


    $sheet->setCellValue('A' . $row, $row - 1);
    $sheet->setCellValue('B' . $row, 'Hitachi'); // Client
    $sheet->setCellValue('C' . $row, $atmid); // Loc. Name
    $sheet->setCellValue('D' . $row, $state); // State
    $sheet->setCellValue('E' . $row, $city); // City
    $sheet->setCellValue('F' . $row, ($ping_status == 'Online' ? 'Online' : 'Offline')); // DVR Status
    $sheet->setCellValue('G' . $row, $dvrtime); // DVR Date & Time
    $sheet->setCellValue('H' . $row, $diffInDays); // Ageing


    $row++; 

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

// // Set auto width for all columns
// foreach (range('A', $highestColumn) as $column) {
//     $sheet->getColumnDimension($column)->setAutoSize(true);
// }


// return ; 
// Set headers for download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Writer Online Offline Report '.$datetime.'.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
