<?php
require_once 'includes/functions.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        redirect(BASE_URL . 'dashboard/index.php');
    } else {
        redirect(BASE_URL . 'dashboard/user_home.php');
    }
} else {
    redirect(BASE_URL . 'auth/login.php');
}
?>
