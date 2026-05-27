<?php
ini_set('max_execution_time', 0);
set_time_limit(0);

// Include necessary files and set error reporting
include('../config.php'); // Assuming this file contains database connection details
require '../vendor/autoload.php'; // Make sure this path is correct based on your project structure

// Set error reporting for debugging
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style;

// Get the SQL statement from the request
$statement = $_REQUEST['exportsql']; // Make sure this variable is sanitized and contains a valid SQL query
$sqry = mysqli_query($con, $statement); // Execute the query using mysqli (assuming $con is your database connection)

// Create a new PhpSpreadsheet instance
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getDefaultStyle()->getFont()->setSize(10);

// Define styles for header row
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

// Set auto size for columns A and B
$sheet->getColumnDimension('A')->setAutoSize(true);
$sheet->getColumnDimension('B')->setAutoSize(true);

// Center align all columns A to J
$sheet->getStyle('A:K')->getAlignment()->setHorizontal('center');

foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
 }


// Set headers for each column
$sheet->setCellValue('A1', 'Sr No');
$sheet->setCellValue('B1', 'Client');
$sheet->setCellValue('C1', 'Site Name');
$sheet->setCellValue('D1', 'State');
$sheet->setCellValue('E1', 'City');
$sheet->setCellValue('F1', 'Bank');
$sheet->setCellValue('G1', 'Panel IP');
$sheet->setCellValue('H1', 'Panel Name');
$sheet->setCellValue('I1', 'Datetime');
$sheet->setCellValue('J1', 'Current Status');
$sheet->setCellValue('K1', 'Site Address');

// Populate data from database query
$row = 2;
while ($rowarr = mysqli_fetch_array($sqry)) {
    // Determine panel status based on 'status' field

    $StateQry = mysqli_query($conn, "select State,PanelIP,City,SiteAddress,Bank,Customer from sites where ATMID='" . $rowarr['atmid'] . "'");

    $fetchState = mysqli_fetch_array($StateQry);


    if ($rowarr[67] == 0) {
        $currentStatus =  "Normal";
      } else if ($rowarr[67] == 1) {
        $currentStatus = "Alert";
      } else if ($rowarr[67] == 2) {
        $currentStatus = "Disconnect";
      } else if ($rowarr[67] == 9) {
        $currentStatus = "By Passed";
      } 



    // Populate each cell with corresponding data
    $sheet->setCellValue('A' . $row, $row - 1); // Assuming $row is your current row index
    $sheet->setCellValue('B' . $row, $fetchState['Customer']); // Adjust this index as per your database structure
    $sheet->setCellValue('C' . $row, $rowarr[68]);
    $sheet->setCellValue('D' . $row, $fetchState['State']);
    $sheet->setCellValue('E' . $row, $fetchState['City']);
    $sheet->setCellValue('F' . $row, $fetchState['Bank']);
    $sheet->setCellValue('G' . $row, $fetchState['PanelIP']);
    $sheet->setCellValue('H' . $row, $rowarr['panelName']);
    $sheet->setCellValue('I' . $row, convertDateTimeFormat($rowarr[0],$outputFormat = "d-m-Y H:i:s"));
    $sheet->setCellValue('J' . $row, $currentStatus);
    $sheet->setCellValue('K' . $row, $fetchState['SiteAddress']);
    $row++;
}

// Apply styles to all cells with content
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

// Set headers for file download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Panel Status Report.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer and save the file to output
$writer = new Xlsx($spreadsheet);
try {
    $writer->save('php://output');
} catch (\PhpOffice\PhpSpreadsheet\Writer\Exception $e) {
    echo 'Error saving file: ',  $e->getMessage(), "\n";
    exit();
}

// Exit script
exit();
?>
