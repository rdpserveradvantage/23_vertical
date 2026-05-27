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

$sheet->getStyle('A:N')->getAlignment()->setHorizontal('center');

foreach (range('A', $sheet->getHighestColumn()) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}
$sheet->setCellValue('A1', 'Sr. No');
$sheet->setCellValue('B1', 'ATM ID');
$sheet->setCellValue('C1', 'DVR Port');
$sheet->setCellValue('D1', 'State');
$sheet->setCellValue('E1', 'City');
$sheet->setCellValue('F1', 'Loc. Name');
$sheet->setCellValue('G1', 'Main Panel functional (Y/N)');
$sheet->setCellValue('H1', 'DVR (W / NW)');
$sheet->setCellValue('I1', 'Footage Start DateTime');
$sheet->setCellValue('J1', 'Footage Stop DateTime');
$sheet->setCellValue('K1', 'Footage available in days');
$sheet->setCellValue('L1', 'HDD Status');
$sheet->setCellValue('M1', 'ATM Lobby Camera (W/ NW)');
$sheet->setCellValue('N1', 'Out Side Camera (W/ NW)');


$row = 2;
while ($rowarr = mysqli_fetch_array($sqry)) {
    $recordingFrom = null;
    $recordingTo = null;

    $dvr_port = $rowarr['port'];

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


    // Get Panel Data
    $panelsql = mysqli_query($con, "select * from panel_health where ip='" . $ip . "'");
    $panelsql_result = mysqli_fetch_assoc($panelsql);

    // var_dump($panelsql_result);
    $panel_status = $panelsql_result['status'];
    $panelMake = $panelsql_result['panelName'];


    $sheet->setCellValue('A' . $row, $i); // for the index (i)
    $sheet->setCellValue('B' . $row, $atmid); // for ATMID
    $sheet->setCellValue('C' . $row, $dvr_port); // for DVR port
    $sheet->setCellValue('D' . $row, $state); // for State
    $sheet->setCellValue('E' . $row, $city); // for City
    $sheet->setCellValue('F' . $row, $SiteAddress); // for Site Address
    $sheet->setCellValue('G' . $row, ($panel_status == 0 ? 'Yes' : 'No')); // for Panel status
    $sheet->setCellValue('H' . $row, ($ping_status == 'Online' ? 'Working' : 'Not Working')); // for Ping Status
    $sheet->setCellValue('I' . $row, $recordingFrom); // for Recording From
    $sheet->setCellValue('J' . $row, $recordingTo); // for Recording To
    $sheet->setCellValue('K' . $row, $difference_in_days); // for Difference in days
    $sheet->setCellValue('L' . $row, $hdd_status); // for HDD Status
    $sheet->setCellValue('M' . $row, ucwords($cam1)); // for Camera 1
    $sheet->setCellValue('N' . $row, ucwords($cam2)); // for Camera 2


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


header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="India1 Health Checkup ' . $datetime . '.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
