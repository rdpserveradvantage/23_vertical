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

// Create new Spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$spreadsheet->getDefaultStyle()->getFont()->setSize(10);

// Set the header row
$headers = [
    'Serial No.', 'Client', 'Status', 'Site Name', 'Branch Code', 'Address', 'Branch Two Way Number',
    'State', 'Zone', 'City', 'ATM Two Way Number', 'Contact Person', 'Contact No.', 'DVR Model',
    'DVR UserName', 'DVR Password', 'DVR Port', 'DVR IP', 'Panel ID', 'Email', 'Pincode', 'Panel Type',
    'Panel Port', 'Panel Model', 'Site Id', 'CRA Company', 'HK Company', 'ATM 1 ID', 'ATM 2 ID',
    'Router Name', 'Router Serial Number', 'DVR Serial Number', 'Router Connection Number',
    'Router SIM Name', 'Router SIM ICCID Number', 'Customer LiveDate', 'Remark', 'SiteID2', 'AccountNumber'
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
    $panelStatus = $rowarr['live'] == 'Y' ? 'Live' : ($rowarr['live'] == 'T' ? 'Testing' : ($rowarr['live'] == 'P' ? 'Pending' : ($rowarr['live'] == 'N' ? 'In Active' : 'Partial Live')));
    $rowData = [
        $serialNo,
        !empty($rowarr["Customer"]) ? $rowarr["Customer"] : '-',
        $panelStatus,
        !empty($rowarr["ATMShortName"]) ? $rowarr["ATMShortName"] : '-',
        !empty($rowarr["CTS_LocalBranch"]) ? $rowarr["CTS_LocalBranch"] : '-',
        !empty($rowarr["SiteAddress"]) ? $rowarr["SiteAddress"] : '-',
        !empty($rowarr["Branch2wayNumber"]) ? $rowarr["Branch2wayNumber"] : '-',
        !empty($rowarr["State"]) ? $rowarr["State"] : '-',
        !empty($rowarr["Zone"]) ? $rowarr["Zone"] : '-',
        !empty($rowarr["City"]) ? $rowarr["City"] : '-',
        !empty($rowarr["TwoWayNumber"]) ? $rowarr["TwoWayNumber"] : '-',
        !empty($rowarr["atm_officer_name"]) ? $rowarr["atm_officer_name"] : '-',
        !empty($rowarr["atm_officer_number"]) ? $rowarr["atm_officer_number"] : '-',
        !empty($rowarr['DVRName']) ? $rowarr['DVRName'] : '-',
        !empty($rowarr['UserName']) ? $rowarr['UserName'] : '-',
        !empty($rowarr['Password']) ? $rowarr['Password'] : '-',
        !empty($rowarr['dvr_port']) ? $rowarr['dvr_port'] : '-',
        !empty($rowarr['DVRIP']) ? $rowarr['DVRIP'] : '-',
        !empty($rowarr['NewPanelID']) ? $rowarr['NewPanelID'] : '-',
        !empty($rowarr['EMail_ID']) ? $rowarr['EMail_ID'] : '-',
        !empty($rowarr['Pincode']) ? $rowarr['Pincode'] : '-',
        !empty($rowarr['Panel_Make']) ? $rowarr['Panel_Make'] : '-',
        !empty($rowarr['panel_port']) ? $rowarr['panel_port'] : '-',
        !empty($rowarr['Panel_Make']) ? $rowarr['Panel_Make'] : '-',
        !empty($rowarr["ATMID"]) ? $rowarr["ATMID"] : '-',
        !empty($rowarr['CRA_Company']) ? $rowarr['CRA_Company'] : '-',
        !empty($rowarr['Housekeeping_Company']) ? $rowarr['Housekeeping_Company'] : '-',
        !empty($rowarr["ATMID"]) ? $rowarr["ATMID"] : '-',
        !empty($rowarr["ATMID_2"]) ? $rowarr["ATMID_2"] : '-',
        !empty($rowarr['Router_Model_num']) ? $rowarr['Router_Model_num'] : '-',
        !empty($rowarr['Router_Serial_Number']) ? $rowarr['Router_Serial_Number'] : '-',
        !empty($rowarr['DVR_Serial_Number']) ? $rowarr['DVR_Serial_Number'] : '-',
        !empty($rowarr['Router_Connection_Number']) ? $rowarr['Router_Connection_Number'] : '-',
        !empty($row3['simname']) ? $row3['simname'] : '-',
        !empty($row3['simnnumber']) ? $row3['simnnumber'] : '-',
        !empty($rowarr['live_date']) ? $rowarr['live_date'] : '-',
        !empty($rowarr['site_remark']) ? $rowarr['site_remark'] : '-',
        !empty($rowarr["ATMID_2"]) ? $rowarr["ATMID_2"] : '-',
        !empty($rowarr['AccountNumber']) ? $rowarr['AccountNumber'] : '-'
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

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="RMS_SITE_MASTERDATA.xlsx"');
header('Cache-Control: max-age=0');

// Instantiate PhpSpreadsheet Writer
$writer = new Xlsx($spreadsheet);

// Save the file to output
$writer->save('php://output');

// Exit script
exit();
?>