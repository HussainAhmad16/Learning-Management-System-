<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once '../vendor/autoload.php'; // TCPDF via Composer

use TCPDF;

session_start();
include_once("../includes/disable_cache.php");
include_once("../includes/authentication.php");
include_once("../includes/config.php");

// Fetch user info
$user_tab_id = $_SESSION['user_tab_id'];
$name = $_SESSION['name'];
$reg_no = $_SESSION['registration_number'];

// Fetch test result
$query = "
    SELECT lc.completion_id, lc.completion_status, lc.created_at, lc.total_questions, lc.correct_answers,
           u.name AS user_name
    FROM lesson_completion lc
    JOIN users u ON lc.user_tab_id = u.tab_id
    WHERE lc.user_tab_id = ? AND lc.unit_id=115
    ORDER BY lc.created_at DESC LIMIT 1
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_tab_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Values
$created_at = $row['created_at'] ?? '';
$total_questions = $row['total_questions'] ?? 40;
$correct_answers = $row['correct_answers'] ?? 0;
$wrong_answers = $total_questions - $correct_answers;
$candidate_name = $name ?? 'N/A';
$candidate_id = $reg_no ?? 'N/A';
$registration_id = $reg_no ?? 'N/A';
$exam_code = "000-000";
$min_required = round($total_questions * 0.7);
$status = $correct_answers >= $min_required ? 'Passed' : 'Failed';
$status_color = ($status === 'Failed') ? '#d00' : 'green';
$status_msg = ($status === 'Failed')
    ? 'Unfortunately, you have failed your exam.'
    : 'Congratulations, you have passed your exam.';
$formatted_date = !empty($created_at) ? date('d F Y', strtotime($created_at)) : 'N/A';

// PDF Setup
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Safe Riding Test');
$pdf->SetTitle('Safe Riding Test Report');
$pdf->SetMargins(20, 20, 20);
$pdf->AddPage();

// Optionally include logos (ensure paths exist or comment these out)
$gov_logo = 'GOV Dubai Logo.png';
$rta_logo = 'RTA Logo.png';

if (file_exists($gov_logo) && file_exists($rta_logo)) {
    $pdf->Image($gov_logo, 20, 23, 40);
    $pdf->Image($rta_logo, 150, 23, 40);
    $pdf->Ln(30);
}

// Report Title
$html = <<<EOD
<h3 style="text-align:center; font-weight:bold;">Safe Riding Test</h3>

<table cellpadding="5" style="font-size: 12px;">
    <tr><td><strong>Date tested:</strong></td><td>{$formatted_date}</td></tr>
    <tr><td><strong>Candidate:</strong></td><td>{$candidate_name}</td></tr>
    <tr><td><strong>Candidate ID:</strong></td><td>{$candidate_id}</td></tr>
    <tr><td><strong>Registration ID:</strong></td><td>{$registration_id}</td></tr>
    <tr><td><strong>Exam Series Code:</strong></td><td>{$exam_code}</td></tr>
</table>

<p style="margin-top:15px; font-size:14px; font-weight:bold; color:{$status_color};">{$status_msg}</p>

<h4 style="margin-top:20px; text-decoration:underline;">Incorrect Answers by Topic</h4>
<table border="1" cellpadding="5" cellspacing="0" style="width:100%; font-size:12px;">
    <thead>
        <tr style="background-color:#f2f2f2;">
            <th>Topic Area</th>
            <th>Number of Incorrect Answers</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Safe Riding Course</td>
            <td>{$wrong_answers}</td>
        </tr>
    </tbody>
</table>

<h4 style="margin-top:25px; text-decoration:underline;">Test Summary</h4>
<table border="1" cellpadding="5" cellspacing="0" style="width:100%; font-size:12px;">
    <thead>
        <tr style="background-color:#f2f2f2;">
            <th>Questions</th>
            <th>Number of Questions</th>
            <th>Minimum Correct Answers Required</th>
            <th>Correct Answers</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Specific Questions,<br>Safe Riding</strong></td>
            <td>{$total_questions}</td>
            <td>{$min_required}</td>
            <td>{$correct_answers}</td>
        </tr>
    </tbody>
</table>
<br><br>
<hr>
<p style="text-align:center; font-weight:bold; font-size:14px; margin-top:20px;">
    Dubai Driving Center
</p>
EOD;

// Output the HTML
$pdf->writeHTML($html, true, false, true, false, '');

// Force download
$pdf->Output('Safe_Riding_Test_Report.pdf', 'D');
exit;
