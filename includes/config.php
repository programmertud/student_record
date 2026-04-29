<?php
// includes/config.php - Database connection and global settings

$base_dir = dirname(__DIR__);
$db_dir = $base_dir . DIRECTORY_SEPARATOR . 'data';
$db_path = $db_dir . DIRECTORY_SEPARATOR . 'database.db';

// Create directory if missing and set permissions
if (!file_exists($db_dir)) {
    mkdir($db_dir, 0777, true);
}

try {
    $pdo = new PDO("sqlite:" . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Initialize Tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS students (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id TEXT UNIQUE NOT NULL,
        fullname TEXT NOT NULL,
        course TEXT NOT NULL,
        year_level TEXT NOT NULL,
        section TEXT NOT NULL,
        address TEXT,
        contact_number TEXT,
        gpa REAL DEFAULT 0,
        photo_path TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT DEFAULT 'admin'
    )");

    // Auto-migrate: Add GPA column if it doesn't exist
    try {
        $pdo->exec("ALTER TABLE students ADD COLUMN gpa REAL DEFAULT 0");
    } catch (Exception $e) {
        // Column already exists, ignore error
    }

    // Ensure data and uploads directories exist
    $dir = dirname($db_path);
    $upload_dir = $base_dir . DIRECTORY_SEPARATOR . 'uploads';
    
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    // Create default admin if not exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $password = sha1('password123');
        $pdo->prepare("INSERT INTO users (username, password) VALUES ('admin', ?)")->execute(array($password));
    }

} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Session Start (Compatible with PHP 5.3)
if (session_id() == '') {
    session_start();
}

// Constants
define('SITE_NAME', 'Student Record System');
?>
