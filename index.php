<?php
// index.php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isset($_SESSION['admin_id'])) {
    redirect('dashboard.php');
} else {
    redirect('login.php');
}
?>
