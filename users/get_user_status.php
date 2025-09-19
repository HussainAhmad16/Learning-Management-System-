<?php
session_start();
include("../includes/config.php");
$uid = $_SESSION['user_tab_id'];
$currentTimestamp = time();

// Pagination parameters
$recordsPerPage = 20;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $recordsPerPage;
$onlineUsers = [];
$offlineUsers = [];
$searchParam = isset($_GET['search']) ? $_GET['search'] : '';
$searchCondition = !empty($searchParam) ? "AND (u.name LIKE '%$searchParam%' OR u.registration_number LIKE '%$searchParam%')" : '';
$onlineQuery = "SELECT ulh.*, u.name, u.registration_number, u.learning_permit, pp.pic_name
                FROM user_log_history ulh
                JOIN users u ON ulh.user_tab_id = u.tab_id
                LEFT JOIN profile_photos pp ON ulh.user_tab_id = pp.user_tab_id
                WHERE ulh.online_tracking_time > $currentTimestamp $searchCondition";
$onlineResult = mysqli_query($conn, $onlineQuery);
$offlineQuery = "SELECT ulh.*, u.name, u.registration_number, u.learning_permit, pp.pic_name
                 FROM user_log_history ulh
                 JOIN users u ON ulh.user_tab_id = u.tab_id
                 LEFT JOIN profile_photos pp ON ulh.user_tab_id = pp.user_tab_id
                 WHERE ulh.online_tracking_time <= $currentTimestamp $searchCondition
                 ORDER BY ulh.online_tracking_time DESC
                 LIMIT $offset, $recordsPerPage";
$offlineResult = mysqli_query($conn, $offlineQuery);
$i = 1;
$html = '';
$html = '
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th colspan="2" scope="col">Full Name</th>
            <th scope="col">Reg/Emp/U.Name</th>
            <th scope="col">L.P #</th>
            <th scope="col">Status</th>
            <th scope="col">Last Seen</th>
        </tr>
    </thead>
    <tbody id="user_grid">
';

// Process online users
while ($row = mysqli_fetch_assoc($onlineResult)) {
    $status = 'Online';
    $onlineClass = 'style="color: #43d318; text-shadow: 0px 0px 1px #000;"'; // Bootstrap Icon for online
    $formattedTime = formatTimestamp($row['online_tracking_time'], $currentTimestamp);
    $photoPath = !empty($row['pic_name']) ? $row['pic_name'] : 'default.png';
    $onlineUsers[] = '
        <tr>
            <td>
                <img tooltip="View" src="assets/profile_photos/' . $photoPath . '" class="profile-img img-circle" data-name="' . $row['name'] . '" onclick="showModal(this)">
            </td>
            <td class="fw-bold">' . $row['name'] . '</td>
            <td class="fw-bold">' . $row['registration_number'] . '</td>
            <td class="fw-bold" style="text-transform: capitalize;">' . (empty($row['learning_permit']) ? $row['registration_number'] : $row['learning_permit']) . '</td>
            <td class="fw-bold text-nowrap"><i ' . $onlineClass . ' class="bi bi-circle-fill"></i> ' . $status . '</td>
            <td class="fw-bold">' . $formattedTime . '</td>
        </tr>
    ';
}


// Process offline users
while ($row = mysqli_fetch_assoc($offlineResult)) {
    $status = 'Offline';
    $class = "text-secondary "; // Class for the offline status
    $offlineIcon = 'style="color: #777; text-shadow: 0px 0px 1px #000;"'; // Bootstrap Icon for offline
    $photoPath = !empty($row['pic_name']) ? $row['pic_name'] : 'default.png';
    $formattedTime = formatTimestamp($row['online_tracking_time'], $currentTimestamp);
    $offlineUsers[] = '
        <tr>
            <td>
                <img tooltip="View" src="assets/profile_photos/' . $photoPath . '" class="profile-img img-circle" data-name="' . $row['name'] . '" onclick="showModal(this)">
            </td>
            <td class="fw-bold text-secondary">' . $row['name'] . '</td>
            <td class="fw-bold text-secondary">' . $row['registration_number'] . '</td>
            <td class="fw-bold text-secondary">' . $row['learning_permit'] . '</td>
            <td class="fw-bold text-secondary text-nowrap"><i ' . $offlineIcon . ' class="bi bi-circle"></i> ' . $status . '</td>
            <td class="fw-bold text-secondary">' . $formattedTime . '</td>
        </tr>
    ';
    $i++;
}

if ($page === 1) {
    $html .= implode('', $onlineUsers);
}
// For subsequent pages, include only offline users
$html .= implode('', $offlineUsers);
$html .= '
    </tbody>
</table>
';

// the total number of pages for both online and offline users
$totalOnlineRecordsQuery = "SELECT COUNT(*) as total_online_records FROM user_log_history WHERE online_tracking_time > $currentTimestamp";
$totalOnlineRecordsResult = mysqli_query($conn, $totalOnlineRecordsQuery);
$totalOnlineRecords = mysqli_fetch_assoc($totalOnlineRecordsResult)['total_online_records'];
$totalOfflineRecordsQuery = "SELECT COUNT(*) as total_offline_records FROM user_log_history WHERE online_tracking_time <= $currentTimestamp";
$totalOfflineRecordsResult = mysqli_query($conn, $totalOfflineRecordsQuery);
$totalOfflineRecords = mysqli_fetch_assoc($totalOfflineRecordsResult)['total_offline_records'];

// total number of pages as the maximum of online and offline pages
$totalPages = max(ceil($totalOnlineRecords / $recordsPerPage), ceil($totalOfflineRecords / $recordsPerPage));

// Echo the HTML content and total pages along with the total number of online users
echo $html . '|||||' . $totalPages . '|||||' . $totalOnlineRecords;
exit;

function formatTimestamp($timestamp, $currentTimestamp) {
    if ($timestamp === null) {
        return 'NA';
    }
    //  time difference in seconds    
    $timestampDate = date('Y-m-d', $timestamp);
    $currentDate = date('Y-m-d', $currentTimestamp);
    $timeDifference = $currentTimestamp - $timestamp;
    if ($timeDifference < 60) {
        return 'Just now';
    } elseif ($timeDifference < 3600) {
        // Less than an hour ago
        $minutes = floor($timeDifference / 60);
        return $minutes . ' minutes ago';
    } elseif ($timestampDate == $currentDate) {
        // It's the same calendar day, so show "Today."
        return 'Date: Today<br>Time: ' . date('h:i A', $timestamp);
    } elseif ($timestampDate == date('Y-m-d', strtotime('-1 day', $currentTimestamp))) {
        // It's the day before, so show "Yesterday."
        return 'Date: Yesterday<br>Time: ' . date('h:i A', $timestamp);
    } else {
        // For all other cases, show the full date and time.
        return 'Date: ' . date('j M', $timestamp) . ' at ' . date('h:i A', $timestamp);
    }
}
?>
