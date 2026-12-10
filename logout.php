<?php
// logout.php - ends the session and returns to the login page.
session_start();
$_SESSION = [];          // clear session data
session_destroy();       // destroy the session on the server
header("Location: login.php");
exit();
