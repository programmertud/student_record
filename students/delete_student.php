<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
check_auth();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get photo path to delete file
    $stmt = $pdo->prepare("SELECT photo_path FROM students WHERE id = ?");
    $stmt->execute(array($id));
    $student = $stmt->fetch();
    
    if ($student && $student['photo_path']) {
        $full_path = __DIR__ . '/../' . $student['photo_path'];
        if (file_exists($full_path)) {
            unlink($full_path);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute(array($id));
}

redirect('view_students.php');
?>
