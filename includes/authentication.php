<?php if (!isset($_SESSION['loggedin'])) {
 echo '<script>window.location.href = "auth/logout";</script>';
} ?>