<?php
require_once '../includes/functions.php';
session_destroy();
session_start();
setFlashMessage('success', "Logged out successfully.");
header("Location: /auth/login.php");
exit();
?>
