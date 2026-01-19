<?php
session_start();
  // Clear all session variables
session_destroy();
$_SESSION[''] = ""; 
header("Location: ../index.php");
exit();
?>
