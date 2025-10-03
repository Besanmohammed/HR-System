<?php
session_start();
session_unset();      // Clear all session variables
session_destroy();    // End the session permanently
header("Location: login.php"); // Redirect to login page
exit();
?>
