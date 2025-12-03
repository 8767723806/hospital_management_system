<?php
session_start();

// Clear session
$_SESSION = array();
session_destroy();

// Redirect
header("Location: /hospital-management/index.php?logout=success");
exit();
?>
