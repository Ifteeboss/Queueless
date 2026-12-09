
<?php

session_start();

// Destroy the login session
session_destroy();

// Redirect to login page
header("Location: ../login.html");
exit;

?>
