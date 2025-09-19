<?php
session_start();
include_once("../includes/disable_cache.php");
include_once("../includes/head.php");
include_once("../includes/authentication.php");

$user_tab_id = $_SESSION['user_tab_id'];
$name = $_SESSION['name'];
$reg_no = $_SESSION['registration_number'];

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

// Default values
$created_at = $row['created_at'] ?? '';
$total_questions = $row['total_questions'] ?? 26;
$correct_answers = $row['correct_answers'] ?? 0;
$wrong_answers = $total_questions - $correct_answers;
$candidate_name = $name ?? 'N/A';
$candidate_id = $user_tab_id ?? 'N/A';
$registration_id = $reg_no ?? 'N/A';
$exam_code = "000-000";
$min_required = round($total_questions * 0.7); // e.g., 70% pass threshold
$status = $correct_answers >= $min_required ? 'Passed' : 'Failed';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Safe Riding Test Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff;
            font-family: Arial, sans-serif;
            padding: 50px 30px;
            color: #000;
        }

        .report-wrapper {
            max-width: 850px;
            margin: auto;
            padding: 100px;
            
        }

        .header-logos {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-logos img {
            height: 60px;
        }

        h3 {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            margin-top: 20px;
        }

        .details-table {
            margin-top: 30px;
            font-size: 16px;
        }

        .details-table td {
            padding: 6px 10px;
        }

        .label {
            font-weight: bold;
            width: 200px;
        }

        .result-message {
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
            color: <?= $status === 'Failed' ? '#d00' : 'green' ?>;
        }

        .summary-table,
        .topic-table {
            margin-top: 25px;
            width: 100%;
            border-collapse: collapse;
            font-size: 16px;
        }

        .summary-table th,
        .summary-table td,
        .topic-table th,
        .topic-table td {
            border: 1px solid #000;
            padding: 10px 12px;
            text-align: center;
        }

        .summary-table th,
        .topic-table th {
            background-color: #f2f2f2;
        }

        .btn-back {
            margin-top: 40px;
            background-color: #34495e;
            color: #fff;
            font-weight: bold;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            display: block;
            width: fit-content;
            text-decoration: none;
        }

        .btn-back:hover {
            background-color: #2c3e50;
        }

        .section-title {
            font-weight: bold;
            font-size: 17px;
            margin: 35px 0 10px;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="report-wrapper bg-white" style="border:0px !important">
        <div class="header-logos">
            <img src="courses/GOV Dubai Logo.png" alt="Government of Dubai">
            <img src="courses/RTA Logo.png" alt="RTA">
        </div>

        <h3>Safe Riding Test</h3>

        <table class="details-table w-100">
            <tr>
                <td class="label">Date tested:</td>
                <td ><?= date('d F Y', strtotime($created_at)) ?></td>
            </tr>
            <tr>
                <td class="label">Candidate:</td>
                <td><?= htmlspecialchars($candidate_name) ?></td>
            </tr>
            <tr>
                <td class="label">Candidate LMS ID:</td>
                <td><?= htmlspecialchars($candidate_id) ?></td>
            </tr>
            <tr>
                <td class="label">Registration ID:</td>
                <td><?= htmlspecialchars($registration_id) ?></td>
            </tr>
            <tr>
                <td class="label">Exam Series Code:</td>
                <td><?= $exam_code ?></td>
            </tr>
        </table>

        <div class="result-message">
            <?= $status === 'Failed' ? "Unfortunately, you have failed your exam." : "Congratulations, you have passed your exam." ?>
        </div>

        <table class="topic-table" style="border: none; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="border: none;">Topic Area</th>
                    <th style="border: none;">Number of Incorrect Answers</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border: none;">Safe Riding Course</td>
                    <td style="border: none;"><?= $wrong_answers ?></td>
                </tr>
            </tbody>
        </table>

        <!-- Summary Table -->
        <table class="summary-table mt-4">
            <thead>
                <tr>
                    <th>Questions</th>
                    <th>Number of Questions</th>
                    <th>Minimum Correct Answers Required</th>
                    <th>Correct Answers</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Specific Questions,<br>Safe Riding</strong></td>
                    <td><?= $total_questions ?></td>
                    <td><?= $min_required ?></td>
                    <td><?= $correct_answers ?></td>
                </tr>
            </tbody>
        </table>

        <div style="display: flex; justify-content: center; gap: 20px; margin: 20px 0;">
            <a href="javascript:history.back()" class="btn-back">← Back</a>
            <a href="courses/generate_report_pdf" target="_blank" class="btn-back">📄 PDF</a>
        </div>
    </div>
</body>
</html>
