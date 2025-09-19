<?php
include("generate_otp.php");
// API credentials
$apiUsername = "ddcelearn";
$apiPassword = "XpjpQfV1MQ";
$senderId = "DDC";


$mobNum = isset($_POST['mob_num']) ? $_POST['mob_num'] : '';

// Construct the SMS message
$smsText = "Your OTP for DDC-LMS is: $otp\nThanks for your time , Contiue your Learning....";

// API URL
$smsApiUrl = "https://smartsmsgateway.com/api/api_http.php";
$smsApiUrl .= "?username=" . urlencode($apiUsername);
$smsApiUrl .= "&password=" . urlencode($apiPassword);
$smsApiUrl .= "&senderid=" . urlencode($senderId);
$smsApiUrl .= "&to=" . urlencode($mobNum);
$smsApiUrl .= "&text=" . urlencode($smsText);
$smsApiUrl .= "&type=text";
$smsApiUrl .= "&datetime=" . urlencode(date("Y-m-d H:i:s"));

// Initialize cURL session
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $smsApiUrl);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

// Execute the cURL request
$smsResponse = curl_exec($curl);

// Check for errors
if ($smsResponse === false) {
    echo "cURL Error: " . curl_error($curl);
} else {
    // SMS sent successfully
    echo "OTP sent successfully!";
}

// Close cURL session
curl_close($curl);
?>
