<?php
session_start();
$_SESSION = array(); // Wipe all session variables clear
session_destroy();   // Kill server storage tracking parameters
header("Location: index.html"); // Send user back to index view safely
exit;