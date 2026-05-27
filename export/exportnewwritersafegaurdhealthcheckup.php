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


 $sheet->setCellValue('A1', 'Sr No');
 $sheet->setCellValue('B1', 'Client');
 $sheet->setCellValue('C1', 'Loc. Name');
 $sheet->setCellValue('D1', 'State');
 $sheet->setCellValue('E1', 'City');
 $sheet->setCellValue('F1', 'Footage Start DateTime');
 $sheet->setCellValue('G1', 'Footage Stop DateTime');
 $sheet->setCellValue('H1', 'Footage available in days');
 $sheet->setCellValue('I1', 'DVR Status');
 $sheet->setCellValue('J1', 'HDD Status');
 $sheet->setCellValue('K1', 'VAN Inside Camra - 1 (W/ NW)');
 $sheet->setCellValue('L1', 'Back Room Camera - 2 (W/ NW)');
 $sheet->setCellValue('M1', 'Front Side Camera - 3(W/ NW)');
 $sheet->setCellValue('N1', 'Back Side Camera - 4(W/ NW)');
 $sheet->setCellValue('O1', 'Ageing column');
 $sheet->setCellValue('P1', 'ETA');

 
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

    $sheet->setCellValue('B' . $row,'Hitachi');

    $sheet->setCellValue('C' . $row, $atmid);
    $sheet->setCellValue('D' . $row, $state);
    $sheet->setCellValue('E' . $row, $city);
    $sheet->setCellValue('F' . $row, $recordingFrom);
    $sheet->setCellValue('G' . $row, $recordingTo);
    $sheet->setCellValue('H' . $row, $difference_in_days);
    $sheet->setCellValue('I' . $row, ($ping_status == 'Online' ? 'Online' : 'Offline'));
    $sheet->setCellValue('J' . $row, $hdd_status);
    $sheet->setCellValue('K' . $row, $cam1);
    $sheet->setCellValue('L' . $row, $cam2);
    $sheet->setCellValue('M' . $row, $cam3);
    $sheet->setCellValue('N' . $row, $cam4);
    $sheet->setCellValue('O' . $row, '-');
    $sheet->setCellValue('P' . $row, '');
   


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
header('Content-Disposition: attachment;filename="Hitachi Health Checkup '.$datetime.'.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
