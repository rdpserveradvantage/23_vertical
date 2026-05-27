<?php
ini_set('max_execution_time', 0);
set_time_limit(0);

include ('../config.php');
require '../vendor/autoload.php';

function endsWith($haystack, $needle)
{
    $length = strlen($needle);

    return $length === 0 ||
        (substr($haystack, -$length) === $needle);
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style;

$statement = $_REQUEST['exportsql'];
$sqry = mysqli_query($con, $statement);

// Create new Spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getDefaultStyle()->getFont()->setSize(10);

// Set the header row
$sheet->setCellValue('A1', 'Serial No.');
$sheet->setCellValue('B1', 'PANEL NUMBER');
$sheet->setCellValue('C1', 'CLIENT');
$sheet->setCellValue('D1', 'ATM ID');
$sheet->setCellValue('E1', 'SITE IP');
$sheet->setCellValue('F1', 'SITE NAME');
$sheet->setCellValue('G1', 'ADDRESS');
$sheet->setCellValue('H1', 'CITY');
$sheet->setCellValue('I1', 'STATE');
$sheet->setCellValue('J1', 'STATUS');
$sheet->setCellValue('K1', 'LAST SCAN DATETIME');
$sheet->setCellValue('L1', 'PANELMAKE');
$sheet->setCellValue('M1', 'LAST ONLINE DATETIME');
$sheet->setCellValue('N1', 'Router Name');
$sheet->setCellValue('O1', 'Aging');
$sheet->setCellValue('P1', 'Aging(In Days)');

// Auto-size columns
foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Fetch and write data to the sheet
$row = 2;
$serialNo = 1;
$currentDate = $datetime;

while ($rowarr = mysqli_fetch_array($sqry)) {
    $panelStatus = $rowarr['status'] == 0 ? 'Online' : 'Offline';
    $ip = $rowarr['DVRIP'];
    $difference = '-';
    $ping_status = $rowarr['status'];
    if ($panelStatus == 'Offline') {
        $hissql = "SELECT udate FROM `panel_history` WHERE `ip` LIKE '" . $ip . "' and status=1 order by udate desc limit 1";
        if ($oldestofflineDate = mysqli_fetch_assoc(mysqli_query($con, $hissql))) {
            $lastofflineRecord = $oldestofflineDate['udate'];
            $oldestTimestamp = strtotime($lastofflineRecord);
            $currentTimestamp = strtotime($currentDate);

            // Calculate difference in seconds
            $difference = $currentTimestamp - $oldestTimestamp;

            // Convert difference to days, hours, and minutes
            $days = floor($difference / (60 * 60 * 24));
            $hours = floor(($difference - ($days * 60 * 60 * 24)) / (60 * 60));
            $minutes = floor(($difference - ($days * 60 * 60 * 24) - ($hours * 60 * 60)) / 60);

            // Output the difference
            $difference = "$days days, $hours hours, $minutes minutes";
        } else {
            $lastofflineRecord = 'No Record Found';
            $difference = 'No Record Found';
        }
    } else {
        $lastofflineRecord = '-';
        $difference = '-';
    }

    $sheet->setCellValue('A' . $row, $serialNo);
    $sheet->setCellValue('B' . $row, $rowarr['NewPanelID']);
    $sheet->setCellValue('C' . $row, $rowarr['Customer']);
    $sheet->setCellValue('D' . $row, $rowarr['ATMID']);
    $sheet->setCellValue('E' . $row, $ip);
    $sheet->setCellValue('F' . $row, $rowarr['ATMShortName']);
    $sheet->setCellValue('G' . $row, $rowarr['SiteAddress']);
    $sheet->setCellValue('H' . $row, $rowarr['City']);
    $sheet->setCellValue('I' . $row, $rowarr['State']);
    $sheet->setCellValue('J' . $row, $panelStatus);
    $sheet->setCellValue('K' . $row, $rowarr['udate']);
    $sheet->setCellValue('L' . $row, $rowarr['Panel_Make']);
    $sheet->setCellValue('M' . $row, $lastofflineRecord);
    $sheet->setCellValue('N' . $row, $rowarr['Router_Model_num']);
    $sheet->setCellValue('O' . $row, $difference);
    $sheet->setCellValue('P' . $row, $days);

    $row++;
    $serialNo++;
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

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Site_UP_DOWN_REPORT.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
?>