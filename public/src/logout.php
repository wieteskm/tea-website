<?php
// Logout script terminating session and redirecting to homepage
session_start();
session_unset();
session_destroy();
header("Location: ../index.php");
exit;
?>