<?php
include("../includes/config.php");
require_once '../vendor/autoload.php'; // Include the PhpSpreadsheet library

if (isset($_POST["export"])) {
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $worksheet = $spreadsheet->getActiveSheet();

    // Set headers and data
    $worksheet->setCellValue('A1', 'Reg #');
    $worksheet->setCellValue('B1', 'LP #');
    $worksheet->setCellValue('C1', 'Full Name');
    $worksheet->setCellValue('D1', 'Course Name');
    $worksheet->setCellValue('E1', 'Assigned At');
    $worksheet->setCellValue('F1', 'Completed At');
    $worksheet->setCellValue('G1', 'Completed In');

    $row = 2;

    if (isset($_POST["registration_number"])) {
        foreach ($_POST["registration_number"] as $key => $registration_number) {
            $learning_permit = $_POST["learning_permit"][$key];
            $full_name = $_POST["name"][$key];
            $course_name = $_POST["course_name"][$key];
            $assigned_created_at = $_POST["assigned_created_at"][$key];
            $created_at = $_POST["created_at"][$key];
            $total_completion_time = $_POST["total_completion_time"][$key];

            $worksheet->setCellValue('A' . $row, ucwords(strtolower($registration_number)));
            $worksheet->setCellValueExplicit('B' . $row, ucwords(strtolower($learning_permit)), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $worksheet->setCellValue('C' . $row, ucwords(strtolower($full_name)));
            $worksheet->setCellValue('D' . $row, $course_name);
            $worksheet->setCellValue('E' . $row, date('M j, Y', strtotime($assigned_created_at)));
            $worksheet->setCellValue('F' . $row, date('M j, Y', strtotime($created_at)));
            $worksheet->setCellValue('G' . $row, ($total_completion_time === 'NA') ? 'NA' : gmdate("H:i:s", $total_completion_time));

            // Auto-size columns
            foreach (range('A', 'G') as $col) {
                $worksheet->getColumnDimension($col)->setAutoSize(true);
            }

            $row++;
        }
    }

    $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save('completion_list.xlsx'); // Save the file
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment; filename=course_completion_list_DDC.xlsx");
    header("Pragma: no-cache");
    header("Expires: 0");

    readfile('completion_list.xlsx'); // Send the file to the user

    // You can also delete the generated file after sending it
    unlink('completion_list.xlsx');
}
?>
