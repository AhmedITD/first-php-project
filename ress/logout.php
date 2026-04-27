<?php
require "middleware.php";
checkLogin();


// Destroy the session data
session_destroy();

// Redirect the user to a login
header("Location: http://localhost/W/project");
exit;
?>