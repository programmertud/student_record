<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
check_auth();

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll();

$filename = export_to_csv($students);

if ($filename) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="students_list_' . date('Y-m-d') . '.csv"');
    readfile(__DIR__ . '/../' . $filename);
    exit();
} else {
    echo "Export failed.";
}
?>
