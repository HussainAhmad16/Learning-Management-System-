<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
function update_lectures($conn)
{
    // Extracting branch name with the prefix of registration numbers
    $prefixToBranch = [
        "DP" => "DIP Main",
        "YDP" => "DIP Main",
        "YP" => "DIP Main",
        "I" => "Qusais",
        "YI" => "Qusais",
        "B" => "Barsha",
        "YB" => "Barsha",
        "Y" => "Head Office",
        "YMD" => "Head Office",
        "M" => "Head Office",
        "YE" => "Al Khail",
        "E" => "Al Khail",
        "T" => "Barsha",
        "U" => "Qusais",
        "YQ" => "Qusais",
        "Q" => "Qusais",
        "N" => "Nakheel",
        "YSL" => "Al Khail",
        "YT" => "Al Khail",
        "T" => "Al Khail"
    ];

    // Extract the prefix (if any) until the first digit
    $matches = [];
    preg_match('/^[A-Za-z]{1,3}/', $_SESSION['registration_number'], $matches);
    $prefix = strtoupper($matches[0] ?? '');

    // Check for empty prefix and assign Head Office
    $_SESSION['branch'] = ($prefix !== '' ? $prefixToBranch[$prefix] : "Head Office") ?? "";

    // Define the number of lectures per category
    $lectures_per_category = [
        "Automatic - Light" => 8,
        "Manual - Light" => 8,
        "Heavy Truck" => 9,
        "Fork Lift" => 5,
        "Heavy Forklift" => 5,
        "Motor Cycle" => 8,
        "Heavy Bus" => 8,
        "Light Bus" => 8
    ];

    // Define the fixed timings for the lectures (comment out the first slot)
    $lecture_timings = [
        ["start" => "08:00", "end" => "09:00"],
        ["start" => "09:00", "end" => "10:00"],
        ["start" => "10:00", "end" => "11:00"],
        ["start" => "11:00", "end" => "12:00"],
        ["start" => "13:00", "end" => "14:00"],
        ["start" => "14:00", "end" => "15:00"],
        ["start" => "15:00", "end" => "16:00"],
        ["start" => "16:00", "end" => "17:00"],
        ["start" => "17:00", "end" => "18:00"]
    ];

    // Get the user's category
    $user_category = $_SESSION['category'];
    $num_lectures = $lectures_per_category[$user_category];

    for ($i = 0; $i < $num_lectures; $i++) {
        $lecture_number = 'Lesson'.($i + 1);  // Start lecture numbering from Lesson 2
        $start_time = $lecture_timings[$i]['start'];
        $end_time = $lecture_timings[$i]['end'];

        $check_existing_sql = "SELECT api_response FROM lecture_updated_erp WHERE user_tab_id = ? AND lecture = ?";
        $check_stmt = $conn->prepare($check_existing_sql);
        $check_stmt->bind_param("is", $_SESSION['user_tab_id'], $lecture_number);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            // Check if api_response is empty or contains only whitespace
           if (strpos($row['api_response'], '"success":true') !== false) {
                // echo "Lecture $lecture_number already has a successful record. Skipping API call.Please ignore , This is a debugging statement.  | ";
                continue;
            }
        }


        // Prepare API request data
        $api_data = array(
            'regNo' => $_SESSION['registration_number'],
            'category' => $user_category,
            'empNo' => '1067',
            'branch' => $_SESSION['branch'],
        'classDate' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'startTime' => $start_time,
            'endTime' => $end_time,
            'equalToClasses' => 1,
            'language' => 'English',
            'classTopic' => $lecture_number,
            'trainingType' => 'Online'
        );

        $headers = array(
            'x-secret-key: gDKJGFhhggsdgfff',
            'Content-Type: application/json'
        );
        $api_url = 'https://portal.ddcibih.app/portal/api/theoryAttendance';
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($api_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        $api_response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Curl error: ' . curl_error($ch);
        }

        curl_close($ch);
        $_SESSION['api_response'] = $api_response;

    if ($result->num_rows > 0) {
    // Save old record before update
    $backup_sql = "INSERT INTO lecture_updated_erp_history 
                   (user_tab_id, lecture, old_api_response, new_api_response) 
                   VALUES (?, ?, ?, ?)";
    $backup_stmt = $conn->prepare($backup_sql);
    $backup_stmt->bind_param("isss", $_SESSION['user_tab_id'], $lecture_number, $row['api_response'], $api_response);
    $backup_stmt->execute();

    // Now update the main table
    $update_sql = "UPDATE lecture_updated_erp SET api_response = ? WHERE user_tab_id = ? AND lecture = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sis", $api_response, $_SESSION['user_tab_id'], $lecture_number);
    $update_stmt->execute();
}
 else {
            // If no record exists, insert it with the API response
            $insert_sql = "INSERT INTO lecture_updated_erp (user_tab_id, lecture, api_response) VALUES (?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("iss", $_SESSION['user_tab_id'], $lecture_number, $api_response);
            $insert_stmt->execute();

            if ($insert_stmt->error) {
                // echo "Error: " . $insert_stmt->error;
                          echo "Some Error Occured";
            } else {
                // echo "Lecture $lecture_number Completion Recorded successfully | ";
            }
        }
    }
}


?>
