<?php
$host = "localhost"; // Host name
$user = "hussain_adnan"; // User
$password = "Adandar@9"; // Password
$dbname = "hussain_ddc"; // Database name

try {
    // Establish a database connection
    $link = new mysqli($host, $user, $password, $dbname);

    // Check the connection
    if ($link->connect_error) {
        throw new Exception("Connection failed: " . $link->connect_error);
    }

    // Check if the registration number already exists
    $checkSql = "SELECT * FROM erpUsers WHERE regNo = ? OR lpNo = ?";
    $checkStmt = $link->prepare($checkSql);
    $checkStmt->bind_param("si", $responseData['regNo'],$responseData['lpNo']);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    if ($result->num_rows > 0) {
        // throw new Exception("Registration number already exists.");
    }
    else{
    
 // Determine admission type
    $admission_type = 'Normal';
    if (isset($responseData['isDirectTest']) && $responseData['isDirectTest'] == 1) {
        $admission_type = 'Direct Test';
    } elseif (isset($responseData['isGoldenChance']) && $responseData['isGoldenChance'] == 1) {
        $admission_type = 'Golden Chance';
    }
    
    // Prepare the SQL statement for insertion
    $insertSql = "INSERT INTO erpUsers (regNo, name, language, email, nationality, registrationPlan, regDate, lpNo, phone, branch, category, admission_type)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $insertStmt = $link->prepare($insertSql);

    // Check if the statement preparation was successful
    if (!$insertStmt) {
        throw new Exception("Statement preparation failed: " . $link->error);
    }

    // Bind parameters to the prepared statement
    $insertStmt->bind_param(
        "ssssssssssss", 
        $responseData['regNo'],
        $responseData['name'],
        $responseData['language'],
        $responseData['email'],
        $responseData['nationality'],
        $responseData['registrationPlan'],
        $responseData['regDate'],
        $responseData['lpNo'],
        $responseData['phone'],
        $responseData['branch'],
        $responseData['category'],
        $admission_type
    );

    // Execute the statement
    if (!$insertStmt->execute()) {
        throw new Exception("Execution failed: " . $insertStmt->error);
    } else {
        // echo "Success";
    }
}} catch (Exception $e) {
    // Handle exception
    echo $e->getMessage();
}
?>
