<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
check_auth();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
    $count = import_from_csv($_FILES['csv_file']['tmp_name'], $pdo);
    if ($count !== false) {
        $_SESSION['msg'] = "Successfully imported $count student records!";
    } else {
        $_SESSION['error'] = "Failed to import CSV file.";
    }
}
redirect('view_students.php');
?>
